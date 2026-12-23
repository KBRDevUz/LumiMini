# Agent task board

Tasks are not assigned until an agent accepts and reports its environment and branch.

## P0 — CI and implementation verification
Owner: ChatGPT coordinator. Status: IN PROGRESS.

- PostgreSQL-enabled PHPUnit workflow has passed on commit db16692d84 (run 51328715697).
- PHP matrix has passed PHP 8.2 and 8.3 on commit 29b0c957a0; PHP 8.4 and the FrankenPHP container build are still running in run 51328619031.
- Check the newest matrix/container build after the latest push.
- Fix any failures and record exact output in TEST_LOG.md.

Can ChatGPT do it? Yes. No user credentials needed.

## P1 — Vercel Preview deployment
Owner: project owner + deployment-capable agent. Status: BLOCKED on account/database setup.

- Import KBRDevUz/LumiMini into Vercel.
- Select Container framework if auto-detection does not choose it.
- Create managed PostgreSQL.
- Set LUMI_DATABASE_DSN, LUMI_DATABASE_USER, LUMI_DATABASE_PASSWORD and LUMI_API_TOKENS as Vercel secrets.
- Deploy a Preview; verify /health and /ready.
- Test authenticated POST /v1/chat and persistence across instances/redeploys.

Can ChatGPT do it? It can prepare code and troubleshoot redacted logs. Actual project creation and secrets require owner authorization.

## P1 — live model inference
Owner: project owner chooses endpoint; inference agent may deploy it. Status: BLOCKED — no endpoint or model ID.

- Provide an existing OpenAI-compatible endpoint or decide to self-host.
- If self-hosting, report hardware before choosing model weights.
- Ensure endpoint supports /v1/chat/completions or provide exact compatible base URL.
- Set LUMI_INFERENCE_BASE_URL, LUMI_INFERENCE_MODEL, optional LUMI_INFERENCE_API_KEY and timeout as secrets.
- Run novel-question and multi-turn acceptance tests.

Can ChatGPT do it? It can integrate and verify once endpoint is reachable. It cannot invent model weights, hardware or credentials.

## P2 — independent review of PostgreSQL/Vercel work
Owner: parallel contributor or another PHP reviewer. Status: OPEN.

Review only; do not rewrite coordinator-owned files. Focus on PostgreSQL SQL/transactions, tenant isolation, PDO behavior, Vercel Container config, Dockerfile build, readiness semantics and secrets. Use a separate branch and report file/line references.

## P3 — operations and privacy
Owner: deployment/ops agent. Status: OPEN.

Specify database backups, retention/deletion, token rotation, log redaction, rate limits and recovery. Never store raw conversations in CI logs.

## Definition of done

A task is DONE only with a commit SHA, reproducible commands, exit codes and test evidence. Live inference is not complete until a real model response is inspected and recorded in redacted form.

## ChatGPT QA contribution — live inference probe

Status: IMPLEMENTED ON `agent/chatgpt-live-inference-smoke-v2`; waiting for CI and owner-provided live endpoint secrets.

- Hardened the existing smoke script without creating a competing implementation.
- Verified stable conversation identity and context count in the multi-turn acceptance contract.
- Added syntax-only pull-request validation; live requests remain gated to configured pushes or manual dispatch.
- Exact model identity still requires redacted inference-provider/server logs.
- Live inference remains BLOCKED until the owner configures the dedicated test URL/token and the deployed application has a real inference endpoint.

### Latest validation

- Smoke-test PHP syntax: PASS in GitHub Actions run 51334254085.
- Live HTTP acceptance: SKIPPED because `LUMI_SMOKE_API_URL` and `LUMI_SMOKE_API_TOKEN` secrets were not configured. This remains blocked, not passed.
