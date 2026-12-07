<?php

/**
 * ZeroGPT AI Detection API: PHP example (PHP 8.0+ with the cURL extension).
 *
 *   export ZEROGPT_API_KEY="your key from https://app.zerogpt.net/api-keys"
 *   php zerogpt.php "Text to analyze"
 *
 * Run this on a server only. Never ship your API key to a browser or an app.
 */

declare(strict_types=1);

const API_URL = 'https://app.zerogpt.net/api/v1/text/detect';
const TIMEOUT_SECONDS = 60;
const MAX_ATTEMPTS = 3;

function detect(string $text): array
{
    $apiKey = getenv('ZEROGPT_API_KEY');
    if (!$apiKey) {
        throw new RuntimeException('Set the ZEROGPT_API_KEY environment variable first.');
    }

    // The same key on every attempt: a retry is never charged twice.
    $idempotencyKey = bin2hex(random_bytes(16));

    for ($attempt = 1; ; $attempt++) {
        $lastAttempt = $attempt === MAX_ATTEMPTS;
        $retryAfter = 0;

        $curl = curl_init(API_URL);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => TIMEOUT_SECONDS,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $apiKey",
                'Content-Type: application/json',
                "Idempotency-Key: $idempotencyKey",
            ],
            CURLOPT_POSTFIELDS => json_encode(['document' => $text], JSON_THROW_ON_ERROR),
            CURLOPT_HEADERFUNCTION => function ($curl, string $line) use (&$retryAfter): int {
                if (stripos($line, 'Retry-After:') === 0) {
                    $retryAfter = (int) trim(substr($line, 12));
                }
                return strlen($line);
            },
        ]);
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $networkError = curl_error($curl);

        if ($body === false) {
            if ($lastAttempt) {
                throw new RuntimeException("Could not reach the API: $networkError");
            }
            sleep($attempt * 2);
            continue;
        }

        // null when the body is not JSON, for example a gateway error page.
        $data = json_decode($body, true);
        if ($status === 200 && is_array($data)) {
            return $data;
        }

        if (($status === 429 || $status === 503) && !$lastAttempt) {
            sleep($retryAfter > 0 ? $retryAfter : $attempt * 2);
            continue;
        }

        $reason = implode(': ', array_filter([$data['error'] ?? null, $data['message'] ?? null]));
        $message = "HTTP $status: " . ($reason ?: 'unexpected response');
        if ($status === 402 && isset($data['credits_url'])) {
            $message .= " Top up: {$data['credits_url']}";
        }
        if (isset($data['request_id'])) {
            $message .= " (request {$data['request_id']})";
        }
        throw new RuntimeException($message);
    }
}

try {
    $data = detect($argv[1] ?? 'Paste the text you want to analyze here.');
    ['result' => $result, 'analysis' => $analysis, 'usage' => $usage, 'meta' => $meta] = $data;

    echo "Verdict:       {$result['verdict']} ({$result['tier']})\n";
    echo "Score:         {$result['score']} (0 to 1, not a probability)\n";
    echo "Language:      {$result['language']}\n";
    if ($result['short_text'] ?? false) {
        echo "Note:          short text, treat the result as indicative.\n";
    }
    if (!$analysis['complete']) {
        echo "Note:          long text, the verdict covers its first part only.\n";
    }
    echo "Paid with:     {$usage['paid_with']}\n";
    echo "Requests left: {$usage['total_remaining_requests']}\n";
    echo "Wallet:        \${$usage['wallet_balance_usd']}\n";
    echo "Request ID:    {$meta['request_id']}\n";
} catch (RuntimeException | JsonException $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}
