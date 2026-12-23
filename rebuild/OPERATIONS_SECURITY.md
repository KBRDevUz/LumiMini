# Operations and security runbook

This runbook records the minimum operational controls for a Lumi Mini deployment. It distinguishes controls that are present in the current code from procedures that still require platform configuration or implementation.

## Current implementation boundary

- API bearer tokens are mapped to internal user IDs; token values are hashed with SHA-256 before lookup.
- The API does not expose the inference provider key to browser clients.
- Inference errors return a controlled `503 inference_unavailable`; the API does not silently return a canned answer when a configured model fails.
- PostgreSQL history reads are scoped by both user ID and conversation ID.
- The repository has no verified production backup schedule, retention/deletion workflow, rate limiter, alerting policy, or disaster-recovery exercise. Do not describe these as implemented.

## Secrets and token rotation

1. Generate a new random API token with at least 32 characters using a cryptographically secure generator.
2. Add the new token-to-user mapping to `LUMI_API_TOKENS` in the hosting provider's secret settings. Keep the old mapping temporarily so existing clients can migrate.
3. Redeploy the Preview/production environment and verify an authenticated request with the new token.
4. Update clients through the approved secret-distribution channel. Never place tokens in source control, issue comments, CI output, screenshots, or chat.
5. Remove the old mapping, redeploy, and verify the old token receives HTTP 401 while the new token still works.
6. Record the rotation date and responsible operator without recording the token value.

Rotate `LUMI_INFERENCE_API_KEY` independently at the inference provider. Update the application secret and redeploy; verify a live request before revoking the previous provider key. If a secret is exposed, revoke it immediately rather than waiting for the normal rotation window.

## PostgreSQL backups and restore

Production must use a managed PostgreSQL service with automated backups and point-in-time recovery where available. Configure and document the provider's retention period, backup region, encryption-at-rest status, and recovery-point objective (RPO) / recovery-time objective (RTO) before launch.

For a controlled manual logical backup, run from a trusted operator environment with the database URL supplied through a protected environment variable (not a command-line literal):

```sh
pg_dump --format=custom --no-owner --file="lumi-$(date -u +%Y%m%dT%H%M%SZ).dump" "$DATABASE_URL"
```

Store the encrypted backup in a restricted location separate from the application host. Do not commit backups or upload them to public artifacts.

A restore drill must use an isolated, empty recovery database:

```sh
createdb lumi_restore_drill
pg_restore --no-owner --clean --if-exists --dbname="lumi_restore_drill" "lumi-backup.dump"
```

After restore, verify the `messages` table and index, row counts, representative conversation ordering, and user isolation. Record duration and outcome. Never run destructive restore commands against production as a test. The commands above are operator guidance; no backup or restore was executed as part of this code change.

## Conversation retention and deletion

The current schema stores conversation messages and does not implement automatic expiry or a user-facing deletion endpoint. Before production launch, the owner must approve a retention period and deletion policy that covers:

- Active PostgreSQL rows and any replicas.
- Backups and point-in-time recovery snapshots (document when deleted records age out).
- Operational exports and incident copies.
- Legal holds, if applicable, with access restricted and expiry reviewed.

Until automated deletion exists, deletion requests require an authorized operator, a documented identity/ownership check, and a transaction scoped to the relevant internal user ID. Do not delete by conversation ID alone. Validate the result with a scoped query and retain only a non-sensitive audit event. Do not promise immediate erasure from backups.

## Logging, monitoring, and incident response

- Log request IDs, route, status, latency, inference mode, and sanitized error categories.
- Never log bearer tokens, inference API keys, database passwords, full prompts, full model responses, or raw authorization headers.
- Keep provider-side request logging disabled or appropriately redacted unless explicitly required and approved.
- Alert on repeated 401/403 responses, elevated 5xx rates, database readiness failures, inference timeouts, and unusual request volume.
- Restrict log and monitoring access to operators who need it; set a documented log-retention period.
- On suspected credential exposure: revoke/rotate the affected secret, inspect access logs, review recent deployments, and document the incident without copying secret values into the report.
- On suspected data exposure: restrict access first, preserve minimal evidence securely, identify affected user scopes, and follow the owner's incident and notification obligations.

## Rate limiting and abuse controls

No application-level rate limiter is confirmed in the current API. Before exposing a public endpoint, configure request limits at the trusted reverse proxy/API gateway, keyed by authenticated internal user where possible, with separate limits for unauthenticated traffic. Add request-body limits, concurrency limits, and provider spend/usage alerts. Ensure shared IP NAT does not cause one user to exhaust another user's quota. A gateway setting is not considered verified until a load test demonstrates the configured response behavior.

## Release and recovery checklist

Before each production release:

1. Confirm CI, database integration tests, container build, and review are green.
2. Confirm secrets are configured only in the hosting provider and are not present in build artifacts.
3. Verify `/health` for process liveness and `/ready` for database readiness.
4. Verify a disposable authenticated conversation and tenant isolation.
5. If inference is configured, verify a real `mode=model` response and the provider's failure behavior.
6. Confirm a recent backup exists and the last restore drill is within the owner-approved interval.

For recovery, roll back to the last known-good application deployment first. Restore the database only when data corruption or loss is confirmed and the owner approves the recovery point. Capture the incident timeline, affected release, recovery point, validation results, and follow-up actions.

## Outstanding owner decisions

- Approve conversation retention and deletion requirements.
- Select backup retention, backup region, RPO, and RTO.
- Select a rate-limiting gateway and per-user quotas.
- Set alert thresholds and log retention.
- Schedule and record a restore drill.

These controls are deployment prerequisites, not claims that the current repository already enforces them.
