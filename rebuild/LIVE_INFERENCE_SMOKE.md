# Live inference smoke test

This is an actual HTTP acceptance probe for a deployed Lumi Mini API. It does not use PHPUnit mocks, a fake transport, a stub model, or a canned answer.

## Required private configuration

Configure these as GitHub Actions repository secrets before pushing to the rebuild branch. The workflow runs on pushes to `rebuild/**`; it always checks PHP syntax and runs the live requests only when both secrets are present. If they are absent, the live step is explicitly skipped (not marked as a live PASS). `workflow_dispatch` is also enabled once the workflow is available from the repository's default branch:

- `LUMI_SMOKE_API_URL`: full deployed API URL ending in `/v1/chat`, for example `https://your-preview.example/v1/chat`.
- `LUMI_SMOKE_API_TOKEN`: a disposable bearer token mapped to a dedicated test user. Use a token of at least 32 characters.

Do not put either value in source control, PR comments, workflow logs, or chat messages. The workflow only passes them to the script as environment variables.

## Run locally

With PHP 8.2+:

```sh
LUMI_SMOKE_API_URL='https://your-preview.example/v1/chat' \
LUMI_SMOKE_API_TOKEN='[private test token]' \
php scripts/live-inference-smoke.php
```

HTTP is accepted only for loopback addresses. Public endpoints must use HTTPS.

## What constitutes PASS

The script sends two real requests to the deployed API using the same generated conversation ID:

1. A novel science question that asks the model to include the exact phrase `Rayleigh scattering`.
2. A follow-up asking the model to recall that phrase from the previous turn. The API must report at least two prior context messages on this second request.

Both responses must return HTTP 200, contain non-empty text, and report `mode=model`. The expected phrase must appear in both answers. A `rule_based` response fails. An API error, malformed JSON, oversized response, or missing context also fails.

The script prints only status, conversation ID and latency values. It does not print the bearer token or full answer text.

## Current evidence status

- Script added: acceptance procedure is reproducible.
- CI syntax validation: pending the workflow run for the commit containing this file.
- Live model response: **NOT RUN / NOT VERIFIED** until the owner configures the two GitHub secrets and dispatches the workflow.
- A successful PHP unit test or fake-transport test must never be substituted for this live acceptance result.
