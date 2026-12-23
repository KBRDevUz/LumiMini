# Project status — 2026-12-23

## Current branch

- Repository: KBRDevUz/LumiMini
- Branch: rebuild/real-inference-handoff
- Changes are isolated from main; no merge or production deploy has been performed.

## Implemented in this branch

- Added ConversationRepository abstraction.
- Existing SQLite ConversationStore implements the interface.
- Added PostgresConversationStore with user/conversation-scoped reads, ordered recent history and transactional user+assistant writes.
- Added PostgreSQL schema file: database/migrations/001_create_messages.postgres.sql.
- ApiKernel now depends on the storage interface.
- public/index.php selects PostgreSQL when LUMI_DATABASE_DSN is configured.
- On Vercel, missing PostgreSQL DSN fails closed rather than silently using ephemeral SQLite.
- Added PostgreSQL integration tests and a PostgreSQL service in the PHP GitHub Actions workflow.
- Added Vercel Container preset, FrankenPHP Dockerfile, Caddyfile and .dockerignore.\n- Added /ready endpoint to verify database connectivity separately from /health liveness.
- Added environment entries for PostgreSQL and OpenAI-compatible inference configuration.
- Added coordination files explaining the current AI workspace, unknown external agents, task ownership and owner actions.

## Deployment layout

- Vercel: PHP HTTP API in a FrankenPHP container.
- PostgreSQL: durable conversation storage.
- Separate HTTPS inference endpoint: OpenAI-compatible /chat/completions.
- GGUF/llama.cpp, if selected, must run outside the Vercel request container.

## Validation status — be exact

- PHP 8.2/8.3/8.4 matrix: PASS on commit `d99f013347cf9eaabc599b134840592e93d0147c`, run `51328308281`. All three jobs passed Composer validation, dependency installation, PHP syntax and PHPUnit.
- PostgreSQL-enabled workflow run `51328387782`: FAIL before PHPUnit because `composer validate --strict` rejected the missing Composer license field. Added `license: proprietary` to match the repository's proprietary LICENSE. A fresh PostgreSQL workflow run after this fix is still required.
- Later adapter-test additions have passed PHP syntax checks locally but have not yet been run under PHPUnit.
- Local syntax checks were run for `StreamHttpTransport.php` and `OpenAiCompatibleChatModelTest.php`; not every changed PHP file has been linted in this session.
- Docker image build: not run; Docker daemon unavailable in the coordinator's execution environment.
- PostgreSQL integration: PASS in run `51328615273` (17 tests / 41 assertions across the suite).
- Vercel Preview deployment: not done; no project authorization.
- Live model inference: not done; no endpoint URL/model ID/credentials supplied.
- Vercel commit status currently shows a build rate-limit failure; no successful Preview deployment is confirmed.

## Known blockers

1. CI must run against latest branch head and failures must be fixed.
2. Owner must create/select managed PostgreSQL and configure DSN/user/password in Vercel.
3. Owner must link/create Vercel project and deploy a Preview.
4. A compatible model endpoint and model ID are still missing.
5. Live model response, multi-turn history and deployment persistence must be verified.

## Do not claim

- Do not claim Vercel deployment is live.
- Do not claim PostgreSQL works in production until CI and Preview tests pass.
- Do not claim the model has generated a real answer.
- Do not claim any other AI agent is working unless it reports its environment and task.
