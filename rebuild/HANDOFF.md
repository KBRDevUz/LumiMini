## 7. Verification facts

The adapter tests use a fake HTTP transport. They prove local request construction and response parsing only. They do **not** prove that:
- a live endpoint exists;
- a real model is downloaded or running;
- the target shared host can reach the model server;
- the model produces high-quality answers;
- the complete deployed chat loop has been smoke-tested.

Do not claim “AI works” until a real endpoint returns a non-empty answer and the API response reports `mode: "model"`.

Latest branch CI passed: [run 51327884136](https://github.com/KBRDevUz/LumiMini/actions/runs/51327884136), commit `3581a69ed82b576af636d4b5ebb5fd58bb617937`, PHP 8.2.37, PHPUnit 11.5.58, **14 tests / 32 assertions**. This is still mocked adapter/API testing, not live model inference.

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
