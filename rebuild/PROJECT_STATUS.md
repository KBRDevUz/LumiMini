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
- Orchestration: `Orchestrator` passes system prompt, history and current user message to a configured ChatModel; otherwise it explicitly uses deterministic rule-based replies.
- Runtime configuration includes inference base URL, model name, optional API key, timeout and system prompt.

## Rebuild change

On `rebuild/real-inference-handoff`, `php/Runtime/StreamHttpTransport.php` was hardened to read no more than 65,537 bytes from an inference response. This prevents unbounded response buffering before the adapter's 64 KiB response-size check.

## Validation actually performed

- PHP syntax check for the corrected transport: PASS on PHP 8.4.24 in the ChatGPT container.
- GitHub Actions matrix was added for PHP 8.2/8.3/8.4. Its first run caught a namespace syntax error; that error was corrected. A fresh run on the corrected source has not yet been observed. A manual `workflow_dispatch` trigger is available.
- Composer validation / dependency installation: NOT RUN — Composer is not installed in the available execution environment.
- PHPUnit: an existing workflow run on the earlier commit passed 11 tests / 28 assertions (PHPUnit 11.5.58). This does not validate the corrected transport commit. A fresh run is still required.
- SQLite integration tests: NOT RUN — `pdo_sqlite` is not installed in the available PHP runtime.
- Live model inference: NOT RUN — no endpoint URL, model identifier or credentials were provided.

## What is not verified

No live model endpoint, credentials, or target hosting runtime was available during this pass. Therefore successful live inference and end-to-end deployed chat are not claimed. Existing adapter unit tests use a fake transport; those tests prove request formatting and response parsing, not that a real model can be reached.

## Current main blocker

The model adapter expects an OpenAI-compatible `/chat/completions` endpoint. Configure a compatible local/self-hosted inference server or provider endpoint, set `LUMI_INFERENCE_BASE_URL` and `LUMI_INFERENCE_MODEL`, and run the live acceptance tests in [TEST_PLAN.md](TEST_PLAN.md).

## Known product limitation

The current HTTP adapter is an integration client. It does not itself contain model weights, tokenizer, inference runtime, or a Python model server. Do not describe Lumi Mini as a fully self-hosted neural model until those pieces are implemented and tested.
