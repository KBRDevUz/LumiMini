# Rebuild change log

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
- Added vercel.json selecting the container framework.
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

## 2026-12-23 — Real inference acceptance probe

- Added scripts/live-inference-smoke.php: two actual HTTP requests to a deployed Lumi Mini API, no fake transport or canned fallback.
- The probe requires HTTP 200 and mode=model, checks a novel science answer, then checks that a follow-up recalls the phrase from the previous turn.
- Added a manual GitHub Actions workflow at .github/workflows/live-inference-smoke.yml. It reads only the two dedicated secrets LUMI_SMOKE_API_URL and LUMI_SMOKE_API_TOKEN.
- Added rebuild/LIVE_INFERENCE_SMOKE.md with setup, local command and strict PASS criteria.
- This tooling makes the live check reproducible; it does not itself prove a live model response. The workflow has not been dispatched with real endpoint credentials.

## 2026-12-23 — Operations and security handoff

- Added rebuild/OPERATIONS_SECURITY.md covering API/inference secret rotation, PostgreSQL backup/restore drills, conversation retention/deletion, log redaction, monitoring, rate limiting, incident response and release recovery.
- The runbook explicitly distinguishes existing code controls from deployment controls that remain unimplemented or require owner approval.
- No production database, backup, restore, rate limiter, or real model endpoint was accessed or changed by this documentation task.

## Branch divergence

GitHub compare previously reported rebuild/real-inference-handoff diverged from feature/real-inference-phase2. Do not merge or rebase those branches blindly; review the complete diff first.

## Remaining blockers

- Owner must configure/verify the production database and deployment secrets.
- A real OpenAI-compatible inference endpoint and model ID are still required.
- No live model answer has been verified by this session.
- Retention, backup/restore, rate limiting and alerting still require owner/platform implementation and validation.
