# Phase 1 implementation status

The repository contains a PHP 8.2+ front controller and PSR-4 modules for configuration, request routing, deterministic intent classification, response orchestration, bounded input/output validation, context retrieval, and SQLite conversation persistence.

The API supports public liveness and authenticated chat. User identity comes only from configured server-side bearer-token mappings. Conversation reads are scoped to the resolved user and conversation, and each user/assistant exchange is stored transactionally.

## Optional inference adapter

A PHP-native HTTP adapter can call an OpenAI-compatible chat-completions endpoint. It is optional and can connect to a llama.cpp server or another compatible inference service. PHP remains responsible for API handling, authentication, orchestration, context and memory. Model inference can run on a separate machine; Python is not required by the primary shared-hosting application.

The adapter is not itself a language model. Real neural generation requires a running compatible inference server, a loaded model, and server-side environment configuration. Without those, the application remains in explicitly labelled `rule_based` mode. When a configured endpoint fails, the API returns a controlled 503 instead of pretending a rule-based response is neural output.

## Explicit limitations and verification required

- Live inference has not been proven merely by unit tests or by adding the adapter.
- The target shared host's outbound network policy, TLS behavior and timeout handling must be verified.
- No model weights, model-serving process, account/token-management workflow, advanced moderation classifier or arbitrary tool execution is included.
- SQLite availability and performance must be verified on the target shared-host plan.

See `rebuild/CURRENT-STATE.md`, `rebuild/NEXT-STEPS.md` and `rebuild/TEST-PLAN.md` for agent handoff and the live acceptance gate.
