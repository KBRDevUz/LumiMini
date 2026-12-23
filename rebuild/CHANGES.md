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
- Added /ready to check database readiness separately from /health.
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

## 2026-12-23 — Real inference acceptance probe
- Added scripts/live-inference-smoke.php: two actual HTTP requests to a deployed Lumi Mini API, no fake transport or canned fallback.
- Added a manual GitHub Actions workflow using only LUMI_SMOKE_API_URL and LUMI_SMOKE_API_TOKEN.
- The probe requires mode=model, checks a novel answer and multi-turn recall.
- The tooling does not prove a live model response until the workflow passes against the configured deployment.

## 2026-12-23 — Local inference host capability preparation
Branch: agent/local-inference-runtime, based on PR #8 head 3fef71a0ddaa1eef33f7a0bf306b0dfe0f5c7b11.
- Added scripts/host-capabilities.sh, a read-only POSIX shell probe for CPU architecture/count, memory, disk, process limits, background-process behavior, compiler/runtime availability, existing local inference binaries and visible NVIDIA GPU.
- The probe deliberately does not print environment variables, secrets, or credential values and does not install software or download model weights.
- Added rebuild/LOCAL_INFERENCE_HOST.md describing the intended owner-operated llama.cpp + local GGUF architecture, private loopback binding, host feasibility gates and no-remote-fallback requirement.
- Added .github/workflows/local-host-probe.yml to validate shell syntax and run the safe probe in CI.
- User reports SSH access to SurkhandC hosting. Actual resource limits, persistent-process policy, runtime installation, model selection and local inference remain NOT VERIFIED.
- This is a diagnostic/documentation contribution only. No external provider adapter has yet been removed and no live local model response is claimed.

## Branch safety
- No branch was force-pushed.
- No PR was merged.
- Do not merge diverged branches without reviewing the complete diff.
