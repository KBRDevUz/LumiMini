# HTTP API

All responses use JSON and are sent with `Cache-Control: no-store`. The API exposes a public liveness endpoint and one authenticated conversation endpoint in Phase 1.

## `GET /health`

Returns `200` and `{"status":"ok","engine":"lumi-mini-php-core"}`. This is a liveness check only; it does not verify database readiness.

## `POST /v1/chat`

Requires `Authorization: Bearer <token>` and `Content-Type: application/json`.

Request:

```json
{
  "message": "Hello",
  "conversation_id": "optional-client-chosen-id"
}
```

`message` is required, trimmed, non-empty, valid UTF-8 text, and limited by `LUMI_MAX_MESSAGE_LENGTH` (default 4,000 bytes). `conversation_id` is optional; if supplied it must contain 1–64 ASCII letters, digits, underscores, or hyphens. When omitted, the server generates an opaque identifier.

Successful response (`200`):

```json
{
  "conversation_id": "generated-or-provided-id",
  "intent": "greeting",
  "mode": "rule_based",
  "response": "Hello. I’m Lumi Mini Core, running in rule-based mode.",
  "context_messages": 0
}
```

Supported intent labels currently include `greeting`, `capability_question`, and `general_message`. General messages receive an explicit limitation notice; no neural text generation is implemented. `context_messages` reports the number of prior messages retrieved for this authenticated user and conversation. Conversation turns are persisted atomically as user/assistant message pairs.

Errors use a stable `error` code. Statuses: `400 invalid_json` or invalid conversation ID, `401 unauthorized`, `404 not_found`, `413 payload_too_large` (request bodies above 64 KiB), `422 invalid_request`, `500 internal_error`, and `503 service_unavailable`. Internal exceptions are logged server-side without returning details or message contents to clients.

## Authentication and isolation

`LUMI_API_TOKENS` is a JSON array of `{ "token": "...", "user_id": "..." }` entries. The bearer token must contain at least 32 characters. The user ID is resolved exclusively from this server-side mapping; a client cannot select or override it. Conversation queries always filter by both the resolved user ID and conversation ID, so identical conversation IDs belonging to different users do not share history. Rotate tokens through the hosting provider’s secret manager and serve the API over HTTPS only.

This phase does not implement account creation, token issuance, revocation UI, or a sophisticated moderation classifier. Input/output checks are bounded validation, not a complete content policy. The application executes no user-provided tools or commands.
