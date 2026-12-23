# Rebuild change log

## 2026-12-23 — Inference configuration hardening (separate PR targeting PR #8)

Branch: `rebuild/agent-config-validation-current`; starting commit: `e6fe6ed6895aaa67beca7c9113a0dc80c7b1bdd5`.

- Require `LUMI_INFERENCE_BASE_URL` and `LUMI_INFERENCE_MODEL` to be configured together.
- Reject an inference API key when no endpoint is configured instead of silently ignoring it.
- Require HTTPS for remote inference endpoints; allow HTTP only for loopback development hosts (`localhost`, `127.0.0.1`, `[::1]`).
- Reject endpoint URLs containing embedded credentials, query parameters or fragments.
- Add `tests/php/ConfigInferenceValidationTest.php` with 9 test methods covering valid and invalid inference configuration combinations.
- This is configuration hardening only. It does not contact a live model and does not prove real inference.
- Initial CI runs caught an escaped PHP namespace typo; it was corrected in follow-up commits. The corrected code passed PHPUnit on commit 4e9132f469b31bcf07c3f03b9681727e3fc45338 (run 51333803922): 26 tests, 55 assertions. PHP 8.2/8.3/8.4 jobs have passed on that commit; the FrankenPHP container job was still running at the last check. See TEST_LOG.md for the clean replay against the current PR #8 head.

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

## 2026-12-23 — Real inference acceptance probe

- Added `scripts/live-inference-smoke.php`: two actual HTTP requests to a deployed Lumi Mini API, no fake transport or canned fallback.
- The probe requires HTTP 200 and `mode=model`, checks a novel science answer, then checks that a follow-up recalls the phrase from the previous turn.
- Added a manual GitHub Actions workflow at `.github/workflows/live-inference-smoke.yml`. It reads only the two dedicated secrets `LUMI_SMOKE_API_URL` and `LUMI_SMOKE_API_TOKEN`.
- Added `rebuild/LIVE_INFERENCE_SMOKE.md` with setup, local command and strict PASS criteria.
- This tooling makes the live check reproducible; it does not itself prove a live model response. The workflow has not been dispatched with real endpoint credentials.

## Branch divergence

GitHub compare reports rebuild/real-inference-handoff is 92 commits ahead and 40 behind feature/real-inference-phase2 at the latest checked comparison. Do not merge or rebase blindly; review the complete diff first.

## Remaining blockers

- No Vercel Preview or production PostgreSQL has been configured.
- No inference endpoint/model ID or credentials have been configured.
- No live model answer has been verified.
