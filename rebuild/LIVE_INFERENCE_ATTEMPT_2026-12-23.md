# Live inference acceptance attempt — 2026-12-23

## Scope

This branch is an isolated, documentation-only trigger for the existing
`Lumi Mini live inference smoke test` workflow. It does not change the PHP
runtime, inference adapter, deployment configuration, or smoke-test logic.

## Target endpoint

The smoke workflow is configured to call the deployed Lumi API using the
GitHub Actions secrets:

- `LUMI_SMOKE_API_URL` — expected to point to the HTTPS `/v1/chat` endpoint.
- `LUMI_SMOKE_API_TOKEN` — disposable bearer token for a dedicated test user,
  at least 32 characters long.

Secret values must remain in GitHub Actions secrets and are intentionally not
copied into this document or repository.

## Acceptance criteria

The existing `scripts/live-inference-smoke.php` sends two real HTTP requests
using one conversation ID. Both responses must be HTTP 200, contain non-empty
text, and report `mode=model`. The second response must recall the exact
`Rayleigh scattering` phrase from the first turn. A skipped workflow or a
`rule_based` response is not a live-inference pass.

## Result

Pending the GitHub Actions run triggered by this branch. Record the run URL,
step outcomes, and conclusion here after execution. Do not record credentials
or full user/model conversation content.
