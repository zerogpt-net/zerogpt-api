// LEGACY: for existing RapidAPI subscribers only (Node 18+).
// New integrations: use ../../zerogpt.js with a key from https://app.zerogpt.net/api-keys

const apiKey = process.env.RAPIDAPI_KEY;

async function main() {
  if (!apiKey) throw new Error("Set the RAPIDAPI_KEY environment variable first.");

  const response = await fetch("https://zerogpt.p.rapidapi.com/api/v1/detectText", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-RapidAPI-Key": apiKey,
      "X-RapidAPI-Host": "zerogpt.p.rapidapi.com",
    },
    body: JSON.stringify({ input_text: process.argv[2] ?? "Paste the text you want to analyze here." }),
    signal: AbortSignal.timeout(60_000),
  });
  const body = await response.text();
  if (!response.ok) throw new Error(`HTTP ${response.status}: ${body}`);
  console.log(body);
}

main().catch((error) => {
  console.error(error.message);
  process.exitCode = 1;
});
