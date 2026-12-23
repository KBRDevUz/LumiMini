# Lumi Mini — engineering handoff

Last reviewed: 2026-12-23  
Repository: https://github.com/KBRDevUz/LumiMini  
Working branch for this increment: `feature/real-inference-phase2`

## 1. Objective

Continue from the existing PHP-first core and make Lumi Mini capable of receiving genuine generated text from a separately hosted language model. Do not confuse deterministic PHP responses with AI inference.

## 2. Verified repository facts before this increment

- Default branch: `main`.
- Project runtime: PHP 8.2+.
- Composer PSR-4 namespace: `LumiMini\\` mapped to `php/`.
- Database: SQLite via PDO SQLite.
- Test framework: PHPUnit 11.
- The core has no Python runtime dependency.
- Existing API: `GET /health`, authenticated `POST /v1/chat`.
- Bearer tokens map server-side to user IDs; conversation queries are user-scoped.
- Existing conversation store persists user/assistant exchanges transactionally.
- Existing inference did not exist: `Orchestrator` returned fixed strings.
- README specifies Python as a secondary remote service only; PHP owns the app lifecycle.
- No model weights, live inference URL, or real API credentials are stored in the repository.
- The current repository license is proprietary/view-only, not an open-source license.

## 3. Changes made in this increment

### New PHP files

- `php/Cognitive/ChatModel.php` — provider-neutral chat model interface.
- `php/Cognitive/InferenceException.php` — explicit inference failure type.
- `php/Cognitive/OpenAiCompatibleChatModel.php` — sends chat-completion requests and parses generated assistant text.
- `php/Runtime/HttpTransport.php` — injectable HTTP transport interface.
- `php/Runtime/StreamHttpTransport.php` — native PHP stream-based HTTP POST implementation; no cURL dependency.

### Updated PHP files

- `php/Runtime/Config.php` — adds inference URL, model ID, optional API key, timeout, and system prompt environment settings.
- `php/Cognitive/Orchestrator.php` — passes system instruction, prior conversation history, and current message to a configured model; returns `mode: model` only when the model returns text. Retains explicit rule-based mode when no model is configured.
- `php/API/ApiKernel.php` — passes retrieved history into orchestration and returns HTTP 503 `inference_unavailable` when configured inference fails.
- `public/index.php` — builds the model adapter from server environment configuration.

### Tests and documentation

- `tests/php/OpenAiCompatibleChatModelTest.php` — tests endpoint URL, auth header, model ID, message payload, timeout, parsing, HTTP error, and empty content with a fake transport.
- `tests/php/OrchestratorTest.php` — tests explicit rule-based mode and model/history orchestration. Also fixes an existing stale test expectation that caused the prior GitHub Actions run to fail.
- `.env.example` — documents optional inference environment variables.
- `docs/development/REAL-INFERENCE.md` — endpoint protocol, setup, security, and live verification checklist.
- `docs/api/http-api.md`, `docs/deployment/shared-hosting.md`, `docs/phase-1-status.md`, and `readme.md` — updated to describe the new boundary and verified limitations.
- This `rebuild/` folder — handoff, rules, and status.

## 4. Inference protocol

Configure an inference server exposing:

`POST {LUMI_INFERENCE_BASE_URL}/chat/completions`

The base URL should end with `/v1`. Request body shape:

```json
{
  "model": "configured-model-id",
  "messages": [
    {"role": "system", "content": "system instruction"},
    {"role": "user", "content": "user message"}
  ],
  "stream": false
}
```

Expected response shape:

```json
{
  "choices": [
    {
      "message": {
        "role": "assistant",
        "content": "real generated response"
      }
    }
  ]
}
```

The adapter is intended for compatible self-hosted servers such as llama.cpp server, vLLM, or Ollama's OpenAI-compatible API. Verify compatibility with the exact server version. PHP sends the request; the separate model server loads the weights and performs inference.

## 5. Environment configuration

Server-side only:

- `LUMI_INFERENCE_BASE_URL` — required to enable inference; absolute URL ending in `/v1`.
- `LUMI_INFERENCE_MODEL` — required when base URL is set; exact server model identifier.
- `LUMI_INFERENCE_API_KEY` — optional; never commit it.
- `LUMI_INFERENCE_TIMEOUT_SECONDS` — default 45, maximum 120.
- `LUMI_SYSTEM_PROMPT` — optional system prompt.

Existing settings remain:
- `LUMI_API_TOKENS`
- `LUMI_DATABASE_PATH`
- `LUMI_MAX_MESSAGE_LENGTH`
- `LUMI_CONTEXT_MESSAGE_LIMIT`

## 6. Verification facts

The adapter tests use a fake HTTP transport. They prove local request construction and response parsing only. They do **not** prove that:
- a live endpoint exists;
- a real model is downloaded or running;
- the target shared host can reach the model server;
- the model produces high-quality answers;
- the complete deployed chat loop has been smoke-tested.

Do not claim “AI works” until a real endpoint returns a non-empty answer and the API response reports `mode: "model"`.

A previous GitHub Actions run failed because `OrchestratorTest` expected the phrase "does not yet" while the actual explicit limitation message said "cannot yet". The test has been corrected to assert the current intended contract. Confirm the new branch's Actions run before reporting CI green.

## 7. Immediate next steps

1. Inspect all changed files and the branch diff. Check for PHP syntax and type issues.
2. Wait for GitHub Actions on `feature/real-inference-phase2`; inspect logs, fix every failure, and rerun until green.
3. If CI fails, use exact log evidence; do not change assertions merely to hide broken behavior.
4. Get a real model endpoint and exact model ID from the project owner. If self-hosting, choose hardware and model size based on actual available RAM/VRAM.
5. Configure endpoint secrets outside Git.
6. Run the live checklist in `docs/development/REAL-INFERENCE.md`.
7. Verify a follow-up message receives prior conversation context.
8. Verify stopping the inference server causes `503 inference_unavailable`, never a canned fake answer.
9. Update this folder with exact CI run URL, commit SHA, live endpoint test result (without disclosing secrets), and remaining limitations.
10. Open a pull request to `main`; do not force-push or overwrite the default branch.

## 8. Current blocker

A live model endpoint and model identifier have not been supplied or deployed. Without these, no agent can honestly demonstrate a real model response from the running application. The code is prepared for a compatible endpoint, but live inference remains pending configuration and end-to-end testing.
