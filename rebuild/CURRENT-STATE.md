# Current state and verified facts

## Repository facts

- Repository: `KBRDevUz/LumiMini`; default branch: `main`.
- PHP-first application; Composer requires PHP 8.2+, JSON, PDO and PDO SQLite.
- Primary deployment target is constrained shared hosting. Python is optional and must not be required by the PHP application.
- Public HTTP API: `GET /health` and authenticated `POST /v1/chat`.
- Authentication maps configured bearer tokens to server-side user IDs. Conversation records are isolated by user and conversation ID.
- SQLite stores user/assistant message pairs.
- Existing Phase 1 behavior was deterministic rules only. It was not a neural model and did not generate open-ended answers.
- The repository's master engineering specification is in `readme.md`; API details are in `docs/api/http-api.md`; hosting notes are in `docs/deployment/shared-hosting.md`.

## Work in this rebuild branch

- Added a provider abstraction: `LumiMini\\Cognitive\\ChatModel`.
- Added `OpenAICompatibleChatModel`, using PHP's native HTTP stream support. It targets an OpenAI-compatible `/v1/chat/completions` endpoint, so a local llama.cpp server or another compatible inference server can be used without making a commercial provider mandatory.
- Added this handoff directory for future agents.
- The provider expects a non-empty assistant text at `choices[0].message.content`; non-2xx responses, invalid JSON, missing text and connection failures are explicit errors.
- TLS peer and hostname verification are enabled for HTTPS.
- No model weights are included. No live endpoint or API credentials are committed.
- The PHP core must remain usable without Python. Do not move request handling, memory, API auth or orchestration into Python.

## Important status distinction

A provider adapter is not a model. This branch is not proven to produce a real neural answer until configuration is completed and an end-to-end request returns generated text from a running model. A mocked test is not a live inference test.

## Repository visibility

GitHub metadata showed this repository is currently public during the rebuild. The root README says "Private GitHub Repository", which is inaccurate unless repository visibility is changed. No visibility change was made.

## Security rules

- Never commit API keys, bearer tokens, model weights, private customer data or production database files.
- Keep bearer tokens at least 32 characters and store only their server-side mapping in environment configuration.
- Do not expose raw upstream errors, request headers or secrets to API clients.
- Keep TLS verification enabled. Do not disable certificate validation to make a broken endpoint pass.
- Apply timeouts and bounded input/output sizes.
- Preserve user-level conversation isolation.
- Treat model output as untrusted text; do not execute it as PHP, shell, SQL or tool instructions.
- Do not add arbitrary tool execution without a separate allowlist, authorization model and audit trail.
- External AI providers remain optional integrations, not the definition of Lumi Mini.
