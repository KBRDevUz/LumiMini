# Vercel deployment status and decision

## Intended topology

Use Vercel for the PHP HTTP application only. Keep model inference behind the existing OpenAI-compatible HTTP boundary and run it on a separate inference host/provider.

```text
Client
  |
  v
Vercel Container (FrankenPHP + PHP)
  |                         |
  |                         +--> Managed PostgreSQL
  |
  +--> HTTPS OpenAI-compatible inference endpoint
           |
           +--> Separate model host/provider
```

Do not put large GGUF weights or a persistent `llama.cpp` model process inside a normal request-driven PHP container. The application container may scale down; model serving and durable data should be separate services.

## Code now present on this branch

- `Dockerfile`: FrankenPHP PHP 8.4 container, installs `pdo_pgsql`, installs Composer production dependencies and copies app files.
- `Caddyfile`: web server configuration for FrankenPHP.
- `vercel.json`: selects Vercel's container framework.
- `PostgresConversationStore`: PostgreSQL repository implementation.
- `ConversationRepository`: storage abstraction used by the API kernel.
- `public/index.php`: selects PostgreSQL when `LUMI_DATABASE_DSN` is set to a `pgsql:` DSN. On Vercel, it fails closed if that DSN is missing instead of falling back to ephemeral SQLite.
- `OpenAiCompatibleChatModel`: separate HTTP client for a configured inference endpoint.

These files have been inspected in source. Their existence is not proof of a successful Docker build or production deployment.

## Required Vercel environment variables

Configure them in Vercel Project Settings, not in Git:

- `LUMI_API_TOKENS`: JSON array mapping long random bearer tokens to internal user IDs.
- `LUMI_DATABASE_DSN`: PostgreSQL PDO DSN, e.g. `pgsql:host=...;port=5432;dbname=...`.
- `LUMI_DATABASE_USER`
- `LUMI_DATABASE_PASSWORD`
- `LUMI_INFERENCE_BASE_URL`
- `LUMI_INFERENCE_MODEL`
- `LUMI_INFERENCE_API_KEY` if required by the inference endpoint.
- `LUMI_INFERENCE_TIMEOUT_SECONDS` as appropriate.

Never commit credentials, paste them into public issues, or bake them into Docker image layers.

## Remaining deployment validation

1. Confirm the Vercel project uses the Container framework and builds the root Dockerfile.
2. Build the Docker image locally or in CI; record the exact result.
3. Confirm the container listens on the configured port and `GET /health` succeeds.
4. Confirm the configured PDO PostgreSQL driver is present.
5. Confirm the PostgreSQL service is reachable over TLS/private networking as supported by the provider.
6. Verify table creation, insert/read ordering, transactional exchange persistence and per-user isolation.
7. Restart/redeploy the app and verify history remains in PostgreSQL.
8. Configure a real inference endpoint and verify authenticated `POST /v1/chat` returns `mode: model` and a meaningful answer.
9. Verify inference failure returns controlled `503` and does not save fabricated assistant text.

## Current verified status

- Dockerfile, Caddyfile and Vercel config exist in this branch: YES.
- PostgreSQL repository implementation exists: YES.
- PostgreSQL repository integration tests exist: YES.
- A prior GitHub Actions PHP test workflow passed 11 tests / 28 assertions on an earlier commit; check fresh CI after latest changes.
- Docker image build on the current branch: NOT VERIFIED.
- Live Vercel deployment: NOT VERIFIED.
- Durable production PostgreSQL service configured: NOT VERIFIED.
- Inference endpoint configured: NO.
- Live neural response verified: NO.
- Production deployment ready: NO.

## Next concrete task

Run the current GitHub Actions workflow and a Docker build. Then deploy a preview with managed PostgreSQL. Only after persistence and API checks pass should the team connect the model endpoint and run the live acceptance tests in [TEST_PLAN.md](TEST_PLAN.md).
