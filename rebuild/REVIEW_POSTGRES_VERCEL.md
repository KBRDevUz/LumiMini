# Independent review — PostgreSQL and Vercel path

Date: 2026-12-23  
Reviewer: ChatGPT GPT-6 (remote GitHub API session)  
Repository: KBRDevUz/LumiMini  
Target branch reviewed: `rebuild/real-inference-handoff`  
Target commit: `3fef71a0ddaa1eef33f7a0bf306b0dfe0f5c7b11`  
Review branch: `review/postgres-vercel-audit-gpt6`

## Scope

Read-only review of the PostgreSQL storage adapter and migration, API bootstrap/readiness behavior, FrankenPHP/Vercel packaging, and the related PHPUnit coverage. No production credentials, Vercel authorization, or live database were available. No shared runtime files were edited.

## Finding

### [P1] PostgreSQL integration test truncates every message in the configured database

**File:** `tests/php/PostgresConversationStoreTest.php`  
**Location:** `setUp()`, immediately after constructing `PostgresConversationStore` (the `TRUNCATE TABLE messages RESTART IDENTITY` statement).

The test obtains its connection from `LUMI_TEST_POSTGRES_DSN` and then unconditionally truncates the shared `messages` table. The CI workflow currently points this variable at a disposable PostgreSQL service created for that job, so the observed CI setup is isolated. However, the test also supports running locally with any DSN. If a developer or operator accidentally points it at a shared/staging/production database, merely running PHPUnit deletes all conversation rows and resets the identity sequence.

**Impact:** destructive loss of conversation history outside the intended test database.

**Recommendation:** make the test database isolation explicit and fail closed. Prefer a per-run temporary database or isolated schema with a unique table/search_path. At minimum, require an explicit opt-in variable such as `LUMI_TEST_POSTGRES_ALLOW_DESTRUCTIVE_RESET=1` plus a database-name guard (for example, a name ending in `_test`) before executing TRUNCATE. Do not rely on the caller remembering which DSN is active.

## Reviewed areas with no additional finding in this pass

- `PostgresConversationStore::recent()` scopes reads by both authenticated `user_id` and `conversation_id`, orders the newest limited rows back into chronological order, and binds the limit as an integer.
- `appendExchange()` writes the user and assistant rows in one transaction and rolls back on failure.
- The PostgreSQL migration matches the adapter's table and index definitions.
- `public/index.php` refuses SQLite fallback when `VERCEL=1` and no PostgreSQL DSN is configured.
- `/health` is a liveness response; `/ready` initializes/checks the configured database and executes `SELECT 1`. It does not claim that inference is reachable.
- The inference adapter is kept outside the PHP container; the Dockerfile installs `pdo_pgsql` and packages the PHP app without model weights or credentials.
- The API returns a controlled unavailable response for inference failures rather than silently switching to a canned answer.

These are static code observations, not production deployment verification.

## Verification evidence inspected

- PHP tests workflow on target commit `3fef71a0ddaa1eef33f7a0bf306b0dfe0f5c7b11`: run [51333871215](https://github.com/KBRDevUz/LumiMini/actions/runs/51333871215), conclusion **success**; the `composer test` step completed successfully.
- Live inference workflow on the same commit: run [51333866352](https://github.com/KBRDevUz/LumiMini/actions/runs/51333866352), workflow conclusion **success**, but the actual `Call deployed Lumi Mini API and verify real model mode` step was **skipped** because the required secrets were not configured. This is not a live inference pass.
- Earlier PHP matrix and FrankenPHP build evidence is recorded in `rebuild/TEST_LOG.md`; this review did not rerun those jobs.

## Limitations

This was a static review through GitHub source and Actions metadata. No local PHP runtime, Docker daemon, Vercel project access, production PostgreSQL, or inference endpoint was available in this session. No fresh tests were executed and no live model response was observed.

## Suggested disposition

Address the destructive-test guard before running the PostgreSQL test against any non-disposable database. Keep the live-inference gate open until an authorized endpoint and disposable test token are configured and the smoke workflow's actual API-call step completes successfully.
