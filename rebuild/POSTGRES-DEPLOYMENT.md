# PostgreSQL and container deployment

## Persistence
Lumi Mini supports SQLite for local/small single-instance deployments and PostgreSQL for durable managed deployments. Set LUMI_DATABASE_DSN to a PDO PostgreSQL DSN to select PostgreSQL. LUMI_DATABASE_USER and LUMI_DATABASE_PASSWORD are optional credential fields; store them as platform secrets. On Vercel (VERCEL=1), PostgreSQL DSN is mandatory because local container filesystems are not durable.

The application currently creates the messages table and index idempotently at startup. The SQL reference is database/migrations/001_create_messages.postgres.sql. This is not yet a versioned migration framework; production upgrades, backups and restore procedures must be managed and tested before launch.

## Container
The Dockerfile uses FrankenPHP on PHP 8.4 with pdo_pgsql. It serves public/ via Caddy on PORT (default 80). Build locally with Docker or let CI build it. No model weights or inference runtime are included in this image; inference remains a separate service.

## Readiness
GET /health is a liveness check. GET /ready opens the configured database and runs SELECT 1; it reports whether inference is configured, not whether the model is reachable.

## Vercel status
vercel.json selects the container framework. A successful CI image build is not a Vercel deployment. The Vercel project, PostgreSQL credentials, API tokens and inference endpoint must be configured by the owner in the hosting dashboard. Never commit credentials.
