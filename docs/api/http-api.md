# HTTP API

All responses use JSON and are sent with `Cache-Control: no-store`. The API exposes a public liveness endpoint and one authenticated conversation endpoint.

## `GET /health`

Returns `200` and `{"status":"ok","engine":"lumi-mini-php-core"}`. This is a liveness check only; it does not verify database or inference readiness.

## `POST /v1/chat`

Requires `Authorization: Bearer <token>` and `Content-Type: application/json`.

Request:

```json
{
  "message": "Hello",
  "conversation_id": "optional-client-chosen-id"
}
```

`message` is required, trimmed, non-empty text, and limited by `LUMI_MAX_MESSAGE_LENGTH` (default 4,000 bytes). `conversation_id` is optional; if supplied it must contain 1–64 ASCII letters, digits, underscores, or hyphens. When omitted, the server generates an opaque identifier.

When `LUMI_INFERENCE_BASE_URL` and `LUMI_INFERENCE_MODEL` are configured, the engine sends the system prompt, bounded conversation history, and latest user message to an OpenAI-compatible `POST /v1/chat/completions` endpoint. A successful response has `mode: "model"` and contains the model's returned text.

When no inference endpoint is configured, the engine returns explicitly labelled deterministic `rule_based` responses. These are not neural generation. When a configured model endpoint is unavailable, invalid, or returns no text, the API returns `503 inference_unavailable`; it does not silently substitute a canned response.

Successful response fields:

- `conversation_id`: active conversation identifier.
- `intent`: basic PHP intent classification.
- `mode`: `model` or `rule_based`.
- `response`: generated model text or explicit rule-based response.
- `context_messages`: number of prior messages passed into the context builder.

Conversation turns are persisted atomically as user/assistant message pairs. History is isolated by authenticated user and conversation ID.

Errors use a stable `error` code. Statuses: `400 invalid_json` or invalid conversation ID, `401 unauthorized`, `404 not_found`, `413 payload_too_large` (request bodies above 64 KiB), `422 invalid_request`, `500 internal_error`, and `503 service_unavailable` or `inference_unavailable`. Internal exceptions are logged server-side without returning details or message contents to clients.

## Authentication and isolation

`LUMI_API_TOKENS` is a JSON array of `{ "token": "...", "user_id": "..." }` entries. The bearer token must contain at least 32 characters. The user ID is resolved exclusively from this server-side mapping; a client cannot select or override it. Conversation queries always filter by both the resolved user ID and conversation ID. Rotate tokens through the hosting provider's secret manager and serve the API over HTTPS only.

This phase does not implement account creation, token issuance, revocation UI, sophisticated moderation, streaming responses, or tool execution. Input/output checks are bounded validation, not a complete content policy. See [real inference setup](../development/REAL-INFERENCE.md) for model-server configuration and live verification.
