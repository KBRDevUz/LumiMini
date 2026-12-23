# Shared-hosting deployment

## Requirements

- PHP 8.2 or newer with `pdo_sqlite` and `json` enabled.
- Apache with `mod_rewrite`, or equivalent host routing to `public/index.php`.
- Composer 2 available during deployment (it is not needed at runtime after dependencies are deployed).
- HTTPS and a writable private data directory outside the public document root.

No Python, Node.js, GPU, worker process, or external AI provider is required by the PHP core.

## Install

1. Deploy the repository so the web document root points to the `public/` directory. Do not expose the repository root, `.env` files, Composer files, or SQLite database over HTTP.
2. Run `composer install --no-dev --classmap-authoritative` in the release directory, or deploy the generated `vendor/` directory from a trusted build step.
3. Configure `LUMI_API_TOKENS` in the hosting provider’s secret/environment settings. It must be a JSON array, for example `[ {"token":"<random-secret-at-least-32-characters>","user_id":"customer_1"} ]`. Use a unique random token per user; never commit real credentials.
4. Set `LUMI_DATABASE_PATH` to a private absolute path writable by the PHP process, preferably outside the web root. The default is `var/lumi.sqlite` in the project; configure a private path for production.
5. Optionally set `LUMI_MAX_MESSAGE_LENGTH` (default 4000 bytes) and `LUMI_CONTEXT_MESSAGE_LIMIT` (default 8 messages).
6. Confirm `GET /health` returns 200, then call `POST /v1/chat` over HTTPS using one configured bearer token.

The `/health` route confirms the PHP front controller is alive but intentionally does not initialize or verify SQLite. The first authenticated API request exercises database readiness. The process creates the database directory (where permitted), initializes the SQLite table/index, and uses prepared statements and transactions. Back up the database using the hosting provider’s safe file/database process. SQLite WAL mode may create `-wal` and `-shm` files beside the database; ensure the containing directory remains private and writable.

## Operational security

- Keep the document root at `public/`; `.htaccess` disables directory listings and routes application paths to the front controller.
- Enforce HTTPS at the hosting/CDN layer, restrict token delivery, rotate exposed credentials, and configure request body/rate limits at the host or reverse proxy.
- Do not enable PHP error display in production. Application responses intentionally omit exception details; server logs should be access-controlled.
- Do not place runtime data in a public directory. Check file ownership, backups, and database disk usage against the host’s quota.
- The database stores raw conversation text. Establish retention and deletion procedures before using this with real user data.
- `/health` is liveness-only and does not check SQLite readiness. Monitor authenticated API requests separately.
