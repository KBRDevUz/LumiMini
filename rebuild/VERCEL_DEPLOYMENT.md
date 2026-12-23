# Vercel deployment — current implementation

## Topology

    Client
      |
      v
    Vercel Container Function
    PHP 8.4 + FrankenPHP + Caddy
      |                         |
      |                         +--> Managed PostgreSQL
      |
      +--> HTTPS OpenAI-compatible inference endpoint
               |
               +--> Separate model host/provider (GGUF + llama.cpp if self-hosted)

Vercel is selected for the PHP API. PostgreSQL stores durable conversations. Model inference remains a separate service.

## Vercel platform notes

Vercel supports a root Dockerfile as a Container Function when the Container preset is selected. The container must listen on port 80 or configured PORT. Function containers scale with requests and scale down when idle; local filesystem writes are not durable/shared. A persistent GGUF model process should not be bundled into this request-serving function.

Official references:
- https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker
- https://vercel.com/kb/guide/docker
- https://vercel.com/changelog/deploy-a-container-from-a-plain-dockerfile

## Files added

- Root Dockerfile: FrankenPHP PHP 8.4 image with pdo_pgsql.
- Root Caddyfile: serves public/ and binds to PORT (defaults to 80).
- Root vercel.json: selects the container framework.
- Root .dockerignore: excludes tests, docs, local data and secrets from the image.

The Docker build installs production Composer dependencies and packages PHP source plus the public front controller. The image does not contain model weights or runtime credentials.

## Database configuration

The app uses PostgresConversationStore when LUMI_DATABASE_DSN is set. On Vercel (VERCEL=1), absence of this DSN causes a controlled initialization failure; it does not silently fall back to ephemeral SQLite.

Set these Vercel environment variables:
- LUMI_DATABASE_DSN: for example pgsql:host=DB_HOST;port=5432;dbname=DB_NAME;sslmode=require
- LUMI_DATABASE_USER
- LUMI_DATABASE_PASSWORD
- LUMI_API_TOKENS: JSON array of per-user random bearer tokens and internal user IDs

The schema is in database/migrations/001_create_messages.postgres.sql and is also initialized idempotently by the adapter. Use managed PostgreSQL with TLS and backups. Never place real credentials in Git.

For local development, omit LUMI_DATABASE_DSN and use SQLite with pdo_sqlite.

## Inference configuration

Set only after a real endpoint is selected:
- LUMI_INFERENCE_BASE_URL
- LUMI_INFERENCE_MODEL
- LUMI_INFERENCE_API_KEY (only if required)
- LUMI_INFERENCE_TIMEOUT_SECONDS

The configured base URL must be the API prefix before /chat/completions. Example: if the server path is https://host.example/v1/chat/completions, use https://host.example/v1.

Do not expose the inference endpoint directly to browsers. Require HTTPS and authentication. Do not commit API keys.

## Owner deployment checklist

1. Push/merge only after current branch CI is green and reviewed.
2. Import KBRDevUz/LumiMini into Vercel or link the existing project.
3. Set framework preset to Container if Vercel does not detect the root Dockerfile.
4. Create managed PostgreSQL and set DSN/user/password secrets.
5. Set LUMI_API_TOKENS using a fresh random token; never reuse test values.
6. Deploy a Preview.
7. Check deployment logs, /health (liveness) and /ready (database readiness).
8. Send an authenticated test request; confirm history persists.
9. Configure a compatible inference endpoint and model ID.
10. Run live acceptance in TEST_PLAN.md.

## Current truth

- Vercel deployment files: committed on rebuild branch.
- PostgreSQL adapter/schema/tests: committed on rebuild branch.
- CI result for latest changes: not yet inspected.
- Docker build: not run in coordinator environment.
- Vercel project linked/deployed: no.
- PostgreSQL production database configured: no.
- Inference endpoint configured: no.
- Real neural response verified: no.
