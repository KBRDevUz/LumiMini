# Test plan and acceptance gates

## 1. Local PHP and Composer checks

Run from a clean checkout:

    php -v
    php -m
    composer validate --strict
    composer install
    composer test

For SQLite tests, enable pdo_sqlite. For PostgreSQL integration tests, enable pdo_pgsql and provide LUMI_TEST_POSTGRES_DSN, LUMI_TEST_POSTGRES_USER and LUMI_TEST_POSTGRES_PASSWORD.

The GitHub Actions PHP job starts PostgreSQL 16 and runs SQLite and PostgreSQL tests.

## 2. PostgreSQL storage tests

Verify:
- Table and index initialization is idempotent.
- Exchange writes insert user and assistant messages transactionally.
- History is returned chronologically.
- Recent-message limit returns newest messages in chronological order.
- User A cannot read User B's history, even with the same conversation ID.
- Database errors do not leak SQL or credentials to API clients.

## 3. API and model adapter tests

Verify:
- Unauthenticated and oversized requests are rejected.
- Invalid conversation IDs and malformed JSON are rejected.
- History is passed to the model in order.
- Model exceptions return controlled 503 and do not store fabricated assistant responses.
- Adapter posts to {base_url}/chat/completions with model, ordered messages and stream=false.
- Authorization header is present only when API key is configured.
- Non-2xx, invalid JSON, missing/empty content, oversized response and transport failure raise inference errors.
- HTTP response reads remain bounded.

## 4. Assistant behavior and response quality

The default system prompt must require:
- Matching the user's language and writing system, including Uzbek Latin/Cyrillic.
- Using supplied multi-turn history and respecting corrections.
- Direct, useful answers with an appropriate level of detail.
- A single focused clarification only when essential information is missing.
- Honest disclosure of uncertainty and unavailable tools; no invented searches, actions or citations.
- Private reasoning without exposing chain-of-thought.

tests/php/SystemPromptTest.php checks this prompt contract. These unit tests validate prompt configuration, not the model's actual behavior.

For actual behavior, scripts/live-quality-eval.php sends real HTTP requests to the configured model:
- Uzbek Latin explanation with a required phrase and a two-sentence limit.
- Exact arithmetic (17 × 19 = 323).
- A recommendation request with missing constraints, which should trigger clarification.
- A two-turn memory check using a unique code.

Run with the same private environment variables as the live smoke test:

    LUMI_SMOKE_API_URL='https://your-preview.example/v1/chat' \
    LUMI_SMOKE_API_TOKEN='[private test token]' \
    php scripts/live-quality-eval.php

A live quality PASS requires every scenario to pass with mode=model. PHPUnit mocks are not accepted as proof of model quality. These checks are regression gates, not a claim that one model can reproduce another model exactly.

## 5. Docker / Vercel checks

    docker build -t lumi-mini .
    docker run --rm -p 8080:80 --env-file .env lumi-mini
    curl -i http://localhost:8080/health

Then test authenticated POST /v1/chat with a disposable PostgreSQL database.

Vercel Preview acceptance:
- Container preset selected and Dockerfile detected.
- Container listens on configured PORT.
- GET /health returns 200 without claiming database readiness.
- GET /ready returns 200 only after database initialization and SELECT 1.
- Missing LUMI_DATABASE_DSN fails closed on Vercel.
- Valid PostgreSQL credentials initialize schema and preserve history across instances/redeploys.
- Secrets are configured only in Vercel settings, never committed.

## 6. Live inference acceptance

Use a real compatible endpoint and valid model ID. Send a novel question:

    {"message":"Explain why the sky appears blue in two sentences."}

Pass only if:
- HTTP status is 200.
- JSON contains mode=model.
- Response is meaningful and directly answers the question.
- It is not a fixed rule-based Phase 1 response.
- A second turn receives previous messages in its model request.
- Another authenticated user cannot read the first user's history.

Record timestamp, model ID, status, mode, latency and a redacted excerpt. Never record API keys or private user content.

## 7. Failure behavior

Temporarily make the inference endpoint unavailable. The API must return a controlled error, log a sanitized diagnostic and avoid persisting a fabricated assistant response.

## 8. Definition of done

Do not mark production-ready until all are true:
- Composer validation passes.
- PHPUnit passes without skipping required SQLite/PostgreSQL tests.
- Docker image builds and starts locally.
- Vercel Preview passes health and authenticated API checks.
- Persistent database history and tenant isolation pass.
- Live model response and live response-quality evaluation pass with mode=model.
- Multi-turn and failure-path tests pass.
- Deployment secrets, backups, retention and monitoring are documented.
