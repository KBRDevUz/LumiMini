# Lumi Mini — rebuild handoff

This directory is the handoff for the next AI/developer agent. Read README, FACTS, NEXT_STEPS, and TEST_LOG before changing implementation.

## Verified repository facts

- PHP is the primary application and owns the public API, authentication, SQLite conversation storage, context retrieval, and orchestration.
- Python is a separately deployed compute/inference service. Do not migrate the PHP core to Python.
- The original PHP-only implementation was deterministic/rule-based; it was not an LLM.
- Model weights are not stored in Git. A local GGUF file must be configured on the inference host.
- Shared hosting can keep serving PHP health checks without Python. Chat generation requires the remote model service.

## Non-negotiable rules

1. Never fabricate an answer or label rule-based output as LLM output.
2. If inference is unavailable, return an explicit service error; do not silently substitute canned text.
3. Do not make an external commercial AI API mandatory.
4. Keep secrets, .env files, tokens, and model weights out of Git.
5. Keep PHP primary and Python independently deployable.
6. Pass authenticated conversation history to inference.
7. Validate payloads; never execute user-provided code or shell commands.
8. Add tests and update docs for every behavior change.
9. Never claim end-to-end model quality until a real GGUF model is loaded and tested.
10. Measure RAM, context, speed, and concurrency on the actual host.

## Added in this rebuild

- PHP inference abstraction and authenticated Python HTTP client.
- FastAPI service with local llama.cpp GGUF inference.
- Python API contract tests.
- Facts, remaining work, and test evidence documents under rebuild/.

## Testing truth

CI can test PHP and the Python HTTP contract without model weights. That does not prove useful real-model answers. Live validation needs a licensed GGUF file, adequate RAM, configured secrets, and a live smoke test. Record model, checksum, quantization, RAM, latency, and prompt/response in TEST_LOG.md.
