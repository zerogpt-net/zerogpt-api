<p align="center">
  <a href="https://app.zerogpt.net/api-keys"><img src="assets/banner.svg" alt="ZEROGPT.NET AI Detection API: send text, get an AI or Human verdict" width="100%"></a>
</p>

<h1 align="center">🚀 ZeroGPT AI Detection API</h1>

<p align="center">
  <strong>Add AI-generated text detection to your application with one simple REST endpoint.</strong><br>
  Send text, get back an <strong>AI</strong> or <strong>Human</strong> verdict as JSON.
</p>

<p align="center">
  <a href="https://app.zerogpt.net/api-keys"><img src="assets/button-get-api-key.svg" alt="Subscribe and get your API key" height="48"></a>
  &nbsp;
  <a href="https://zerogpt.net/api-integration"><img src="assets/button-docs.svg" alt="API documentation" height="48"></a>
</p>

```bash
curl https://app.zerogpt.net/api/v1/text/detect \
  -H "Authorization: Bearer $ZEROGPT_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"document": "Text to analyze"}'
```

## ✨ Features

| Feature | What you get |
|---|---|
| ⚡ **One endpoint** | A single `POST` with a JSON body. No SDK needed. |
| 🧠 **Clear verdict** | `AI` or `Human`, with a strength score and tier. |
| 🔐 **API-key security** | Bearer authentication, up to 5 keys, revoked instantly. |
| 📈 **Usage tracking** | Your balance in every response, plus charts and a request log. |
| 💳 **Monthly requests** | 10,000 to 300,000 included, depending on your plan. |
| 💰 **Prepaid wallet** | Keep going past your plan. Never an automatic charge. |
| 🔄 **Safe retries** | An idempotency key means a retry is never charged twice. |

## 🧭 Contents

[Pricing](#-pricing) · [Subscribe](#-subscribe-and-get-your-key) · [Authentication](#-authentication) · [Quick start](#-quick-start) · [Code examples](#-code-examples) · [Response](#-response) · [Billing and wallet](#-billing-and-wallet) · [Errors](#-errors) · [Security](#-security) · [FAQ](#-faq) · [Support](#-support-and-links)

## 💳 Pricing

Every plan below includes API access. Choose by whether you also want the ZeroGPT website.

### 🛠 API-only plans: for developers

| Plan | Price per month | Requests per month | Then, per extra request |
|---|---:|---:|---:|
| **API Pro** | **$9.89** | 10,000 | $0.01 |
| **API Ultra** | **$19.89** | 50,000 | $0.001 |
| **API Mega** | **$29.89** | 300,000 | $0.0005 |

API access only. On the website, your account keeps the Free plan's features.

### 🌐 Website plans: the full ZeroGPT, with the API included

| Plan | Price per month | Requests per month | Then, per extra request |
|---|---:|---:|---:|
| **Pro** | **$14.99** | 10,000 | $0.01 |
| **Pro Plus** | **$29.99** | 50,000 | $0.001 |
| **Business** | **$99.99** | 300,000 | $0.0005 |

Also includes paid website features such as a larger AI Humanizer allowance, Batch scanning, no ads and priority support. [Compare website plans](https://zerogpt.net/pricing).

### 🤔 Which one is right for me?

| Choose an **API-only** plan if… | Choose a **website** plan if… |
|---|---|
| You're adding AI detection to your own app | You also use ZeroGPT in your browser |
| You only need the API | You need the Humanizer or Batch scanning |
| You want the lowest price per request | You want no ads and priority support |

> [!IMPORTANT]
> **API Pro** and **Pro** are different products, and so are API Ultra / Pro Plus and API Mega / Business. An account has one plan at a time, so subscribing to an API-only plan replaces a website plan. Your wallet balance stays.

### 📏 What counts as one request?

**One successful call = one request**, whether you send 100 characters or 100,000. Longer text is rejected and not charged.

> [!NOTE]
> Very long text is accepted but may not be checked in full. When `analysis.complete` is `false`, the verdict covers only the first part. To check all of it, send it in shorter parts (one request each).

## 🛒 Subscribe and get your key

```mermaid
flowchart TD
    A[Choose a plan] --> B[Subscribe on ZeroGPT]
    B --> C[Create your API key]
    C --> D[Send requests]
    D --> E{Monthly requests left?}
    E -- Yes --> F[Included in your plan]
    E -- No --> G{Enough in your wallet?}
    G -- Yes --> H[Paid from your wallet]
    G -- No --> I[402: top up or wait for renewal]
```

1. **Open the API page.** Go to **[app.zerogpt.net/api-keys](https://app.zerogpt.net/api-keys)** and sign in or create an account.
2. **Choose a plan.** Pick API Pro, API Ultra or API Mega there, or a [website plan](https://zerogpt.net/pricing). Free accounts have no API access.
3. **Complete checkout.** API-only plans are paid by card.
4. **Create your API key.** Back on the API page, name your key, create it, and store it somewhere safe.
5. **Send your first request** with the [quick start](#-quick-start) below.
6. **Watch your usage.** The [API page](https://app.zerogpt.net/api-keys) shows your remaining requests, renewal date and wallet. [API usage](https://app.zerogpt.net/api-usage) adds charts, a request log and CSV export.
7. **Top up when you need to.** Add money to your wallet whenever you like. Nothing is charged automatically.

### 👉 [Subscribe and get your API key](https://app.zerogpt.net/api-keys)

## 🔐 Authentication

Send your key as a Bearer token with every request. Keys start with `zg_live_`.

```http
Authorization: Bearer YOUR_ZEROGPT_API_KEY
```

> [!WARNING]
> Your key can spend your requests and your wallet. Keep it on your server: never in browser JavaScript, a mobile app or a Git repository.

## ⚡ Quick start

```http
POST https://app.zerogpt.net/api/v1/text/detect
Content-Type: application/json
```

| Field | Type | Required | Description |
|---|---|:---:|---|
| `document` | string | Yes | Plain text to analyze, up to 100,000 characters |
| `language` | string | No | Language code such as `en`. Detected automatically if you leave it out |

Save your key in an environment variable, then make a request:

```bash
export ZEROGPT_API_KEY="YOUR_ZEROGPT_API_KEY"

curl --fail-with-body --max-time 60 \
  https://app.zerogpt.net/api/v1/text/detect \
  -H "Authorization: Bearer $ZEROGPT_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"document": "Paste the text you want to analyze here."}'
```

## 💻 Code examples

The files in this repository also retry safely and explain errors:

| Language | File | Run it |
|---|---|---|
| Node.js 18+ | [`zerogpt.js`](zerogpt.js) | `node zerogpt.js "Your text"` |
| Python 3.9+ | [`zerogpt.py`](zerogpt.py) | `pip install requests`, then `python zerogpt.py "Your text"` |
| PHP 8+ | [`zerogpt.php`](zerogpt.php) | `php zerogpt.php "Your text"` |

Or start from these short versions.

### JavaScript (Node.js)

```js
// Save as detect.mjs, then run: node detect.mjs
const response = await fetch("https://app.zerogpt.net/api/v1/text/detect", {
  method: "POST",
  headers: {
    Authorization: `Bearer ${process.env.ZEROGPT_API_KEY}`,
    "Content-Type": "application/json",
  },
  body: JSON.stringify({ document: "Paste the text you want to analyze here." }),
  signal: AbortSignal.timeout(60_000),
});

if (!response.ok) throw new Error(`HTTP ${response.status}: ${await response.text()}`);

const { result, usage } = await response.json();
console.log(result.verdict, result.tier);
console.log("Requests left:", usage.total_remaining_requests);
```

### Python

```python
import os
import requests

response = requests.post(
    "https://app.zerogpt.net/api/v1/text/detect",
    headers={"Authorization": f"Bearer {os.environ['ZEROGPT_API_KEY']}"},
    json={"document": "Paste the text you want to analyze here."},
    timeout=60,
)
if not response.ok:
    raise SystemExit(f"HTTP {response.status_code}: {response.text}")

data = response.json()
print(data["result"]["verdict"], data["result"]["tier"])
print("Requests left:", data["usage"]["total_remaining_requests"])
```

### PHP

```php
<?php
$curl = curl_init('https://app.zerogpt.net/api/v1/text/detect');
curl_setopt_array($curl, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 60,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . getenv('ZEROGPT_API_KEY'),
        'Content-Type: application/json',
    ],
    CURLOPT_POSTFIELDS => json_encode(['document' => 'Paste the text you want to analyze here.']),
]);
$body = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

if ($body === false) exit('Network error: ' . curl_error($curl) . PHP_EOL);
if ($status !== 200) exit("HTTP $status: $body" . PHP_EOL);

$data = json_decode($body, true);
echo $data['result']['verdict'], ' ', $data['result']['tier'], PHP_EOL;
echo 'Requests left: ', $data['usage']['total_remaining_requests'], PHP_EOL;
```

## 📦 Response

An example with the main fields. The [API reference](https://app.zerogpt.net/docs/api) lists them all.

```json
{
  "success": true,
  "result": {
    "verdict": "AI",
    "is_ai": true,
    "score": 0.87,
    "tier": "strong",
    "language": "en",
    "short_text": false,
    "language_supported": true,
    "calibration_status": "validated"
  },
  "analysis": {
    "complete": true
  },
  "usage": {
    "billed_requests": 1,
    "paid_with": "plan_requests",
    "charged_usd": 0,
    "plan_request_limit": 10000,
    "plan_remaining_requests": 9411,
    "price_per_request_usd": 0.01,
    "wallet_balance_usd": 4.99,
    "wallet_requests_left": 499,
    "total_remaining_requests": 9910
  },
  "meta": {
    "request_id": "3f6b2d18-9c4a-4f1e-8b77-2a51c0d9e4a3",
    "processing_ms": 842
  }
}
```

| Field | Meaning |
|---|---|
| `result.verdict` | `AI` or `Human` |
| `result.is_ai` | The same verdict as a boolean |
| `result.score` | Strength of the evidence for AI, from 0 to 1. `0.5` and above means `AI` |
| `result.tier` | How strong the evidence is: `decisive`, `strong`, `moderate`, `weak` or `borderline` |
| `result.language` | Language of the text |
| `result.short_text` | `true` if the text is short, so treat the result as indicative |
| `result.calibration_status` | `validated`, or `fallback_unvalidated` if results in this language are only indicative |
| `analysis.complete` | `false` if the verdict covers only the first part of a long text |
| `usage.paid_with` | `plan_requests` or `wallet` |
| `usage.charged_usd` | What this call took from your wallet |
| `usage.plan_remaining_requests` | Monthly requests you have left |
| `usage.wallet_balance_usd` | Wallet balance in US dollars |
| `usage.wallet_requests_left` | Requests your wallet can still pay for |
| `usage.total_remaining_requests` | Monthly and wallet requests you have left in total |
| `meta.request_id` | Quote this when you contact support |

> [!NOTE]
> **`score` is not a probability.** A score of 0.87 does not mean an 87% chance that the text is AI-written. No AI detector is always right, so don't use a result as the only evidence for an important decision.

## 💰 Billing and wallet

Your **monthly requests** are always used first. After that, your **prepaid wallet** pays for each request at your plan's price.

- ✅ You pay once, and your wallet gets exactly what you paid.
- ✅ Wallet money never expires.
- ✅ No automatic top-ups and no surprise bills.
- 🔁 Monthly requests reset each month and don't roll over.

### Example: API Pro

1. You subscribe for **$9.89** and get **10,000 requests** for the month.
2. You use all 10,000, so the next request needs your wallet.
3. You top up **$4.99**, which pays for **499 more requests** at $0.01 each.
4. Once your wallet can't cover a request, the API answers **`402`** and charges nothing.
5. You top up again, or wait for your monthly requests to renew.

### How far does a top-up go?

| Top-up | API Pro or Pro | API Ultra or Pro Plus | API Mega or Business |
|---:|---:|---:|---:|
| **$4.99** | 499 | 4,990 | 9,980 |
| **$12.99** | 1,299 | 12,990 | 25,980 |
| **$29.99** | 2,999 | 29,990 | 59,980 |
| **$59.99** | 5,999 | 59,990 | 119,980 |
| **$99.99** | 9,999 | 99,990 | 199,980 |
| **$199.99** | 19,999 | 199,990 | 399,980 |
| **$499.99** | 49,999 | 499,990 | 999,980 |

Your wallet holds **dollars, not requests**. If you change plan, the same balance buys requests at your new plan's price.

### 👉 [Top up your wallet](https://app.zerogpt.net/api-keys)

## ❗ Errors

| Status | What it means | What to do | Charged? |
|:---:|---|---|:---:|
| `200` | Text analyzed | Read `result` | 1 request |
| `400` | Invalid JSON, or `document` is missing, empty or not text | Fix the request | No |
| `401` | Key missing, wrong or deleted, or no API plan | Check your [key and plan](https://app.zerogpt.net/api-keys) | No |
| `402` | No monthly requests left, and the wallet is too low | [Top up](https://app.zerogpt.net/api-keys) or wait for renewal | No |
| `413` | More than 100,000 characters, or a body over 1 MB | Split the text | No |
| `429` | Too many requests | Wait for the `Retry-After` seconds | No |
| `500` | Unexpected error on our side | Retry; if it continues, send us the `request_id` | See note |
| `503` | Detection busy or unavailable | Retry shortly | No, returned to you |

Errors come back as JSON with a short `error` label and, except for `429`, a `message`. If a `500` ever used one of your requests, contact support with its `request_id`.

<details>
<summary><strong>Example: 401</strong></summary>

```json
{
  "error": "Authentication failed",
  "message": "Invalid API key format"
}
```

</details>

<details>
<summary><strong>Example: 402</strong></summary>

```json
{
  "error": "insufficient_api_credits",
  "message": "You have no monthly API requests left (used up, renewal unpaid or plan ended) and your wallet balance is too low for another request. Top up your wallet or renew your plan to continue.",
  "usage": {
    "plan_request_limit": 10000,
    "plan_remaining_requests": 0,
    "price_per_request_usd": 0.01,
    "wallet_balance_usd": 0,
    "wallet_requests_left": 0,
    "total_remaining_requests": 0
  },
  "upgrade_url": "https://app.zerogpt.net/choose-plan",
  "credits_url": "https://app.zerogpt.net/api-keys",
  "request_id": "3f6b2d18-9c4a-4f1e-8b77-2a51c0d9e4a3"
}
```

</details>

<details>
<summary><strong>Example: 413</strong></summary>

```json
{
  "error": "INPUT_TOO_LARGE",
  "message": "The submitted text exceeds the maximum supported size of 100,000 characters. Nothing was charged for this request.",
  "details": {
    "max_characters": 100000,
    "received_characters": 142903
  },
  "request_id": "3f6b2d18-9c4a-4f1e-8b77-2a51c0d9e4a3"
}
```

</details>

### Rate limits

Up to **300 requests per minute per API key** and **120 per minute per IP address**. From a single server, the limit you reach is 120.

### Safe retries

Add an `Idempotency-Key` header with a unique value for each text, such as a UUID. If you retry with the same value after a timeout, you get the original result and aren't charged again.

```http
Idempotency-Key: 5f0c1b7e-6a52-4a86-9b0e-0f6f3f0f9a11
```

## 🔒 Security

- **Keep keys on your server**, and call the API from your backend.
- **Load keys from environment variables** or a secrets manager.
- **Never commit a key.** This repository's `.gitignore` already excludes `.env` files.
- **Key exposed?** Delete it on the [API page](https://app.zerogpt.net/api-keys), which revokes it at once, and create a new one.
- **Use a key per app**, so you can revoke one without stopping the others.
- **Use HTTPS, a timeout and limited retries**, as the examples here do.

## ❓ FAQ

<details>
<summary><strong>How do I subscribe, and where do I create my key?</strong></summary>

Both happen at [app.zerogpt.net/api-keys](https://app.zerogpt.net/api-keys). Sign in, choose a plan, then create your key on the same page.

</details>

<details>
<summary><strong>Can I use the API for free?</strong></summary>

No. The API needs a paid plan, starting with API Pro at $9.89 per month.

</details>

<details>
<summary><strong>What's the difference between API-only and website plans?</strong></summary>

API-only plans give you the API at the lowest price. Website plans cost more and add paid website features such as the Humanizer allowance, Batch scanning and no ads. See [pricing](#-pricing).

</details>

<details>
<summary><strong>How many requests do I get?</strong></summary>

10,000, 50,000 or 300,000 per month, depending on your plan. One successful call is one request, whatever its length up to 100,000 characters.

</details>

<details>
<summary><strong>What happens when my monthly requests run out?</strong></summary>

Your wallet pays for each request at your plan's price. If it can't, the API answers `402` until you top up or your plan renews.

</details>

<details>
<summary><strong>Will I ever be charged automatically for extra requests?</strong></summary>

No. Your plan renews each month, but extra requests are paid only from money you've already added to your wallet.

</details>

<details>
<summary><strong>Does wallet money expire?</strong></summary>

No. If your plan ends, your remaining balance still pays for requests at your last plan's price.

</details>

<details>
<summary><strong>Am I charged if detection fails?</strong></summary>

No. If detection fails (`503`), the request is returned to you automatically. Rejected requests (`400`, `401`, `402`, `413`, `429`) aren't charged either.

</details>

<details>
<summary><strong>Can I change plans?</strong></summary>

Yes, on the [API page](https://app.zerogpt.net/api-keys). If you already pay by card, you see the cost before you confirm. If your current plan is paid through PayPal, contact support to switch to an API-only plan.

</details>

<details>
<summary><strong>How do I revoke a key?</strong></summary>

Delete it on the [API page](https://app.zerogpt.net/api-keys). It stops working immediately.

</details>

<details>
<summary><strong>How do I check my usage?</strong></summary>

Every successful response includes your balance under `usage`. You can also see charts, a request log and CSV export on the [API usage page](https://app.zerogpt.net/api-usage).

</details>

<details>
<summary><strong>I subscribed through RapidAPI. Does this apply to me?</strong></summary>

No. RapidAPI is a separate, older integration with its own keys and billing. See the [RapidAPI examples](legacy/rapidapi). To move to the direct API, [get a ZeroGPT key](https://app.zerogpt.net/api-keys).

</details>

## 📚 Support and links

| What you need | Where to go |
|---|---|
| 🚀 Subscribe and manage keys | **[app.zerogpt.net/api-keys](https://app.zerogpt.net/api-keys)** |
| 📚 API documentation | [zerogpt.net/api-integration](https://zerogpt.net/api-integration) |
| 📖 Full API reference | [app.zerogpt.net/docs/api](https://app.zerogpt.net/docs/api) |
| 🧩 OpenAPI document | [app.zerogpt.net/api/docs/openapi](https://app.zerogpt.net/api/docs/openapi) |
| 🌐 Website | [zerogpt.net](https://zerogpt.net) |
| 💬 Support | [Contact us](https://zerogpt.net/contact-us) |

<p align="center">
  <br>
  <strong>Ready to build?</strong><br><br>
  <a href="https://app.zerogpt.net/api-keys"><img src="assets/button-get-api-key.svg" alt="Subscribe and get your API key" height="48"></a>
</p>
