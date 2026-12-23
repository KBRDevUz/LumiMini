# Agent task board

Tasks are not assigned until an agent accepts and reports its environment and branch.

## P0 — CI and implementation verification
Owner: ChatGPT coordinator. Status: IN PROGRESS.

- PostgreSQL-enabled PHPUnit workflow passed on commit db16692d84 (run 51328715697).
- PHP matrix and FrankenPHP build passed on commit f10060634b (run 51328704432).
- Inference configuration hardening and 9 focused PHPUnit test methods are prepared on separate branch rebuild/agent-config-validation-current; inspect its latest PHP matrix and PHPUnit runs before marking complete.
- An initial PHP namespace escaping error was found by CI and corrected. The corrected code passed PHPUnit (26 tests, 55 assertions) and the PHP 8.2/8.3/8.4 jobs on the earlier branch; clean replay against the latest PR #8 head is still required.
- Keep live inference marked BLOCKED until a real endpoint returns mode=model in the smoke workflow.

Can ChatGPT do it? Yes. No user credentials needed for code and unit tests.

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
- Run novel-question and multi-turn acceptance tests using LIVE_INFERENCE_SMOKE.md.

Can ChatGPT do it? It can integrate and verify once endpoint is reachable. It cannot invent model weights, hardware or credentials.

## P2 — independent review of PostgreSQL/Vercel work
Owner: parallel contributor or another PHP reviewer. Status: OPEN.

Review only; do not rewrite coordinator-owned files. Focus on PostgreSQL SQL/transactions, tenant isolation, PDO behavior, Vercel Container config, Dockerfile build, readiness semantics and secrets. Use a separate branch and report file/line references.

## P3 — operations and privacy
Owner: deployment/ops agent. Status: OPEN.

Specify database backups, retention/deletion, token rotation, log redaction, rate limits and recovery. Never store raw conversations in CI logs.

## Definition of done

A task is DONE only with a commit SHA, reproducible commands, exit codes and test evidence. Live inference is not complete until a real model response is inspected and recorded in redacted form.
