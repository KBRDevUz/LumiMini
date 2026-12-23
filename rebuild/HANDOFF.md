## 4. Self-hosted inference direction

The project requirement is that Lumi Mini's AI engine be under the project's control, not merely a wrapper around a third-party hosted AI API. The OpenAI-compatible protocol is only the HTTP request/response format.

The intended first deployment path is:
- PHP application on shared hosting (2.5 GB RAM / 5 GB disk).
- A separate Linux inference host for model weights and generation.
- llama.cpp server as the initial GGUF runtime.
- A model selected and licensed by the project owner.
- Private network or authenticated HTTPS reverse proxy between PHP and inference.

See `inference/README.md` and `inference/llama.cpp/README.md`. The PHP host must not load model weights. The separate inference host's RAM/VRAM must be sized for the actual model and context window.

A self-hosted base model is not automatically a Lumi-owned trained model. A truly Lumi-trained/fine-tuned model needs a separate data provenance, training, evaluation, and licensing plan. Do not claim that the initial downloaded GGUF is trained by Lumi.

## 5. Inference protocol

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

## 6. Environment configuration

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

## 7. Verification facts

The adapter tests use a fake HTTP transport. They prove local request construction and response parsing only. They do **not** prove that:
- a live endpoint exists;
- a real model is downloaded or running;
- the target shared host can reach the model server;
- the model produces high-quality answers;
- the complete deployed chat loop has been smoke-tested.

Do not claim “AI works” until a real endpoint returns a non-empty answer and the API response reports `mode: "model"`.

A previous GitHub Actions run failed because `OrchestratorTest` expected the phrase "does not yet" while the actual explicit limitation message said "cannot yet". The test has been corrected to assert the current intended contract. The first new branch run passed: PHPUnit 11.5.58, 11 tests, 28 assertions. Later hardening added one more malformed-payload test and URL validation; check the latest Actions run before treating the current branch as green.

## 8. Immediate next steps

1. Inspect all changed files and the branch diff. Check for PHP syntax and type issues.
2. Confirm the latest GitHub Actions run on `feature/real-inference-phase2`; inspect logs, fix every failure, and rerun until green.
3. If CI fails, use exact log evidence; do not change assertions merely to hide broken behavior.
4. Select a GGUF model and record its exact Hugging Face repository, file name, quantization, checksum, license, and measured RAM/VRAM usage.
5. Deploy llama.cpp server on a separate Linux inference host. Do not deploy weights to the PHP shared host.
6. Configure private endpoint and optional credentials in hosting environment secrets.
7. Run the live checklist in `docs/development/REAL-INFERENCE.md` and `inference/llama.cpp/README.md`.
8. Verify a follow-up message receives prior conversation context.
9. Verify stopping the inference server causes `503 inference_unavailable`, never a canned fake answer.
10. Update this folder with exact CI run URL, commit SHA, live endpoint test result (without disclosing secrets), and remaining limitations.
11. Open/refresh a pull request to `main`; do not force-push or overwrite the default branch.

## 9. Current blocker

A GGUF model, live inference host, and model identifier have not been selected/deployed. Without these, no agent can honestly demonstrate a real model response from the running application. The code is prepared for a compatible self-hosted endpoint, but live inference remains pending model selection, host deployment, and end-to-end testing.