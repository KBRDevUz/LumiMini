# Test log — 2026-12-23

## Current task: inference configuration validation

Branch: `rebuild/agent-config-validation`
Starting commit: `4a6d5db98e2b2a6462e6c09e737d3d4bbff2ed1c`
Implementation commit: `9c7bcceee3c811fcb8ad1cb88c0df0afd0b40c21`

- Added ConfigInferenceValidationTest with 9 test methods for inference environment validation.
- GitHub Actions PHP tests run 51333521075: QUEUED/IN PROGRESS at last inspection.
- GitHub Actions PHP 8.2/8.3/8.4 matrix and FrankenPHP build run 51333521098: IN PROGRESS at last inspection.
- No test result is claimed as PASS until the completed workflow is inspected.
- No live inference endpoint was called; all configuration tests are local deterministic unit tests.

Run links:
- https://github.com/KBRDevUz/LumiMini/actions/runs/51333521075
- https://github.com/KBRDevUz/LumiMini/actions/runs/51333521098

## Previously verified results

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
