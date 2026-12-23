# Workspace map and AI coordination

Last updated: 2026-12-23

## Current session — ChatGPT (GPT-6)

- Where: ChatGPT-hosted remote tools, editing through the GitHub API.
- Repository: KBRDevUz/LumiMini.
- Branch: rebuild/real-inference-handoff.
- This is not running on the user's Windows PC and no local checkout is attached.
- No Vercel account authorization, production PostgreSQL credentials, inference endpoint, GPU or model weights are available.
- Work done in this session: PostgreSQL storage interface/adapter and schema, Vercel/FrankenPHP Docker configuration, PostgreSQL CI integration tests, Vercel fail-closed DB selection, /ready database readiness endpoint, owner/agent coordination docs.
- Can continue: source code, tests, CI fixes and docs.
- Needs owner access for: Vercel Preview deployment and production database secrets.
- Needs inference host/provider for: actual neural generation.

## Parallel contributor session

Git history contains a separate contribution on the same branch. Its own workspace report says it used ChatGPT remote tools + GitHub API and an isolated PHP 8.4.24 container, not the user's PC. Its reported scope was bounded inference HTTP transport, extra OpenAiCompatibleChatModel tests, PHP CI matrix and handoff docs. It did not report a Vercel account, Docker daemon, Composer or model server.

The GitHub author identity is the same KBRDevUz account for all connector commits, so the exact AI/model/person behind that parallel session cannot be independently established. Do not invent a model identity. Its changes include:
- php/Runtime/StreamHttpTransport.php response-size cap.
- tests/php/OpenAiCompatibleChatModelTest.php extra adapter failure/security tests.
- .github/workflows/php-ci.yml PHP 8.2/8.3/8.4 matrix and container-build job.
- rebuild handoff and CI evidence documentation.

## Other agents

No other active agent has submitted a verified workspace report. Do not list an AI as actively working unless it has accepted a task and provided a branch/commit.

| Agent/session | Environment | Branch | Task/status | Help needed |
|---|---|---|---|---|
| Current ChatGPT session | ChatGPT remote tools + GitHub API; not user's PC | rebuild/real-inference-handoff | PostgreSQL/Vercel deployment implementation; CI/docs in progress | Owner's Vercel + PostgreSQL access; inference endpoint |
| Parallel contributor session | Reported ChatGPT remote tools + PHP 8.4.24 isolated container | Same branch | Transport hardening, adapter tests, PHP CI/docs committed; no live model | No confirmed blocker beyond live endpoint |
| Other agents | Not reported | Not reported | Unknown / unassigned | Must report environment and accept a task |

## Who needs help?

- **Current coordinator:** does not need another coder for routine PHP implementation. Needs authorized Vercel/DB setup to deploy and a reachable inference endpoint to verify real AI.
- **Parallel contributor:** its source changes are committed; no active follow-up or identity confirmed. Could be asked to independently review the current PostgreSQL/Vercel code on a separate branch.
- **Deployment agent:** useful only if it has Vercel project access; can run Preview and check database persistence.
- **Inference agent:** required only if self-hosting a GGUF model. Needs Linux host specs (CPU, RAM, GPU/VRAM, disk) and must supply a secure OpenAI-compatible endpoint.
- **Project owner:** can create Vercel + managed PostgreSQL and add secrets without writing PHP.

## Coordination rules

1. One owner per task; one agent per file set at a time.
2. Read README.md, AI_HANDOFF.md, AGENT_TASKS.md and TEST_PLAN.md first.
3. Work on a separate branch; record starting commit SHA.
4. Do not push directly to main.
5. Report commit SHA, changed paths, exact commands, exit codes, test logs and unresolved risks.
6. Never put credentials, user conversations or private data in commits or reports.
7. Coordinator reviews changes before integration.

## Branch divergence warning

GitHub compare currently reports rebuild/real-inference-handoff diverged from feature/real-inference-phase2: 92 commits ahead and 40 behind (at the latest checked comparison). Do not merge the two branches blindly. Review the complete diff and choose an explicit merge/rebase strategy first.

## Evidence standard

- A committed file is not proof of runtime success.
- A green syntax check is not a green PHPUnit suite.
- A mock adapter test is not a live model test.
- GET /health is liveness only; GET /ready checks database readiness.
- Real AI is verified only when a novel prompt returns a meaningful answer with mode=model.
