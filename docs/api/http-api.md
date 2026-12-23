# HTTP API

All responses are JSON with Cache-Control: no-store.

## GET /health

Returns 200 and {"status":"ok","engine":"lumi-mini-php-core"}. This is a PHP liveness check only; it does not prove that the remote model is ready.

## POST /v1/chat

Requires Authorization: Bearer <token> and Content-Type: application/json.

Request:

    {"message":"Hello","conversation_id":"optional-client-chosen-id"}

The message is required, trimmed, valid UTF-8, and limited by LUMI_MAX_MESSAGE_LENGTH (default 4,000 bytes). Optional conversation_id must contain 1–64 ASCII letters, digits, underscores, or hyphens. When omitted, an opaque ID is generated.

Successful response:

    {
      "conversation_id": "generated-or-provided-id",
      "intent": "general_message",
      "mode": "llama_cpp",
      "response": "Generated model answer",
      "context_messages": 0
    }

PHP loads prior messages for the authenticated user/conversation and sends them plus the current user message to the Python inference service. The Python service uses a local GGUF model through llama.cpp. The model is not included in this repository.

Errors: 400 invalid_json/invalid_conversation_id, 401 unauthorized, 404 not_found, 413 payload_too_large, 422 invalid_request, 503 inference_unavailable/service_unavailable, 500 internal_error. Failed inference is not replaced by a canned answer and the failed exchange is not persisted.

## Python service contract

PHP sends POST {LUMI_INFERENCE_URL}/v1/generate with Authorization: Bearer <LUMI_INFERENCE_TOKEN> and JSON {"messages":[{"role":"user","content":"..."}]}. Python returns {"response":"...","model":"local-gguf"}. Python GET /health reports model readiness.

Configure LUMI_INFERENCE_URL, LUMI_INFERENCE_TOKEN (32+ random characters), and LUMI_INFERENCE_TIMEOUT on PHP hosting. Configure LUMI_MODEL_PATH and the same LUMI_INFERENCE_TOKEN on the Python host. Use HTTPS and private networking where possible.

## Authentication and isolation

LUMI_API_TOKENS is a JSON array of token/user_id entries. User identity is resolved only from server-side mapping. Conversation reads are filtered by user ID and conversation ID. The Python service token is a separate service-to-service credential. Never expose either token to clients or commit real secrets.

## Honest capability boundary

The Python API and llama.cpp adapter are implemented, but actual generation requires an existing compatible GGUF model file on the inference host. Tests that mock the model prove the HTTP contract only, not model quality or end-to-end deployment.
