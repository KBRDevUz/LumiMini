# Test log — 2026-12-23

## Verified results

| Check | Commit | Result | Evidence |
|---|---|---|---|
| PHP 8.2/8.3/8.4 syntax, Composer and PHPUnit matrix | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | GitHub Actions run 51328704432; all 3 PHP jobs passed |
| FrankenPHP Docker image build | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | Run 51328704432; Buildx image build succeeded, no push |
| PostgreSQL-enabled PHPUnit integration | db16692d8472192099ea0280077a58bf346dccb0 | PASS | Run 51328715697; PostgreSQL service initialized and composer test succeeded |
| Earlier matrix + Docker build | 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e | PASS | Run 51328619031; PHP 8.2/8.3/8.4 and FrankenPHP build all succeeded |
| Vercel Preview deployment | latest branch | NOT RUN | No Vercel project authorization/configuration |
| Live model inference | no endpoint configured | BLOCKED | No inference URL/model ID/credentials |

## CI links

- Current PHP 8.2/8.3/8.4 matrix + Docker build: https://github.com/KBRDevUz/LumiMini/actions/runs/51328704432
- PostgreSQL-enabled PHPUnit integration: https://github.com/KBRDevUz/LumiMini/actions/runs/51328715697
- Earlier all-green matrix + container build: https://github.com/KBRDevUz/LumiMini/actions/runs/51328619031

## Failed run and correction

- Run 51328387782 failed before PHPUnit because composer validate --strict rejected the missing Composer license field.
- The repository LICENSE is proprietary; composer.json was updated with license=proprietary, and the PostgreSQL workflow now validates Composer without strict publish checks.
- Subsequent PostgreSQL test run 51328715697 passed.

## What these passes prove

- PHP syntax and PHPUnit passed on PHP 8.2, 8.3 and 8.4.
- The PostgreSQL adapter integration tests passed in CI against PostgreSQL 16.
- The FrankenPHP container image builds successfully in CI.
- They do not prove Vercel deployment, production database connectivity or live AI generation.

## Current blockers

1. Owner must configure Vercel project and managed PostgreSQL secrets.
2. A real OpenAI-compatible inference endpoint and model ID are still missing.
3. Vercel Preview must pass /health, /ready and authenticated chat persistence checks.
4. Live inference must return a meaningful novel answer with mode=model.

## 2026-12-23 — live inference smoke-test hardening

- Existing live acceptance script reviewed and hardened on branch `agent/chatgpt-live-inference-smoke`.
- Added checks for stable conversation ID and at least two prior context messages on the second turn.
- Added PHP syntax workflow coverage for push and pull-request events; live HTTP requests remain manual-only.
- PHP syntax workflow result: PENDING until GitHub Actions runs for this branch/stacked PR.
- Live model acceptance: NOT RUN. The required `LUMI_SMOKE_API_URL` and `LUMI_SMOKE_API_TOKEN` secrets and a configured inference endpoint are not available in this session.
- No mock result is recorded as live inference evidence.
