"""ZeroGPT AI Detection API: Python example (Python 3.9+).

    pip install requests
    export ZEROGPT_API_KEY="your key from https://app.zerogpt.net/api-keys"
    python zerogpt.py "Text to analyze"

Run this on a server only. Never ship your API key to a browser or an app.
"""
import os
import sys
import time
import uuid

import requests

API_URL = "https://app.zerogpt.net/api/v1/text/detect"
TIMEOUT_SECONDS = 60
MAX_ATTEMPTS = 3


def detect(text):
    api_key = os.environ.get("ZEROGPT_API_KEY")
    if not api_key:
        raise RuntimeError("Set the ZEROGPT_API_KEY environment variable first.")

    headers = {
        "Authorization": f"Bearer {api_key}",
        # The same key on every attempt: a retry is never charged twice.
        "Idempotency-Key": str(uuid.uuid4()),
    }

    for attempt in range(1, MAX_ATTEMPTS + 1):
        last_attempt = attempt == MAX_ATTEMPTS
        try:
            response = requests.post(
                API_URL, headers=headers, json={"document": text}, timeout=TIMEOUT_SECONDS
            )
        except requests.RequestException as error:
            if last_attempt:
                raise RuntimeError(f"Could not reach the API: {error}") from error
            time.sleep(attempt * 2)
            continue

        try:
            data = response.json()
        except ValueError:  # Not JSON, for example a gateway error page.
            data = {}
        if response.ok and data:
            return data

        if response.status_code in (429, 503) and not last_attempt:
            retry_after = response.headers.get("Retry-After", "")
            time.sleep(int(retry_after) if retry_after.isdigit() else attempt * 2)
            continue

        reason = ": ".join(filter(None, (data.get("error"), data.get("message"))))
        message = f"HTTP {response.status_code}: {reason or 'unexpected response'}"
        if response.status_code == 402 and data.get("credits_url"):
            message += f" Top up: {data['credits_url']}"
        if data.get("request_id"):
            message += f" (request {data['request_id']})"
        raise RuntimeError(message)


def main():
    text = sys.argv[1] if len(sys.argv) > 1 else "Paste the text you want to analyze here."
    data = detect(text)
    result, usage = data["result"], data["usage"]

    print(f"Verdict:       {result['verdict']} ({result['tier']})")
    print(f"Score:         {result['score']} (0 to 1, not a probability)")
    print(f"Language:      {result['language']}")
    if result.get("short_text"):
        print("Note:          short text, treat the result as indicative.")
    if not data["analysis"]["complete"]:
        print("Note:          long text, the verdict covers its first part only.")
    print(f"Paid with:     {usage['paid_with']}")
    print(f"Requests left: {usage['total_remaining_requests']}")
    print(f"Wallet:        ${usage['wallet_balance_usd']}")
    print(f"Request ID:    {data['meta']['request_id']}")


if __name__ == "__main__":
    try:
        main()
    except RuntimeError as error:
        sys.exit(str(error))
