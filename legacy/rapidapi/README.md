# RapidAPI examples (legacy)

These files are for **existing RapidAPI subscribers only**. RapidAPI is a separate integration: its endpoint, key, request field, response and billing are all different from the direct ZeroGPT API, and a key for one does not work with the other.

**New integration?** Use the [direct ZeroGPT API](../../README.md) and [get your key here](https://app.zerogpt.net/api-keys).

| | Direct API | RapidAPI (legacy) |
|---|---|---|
| Endpoint | `app.zerogpt.net/api/v1/text/detect` | `zerogpt.p.rapidapi.com/api/v1/detectText` |
| Authentication | `Authorization: Bearer` | `X-RapidAPI-Key` and `X-RapidAPI-Host` |
| Text field | `document` | `input_text` |
| Plans and usage | [app.zerogpt.net/api-keys](https://app.zerogpt.net/api-keys) | [Your RapidAPI account](https://rapidapi.com/mediarayekme/api/zerogpt) |

```bash
export RAPIDAPI_KEY="your RapidAPI key"
node zerogpt.js
php zerogpt.php
```
