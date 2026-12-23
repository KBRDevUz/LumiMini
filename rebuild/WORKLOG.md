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
