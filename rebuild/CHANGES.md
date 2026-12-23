# Rebuild change log

## 2026-12-23 — Vercel + PostgreSQL implementation

Branch: rebuild/real-inference-handoff.

### Runtime and storage changes

- Added ConversationRepository as the storage contract.
- Existing SQLite ConversationStore now implements the contract for local development.
- Added PostgresConversationStore with per-user/per-conversation history retrieval, newest-message limiting, chronological return order and atomic user/assistant exchange writes.
- Added database/migrations/001_create_messages.postgres.sql.
- ApiKernel now depends on ConversationRepository rather than a concrete SQLite class.
- public/index.php selects PostgreSQL when LUMI_DATABASE_DSN is set.
- Vercel production fails closed if LUMI_DATABASE_DSN is missing; it does not silently fall back to ephemeral SQLite.
- Added PostgreSQL integration tests for ordering, recent limits and cross-user isolation.

### Vercel deployment

- Added root Dockerfile using FrankenPHP PHP 8.4 and pdo_pgsql.
- Added Caddyfile using Vercel's PORT environment variable.
- Added vercel.json selecting the Container framework.
- Added .dockerignore to exclude tests, docs, local databases and secrets from the image.
- Updated .env.example with PostgreSQL and optional OpenAI-compatible inference settings.
- Updated VERCEL_DEPLOYMENT.md and OWNER_GUIDE.md with owner-side setup instructions.

### CI

- Updated PHP tests workflow to start PostgreSQL 16 and install pdo_pgsql + pdo_sqlite.
- Added PostgreSQL integration tests to the PHPUnit run.
- Kept PHP 8.2/8.3/8.4 syntax and PHPUnit matrix in php-ci.yml.
- The PHP CI matrix run 51328308281 passed on commit d99f013347cf9eaabc599b134840592e93d0147c. It ran Composer validation/install, PHP syntax checks and PHPUnit on all three PHP versions.
- That passing run predates the last owner/docs updates and the latest PostgreSQL workflow. The newest PostgreSQL-enabled PHP tests run is still queued/in progress and must be checked before calling the current head green.

### Agent coordination

- WORKSPACE_MAP.md states where ChatGPT is working and explicitly records that other agents' locations/status are unknown.
- AGENT_TASKS.md shows who can own PHP QA, Vercel deployment, inference hosting and operations.
- AI_HANDOFF.md defines branch, task, evidence and security rules.
- OWNER_GUIDE.md separates what the owner must do from what ChatGPT can continue independently.

## Validation truth

- No Vercel project has been linked or deployed from this session.
- No production PostgreSQL credentials have been provided.
- Docker image build has not run in the coordinator environment (no Docker daemon).
- No inference endpoint/model ID/credentials have been configured.
- No live model answer has been verified.
- Do not merge to main or claim production readiness until current CI, Docker, Preview, database persistence and live inference acceptance all pass.


## 2026-12-23 — Composer validation and CI follow-up

- Inspected the repository's `LICENSE`: it is a proprietary, source-visible license. Added `"license": "proprietary"` to `composer.json` so `composer validate --strict` can pass without misrepresenting the project as open source.
- Before this fix, PostgreSQL-enabled workflow run `51328387782` failed at Composer validation with the warning "No license specified"; PHPUnit did not run.
- After the fix, PostgreSQL-enabled workflow run `51328615273` passed: PHPUnit 11.5.58, 17 tests, 41 assertions. This includes the four new inference adapter cases and PostgreSQL repository tests.
- PHP 8.2/8.3/8.4 matrix run `51328308281` passed on commit `d99f013347cf9eaabc599b134840592e93d0147c`; this predates the latest test additions.
- New PHP matrix + FrankenPHP container build run `51328615192` was still queued at the last check.
- Vercel commit status showed a build rate-limit failure. No successful Preview deployment is confirmed.
- Updated `TEST_LOG.md`, `PROJECT_STATUS.md`, and `README.md` with verified results and remaining blockers.
