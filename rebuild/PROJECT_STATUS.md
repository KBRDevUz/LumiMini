# Project status — 2026-12-23

## Current branch

- Repository: KBRDevUz/LumiMini.
- Branch: rebuild/real-inference-handoff.
- No merge to main or production deployment has been performed.
- Compared with feature/real-inference-phase2, GitHub reports this branch is diverged: 84 commits ahead and 40 behind at the latest checked comparison. Do not merge blindly.

## Implemented in this branch

- ConversationRepository storage contract.
- SQLite ConversationStore for local development.
- PostgresConversationStore with per-user/per-conversation reads, ordered recent history and transactional user+assistant writes.
- PostgreSQL schema: database/migrations/001_create_messages.postgres.sql.
- ApiKernel depends on the storage interface.
- public/index.php selects PostgreSQL when LUMI_DATABASE_DSN is configured.
- Vercel missing-DSN behavior fails closed rather than using ephemeral SQLite.
- /health is liveness-only; /ready initializes the configured database and runs SELECT 1.
- PostgreSQL integration tests for exchange ordering, recent limits and cross-user isolation.
- Vercel Container preset, FrankenPHP PHP 8.4 Dockerfile, Caddyfile and .dockerignore.
- Bounded inference HTTP transport and additional OpenAI-compatible adapter tests.
- PHP 8.2/8.3/8.4 CI matrix and PostgreSQL-enabled PHPUnit workflow.
- Agent coordination docs: workspace map, task board, owner guide and handoff rules.

## Validation actually observed

- PHP 8.2/8.3/8.4 Composer validation, dependency installation, syntax and PHPUnit: PASS on run 51328704432, commit f10060634b3e7e85d162bf5b974c49a459343719.
- FrankenPHP Docker image build: PASS on run 51328704432, same commit.
- PostgreSQL-enabled PHPUnit integration: PASS on run 51328715697, commit db16692d8472192099ea0280077a58bf346dccb0.
- Earlier all-green PHP matrix and Docker build: PASS on run 51328619031, commit 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e.
- One earlier PostgreSQL workflow run 51328387782 failed before tests because composer validate --strict rejected a missing license field. composer.json and workflow validation were corrected; later PostgreSQL workflow passed.
- CI commits above include the current runtime source changes. Subsequent branch commits after db16692 are documentation/coordination updates.

## Not verified

- Vercel Preview deployment: NOT DONE; project authorization/configuration unavailable.
- Production PostgreSQL credentials and connectivity: NOT CONFIGURED.
- Live inference endpoint/model ID: NOT CONFIGURED.
- Real neural response: NOT VERIFIED.
- Multi-turn test against a real model: NOT RUN.
- Model weights/GGUF/llama.cpp: not included in the PHP container.

## Current blockers and owners

1. Project owner: create/link Vercel project and managed PostgreSQL; set secrets privately.
2. Project owner or inference agent: provide a compatible inference endpoint, or choose self-hosted hardware.
3. ChatGPT coordinator: after credentials/endpoint are configured, run Preview and live acceptance tests; continue code fixes independently.
4. Optional parallel reviewer: inspect PostgreSQL/Vercel implementation on a separate branch.

Do not call the project production-ready until Vercel Preview, persistent database and live model acceptance all pass.

## Live inference QA update — 2026-12-23

- The existing real HTTP smoke probe was hardened on stacked PR #12: same conversation ID, follow-up context count of at least two, and stronger first-turn content checks.
- PHP syntax validation passed in GitHub Actions run 51334254085 (commit 8c90005243d65bd6f716af175ba67e96bf22186c).
- The workflow's live HTTP step was skipped because the private test endpoint/token secrets were absent. This is not evidence of a real model response.
- Live model inference and model-weight identity remain NOT VERIFIED.
