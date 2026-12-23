# Facts, architecture, rules, and capability

## Architecture

Client -> PHP API (auth, validation, SQLite, context, orchestration) -> authenticated JSON over HTTPS -> Python FastAPI -> llama.cpp -> local GGUF model.

## Added in this branch

- PHP inference-provider abstraction and HTTP client.
- PHP passes conversation history to Python.
- Missing configuration, network failure, non-200 status, invalid JSON, and empty output are treated as inference-unavailable failures.
- FastAPI provides authenticated POST /v1/generate and GET /health.
- Python lazy-loads a local GGUF model with llama-cpp-python.
- Tests cover readiness, auth, mocked generation, and missing-model response.
- No hosted AI provider is required.

## Not implemented or not proven

- No model weights are committed or fetched.
- No real GGUF model has been loaded in CI.
- No live PHP-to-Python deployment has been run in this connector session.
- Uzbek quality, throughput, RAM, latency, and model response quality remain unverified.
- Streaming, embeddings, fine-tuning, custom tokenizer training, multi-model routing, rate limiting, and production observability remain future work.
- Mocked model tests verify only the API contract.

## Security

Use HTTPS across networks, unique 32+ character service tokens, private networking where possible, no prompt/secret logging, bounded context/tokens/timeouts/concurrency, and never execute model output. Verify model licenses before deployment.

## Model facts

GGUF is a file format, not a model. llama.cpp is an inference runtime. A compatible instruct/chat GGUF model is required. Hardware requirements depend on parameter count, quantization, context, and concurrency.
