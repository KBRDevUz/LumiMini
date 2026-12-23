# Lumi Mini integration handoff

PHP remains the primary application. The existing Python FastAPI inference path is retained as an optional provider. The direct PHP-to-llama.cpp adapter implements the same InferenceProvider interface. Configure LUMI_INFERENCE_BASE_URL and LUMI_INFERENCE_MODEL together to select direct inference; otherwise the existing Python provider is used.

Both paths use the same model mode and HTTP 503 outage behavior. Never silently fall back to canned answers. Keep secrets and GGUF weights out of Git. Do not claim production deployment until tested on the actual host.

A real GGUF model returned 42 through the PHP API in GitHub Actions run https://github.com/KBRDevUz/LumiMini/actions/runs/51328189282. This ran on an ephemeral runner, not production. Qwen base weights are not Lumi-trained weights.

Remaining: rerun PHP and Python tests on the integrated branch; confirm multi-turn live smoke; test both provider outage paths; deploy on a separate Linux inference host; measure Uzbek quality, RAM, latency, and concurrency.