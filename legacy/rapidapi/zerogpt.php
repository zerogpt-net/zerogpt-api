<?php

// LEGACY: for existing RapidAPI subscribers only.
// New integrations: use ../../zerogpt.php with a key from https://app.zerogpt.net/api-keys

$apiKey = getenv('RAPIDAPI_KEY');
if (!$apiKey) {
    fwrite(STDERR, "Set the RAPIDAPI_KEY environment variable first.\n");
    exit(1);
}

$curl = curl_init('https://zerogpt.p.rapidapi.com/api/v1/detectText');
curl_setopt_array($curl, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 60,
    CURLOPT_POSTFIELDS => json_encode(['input_text' => $argv[1] ?? 'Paste the text you want to analyze here.']),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        "X-RapidAPI-Key: $apiKey",
        'X-RapidAPI-Host: zerogpt.p.rapidapi.com',
    ],
]);
$body = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

if ($body === false || $status !== 200) {
    fwrite(STDERR, "HTTP $status: " . ($body === false ? curl_error($curl) : $body) . "\n");
    exit(1);
}
echo $body, "\n";
