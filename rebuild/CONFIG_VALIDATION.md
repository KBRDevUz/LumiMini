# Inference configuration validation

This change hardens the environment boundary before an inference URL is used by the HTTP transport.

## Rules

- The inference base URL must be a syntactically valid absolute URL.
- Only HTTP and HTTPS schemes are accepted.
- URL user-info, query strings and fragments are rejected. Credentials belong in `LUMI_INFERENCE_API_KEY`, not in the URL.
- A model ID remains mandatory whenever an inference URL is configured.
- Local HTTP endpoints such as `http://127.0.0.1:8080/v1` remain supported for local development.

## Tests

`tests/php/ConfigTest.php` covers HTTPS and local HTTP acceptance, unsupported schemes, embedded credentials, query strings, and missing model IDs.

The tests use process environment variables only and restore their original values in tearDown. They do not call a network endpoint and do not claim live model inference.

## Live inference status

This change does not supply a model server, weights, endpoint, or credentials. Live inference remains blocked until the project owner configures a real OpenAI-compatible endpoint and verifies a response with `mode=model`.
