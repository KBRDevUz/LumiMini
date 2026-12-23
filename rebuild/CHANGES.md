# Rebuild change log

## 2026-12-23 — Inference configuration hardening (separate PR targeting PR #8)

Branch: `rebuild/agent-config-validation`; starting commit: `4a6d5db98e2b2a6462e6c09e737d3d4bbff2ed1c`.

- Added a strict inference configuration contract: endpoint and model ID must be configured together; an API key cannot be silently ignored without an endpoint.
- Require HTTPS for remote inference endpoints. Plain HTTP is permitted only for loopback development hosts (`localhost`, `127.0.0.1`, `[::1]`).
- Reject endpoint URLs containing embedded credentials, query parameters or fragments so secrets cannot be accidentally placed in URL fields/logs and ambiguous URLs are not accepted.
- Added `tests/php/ConfigInferenceValidationTest.php` covering disabled mode, valid HTTPS, local HTTP, partial settings, insecure remote HTTP, unsupported schemes and URL credential/query/fragment rejection.
- This change validates configuration only. It does not connect to a live model and does not claim real inference has passed.
- CI was triggered on commit `9c7bcceee3c811fcb8ad1cb88c0df0afd0b40c21`; results are recorded in TEST_LOG.md only after the workflow completes.

## 2026-12-23 — Vercel + PostgreSQL implementation

Branch: rebuild/real-inference-handoff.

### Runtime and storage

- Added ConversationRepository as the storage contract.
- SQLite ConversationStore implements the contract for local development.
- Added PostgresConversationStore with scoped history reads, newest-message limiting, chronological order and atomic user/assistant writes.
- Added database/migrations/001_create_messages.postgres.sql.
- ApiKernel now depends on the storage interface.
- public/index.php selects PostgreSQL when LUMI_DATABASE_DSN is set.
- Vercel fails closed if the PostgreSQL DSN is missing; it does not silently use ephemeral SQLite.
- Added /ready to check database readiness separately from /health liveness.
- Added PostgreSQL integration tests for ordering, recent limits and user isolation.

### Vercel packaging

- Added FrankenPHP PHP 8.4 Dockerfile with pdo_pgsql.
- Added Caddyfile using Vercel's PORT environment variable.
- Added vercel.json selecting the Container framework.
- Added .dockerignore to keep tests, docs, local data and secrets out of the image.
- Added PostgreSQL and inference settings to .env.example.
- Updated VERCEL_DEPLOYMENT.md and OWNER_GUIDE.md.

### CI and test evidence

- PHP 8.2/8.3/8.4 Composer validation, install, syntax and PHPUnit passed in run 51328704432 on commit f10060634b3e7e85d162bf5b974c49a459343719.
- FrankenPHP Docker image build passed in the same run.
- PostgreSQL-enabled PHPUnit integration passed in run 51328715697 on commit db16692d8472192099ea0280077a58bf346dccb0.
- Earlier matrix and container build passed in run 51328619031 on commit 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e.
- An earlier PostgreSQL workflow run failed at strict Composer validation due missing license metadata; added proprietary license metadata and subsequent workflow passed.

### Parallel contributions

- A parallel contributor session committed the bounded inference transport, additional OpenAiCompatibleChatModel tests, PHP CI matrix and agent handoff notes.
- Its workspace report says ChatGPT remote tools plus isolated PHP 8.4.24 container, not the user's PC. Exact model identity cannot be established from GitHub author metadata.
- Current session committed PostgreSQL/Vercel storage and packaging, readiness endpoint, integration CI and coordination updates.
- Workspace map records unknown agent identity and branch ownership; do not assume unreported agents are active.

### Branch divergence

GitHub compare reports rebuild/real-inference-handoff is 92 commits ahead and 40 behind feature/real-inference-phase2 at the latest check. Do not merge or rebase blindly; review the complete diff first.

## Remaining blockers

- No Vercel Preview or production PostgreSQL has been configured.
- No inference endpoint/model ID or credentials have been configured.
- No live model answer has been verified.
