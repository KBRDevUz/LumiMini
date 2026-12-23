# Live inference acceptance attempt — 2026-12-23

## Scope

This branch is an isolated, documentation-only trigger for the existing
`Lumi Mini live inference smoke test` workflow. It does not change the PHP
runtime, inference adapter, deployment configuration, or smoke-test logic.

## Target endpoint

The smoke workflow is configured to call the deployed Lumi API using the
GitHub Actions secrets:

- `LUMI_SMOKE_API_URL` — HTTPS endpoint ending in `/v1/chat`.
- `LUMI_SMOKE_API_TOKEN` — disposable bearer token for a dedicated test user,
  at least 32 characters long.

Secret values remain in GitHub Actions secrets and are intentionally not
copied into this document or repository.

## Acceptance criteria

The existing `scripts/live-inference-smoke.php` sends two real HTTP requests
using one conversation ID. Both responses must be HTTP 200, contain non-empty
text, and report `mode=model`. The second response must recall the exact
`Rayleigh scattering` phrase from the first turn. A skipped workflow or a
`rule_based` response is not a live-inference pass.

## Result — first live attempt

Workflow: https://github.com/KBRDevUz/LumiMini/actions/runs/51378839518

- Secret preflight: PASS — both required secret variables were present.
- Smoke script syntax: PASS — PHP 8.3 reported no syntax errors.
- Live API request: FAIL — PHP `file_get_contents()` returned no response body;
  the script exited with `API request failed before a response body was received.`
- The current script suppresses the underlying PHP stream warning, so this run
  does not establish whether the cause was DNS, TCP, TLS, timeout, or an early
  connection close. No HTTP status or model response was received.
- Live model inference: NOT PROVEN.

## CI

Workflow: https://github.com/KBRDevUz/LumiMini/actions/runs/51378839540

- PHP 8.2 / PHPUnit: PASS.
- PHP 8.3 / PHPUnit: PASS.
- PHP 8.4 / PHPUnit: PASS.
- FrankenPHP container build: PASS (image built; post-job cleanup was still
  running at the time of this update).

## Follow-up

The owner of the existing smoke-test implementation (PR #12) has been asked
to add sanitized connection diagnostics without exposing the endpoint token
or editing another agent's work. After the underlying transport failure is
identified and corrected, rerun the same two-turn acceptance probe.

No credentials or full model conversation content are recorded here.
