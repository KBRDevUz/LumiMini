# Architecture — current implementation

## Request path

`public/index.php` loads Composer autoloading, handles the liveness endpoint, reads environment configuration, opens SQLite, constructs the optional model adapter, and dispatches to `ApiKernel`.

For chat requests:

1. `ApiKernel` validates route, bearer token and JSON request.
2. `Config` maps the bearer token to a trusted internal user ID.
3. `ConversationStore` loads recent messages for that user and conversation.
4. `ContextBuilder` shapes history as role/content messages.
5. `Orchestrator` prepends the system prompt and passes history plus the latest user message to `ChatModel` when configured.
6. `OpenAiCompatibleChatModel` sends a non-streaming JSON request to `/chat/completions`.
7. The response text is validated and the user/assistant exchange is persisted transactionally.
8. The API returns JSON including `mode` (`model` or `rule_based`).

## Inference adapter contract

The interface is `php/Cognitive/ChatModel.php`:

- Input: ordered messages with roles `system`, `user`, or `assistant`.
- Output: a non-empty string.
- Failures should raise an inference-specific exception; never silently fabricate a model response.

The current adapter is `php/Cognitive/OpenAiCompatibleChatModel.php`. It sends:
- `model`
- `messages`
- `stream: false`

It reads `choices[0].message.content`, checks HTTP status, limits response body size, and rejects invalid JSON or empty content.

## Environment variables

- `LUMI_API_TOKENS`: JSON array of token/user_id mappings; use unique random secrets (32+ chars).
- `LUMI_DATABASE_PATH`: private absolute SQLite path outside the public document root.
- `LUMI_MAX_MESSAGE_LENGTH`: max user message bytes.
- `LUMI_CONTEXT_MESSAGE_LIMIT`: retrieved history count.
- `LUMI_INFERENCE_BASE_URL`: base URL of OpenAI-compatible service; adapter appends `/chat/completions`.
- `LUMI_INFERENCE_MODEL`: model identifier required when base URL is configured.
- `LUMI_INFERENCE_API_KEY`: optional bearer credential for the inference endpoint.
- `LUMI_INFERENCE_TIMEOUT_SECONDS`: bounded request timeout.
- `LUMI_SYSTEM_PROMPT`: optional system instruction.

## Architectural distinction

PHP is the application/API layer. A remote inference server may be implemented separately (for example, Python plus an inference runtime), but no such server is proven present by the files inspected in this branch. Keep that service behind the ChatModel HTTP contract. Avoid coupling the PHP application to one model vendor or one inference engine.
