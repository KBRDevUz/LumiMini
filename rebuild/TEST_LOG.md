# Test log — 2026-12-23

## Verified results

| Check | Commit | Result | Evidence |
|---|---|---|---|
| PHP 8.2/8.3/8.4 syntax, Composer and PHPUnit matrix | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | GitHub Actions run 51328704432; all 3 PHP jobs passed |
| FrankenPHP Docker image build | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | Run 51328704432; Buildx image build succeeded, no push |
| PostgreSQL-enabled PHPUnit integration | db16692d8472192099ea0280077a58bf346dccb0 | PASS | Run 51328715697; PostgreSQL service initialized and composer test succeeded |
| Earlier matrix + Docker build | 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e | PASS | Run 51328619031; PHP 8.2/8.3/8.4 and FrankenPHP build all succeeded |
| Workflow run 51328615192 status recheck | 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e | PASS | Re-fetched GitHub Actions run; completed with conclusion=success (not queued) |
| Live inference smoke probe — PHP 8.4.24 syntax + missing-config guard | previously recorded local script check | PASS | Prior handoff records php -l clean and missing-config exit 1 |
| Live inference smoke probe against a real endpoint | latest inspected PR state | NOT RUN | Required private API URL and disposable bearer-token secrets are not configured |
| Vercel Preview deployment | latest inspected PR state | NOT VERIFIED | A Vercel bot comment records a Ready deployment, but a later attempt hit the free daily deployment rate limit; application/database acceptance was not demonstrated by that comment |
| Live model inference | no endpoint/model credentials available to this session | BLOCKED | No real model response was inspected |
| Operations/security runbook | agent/ops-security-runbook | DOC REVIEW ONLY | Reviewed existing handoff and architecture docs; added operator procedures. No backup, restore, rate-limit or deletion command was executed |

## CI links

- Current PHP 8.2/8.3/8.4 matrix + Docker build: https://github.com/KBRDevUz/LumiMini/actions/runs/51328704432
- PostgreSQL-enabled PHPUnit integration: https://github.com/KBRDevUz/LumiMini/actions/runs/51328715697
- Earlier all-green matrix + container build: https://github.com/KBRDevUz/LumiMini/actions/runs/51328619031
- Previously queued run, now completed successfully: https://github.com/KBRDevUz/LumiMini/actions/runs/51328615192

## Failed run and correction

- Run 51328387782 failed before PHPUnit because composer validate --strict rejected the missing Composer license field.
- The repository LICENSE is proprietary; composer.json was updated with license=proprietary, and the PostgreSQL workflow now validates Composer without strict publish checks.
- Subsequent PostgreSQL test run 51328715697 passed.

## What these passes prove

- PHP syntax and PHPUnit passed on PHP 8.2, 8.3 and 8.4 in the recorded matrix.
- The PostgreSQL adapter integration tests passed in CI against PostgreSQL 16.
- The FrankenPHP container image builds successfully in CI.
- Run 51328615192 is no longer queued; its completed conclusion is success.
- They do not prove a production database, Vercel app-level readiness, or live AI generation.
- The live smoke probe is an executable acceptance procedure, not evidence of a successful inference call until its workflow completes against a configured endpoint.
- The operations/security runbook is documentation only; backup/restore, retention/deletion, rate limiting and incident procedures remain operational work until configured and exercised.

## Current blockers

1. Owner must confirm the Vercel project, managed PostgreSQL and production secrets.
2. A real OpenAI-compatible inference endpoint and model ID are required.
3. Run the live smoke workflow with LUMI_SMOKE_API_URL and LUMI_SMOKE_API_TOKEN configured as repository secrets.
4. Live inference must return a meaningful novel answer with mode=model and preserve context in the follow-up.
5. Owner must approve retention, backup/RPO/RTO, rate-limiting, monitoring and recovery requirements; then implement and test them.
