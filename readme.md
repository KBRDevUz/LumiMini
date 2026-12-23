# LUMI MINI — MASTER ENGINEERING SPECIFICATION

## Project identity

- Name: Lumi Mini
- Type: PHP-first conversational engine with optional self-hosted neural inference
- Primary language: PHP 8.2+
- Secondary language: Python 3.12+ for independent computational services only
- Primary infrastructure: shared hosting
- Model infrastructure: separate private inference server
- Repository: https://github.com/KBRDevUz/LumiMini

## Architecture rules

PHP owns the application lifecycle, HTTP API, authentication, orchestration, context, memory, safety validation, configuration, and persistence. Do not migrate the core to Python or require Python on shared hosting.

Neural inference runs behind a documented HTTP interface on separate infrastructure. The current adapter speaks the OpenAI-compatible `POST /v1/chat/completions` protocol and can connect to compatible self-hosted servers such as llama.cpp server, vLLM, or Ollama. The exact server and model must be configured and verified; none is bundled or assumed to exist.

Do not claim that deterministic routing is AI generation. The API reports `mode: "model"` only when a configured model server returns non-empty text. Without inference configuration, the core reports `mode: "rule_based"`. If the configured inference service fails, return `503 inference_unavailable` rather than pretending a canned response came from a model.

## PHP core

PHP modules own:

- Request handling and API gateway
- Bearer-token authentication and user isolation
- Cognitive orchestration and intent classification
- Context construction and conversation history
- SQLite persistence
- Input/output validation
- Configuration and HTTP model adapter

Use strict types, PSR-4 autoloading, dependency injection where useful, and small interfaces for external services. Avoid unnecessary frameworks and dependencies.

## Model/inference boundary

The PHP application sends a system instruction, bounded prior conversation turns, and the latest user message to a separately deployed model server. The inference server owns model loading and token generation.

Keep the inference contract provider-neutral. Do not put provider secrets in source code or browser clients. Use HTTPS on public networks, request timeouts, bounded responses, explicit error handling, and tests with fake transports.

The current adapter is synchronous and non-streaming. Streaming, tool execution, retrieval-augmented generation, embeddings, model training, and multi-model routing are not implemented.

## Memory and context

SQLite is the primary shared-hosting-compatible store. Conversation queries must always be scoped by authenticated user ID and conversation ID. Persist user/assistant pairs transactionally. The context window is bounded by `LUMI_CONTEXT_MESSAGE_LIMIT`.

## Safety and operations

Input/output validation is not a complete moderation system. Do not silently destroy ordinary conversation or legitimate technical discussion. Do not execute arbitrary user-provided tools or commands. Keep credentials and runtime databases outside the public document root.

## Resource constraints

Target shared hosting:
- Approximately 2.5 GB RAM
- Approximately 5 GB disk
- PHP 8.2+ and PDO SQLite
- No guaranteed Python, GPU, or long-running worker

Do not load neural model weights on shared hosting. Run inference on separately provisioned infrastructure. Vercel serverless must not be assumed to support permanent model processes or unrestricted background execution.

## Development standards

- PHP 8.2+
- Python 3.12+ only for optional remote services
- SQLite
- PHPUnit 11
- GitHub Actions
- Separate dependency management for PHP and Python
- No secrets or model weights in Git

Before changing code, inspect the repository and current branch. Work incrementally, add tests, run CI, and document verified results separately from assumptions.

## Project structure

```text
lumi-mini/
  php/
    API/
    Cognitive/
    Context/
    Memory/
    Router/
    Runtime/
    Safety/
  public/
  tests/php/
  docs/
    api/
    deployment/
    development/
  rebuild/
  .github/workflows/
  composer.json
  readme.md
```

## Roadmap

1. PHP Core and authenticated API.
2. Context-aware model adapter and reliable persistence.
3. Live self-hosted inference deployment and end-to-end verification.
4. Python microservices for optional computational workloads.
5. Model adapters, evaluation, quantization, and optimization.
6. Retrieval, tools, streaming, and advanced capabilities only after their requirements are defined.
7. Production hardening, monitoring, privacy, and retention.

## Agent rules

1. Inspect the repository before implementing.
2. Keep PHP as the primary application runtime.
3. Keep model inference separately deployable.
4. Do not invent an endpoint, model, credential, test result, or feature.
5. Distinguish unit tests with mocks from live model verification.
6. Never silently fall back from a failed model call to a canned answer.
7. Preserve user isolation and never log bearer tokens or message content.
8. Update documentation and rebuild handoff notes after meaningful changes.
9. Respect the proprietary license and do not change licensing terms without explicit authorization.

## Current implementation status

The PHP core, SQLite conversation store, API, and OpenAI-compatible model adapter are implemented. The adapter and orchestration have unit tests using a fake HTTP transport. This does **not** prove a live model is reachable or that any particular model produces good answers. A model endpoint, model identifier, and optional API key must be configured before a real live response can be verified.

See:
- [Phase 1 status](docs/phase-1-status.md)
- [HTTP API](docs/api/http-api.md)
- [Shared hosting deployment](docs/deployment/shared-hosting.md)
- [Real inference setup](docs/development/REAL-INFERENCE.md)
- [Other-agent handoff](rebuild/HANDOFF.md)

## License

This repository currently uses the proprietary, view-only terms in [LICENSE](LICENSE). It is not open source. Viewing is permitted; operational use, execution, modification, redistribution, and other use require prior written permission. A license cannot technically prevent people from accessing or copying publicly visible source code.
