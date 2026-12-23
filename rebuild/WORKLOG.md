# Rebuild work log

## Session result

Branch: `feature/real-inference-provider`  
Pull request: https://github.com/KBRDevUz/LumiMini/pull/4  
Latest branch commit at this work-log update: see GitHub branch history.  
Base: `main` (left unchanged).

## Files added

- `php/Cognitive/ChatModel.php` — model-provider interface.
- `php/Cognitive/HttpTransport.php` — injectable HTTP transport contract.
- `php/Cognitive/NativeHttpTransport.php` — native PHP HTTP POST transport with TLS peer/name verification and timeout.
- `php/Cognitive/InferenceException.php` — typed upstream inference failure.
- `php/Cognitive/OpenAICompatibleChatModel.php` — OpenAI-compatible chat-completions adapter; extracts assistant text and rejects upstream errors, malformed JSON and empty content.
- `tests/php/OpenAICompatibleChatModelTest.php` — tests provider payload, bearer header, success, upstream error and empty response.
- `rebuild/README.md`, `rebuild/CURRENT-STATE.md`, `rebuild/NEXT-STEPS.md`, `rebuild/TEST-PLAN.md` — engineering handoff.

## Files modified

- `.env.example` — documented optional inference URL, model, API key and timeout variables.
- `php/Runtime/Config.php` — validates paired endpoint/model configuration and bounds timeout to 120 seconds.
- `php/Cognitive/Orchestrator.php` — invokes the configured model and builds messages from system instruction, prior history and current user prompt; keeps explicit rule-based mode when no model is configured.
- `php/API/ApiKernel.php` — passes retrieved history into orchestration and maps upstream model errors to 503 `inference_unavailable`.
- `public/index.php` — constructs the model adapter only when endpoint and model are configured.
- `tests/php/OrchestratorTest.php` — verifies model-generated mode and conversation history.
- `docs/api/http-api.md` and `docs/phase-1-status.md` — documented response modes, environment settings and limitations.

## Test evidence

GitHub Actions run: https://github.com/KBRDevUz/LumiMini/actions/runs/51327197331

- PHP: 8.2.37
- PDO SQLite: enabled
- PHPUnit: 11.5.58
- Result: **11 tests, 24 assertions, all passed**
- The run tested the PR merge ref at the branch head recorded by GitHub Actions.

These are unit tests using fake model/HTTP transport objects. They prove adapter and orchestration wiring only. They do not prove that a real neural model has generated a response.

## Remaining work / blockers

1. Choose and run a real OpenAI-compatible model server (recommended: llama.cpp server with a suitable GGUF instruct model).
2. Configure `LUMI_INFERENCE_URL`, `LUMI_INFERENCE_MODEL`, and optional `LUMI_INFERENCE_API_KEY` in the deployment environment; never commit secrets.
3. Ensure the PHP host can reach the inference endpoint over private networking or HTTPS.
4. Send a real request through `POST /v1/chat`; verify `mode=openai_compatible` and a meaningful non-empty answer.
5. Test multi-turn context with the same conversation ID.
6. Test endpoint outage and confirm 503 behavior.
7. Record the real model/server version and response evidence; only then can the live-AI acceptance gate be marked passed.

## Repository visibility fact

GitHub repository metadata reported the repository visibility as **public** during this work. The master README currently describes it as a private repository, so that statement does not match GitHub's actual setting. Review repository visibility in GitHub Settings if private access is intended. No visibility change was made.


---

## Follow-up session — agent coordination and API verification

### New files

- `rebuild/AGENT-HANDOFF.md` — documents this ChatGPT agent's remote GitHub workspace, the fact that other agents are not visible/confirmed, task ownership, access requirements, rules for parallel work, and a start/finish report template.

### Additional fixes and tests

- `php/API/ApiKernel.php` — fixed the missing import for `LumiMini\\Cognitive\\InferenceException`. Without this import, the typed catch would resolve to the wrong namespace and provider failures could be returned as generic 500 errors.
- `tests/php/ApiKernelTest.php` — added API-level tests for successful configured model output and controlled 503 behavior on inference failure.
- `rebuild/README.md` — links the new agent handoff guide.
- `rebuild/NEXT-STEPS.md` — separates completed code work from tasks requiring a terminal, model server or hosting access.

### Workspace and access facts

- This ChatGPT agent is editing the remote GitHub branch `feature/real-inference-provider` through the connected GitHub integration.
- This session does not have a shell on the user's Windows PC and cannot start a model process on that computer.
- No live inference endpoint or model credentials have been provided to this session.
- Other AI agents' identities, workspaces and progress are not visible; they are explicitly marked unknown in `AGENT-HANDOFF.md` rather than guessed.

### Verification status

The new API tests and namespace fix were committed after the previously green Actions run. Therefore, the previous 11-test green run does **not** verify these latest commits. Check the newest GitHub Actions run and append its exact URL, test count and result here before claiming this follow-up is CI-verified.

### Remaining external work

A user or agent with terminal/server access must start a real compatible model server and configure the PHP host to reach it. A localhost model server on the user's PC will not be reachable from remote shared hosting without a secured network path/tunnel. The live neural response acceptance gate remains open.


### CI debugging record

- Two intermediate CI runs failed because the new API test helper classes were missing imports for `ChatModel` and `InferenceException`; the PHPUnit log showed `Interface "LumiMini\\Tests\\ChatModel" not found`.
- Fixed the imports in `tests/php/ApiKernelTest.php` and the exception import in `php/API/ApiKernel.php`.
- Verified commit `5b6a0973a1b495bc47134c4f29fcd48e7e430a92`: GitHub Actions passed **13 tests / 30 assertions**. Run: https://github.com/KBRDevUz/LumiMini/actions/runs/51327745103
- Added a further multi-turn API assertion in commit `455f2fcbca4fae3bc4e99f4f978fa1f9ee4c37e8`. Its CI run is https://github.com/KBRDevUz/LumiMini/actions/runs/51327803909 and must be checked before calling the latest branch head green.


### Latest branch-head verification

- Latest tested code commit before this documentation-only update: `455f2fcbca4fae3bc4e99f4f978fa1f9ee4c37e8`.
- GitHub Actions: https://github.com/KBRDevUz/LumiMini/actions/runs/51327834763
- Result: **13 tests / 34 assertions — passed**.
- This run includes the API multi-turn history test: the second user request is asserted to receive the previous user and assistant turns in the model input.
- The documentation update itself is commit `f38dc0dca5d99df5b74c35655e5da857cc7c0ec7`; its own Actions run was still completing at the time this entry was written. The `composer test` step for that run had already completed successfully.
- CI green proves repository tests pass. It does not prove a real model server has been configured or that live neural inference has been tested.
