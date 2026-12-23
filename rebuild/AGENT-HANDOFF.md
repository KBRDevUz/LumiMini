# Agent coordination and work handoff

This file is the coordination source of truth for any AI agent or human continuing LumiMini. Read it before editing code. Update the session table and task ownership when you start or finish work.

## 1. Where the current ChatGPT agent is working

- Workspace: the GitHub repository `KBRDevUz/LumiMini`.
- Active branch: `feature/real-inference-provider`.
- Review destination: [Pull request #4](https://github.com/KBRDevUz/LumiMini/pull/4).
- Editing method: connected GitHub repository integration (GitHub API operations). This agent is editing files and commits on the remote branch.
- Local machine access: this agent does **not** have a shell session on the user's Windows PC, cannot inspect its local folders, and cannot start a model server there.
- Runtime access: this agent has not been given a reachable live inference endpoint or model credentials. It cannot truthfully claim a live neural response has been tested.
- CI access: GitHub Actions is available for repository tests; inspect the latest run rather than relying on an old result.

## 2. Other AI agents and workspaces

The repository does not expose which other AI agents the user may have open, which accounts they use, or which local folders/branches they are editing. Do not invent their names, locations, progress, or capabilities.

Every additional agent should add a row below when it begins. Until an agent reports itself, its status is **unknown / not confirmed**.

| Agent | Workspace / branch | Assigned task | Status | Evidence / PR |
|---|---|---|---|---|
| ChatGPT agent (this session) | GitHub remote, `feature/real-inference-provider` | PHP inference adapter, API wiring, tests, docs and coordination | In progress | PR #4; latest Actions run must be checked |
| Other AI agents | Not reported | No task confirmed | Unknown | Ask the user / agent to self-report |

## 3. Task ownership and what help is needed

### Critical — real model runtime (needs user or an agent with machine/server access)

The code adapter exists, but a model server must be started somewhere reachable by the PHP host.

Choose one:
- **User can do it:** start an OpenAI-compatible llama.cpp server on a machine/server that stays online, then supply the endpoint URL and model identifier (never paste private keys into GitHub files or public chat).
- **Delegate to another agent with terminal/server access:** ask it to choose a suitable instruct GGUF, start llama.cpp server, record exact model file/name, llama.cpp version, endpoint route, context size and a safe connectivity test. It must not commit model weights or secrets.
- **If neither is available:** do not fake a live test. Continue with API-level tests and clearly leave live inference blocked.

A local `localhost` endpoint on the user's PC is not reachable by a remote shared-hosting PHP server. Use a private network or secured HTTPS tunnel/server endpoint; do not expose an unauthenticated inference port to the public internet.

### Critical — finish automated verification (this repository agent can do)

- Check latest GitHub Actions after each code update.
- Fix PHP errors and failing tests.
- Add API-kernel tests for successful model output and provider outage (added in this session; CI still needs to confirm).
- Check error handling, conversation isolation and bounded history.
- Update this file and `WORKLOG.md` with test evidence.

### Next — deployment integration (agent with hosting access)

- Check PHP 8.2+, `pdo_sqlite`, outbound HTTPS and timeout support on the deployment host.
- Set `LUMI_INFERENCE_URL`, `LUMI_INFERENCE_MODEL`, optional `LUMI_INFERENCE_API_KEY`, and `LUMI_INFERENCE_TIMEOUT` through the host's private environment/secret settings.
- Do not put API keys into `.env.example`, committed files, screenshots, issue comments or logs.
- Verify that the PHP host can reach the inference endpoint.
- Run the acceptance prompt in `TEST-PLAN.md` via the actual deployed `POST /v1/chat` route.

### Later — product/engineering improvements

- Add token streaming (SSE) only after non-streaming inference is stable.
- Add provider capability/configuration tests and endpoint health/readiness reporting.
- Add rate limiting, quotas and token usage accounting.
- Add context token budgeting (message-count limiting alone does not guarantee the prompt fits the model context window).
- Add robust response parsing for compatible servers that return structured content arrays, while retaining strict validation.
- Add prompt-injection defenses before introducing tools or external actions.
- Add evaluation prompts in Uzbek and English and measure answer quality, not only HTTP success.
- Add model selection/configuration documentation and a deployment runbook.

## 4. Rules for every agent

1. Read `rebuild/CURRENT-STATE.md`, `WORKLOG.md`, `NEXT-STEPS.md` and this file before editing.
2. Work on `feature/real-inference-provider` only if coordinated with the current owner. Otherwise create a separate branch and PR; never force-push or overwrite another agent's work.
3. Before editing a file, fetch its latest version and SHA. Update one file at a time; do not race concurrent updates to the same path.
4. Do not rewrite unrelated files or change the product architecture without explaining why in the work log.
5. Keep PHP as the primary application/backend. Python is optional for separate ML/data tasks, not a mandatory runtime dependency.
6. Never claim "AI works" because a fake model or mock HTTP transport passed. Clearly distinguish unit tests, local-server integration tests, and live deployment tests.
7. Never silently fall back to rule-based output after a configured model fails. Return a controlled error and preserve truthful `mode` metadata.
8. Do not commit secrets, tokens, private user conversations, database files, model weights or generated binaries.
9. Keep TLS verification enabled; do not expose an unauthenticated public model server.
10. After changes, run/inspect GitHub Actions, record the exact run URL and result, update `WORKLOG.md`, and state any blocker.
11. If a task requires access you do not have, write exactly what access is missing and hand the task to the user or an agent who has it. Do not pretend to have completed it.
12. Do not merge PR #4 until tests pass and the user has reviewed the changes. Live inference can remain a clearly documented deployment gate.

## 5. Agent start / finish report template

When another agent joins, add:

```md
### Agent: <agent name/model>
- Workspace:
- Branch:
- Access available: (repo / shell / hosting / model server / logs)
- Assigned task:
- Files changed:
- Tests run and exact result:
- Commit / PR:
- Blockers:
- Next owner:
```

## 6. Current handoff decision

The current ChatGPT agent can continue repository-side PHP changes and GitHub Actions verification. It cannot start a model server on the user's computer or configure the user's hosting secrets from this session. Those two tasks need the user or an agent with terminal and hosting access. No other agent's participation is confirmed yet.
