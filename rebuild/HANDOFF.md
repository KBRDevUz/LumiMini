## 7. Verification facts

The adapter tests use a fake HTTP transport for deterministic unit tests. They prove request construction and response parsing.

A separate real-model smoke test has now passed:
- Workflow: https://github.com/KBRDevUz/LumiMini/actions/runs/51328189282
- Runtime: official llama.cpp server Docker image.
- Model: `Qwen/Qwen2.5-1.5B-Instruct-GGUF:Q4_K_M`.
- Prompt: `What is 19 + 23? Reply with only the number.`
- PHP API response mode: `model`.
- Actual model output: `42`.
- Result: **PASS**.

This is genuine inference from a GGUF model, not a mocked answer. The model ran on a temporary GitHub Actions runner, not on the user's production host. It proves the PHP adapter and API can communicate with a real llama.cpp server. It does not prove production networking, persistent hosting, Uzbek quality, or throughput.

The model card reports Apache 2.0 and approximately 1.12 GB for Q4_K_M. The base weights are Qwen's; self-hosting is not the same as Lumi training or owning the base model.

A second live test is now being added to send a follow-up message with the same conversation ID and verify the model uses stored history. Do not mark multi-turn live context passed until that workflow run completes successfully.

## 8. Immediate next steps

1. Confirm the new multi-turn live inference smoke workflow passes; inspect logs for both responses and `context_messages >= 2`.
2. If it fails, debug the actual model/context behavior; do not replace the real call with a mock.
3. Choose the production inference topology after reviewing `rebuild/PARALLEL-BRANCHES.md`.
4. Select a production GGUF model and record its exact Hugging Face repository, file name, quantization, checksum, license, and measured RAM/VRAM usage.
5. Deploy llama.cpp server on a separate Linux inference host. Do not deploy weights to the PHP shared host.
6. Configure private endpoint and optional credentials in hosting environment secrets.
7. Run the live checklist in `docs/development/REAL-INFERENCE.md` and `inference/llama.cpp/README.md`.
8. Verify a follow-up message receives prior conversation context in production.
9. Verify stopping the inference server causes `503 inference_unavailable`, never a canned fake answer.
10. Update this folder with exact CI run URL, commit SHA, live endpoint test result (without disclosing secrets), and remaining limitations.
11. Do not merge duplicate inference branches blindly or force-push `main`.
