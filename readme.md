# LUMI MINI — MASTER ENGINEERING SPECIFICATION

Lumi Mini is PHP-first. PHP owns the public API, authentication, SQLite conversation storage, context assembly, orchestration, validation, and configuration. Python remains an optional independent compute service.

## Inference architecture

Two self-hosted inference transports are supported:

1. Preferred direct route: PHP -> self-hosted llama.cpp OpenAI-compatible server -> local GGUF model.
2. Optional Python route: PHP -> FastAPI -> llama-cpp-python -> local GGUF model.

Both implement the same PHP InferenceProvider interface. Configure LUMI_INFERENCE_BASE_URL and LUMI_INFERENCE_MODEL together to select direct llama.cpp. Otherwise the existing Python provider is used. Model weights run on a separate inference host, not on constrained PHP shared hosting.

Do not make commercial AI APIs mandatory. Third-party open-weight models remain their authors' weights; self-hosting Qwen is not Lumi training or ownership. Future Lumi-owned training is a separate research effort.

## Verification status

A real GGUF model returned 42 through the PHP API in GitHub Actions run https://github.com/KBRDevUz/LumiMini/actions/runs/51328189282. This verifies inference on a temporary CI runner only; production inference is not deployed. See docs/development/REAL-INFERENCE.md, inference/llama.cpp/README.md, and rebuild/HANDOFF.md.

## Development standards

PHP 8.2+, Python 3.12+ where needed, FastAPI, SQLite, PHPUnit, Pytest, and GitHub Actions. Never commit model weights, credentials, or .env secrets. Distinguish model output from rule-based output and return 503 when configured inference fails.