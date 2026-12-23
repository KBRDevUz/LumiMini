# Project status — 2026-12-23

## Verified from repository source

- Composer package: `lumi-mini/core`.
- Runtime requirement: PHP >= 8.2, `ext-json`, `ext-pdo`, `ext-pdo_sqlite`.
- Test framework: PHPUnit 11 via `composer test`.
- HTTP entry point: `public/index.php`.
- API: `GET /health` and authenticated `POST /v1/chat`.
- Persistence: SQLite conversation history, scoped by server-resolved user ID and conversation ID.
- Authentication: bearer tokens mapped to internal user IDs via `LUMI_API_TOKENS`.
- Model boundary: `LumiMini\\Cognitive\\ChatModel`.
- HTTP adapter: `OpenAiCompatibleChatModel`, posting to `{base_url}/chat/completions`.
- Orchestration: `Orchestrator` can pass system prompt, history and current user message to a configured ChatModel; otherwise it deliberately falls back to deterministic rule-based replies.
- Runtime configuration includes inference base URL, model name, optional API key, timeout and system prompt.

## What is not verified

No live model endpoint, credentials, target hosting runtime, or execution environment was available during this documentation pass. Therefore none of the following is claimed:

- successful live inference;
- a model producing a useful answer to a novel question;
- successful end-to-end HTTP request against a deployed server;
- successful PHPUnit execution on this machine;
- Python inference service integration or model weights being present.

The GitHub source confirms the adapter implementation exists, not that its remote endpoint is configured or reachable.

## Current main blocker

The model adapter expects an OpenAI-compatible `/chat/completions` endpoint. Configure a compatible local/self-hosted inference server or a provider endpoint, set `LUMI_INFERENCE_BASE_URL` and `LUMI_INFERENCE_MODEL`, and run the live acceptance tests in [TEST_PLAN.md](TEST_PLAN.md).

## Known product limitation

The current HTTP adapter is an integration client. It does not itself contain model weights, tokenizer, inference runtime, or a Python model server. Do not describe Lumi Mini as a fully self-hosted neural model until those pieces are implemented and tested.
