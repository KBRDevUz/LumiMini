# Implementation status

## Implemented PHP core

The repository contains a PHP 8.2+ front controller and PSR-4 modules for configuration, authenticated request handling, intent classification, orchestration, bounded input/output validation, context retrieval, and SQLite conversation persistence.

The API supports public liveness and authenticated chat. User identity comes only from configured server-side bearer-token mappings. Conversation reads are scoped to the resolved user and conversation, and each user/assistant exchange is stored transactionally.

## Model adapter added

The PHP orchestrator can now use an optional provider-neutral `ChatModel` interface. `OpenAiCompatibleChatModel` sends the system prompt, prior conversation messages, and current user message to a configured OpenAI-compatible `/v1/chat/completions` endpoint.

The adapter:
- Supports optional bearer authentication.
- Uses a PHP stream transport; cURL is not required.
- Applies a configurable timeout.
- Disables HTTP redirects to avoid forwarding authorization headers to redirected hosts.
- Rejects non-2xx responses, invalid JSON, oversized responses, and empty model content.
- Returns `mode: "model"` only after receiving non-empty model text.
- Returns an inference error to the API, which responds with `503 inference_unavailable`; no canned fallback is used after a configured model fails.

## Verified versus not yet verified

Verified in code and unit-test design:
- Model request payload contains system, history, and latest user message.
- Model text is parsed from the standard OpenAI-compatible response shape.
- Failed/empty model responses are rejected.
- Rule-based mode remains clearly labelled when no model is configured.

Not yet verified:
- A live inference server is reachable from the target shared host.
- A real model returns a useful response.
- Follow-up answers use live model context in a deployed environment.
- Production performance, rate limits, retention, and model quality.

The test suite uses a fake transport for deterministic adapter tests. It does not call a real model endpoint.

## Remaining work

1. Configure a self-hosted model server and exact model identifier.
2. Add the endpoint and optional key to hosting environment secrets.
3. Run the live verification checklist in [REAL-INFERENCE.md](development/REAL-INFERENCE.md).
4. Add live end-to-end and failure-path monitoring.
5. Decide on streaming, rate limiting, retention/deletion, and advanced moderation before production.
