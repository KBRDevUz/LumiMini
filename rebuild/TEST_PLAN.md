# Test plan — do not claim AI works before passing live tests

## 1. Static/runtime prerequisites

Run in a clean checkout with PHP 8.2+ and Composer 2:

```sh
php -v
php -m
composer validate --strict
composer install
composer test
```

Confirm `pdo_sqlite` appears in `php -m`. A test suite that skips SQLite tests is not a full pass.

The rebuild transport change was syntax-checked with PHP 8.4.24 and passed `php -l`. The available validation environment did not have Composer or `pdo_sqlite`, so the full PHPUnit suite could not be run there.

## 2. Configuration checks

- Missing inference base URL: service remains in explicit rule-based mode.
- Base URL configured without model name: startup/configuration must fail clearly.
- Invalid URL, invalid timeout or malformed token JSON: fail closed with a safe error.
- Never commit API tokens, provider keys, database files or production environment files.

## 3. Adapter contract tests (mock transport)

Verify:
- URL is exactly base URL plus `/chat/completions`.
- JSON contains selected model, ordered messages and `stream=false`.
- Authorization header is present only when an API key is configured.
- 2xx with non-empty `choices[0].message.content` returns that content.
- Non-2xx, invalid JSON, missing choices, empty content, oversized response and transport timeout raise an inference error.
- Error messages returned to the API client do not leak credentials or provider response bodies.
- Stream transport reads at most 65,537 response bytes before returning to the adapter.

## 4. Live inference acceptance test

Use a real compatible endpoint and valid model ID. Send a question not covered by the greeting/capability rules, for example:

```json
{"message":"Explain why the sky appears blue in two sentences."}
```

Pass criteria:
- HTTP status is 200.
- Response JSON has `mode: "model"`.
- `response` is non-empty natural-language text that actually addresses the question.
- Response is not the fixed Phase 1 limitation message.
- Server logs confirm an inference request occurred, without logging secrets or full private prompts.
- A second request with the same conversation ID receives the prior history in its model messages.
- A separate user token cannot read the first user's conversation history.

Save a redacted test record: timestamp, endpoint type (not secret URL if private), model identifier, HTTP status, mode, response excerpt, latency and pass/fail. Never save API keys.

## 5. Failure behavior

Temporarily make the inference endpoint unavailable. The API must return a controlled error (not a fake model answer), log a sanitized server-side diagnostic, and avoid storing a fabricated assistant reply as if generation succeeded.

## 6. Definition of done

Do not mark inference complete until all of these are true:
- PHPUnit suite passes without silently skipping required tests.
- Adapter contract tests pass.
- Live inference acceptance test passes against a real model.
- History is supplied to the model and tenant isolation remains intact.
- Failure path is tested.
- Deployment documentation lists exact runtime requirements and secret configuration.
