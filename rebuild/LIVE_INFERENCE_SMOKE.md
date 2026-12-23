# Live inference smoke test

This is an actual HTTP acceptance probe for a deployed Lumi Mini API. It does not use PHPUnit mocks, a fake transport, a stub model, or a canned answer.

## Required private configuration

Configure these as GitHub Actions repository secrets before running the workflow:

- `LUMI_SMOKE_API_URL`: full deployed API URL ending in `/v1/chat`, for example `https://your-preview.example/v1/chat`.
- `LUMI_SMOKE_API_TOKEN`: a disposable bearer token mapped to a dedicated test user. Use a token of at least 32 characters.

Do not put either value in source control, PR comments, workflow logs, or chat messages. The workflow passes them to the script only as environment variables. Public endpoints must use HTTPS; HTTP is accepted only for loopback development.

## Run locally

With PHP 8.2+:

```sh
LUMI_SMOKE_API_URL='https://your-preview.example/v1/chat' \
LUMI_SMOKE_API_TOKEN='[private test token]' \
php scripts/live-inference-smoke.php
```

## What constitutes PASS

The script sends two real requests to the deployed API using the same generated conversation ID:

1. A novel science question that asks the model to explain why the daytime sky appears blue and include the exact phrase `Rayleigh scattering`.
2. A follow-up asking the model to recall that phrase from the previous answer.

Both responses must return HTTP 200, contain non-empty text, and report `mode=model`. The first answer must address the question and include the phrase. The follow-up must recall it, retain the same conversation ID, and report at least two prior context messages. A `rule_based` response, changed conversation ID, API error, malformed JSON, oversized response, or missing context fails.

The script prints only status, conversation ID, context counts and latency values. It does not print the bearer token or full answer text.

## Run in GitHub Actions

Add repository secrets named `LUMI_SMOKE_API_URL` and `LUMI_SMOKE_API_TOKEN`, then open **Actions → Lumi Mini live inference smoke test → Run workflow**.

Pushes and pull requests run the PHP syntax check only; they do not make network calls or claim live inference passed. The live acceptance job runs only when manually dispatched and fails if the required secrets are missing.

## Evidence and limitations

A PASS establishes that the deployed Lumi Mini API returned `mode=model`, generated an answer to a novel question, and used conversation history for a follow-up. This is stronger than a mock adapter test.

It is **not cryptographic proof** of which model weights served the request: an arbitrary endpoint could imitate the API response. For a defensible model identity claim, also retain redacted inference-provider/server logs showing the configured model ID and successful generation. Do not log prompts from real users, bearer tokens, API keys, database credentials, or full conversation content.

The smoke test creates one short test conversation in the configured database. The current API has no conversation-delete endpoint, so use a dedicated test user/token and apply the project's retention policy.
