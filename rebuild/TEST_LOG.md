# Test log — 2026-12-23

## Inference configuration validation — separate PR

Branch: `rebuild/agent-config-validation-current`
Starting SHA: `e6fe6ed6895aaa67beca7c9113a0dc80c7b1bdd5`
Implementation SHA: `f29a46525cf7e8da3acd01cc35260efd58095417`
Configuration source SHA: `330531b6a41046be9fc91e24a10f33de2db6a34a`

- Added 9 focused PHPUnit test methods in `tests/php/ConfigInferenceValidationTest.php`.
- First CI attempt exposed a PHP namespace escaping typo in Config.php; PHPUnit reported a parse error on line 5 and the syntax check stopped. This was a real FAIL, not a test assertion failure.
- The namespace escaping was corrected in the source and test file. The corrected source is on the separate `rebuild/agent-config-validation` branch at commit `4e9132f469b31bcf07c3f03b9681727e3fc45338`; the clean replay on the current PR #8 head is `rebuild/agent-config-validation-current`.
- Corrected code passed the PHP tests workflow on commit 4e9132f469b31bcf07c3f03b9681727e3fc45338 (run 51333803922): PHPUnit reported OK (26 tests, 55 assertions). The PHP 8.2, 8.3 and 8.4 jobs passed in run 51333798921 on the same commit; the FrankenPHP build was still in progress at last inspection. A clean replay on the current PR #8 head is running on branch rebuild/agent-config-validation-current.
- No live inference request was made. Unit tests do not prove a model endpoint is reachable.

## Current validation runs

- Earlier failed PHPUnit: https://github.com/KBRDevUz/LumiMini/actions/runs/51333521075
- Earlier failed PHP matrix/container run: https://github.com/KBRDevUz/LumiMini/actions/runs/51333521098
- Corrected source validation run: https://github.com/KBRDevUz/LumiMini/actions/runs/51333803922
- Corrected source matrix/container run: https://github.com/KBRDevUz/LumiMini/actions/runs/51333798921
- Latest clean replay runs are attached to branch `rebuild/agent-config-validation-current`; inspect them before merge.

## Previously verified results

| Check | Commit | Result | Evidence |
|---|---|---|---|
| PHP 8.2/8.3/8.4 syntax, Composer and PHPUnit matrix | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | GitHub Actions run 51328704432; all 3 PHP jobs passed |
| FrankenPHP Docker image build | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | Run 51328704432; Buildx image build succeeded, no push |
| PostgreSQL-enabled PHPUnit integration | db16692d8472192099ea0280077a58bf346dccb0 | PASS | Run 51328715697; PostgreSQL service initialized and composer test succeeded |
| Earlier matrix + Docker build | 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e | PASS | Run 51328619031; PHP 8.2/8.3/8.4 and FrankenPHP build all succeeded |
| Live inference smoke probe | latest PR branch | ADDED / NOT RUN | Manual workflow requires private API URL and disposable bearer-token secrets |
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

- PHP syntax and PHPUnit passed on PHP 8.2, 8.3 and 8.4 for the previously verified commit.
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
