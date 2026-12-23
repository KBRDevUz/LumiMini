# Project status — 2026-12-23

## Verified from repository source

- Composer package: `lumi-mini/core`.
- Composer runtime requirements: PHP >= 8.2, `ext-json`, `ext-pdo`. SQLite fallback additionally requires the PDO SQLite driver at runtime.
- Test framework: PHPUnit 11 via `composer test`.
- HTTP entry point: `public/index.php`.
- API: `GET /health` and authenticated `POST /v1/chat`.
- Authentication: bearer tokens mapped to internal user IDs via `LUMI_API_TOKENS`.
- Model boundary: `LumiMini\\Cognitive\\ChatModel`.
- HTTP adapter: `OpenAiCompatibleChatModel`, posting to `{base_url}/chat/completions`.
- Orchestration: `Orchestrator` passes system prompt, history and current user message to a configured ChatModel; otherwise it explicitly uses deterministic rule-based replies.
- Persistence abstraction: `ConversationRepository`.
- SQLite backend: `ConversationStore`, used when PostgreSQL DSN is absent outside Vercel.
- PostgreSQL backend: `PostgresConversationStore`, selected when `LUMI_DATABASE_DSN` starts with `pgsql:`.
- On Vercel, startup fails closed when `LUMI_DATABASE_DSN` is missing; it does not silently use ephemeral SQLite.
- Deployment files present: `Dockerfile`, `Caddyfile`, `vercel.json`.
- Inference configuration includes base URL, model name, optional API key, timeout and system prompt.

## Rebuild changes made by the current ChatGPT coordinator

- Created `rebuild/real-inference-handoff` branch.
- Added/maintained `rebuild/README.md`, `PROJECT_STATUS.md`, `ARCHITECTURE.md`, `TEST_PLAN.md`, `CHANGES.md`, `AI_HANDOFF.md`, `WORKSPACE_MAP.md`, `AGENT_TASKS.md`, and `OWNER_GUIDE.md`.
- Added `.github/workflows/php-ci.yml` with PHP 8.2/8.3/8.4 matrix, Composer validation/install, syntax checks, PHPUnit, and manual workflow dispatch.
- Hardened `php/Runtime/StreamHttpTransport.php` to read no more than 65,537 bytes from an inference response before the adapter's 64 KiB response-size check.
- Fixed an extra namespace backslash caught by the first CI run.

## Other branch changes whose author/agent is not verified

The branch comparison also contains Docker/FrankenPHP deployment files, Vercel configuration, a PostgreSQL repository abstraction/implementation, PostgreSQL tests, and changes to the API front controller and Composer config. These are present in the branch, but the current coordinator cannot identify which AI/person authored them. They are not claimed as this coordinator's work. Review their commits and tests before merging.

## Validation actually performed

- Corrected `StreamHttpTransport.php` syntax check: PASS with PHP 8.4.24 in the ChatGPT container.
- First new CI matrix run `51327538255`: FAIL on PHP 8.2/8.3/8.4 at PHP syntax step because of the extra namespace backslash. The issue was fixed afterwards.
- Existing `PHP tests` workflow run `51327538199`: PASS, PHPUnit 11.5.58, 11 tests, 28 assertions. This was on an earlier commit and does not validate the corrected transport commit.
- Fresh GitHub Actions run after the fix: NOT YET OBSERVED. The workflow has a manual `workflow_dispatch` trigger; open Actions → Lumi Mini PHP CI → Run workflow on `rebuild/real-inference-handoff`.
- Docker build / Vercel preview: NOT RUN.
- Live model inference: NOT RUN — no endpoint URL, model identifier or credentials were provided.

## What is not verified

No live model endpoint, credentials, or target hosting runtime was available during this pass. Existing adapter unit tests use a fake transport; they prove request formatting and response parsing, not that a real model can be reached. Docker and PostgreSQL code exists, but a successful deployment is not established.

## Current main blocker

The adapter expects an OpenAI-compatible `/chat/completions` endpoint. Configure a compatible local/self-hosted inference server or provider endpoint, set `LUMI_INFERENCE_BASE_URL` and `LUMI_INFERENCE_MODEL`, and run the live acceptance tests in [TEST_PLAN.md](TEST_PLAN.md).

## Known product limitation

The PHP adapter is an integration client. It does not itself contain model weights, tokenizer, inference runtime, or a Python model server. Do not describe Lumi Mini as a fully self-hosted neural model until those components are implemented and tested.
