# Next steps for the next engineering agent

## Immediate tasks

1. Finish wiring `ChatModel` and `OpenAICompatibleChatModel` into configuration, `Orchestrator`, and `ApiKernel`.
2. Add environment variables:
   - `LUMI_INFERENCE_URL` — full OpenAI-compatible chat-completions URL.
   - `LUMI_INFERENCE_MODEL` — model identifier expected by the endpoint.
   - `LUMI_INFERENCE_API_KEY` — optional; keep it in host secrets.
   - `LUMI_INFERENCE_TIMEOUT` — positive seconds, default 45.
3. Pass prior conversation turns into model messages, then append the current user message. Bound history by the configured context limit.
4. When inference is not configured, return an explicit `rule_based` mode. When configured but unavailable or malformed, return a controlled service error; never silently claim that a rules response is AI.
5. Add unit tests with a fake `ChatModel` for generated answer selection, history ordering and upstream failure handling.
6. Add integration tests against a local compatible model server when available.
7. Update `docs/api/http-api.md`, `docs/phase-1-status.md` and deployment documentation with configuration and response modes.
8. Run Composer install and PHPUnit under PHP 8.2 with PDO SQLite; fix every failure.
9. Deploy or start a real inference server, configure secrets, then run the real end-to-end acceptance prompt described in `TEST-PLAN.md`.
10. Record the exact model name, server version, test date, prompt, HTTP status and response excerpt in the test report. Do not record secrets.

## Suggested local llama.cpp arrangement

Run a llama.cpp server on a separate Linux host or local machine with its OpenAI-compatible chat completions endpoint. Configure the PHP host to reach that endpoint over a private network or HTTPS tunnel. Do not attempt to load multi-gigabyte model weights into ordinary shared hosting. Confirm the model's chat template and context window before selecting it.

## Completion gate

Do not mark the task complete until:
- CI is green;
- a real inference endpoint has been configured;
- a real prompt produces a non-empty model-generated response through the public PHP API;
- a second request demonstrates conversation history is supplied;
- a provider outage produces a controlled error and does not fall back while claiming neural mode.
