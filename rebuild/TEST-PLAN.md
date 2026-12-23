# Test and acceptance plan

## Unit tests

- Provider sends the configured model and ordered messages.
- Provider extracts only `choices[0].message.content`.
- Provider rejects non-2xx responses, malformed JSON and empty assistant content.
- Orchestrator reports `openai_compatible` only when the provider generated the response.
- Orchestrator reports `rule_based` only when no provider is configured.
- Conversation history is ordered oldest-to-newest and current user input is last.
- A configured provider failure is visible as a controlled API error; it is not disguised as a successful generated answer.

## API integration

Use a disposable SQLite database and a local OpenAI-compatible server. Send:

```http
POST /v1/chat
Authorization: Bearer <test-token>
Content-Type: application/json

{"conversation_id":"acceptance-001","message":"Explain in simple terms why the sky looks blue. Give two sentences."}
```

Pass criteria:
- HTTP 200.
- `mode` is `openai_compatible`.
- `response` is non-empty, relevant to Rayleigh scattering, and not a fixed rule-based disclaimer.
- The exact generated text is stored as the assistant turn.
- A follow-up request on the same conversation receives previous turns in its model input.

## Negative tests

- Invalid token -> 401.
- Missing model endpoint configuration -> documented rule-based behavior.
- Unreachable endpoint / timeout / upstream non-2xx -> controlled 503 or 502, no fake AI answer.
- Empty or invalid upstream response -> controlled error.
- Another user with the same conversation ID cannot read prior messages.

## Evidence report

Record date, endpoint type (never its secret URL if private), model ID, server version, prompt, HTTP status, mode, response excerpt, and CI run URL. Never log API keys or full authorization headers.
