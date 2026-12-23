# Next steps

Read [AGENT-HANDOFF.md](AGENT-HANDOFF.md) first for agent ownership, access limits and coordination rules.

## Completed in repository code (verify latest CI)

- [x] Add `ChatModel` and an OpenAI-compatible chat-completions adapter.
- [x] Add a PHP-native HTTP transport with TLS verification and timeouts.
- [x] Add optional `LUMI_INFERENCE_URL`, `LUMI_INFERENCE_MODEL`, `LUMI_INFERENCE_API_KEY` and `LUMI_INFERENCE_TIMEOUT` configuration.
- [x] Wire configured model generation into `Orchestrator` and the PHP API.
- [x] Pass prior conversation turns into the model request.
- [x] Keep explicit `rule_based` mode when no model is configured.
- [x] Return a controlled `503 inference_unavailable` on typed provider failures instead of pretending a rule-based answer is generated.
- [x] Add provider/orchestration tests and document the live acceptance gate.
- [x] Add agent coordination and handoff instructions.

## Immediate repository-side tasks (ChatGPT / any repo agent)

1. Check the latest GitHub Actions run for this branch after the latest commits.
2. Fix any PHP syntax, namespace, type or test failures; do not assume old green CI covers new commits.
3. Extend API tests to verify generated model mode, provider outage behavior and multi-turn history.
4. Review all provider error paths and ensure they never leak credentials or upstream response bodies.
5. Keep this file and `WORKLOG.md` current with exact commit and CI evidence.

## Requires user or agent with terminal access

1. Select a suitable instruct GGUF model for the target hardware and memory budget.
2. Start llama.cpp server with an OpenAI-compatible `/v1/chat/completions` endpoint on a machine/server that remains online.
3. Record the exact model identifier/file, llama.cpp version, context size and endpoint route. Never commit model weights.
4. Ensure the PHP host can reach the endpoint over private networking or secured HTTPS. A model server on the user's PC at `localhost` is not reachable from remote shared hosting.
5. Set inference environment variables using the hosting provider's private environment/secret settings. Never commit API keys.
6. Verify connectivity and execute the real acceptance prompt through the deployed `POST /v1/chat` endpoint.
7. Test a follow-up turn with the same conversation ID and a deliberate model-server outage.

## Live acceptance gate

A real model is verified only after all of the following are recorded:
- exact model name/revision and inference server version;
- deployed PHP endpoint and HTTP status (do not publish secret URLs);
- prompt and non-sensitive response excerpt;
- response `mode` equals `openai_compatible`;
- follow-up request demonstrates prior turns are included;
- outage test returns a controlled error without a fake AI answer.

Unit tests with fake objects and a passing GitHub Actions workflow do not satisfy this gate.

## Later engineering improvements

- Context token budgeting (message count alone does not guarantee the context window is respected).
- Streaming responses (SSE) after non-streaming inference is stable.
- Rate limiting, quotas and token usage accounting.
- Provider capability/readiness checks and observability.
- Uzbek and English answer-quality evaluation.
- Additional compatible response formats where needed.
- Prompt-injection defenses before enabling tools or external actions.
