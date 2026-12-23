# Test log — 2026-12-23

## Verified results

| Check | Commit | Result | Evidence |
|---|---|---|---|
| PHP 8.2/8.3/8.4 syntax, Composer and PHPUnit matrix | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | GitHub Actions run 51328704432; all 3 PHP jobs passed |
| FrankenPHP Docker image build | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | Run 51328704432; Buildx image build succeeded, no push |
| PostgreSQL-enabled PHPUnit integration | db16692d8472192099ea0280077a58bf346dccb0 | PASS | Run 51328715697; PostgreSQL service initialized and composer test succeeded |
| Earlier matrix + Docker build | 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e | PASS | Run 51328619031; PHP 8.2/8.3/8.4 and FrankenPHP build all succeeded |
| Live inference smoke probe — PHP 8.4.24 syntax + missing-config guard | local script check | PASS | `php -l` reported no syntax errors; execution without `LUMI_SMOKE_API_URL` exited 1 with the expected fail-closed message |
| Live inference smoke probe against a real endpoint | latest PR branch | NOT RUN | Manual workflow requires private API URL and disposable bearer-token secrets |
| Vercel Preview deployment | latest branch | NOT RUN | No Vercel project authorization/configuration |
| Live model inference | no endpoint configured | BLOCKED | No inference URL/model ID/credentials; no real response inspected |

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
- The live smoke probe is an executable acceptance procedure, not evidence of a successful inference call until its manual workflow completes against a configured endpoint.

## Current blockers

1. Owner must configure Vercel project and managed PostgreSQL secrets.
2. A real OpenAI-compatible inference endpoint and model ID are still missing.
3. Vercel Preview must pass /health, /ready and authenticated chat persistence checks.
4. Configure GitHub Actions secrets `LUMI_SMOKE_API_URL` and `LUMI_SMOKE_API_TOKEN`, then manually dispatch `Lumi Mini live inference smoke test`.
5. Live inference must return a meaningful novel answer with mode=model and preserve context in the follow-up.

## 2026-12-23 — live inference smoke-test hardening

- Existing live acceptance script reviewed and hardened on `agent/chatgpt-live-inference-smoke-v2`.
- Added stable conversation-ID validation and a minimum of two prior context messages on the second turn.
- Added pull-request syntax validation; real HTTP calls are not made from pull-request CI.
- New syntax workflow result: PENDING until GitHub Actions runs for the stacked PR.
- Live model acceptance: NOT RUN. The required `LUMI_SMOKE_API_URL` and `LUMI_SMOKE_API_TOKEN` secrets and a configured inference endpoint are not available in this session.
- No mock result is recorded as live inference evidence.

### Follow-up CI result — run 51334254085

- Workflow: Live inference smoke test.
- Commit: `8c90005243d65bd6f716af175ba67e96bf22186c`.
- PHP syntax job: PASS; `php -l scripts/live-inference-smoke.php` completed successfully.
- Live HTTP job: job completed, but the API call step was SKIPPED because the required repository secrets were not configured. This is not a live inference PASS.
- Live model response: still NOT VERIFIED; endpoint URL, test token and provider-side model evidence are unavailable.
