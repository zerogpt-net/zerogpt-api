// ZeroGPT AI Detection API: Node.js example (Node 18+, no dependencies).
//
//   export ZEROGPT_API_KEY="your key from https://app.zerogpt.net/api-keys"
//   node zerogpt.js "Text to analyze"
//
// Run this on a server only. Never ship your API key to a browser or an app.

const { randomUUID } = require("node:crypto");

const API_URL = "https://app.zerogpt.net/api/v1/text/detect";
const TIMEOUT_MS = 60_000;
const MAX_ATTEMPTS = 3;

const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

async function detect(text) {
  const apiKey = process.env.ZEROGPT_API_KEY;
  if (!apiKey) throw new Error("Set the ZEROGPT_API_KEY environment variable first.");

  // The same key on every attempt: a retry is never charged twice.
  const idempotencyKey = randomUUID();

  for (let attempt = 1; ; attempt++) {
    const lastAttempt = attempt === MAX_ATTEMPTS;
    let response, body;
    try {
      response = await fetch(API_URL, {
        method: "POST",
        headers: {
          Authorization: `Bearer ${apiKey}`,
          "Content-Type": "application/json",
          "Idempotency-Key": idempotencyKey,
        },
        body: JSON.stringify({ document: text }),
        signal: AbortSignal.timeout(TIMEOUT_MS),
      });
      body = await response.text();
    } catch (error) {
      if (lastAttempt) throw new Error(`Could not reach the API: ${error.message}`);
      await sleep(attempt * 2000);
      continue;
    }

    let data = null;
    try {
      data = JSON.parse(body);
    } catch {
      // Not JSON (for example a gateway error page): handled below.
    }
    if (response.ok && data) return data;

    if ((response.status === 429 || response.status === 503) && !lastAttempt) {
      const retryAfter = Number(response.headers.get("retry-after"));
      await sleep((retryAfter > 0 ? retryAfter : attempt * 2) * 1000);
      continue;
    }

    const reason = [data?.error, data?.message].filter(Boolean).join(": ") || "unexpected response";
    const topUp = response.status === 402 && data?.credits_url ? ` Top up: ${data.credits_url}` : "";
    const id = data?.request_id ? ` (request ${data.request_id})` : "";
    throw new Error(`HTTP ${response.status}: ${reason}${topUp}${id}`);
  }
}

async function main() {
  const text = process.argv[2] ?? "Paste the text you want to analyze here.";
  const { result, analysis, usage, meta } = await detect(text);

  console.log(`Verdict:       ${result.verdict} (${result.tier})`);
  console.log(`Score:         ${result.score} (0 to 1, not a probability)`);
  console.log(`Language:      ${result.language}`);
  if (result.short_text) console.log("Note:          short text, treat the result as indicative.");
  if (!analysis.complete) console.log("Note:          long text, the verdict covers its first part only.");
  console.log(`Paid with:     ${usage.paid_with}`);
  console.log(`Requests left: ${usage.total_remaining_requests}`);
  console.log(`Wallet:        $${usage.wallet_balance_usd}`);
  console.log(`Request ID:    ${meta.request_id}`);
}

main().catch((error) => {
  console.error(error.message);
  process.exitCode = 1;
});
