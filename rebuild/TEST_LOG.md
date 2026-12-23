# Test log — 2026-12-23

## Inference configuration validation — separate PR

- Added 9 focused PHPUnit test methods for inference environment configuration.
- First CI attempt failed because a PHP namespace was accidentally double-escaped; the syntax checker and PHPUnit identified the parse error. The typo was corrected; this failure is recorded, not hidden.
- Corrected code passed PHPUnit: **26 tests, 55 assertions** (run 51333803922, commit `4e9132f469b31bcf07c3f03b9681727e3fc45338`).
- PHP 8.2, 8.3 and 8.4 matrix jobs passed on the same commit in run 51333798921; FrankenPHP build was still running at the last inspection.
- Clean replay against the current PR #8 head passed PHPUnit in run 51334318304 (26 tests, 55 assertions) on commit `bb38ea3673da9de7bfa0546b9269b801c6d44bf8`.
- PHP 8.2/8.3/8.4 and FrankenPHP container build passed on the same source code in run 51333962391 (commit `65e1b63077b1a9a639e59576f7fcf3da45ec9a57`) on the parallel clean-replay branch. The latest branch's own matrix run is queued, but the tested source is identical.
- No live inference request was made. Unit tests do not prove a model endpoint is reachable.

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
