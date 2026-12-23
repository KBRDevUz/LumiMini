# Test log — 2026-12-23

## Previously verified results
| Check | Commit | Result | Evidence |
|---|---|---|---|
| PHP 8.2/8.3/8.4 syntax, Composer and PHPUnit matrix | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | GitHub Actions run 51328704432; all 3 PHP jobs passed |
| FrankenPHP Docker image build | f10060634b3e7e85d162bf5b974c49a459343719 | PASS | Run 51328704432; Buildx image build succeeded, no push |
| PostgreSQL-enabled PHPUnit integration | db16692d8472192099ea0280077a58bf346dccb0 | PASS | Run 51328715697; PostgreSQL service initialized and composer test succeeded |
| Earlier matrix + Docker build | 29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e | PASS | Run 51328619031; PHP 8.2/8.3/8.4 and FrankenPHP build all succeeded |
| Live inference smoke probe against a real endpoint | latest PR branch | NOT RUN | Manual workflow requires private API URL and disposable bearer-token secrets |
| Vercel Preview deployment | latest branch | NOT RUN | No verified deployment evidence |
| Live model inference | no local runtime configured | BLOCKED | No weights/runtime installed; no real response inspected |

## Local-host probe contribution
- Added `scripts/host-capabilities.sh`.
- Added CI workflow `.github/workflows/local-host-probe.yml` to run `sh -n scripts/host-capabilities.sh` and execute the read-only probe on GitHub-hosted Ubuntu.
- CI execution for this branch is pending; do not mark the probe CI job PASS until its run is inspected.
- The GitHub-hosted runner output only validates the script. It does not describe the user's SurkhandC host.
- Owner must run `sh scripts/host-capabilities.sh` over SSH in the Lumi project directory and share the non-secret output.

## What previous passes prove
- PHP syntax and PHPUnit passed on PHP 8.2, 8.3 and 8.4.
- PostgreSQL adapter integration tests passed in CI against PostgreSQL 16.
- The FrankenPHP container image builds in CI.
- These do not prove the SurkhandC host can run persistent inference, nor do they prove a live AI response.

## Current blockers
1. Measure actual SurkhandC RAM, CPU, disk, architecture, execution limits and daemon policy.
2. Determine whether llama.cpp can execute and remain alive under the hosting account.
3. Select GGUF weights only after resource measurements.
4. Implement local-only inference configuration and private loopback transport; prohibit external-provider fallback.
5. Run actual novel-question and multi-turn tests against the local model and record redacted evidence.
