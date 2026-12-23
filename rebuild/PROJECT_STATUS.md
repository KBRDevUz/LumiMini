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
- Added Vercel Container preset, FrankenPHP Dockerfile, Caddyfile and .dockerignore.
- Added environment entries for PostgreSQL and OpenAI-compatible inference configuration.
- Added coordination files explaining the current AI workspace, unknown external agents, task ownership and owner actions.

## Deployment layout

- Vercel: PHP HTTP API in a FrankenPHP container.
- PostgreSQL: durable conversation storage.
- Separate HTTPS inference endpoint: OpenAI-compatible /chat/completions.
- GGUF/llama.cpp, if selected, must run outside the Vercel request container.

## Validation status — be exact

- Earlier project revision: GitHub Actions passed PHP/Python jobs for its then-current commit. That does not validate the new PostgreSQL/Vercel changes.
- Current branch: GitHub Actions result for the new PostgreSQL test job has not yet been inspected.
- Local PHP syntax: not yet run against every newly added/changed file in this session.
- Composer validate/install: not yet run for the current branch state.
- Docker image build: not run; Docker daemon unavailable in the coordinator's execution environment.
- PostgreSQL integration: test added, but not yet observed running in CI.
- Vercel Preview deployment: not done; no project authorization.
- Live model inference: not done; no endpoint URL/model ID/credentials supplied.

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
