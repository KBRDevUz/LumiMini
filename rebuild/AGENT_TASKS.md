# Agent task board

This board lists work that can be delegated. An entry is not assigned until an agent accepts it and reports its environment and branch.

## P0 — verify current implementation
Owner: ChatGPT coordinator. Status: IN PROGRESS.

- Check GitHub Actions after PostgreSQL and Docker changes.
- Fix PHP syntax, Composer autoload, PostgreSQL tests or container build failures.
- Add/adjust tests and update TEST_LOG.md.
- Review that Vercel fails closed if external database is not configured.

Can ChatGPT do it? Yes. No user credentials needed for CI and source fixes.

## P1 — Vercel Preview deployment
Owner: project owner + deployment-capable agent. Status: BLOCKED on account/database setup.

- Create/link the Vercel project.
- Set framework to Container if Vercel does not auto-detect the root Dockerfile.
- Create managed PostgreSQL.
- Set LUMI_DATABASE_DSN, LUMI_DATABASE_USER, LUMI_DATABASE_PASSWORD and LUMI_API_TOKENS as Vercel secrets.
- Deploy a Preview, check logs, /health and authenticated POST /v1/chat.
- Confirm history survives separate function instances/redeploys.

Can ChatGPT do it? It can prepare code and steps. Actual project creation and secrets require the owner's authorized Vercel/database access.

## P1 — live model inference
Owner: project owner chooses endpoint; inference agent may deploy it. Status: BLOCKED — no endpoint or model ID.

- Provide an existing OpenAI-compatible endpoint, or decide to self-host.
- If self-hosting, report machine specs before choosing model weights.
- Ensure endpoint supports POST /v1/chat/completions or configure the exact compatible base URL.
- Set LUMI_INFERENCE_BASE_URL, LUMI_INFERENCE_MODEL, optional LUMI_INFERENCE_API_KEY and timeout as secrets.
- Run novel-question and multi-turn acceptance tests.

Can ChatGPT do it? It can integrate and verify once an endpoint is reachable. It cannot invent model weights, GPU capacity or credentials.

## P2 — independent code review
Owner: optional second AI / PHP developer. Status: OPEN.

Review only; do not rewrite files owned by the coordinator. Focus on PDO/PostgreSQL portability, token handling, request limits, tenant isolation, failure semantics, container security and Vercel lifecycle.

Deliverable: review comments with file/line references and proposed fixes on a separate branch.

## P3 — operations and privacy
Owner: deployment/ops agent. Status: OPEN.

Specify database backups, retention/deletion, token rotation, log redaction, rate limits and incident recovery. Do not store raw conversation data in CI logs.

## Definition of done

A task is DONE only with a commit SHA, reproducible commands, exit codes and test evidence. Live inference is not complete until a real model response is inspected and recorded in redacted form.
