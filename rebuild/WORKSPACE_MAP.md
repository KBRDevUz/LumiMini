# Workspace map and AI coordination

Last updated: 2026-12-23

## Active coordinator — ChatGPT (GPT-6)

- Where: ChatGPT-hosted remote tool environment.
- Repository: KBRDevUz/LumiMini.
- Branch: rebuild/real-inference-handoff.
- Changes are made through the GitHub connector/API. This is not a local clone on the user's Windows PC.
- An isolated execution container is available for syntax/utility checks; it is not the user's PC and currently has no Docker daemon or Composer.
- Not available: user's local filesystem, Vercel project credentials, PostgreSQL credentials, inference endpoint, GPU/model weights.
- Current session owns: bounded inference HTTP transport change, four additional inference adapter tests, PHP CI matrix workflow, and rebuild/agent handoff documentation. This session did not implement the PostgreSQL adapter, Dockerfile, Caddyfile, Vercel configuration, or migration.
- Other code present in the branch (PostgreSQL repository, migration, Docker/FrankenPHP, Vercel integration and related tests) was already present or appeared during parallel branch activity. Its exact author/session and execution environment are not verified by this session.

## Other AI agents

No other AI agent's live workspace or active work has been verified. Their status is unknown, not "working". They must add a report below before being treated as active.

| Agent | Environment | Branch | Task | Status | Help needed |
|---|---|---|---|---|---|
| Current ChatGPT session | ChatGPT remote tools + GitHub API; isolated PHP 8.4.24 container for syntax checks; not user's PC | rebuild/real-inference-handoff | bounded HTTP transport, adapter tests, CI matrix, handoff docs | In progress; awaiting fresh CI and endpoint | Fresh CI run and real inference endpoint needed |
| Earlier/parallel contributor(s) | Not reported | Changes are present on same branch; exact workspaces unknown | PostgreSQL adapter/migration, Docker/FrankenPHP, Vercel and related tests | Code present; attribution and full validation unknown | Report identity/model, environment, commits and test evidence |
| Other AI agents | Not reported | Not reported | Not assigned | Unknown | Report environment and accept one task |

## Who needs help, and what kind?

### ChatGPT coordinator
Can continue source code, tests, CI and docs. Cannot deploy to the user's Vercel account or test a live model without authorized credentials/endpoint. No help is needed for writing PHP; external access is the blocker.

### PHP / QA agent — optional
Can independently review API behavior, storage abstraction, tests and security. No model weights required. Must use a separate branch and avoid the coordinator's files unless asked.

### Deployment agent — useful
Can inspect Vercel project setup and run Docker/Vercel Preview deployment if it has authorized account access. Needs Vercel project access and PostgreSQL, not model weights.

### Inference agent — needed only for self-hosting
Needs access to a Linux host or GPU/CPU machine. Must report CPU, RAM, GPU/VRAM, OS and disk before selecting GGUF weights. Owns inference service, model license check, auth, HTTPS and redacted live test.

### Project owner
Needs to create/connect Vercel and PostgreSQL resources and enter secrets privately in Vercel Project Settings. The owner does not need to write PHP to do this.

## Coordination rules

1. One owner per task; one agent per file set at a time.
2. Read README.md, AI_HANDOFF.md, AGENT_TASKS.md and TEST_PLAN.md first.
3. Work on a separate branch; record starting commit SHA.
4. Do not push directly to main.
5. Report commit SHA, changed paths, exact commands, exit codes, test logs and unresolved risks.
6. Never put credentials, user conversations or private data in commits or reports.
7. The coordinator reviews changes before integration.

## Evidence standard

- A committed file is not proof of runtime success.
- A green syntax check is not a green PHPUnit suite.
- A mock adapter test is not a live model test.
- GET /health is only liveness; it does not prove database or inference readiness.
- Real AI is verified only when a novel prompt returns a meaningful answer with mode=model.
