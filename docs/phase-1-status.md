# Phase 1 implementation status

The repository now contains a PHP 8.2+ front controller and small PSR-4 modules for configuration, request routing, deterministic intent classification, response orchestration, bounded input/output validation, context retrieval, and SQLite conversation persistence.

The API supports public liveness and authenticated chat. User identity comes only from configured server-side bearer-token mappings. Conversation reads are scoped to the resolved user and conversation, and each user/assistant exchange is stored transactionally.

## Explicit limitations

- Responses are deterministic rules, not neural generation or advanced reasoning.
- Context messages are retrieved and counted but are not yet used to generate responses.
- No remote Python service, inference adapter, model weights, account/token-management workflow, advanced moderation classifier, or arbitrary tool execution is included.
- SQLite availability, PHP hosting behavior, and performance must be verified on the target shared-host plan.

The next sensible increments are unit/integration verification on PHP 8.2 with PDO SQLite, improved conversation management/retention, and separately deployable remote inference interfaces. External providers remain unnecessary for the current core.
