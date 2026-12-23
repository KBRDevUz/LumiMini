# Lumi Mini Python inference service

This service runs a local GGUF language model through llama.cpp. It does not call hosted AI providers.

## Install

Use Python 3.11+ (project target: Python 3.12).

    python -m venv .venv
    # Windows: .venv\Scripts\activate
    # Linux/macOS: source .venv/bin/activate
    pip install -r requirements-inference.txt

Set LUMI_INFERENCE_TOKEN to a random secret of at least 32 characters and LUMI_MODEL_PATH to an existing GGUF model file. Never commit real secrets or model weights.

Run from this directory:

    uvicorn lumi_inference.main:app --host 127.0.0.1 --port 8001

GET /health reports model readiness. POST /v1/generate requires a Bearer token. The first request lazily loads the model.

## Hardware and model constraints

GGUF is a model-file format, not a model. Download a compatible instruct/chat model separately and check its license. RAM depends on model size, quantization, context length, and concurrency. Do not assume a small shared-hosting plan can run inference. Use a separate Linux host/container with adequate RAM. Automated tests use a fake engine and do not prove real model quality. A real smoke test requires a model file and running service.
