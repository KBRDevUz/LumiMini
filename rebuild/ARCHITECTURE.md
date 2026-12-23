# Architecture — current rebuild branch

## Application request path

`public/index.php` loads Composer autoloading, handles liveness, reads environment configuration, chooses a persistence backend, constructs the optional model adapter, and dispatches to `ApiKernel`.

For chat requests:

1. `ApiKernel` validates route, bearer token and JSON request.
2. `Config` maps the bearer token to a trusted internal user ID.
3. `ConversationRepository` supplies recent messages for that user and conversation.
4. `ContextBuilder` shapes history as role/content messages.
5. `Orchestrator` prepends the system prompt and passes history plus the latest user message to `ChatModel` when configured.
6. `OpenAiCompatibleChatModel` sends a non-streaming JSON request to `/chat/completions`.
7. The response text is validated and the user/assistant exchange is persisted transactionally.
8. The API returns JSON including `mode` (`model` or `rule_based`).

## Persistence layer

The current branch contains a `ConversationRepository` abstraction and two implementations:

- `ConversationStore`: SQLite implementation for local/non-Vercel environments. Requires PDO SQLite at runtime.
- `PostgresConversationStore`: PostgreSQL implementation. It creates the `messages` table and index if missing; it uses transactions for each user/assistant exchange.

`public/index.php` selects PostgreSQL when `LUMI_DATABASE_DSN` starts with `pgsql:`. If no DSN is set, it uses SQLite, except when `VERCEL=1`, where startup fails closed rather than using ephemeral local storage.

Important: the PostgreSQL adapter currently performs table creation in its constructor. A versioned migration system, rollback procedure and production backup/restore runbook have not been verified.

## Inference adapter contract

The interface is `php/Cognitive/ChatModel.php`:

- Input: ordered messages with roles `system`, `user`, or `assistant`.
- Output: a non-empty string.
- Failures raise `InferenceException`; the API returns a controlled `503 inference_unavailable` rather than fabricating a model answer.

The adapter is `php/Cognitive/OpenAiCompatibleChatModel.php`. It sends:
- `model`
- `messages`
- `stream: false`

It reads `choices[0].message.content`, checks HTTP status, limits response body size to 64 KiB, and rejects invalid JSON or empty content. `StreamHttpTransport` reads at most 65,537 bytes (one byte beyond the accepted limit) so a remote endpoint cannot force unbounded response buffering.

## Environment variables

- `LUMI_API_TOKENS`: JSON array of token/user_id mappings; use unique random secrets (32+ chars).
- `LUMI_DATABASE_DSN`: PostgreSQL PDO DSN when using PostgreSQL.
- `LUMI_DATABASE_USER`, `LUMI_DATABASE_PASSWORD`: database credentials.
- `LUMI_DATABASE_PATH`: private absolute SQLite path for local/non-Vercel fallback.
- `LUMI_MAX_MESSAGE_LENGTH`: max user message bytes.
- `LUMI_CONTEXT_MESSAGE_LIMIT`: retrieved history count.
- `LUMI_INFERENCE_BASE_URL`: base URL of OpenAI-compatible service; adapter appends `/chat/completions`.
- `LUMI_INFERENCE_MODEL`: model identifier required when base URL is configured.
- `LUMI_INFERENCE_API_KEY`: optional bearer credential for inference endpoint.
- `LUMI_INFERENCE_TIMEOUT_SECONDS`: bounded request timeout.
- `LUMI_SYSTEM_PROMPT`: optional system instruction.

## Deployment files currently present

The branch contains a FrankenPHP `Dockerfile`, `Caddyfile`, and `vercel.json` for a Vercel container deployment. Their existence is not proof of a successful image build or production deployment. Validate Docker build, readiness, PostgreSQL persistence and real inference before claiming deployment ready.

## Architectural distinction

PHP is the API, orchestration and persistence layer. The model runtime is separate and accessed through the ChatModel HTTP contract. No local model weights or inference server are confirmed present in this repository. Keep the PHP application decoupled from a specific model vendor or inference engine.
