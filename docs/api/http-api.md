# HTTP API

All responses use JSON and are sent with `Cache-Control: no-store`. The API exposes a public liveness endpoint and one authenticated conversation endpoint.

## `GET /health`

Returns `200` and `{"status":"ok","engine":"lumi-mini-php-core"}`. This is a liveness check only; it does not verify database or model readiness.

## `POST /v1/chat`

Requires `Authorization: Bearer <token>` and `Content-Type: application/json`.

Request:

```json
{
  "message": "Hello",
  "conversation_id": "optional-client-chosen-id"
}
```

The `message` is required, trimmed, non-empty text and limited by `LUMI_MAX_MESSAGE_LENGTH` (default 4,000 bytes). `conversation_id` is optional; if supplied it must contain 1–64 ASCII letters, digits, underscores, or hyphens. When omitted, the server generates an opaque identifier.

### Response modes

When `LUMI_INFERENCE_URL` and `LUMI_INFERENCE_MODEL` are both configured, Lumi sends a system instruction, prior conversation turns and the current user message to the configured OpenAI-compatible `/v1/chat/completions` endpoint. Successful responses use `mode: "openai_compatible"`.

When no inference endpoint is configured, the core uses deterministic intent rules and returns `mode: "rule_based"`. This mode is not neural text generation.

Successful response example:

```json
{
  "conversation_id": "generated-or-provided-id",
  "intent": "general_message",
  "mode": "openai_compatible",
  "response": "Generated assistant text.",
  "context_messages": 2
}
```

`context_messages` reports the number of prior messages retrieved for this authenticated user and conversation. Conversation turns are persisted atomically as user/assistant message pairs.

### Inference configuration

Set these environment variables on the server, never in source control:

- `LUMI_INFERENCE_URL`: full OpenAI-compatible chat-completions URL, for example a private llama.cpp server endpoint.
- `LUMI_INFERENCE_MODEL`: model identifier accepted by that endpoint.
- `LUMI_INFERENCE_API_KEY`: optional bearer key for the inference endpoint.
- `LUMI_INFERENCE_TIMEOUT`: request timeout in seconds (default 45, maximum 120).

The URL and model must either both be configured or both omitted. HTTPS certificate verification is enabled. Use a private network or HTTPS when connecting to a remote inference server. The shared-hosting PHP process does not load model weights.

If a configured inference endpoint is unavailable, returns a non-2xx response, invalid JSON or empty assistant content, the API returns `503 inference_unavailable`. It does not silently fall back and claim that a rule-based reply is generated AI output.

### Errors

Errors use a stable `error` code. Statuses: `400 invalid_json` or invalid conversation ID, `401 unauthorized`, `404 not_found`, `413 payload_too_large` (request bodies above 64 KiB), `422 invalid_request`, `500 internal_error`, and `503 service_unavailable` or `inference_unavailable`. Internal exceptions are logged server-side without returning details or message contents to clients.

## Authentication and isolation

`LUMI_API_TOKENS` is a JSON array of `{ "token": "...", "user_id": "..." }` entries. The bearer token must contain at least 32 characters. The user ID is resolved exclusively from this server-side mapping; a client cannot select or override it. Conversation queries always filter by both the resolved user ID and conversation ID, so identical conversation IDs belonging to different users do not share history. Rotate tokens through the hosting provider's secret manager and serve the API over HTTPS only.

The inference adapter is optional. This phase does not implement account creation, token issuance, revocation UI, a sophisticated moderation classifier, or arbitrary tool execution. Model output is treated as untrusted text and is never executed.
