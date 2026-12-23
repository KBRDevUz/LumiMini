# Vercel deployment decision

## Decision

Use Vercel for the PHP HTTP application only. Keep model inference behind the existing OpenAI-compatible HTTP boundary and run it on a separate inference host/provider.

Do not put GGUF weights or a persistent `llama.cpp` process inside a normal Vercel Function. A request-driven function/container can scale down when idle and has function resource/duration limits; a model process with large weights and long-lived memory is a poor fit. A Vercel Python Function is not equivalent to a persistent model server.

## Verified platform facts (2026-12-23)

- Vercel's official runtime list includes Node.js, Python, Bun (beta), Rust (beta), Go (beta), Ruby and Edge; PHP is not listed as an official source runtime.
- Vercel documents PHP deployment using a Dockerfile and FrankenPHP on its Container Runtime.
- The Container Runtime is documented as beta and uses Vercel Functions / Fluid compute. The container must serve HTTP on port 80 or the configured `PORT`.
- Vercel container instances scale down when idle. Instance-local files are not durable or shared across instances; persistent data belongs in an external database/object store.
- The old `vercel-php` custom runtime is community-maintained, not official; its repository is archived. Prefer the documented Docker/FrankenPHP path rather than depending on that runtime.

References:
- https://vercel.com/docs/functions/runtimes
- https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker
- https://vercel.com/kb/guide/docker
- https://github.com/vercel-community/php

## Lumi Mini blockers before production deployment

The current source requires PHP >= 8.2, `pdo_sqlite`, and stores conversations in a local SQLite file (default `var/lumi.sqlite`). This is not production-safe on Vercel Container Runtime because instance filesystem data is temporary and instances are not guaranteed to share the same local file.

Before production:
1. Choose a managed external database with durable storage (PostgreSQL is the preferred migration target).
2. Implement a database abstraction / PostgreSQL-backed `ConversationStore`; do not simply point SQLite at a Vercel container filesystem.
3. Update Composer requirements and Docker image extensions for the chosen database driver.
4. Add integration tests for migrations, concurrent writes, history retrieval and per-user isolation.
5. Configure Vercel environment variables for API token mappings, database connection, inference base URL/model/API key and timeout. Keep secrets out of Git and image layers.
6. Deploy a preview, verify `GET /health`, then verify authenticated `POST /v1/chat` and confirm the response reports `mode: model` for a real model answer.

The existing code has no Postgres adapter or migration yet. Do not claim a persistent Vercel deployment is ready until this work is complete.

## Recommended topology

```text
Client
  |
  v
Vercel Container Function (PHP + FrankenPHP)
  |                         |
  |                         +--> Managed PostgreSQL
  |
  +--> HTTPS OpenAI-compatible inference endpoint
           |
           +--> Separate model host / provider (GGUF + llama.cpp if self-hosted)
```

The inference endpoint must be reachable from Vercel over HTTPS and protected by a secret. Keep request timeouts bounded. Never expose the model server directly to browsers.

## Deployment implementation notes

The official Vercel PHP guide uses:
- Root `Dockerfile`
- `Caddyfile` with `php_server`
- FrankenPHP PHP image
- Port 80 (or `PORT`)
- Environment variables configured in Vercel Project Settings

Do not copy a generic sample Dockerfile without adapting it to Lumi Mini. The image must install the exact PDO driver selected for the database and copy the actual project files/vendor dependencies. If a project framework preset is detected, select the Container preset as documented by Vercel.

Local validation before deployment:
- Build the Docker image.
- Run the image locally and confirm it binds to port 80.
- Test `GET /health`.
- Test API requests against a disposable external database.
- Confirm container restarts do not erase conversation history.

## Current status

- Vercel selected for PHP application hosting: YES (user decision).
- Vercel PHP Docker deployment files committed: NO.
- Persistent database migration: NOT IMPLEMENTED.
- Inference endpoint configured: NO.
- Live neural response verified: NO.
- Production deployment ready: NO.

## Next concrete task

Implement a PostgreSQL-backed conversation store behind the current storage contract, add migration and integration tests, then create the FrankenPHP Docker deployment files and verify them locally. After that, connect a real OpenAI-compatible inference endpoint and pass the live acceptance tests in [TEST_PLAN.md](TEST_PLAN.md).
