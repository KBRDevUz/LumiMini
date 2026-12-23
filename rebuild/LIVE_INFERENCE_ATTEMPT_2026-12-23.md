# Live inference acceptance attempt — 2026-12-23

## Scope

This isolated branch adds a documentation record and a separate, redacted
endpoint-connectivity workflow. It does not change the PHP runtime, inference
adapter, deployment configuration, or PR #12's smoke-test implementation.

## Target endpoint

The existing smoke workflow reads these GitHub Actions secrets:

- `LUMI_SMOKE_API_URL` — HTTPS endpoint ending in `/v1/chat`.
- `LUMI_SMOKE_API_TOKEN` — disposable bearer token for a dedicated test user,
  at least 32 characters long.

Secret values remain in GitHub Actions secrets and are intentionally not
copied into this document or repository.

## Acceptance criteria

The existing `scripts/live-inference-smoke.php` sends two real HTTP requests
using one conversation ID. Both responses must be HTTP 200, contain non-empty
text, and report `mode=model`. The second response must recall the exact
`Rayleigh scattering` phrase from the first turn. A skipped workflow or a
`rule_based` response is not a live-inference pass.

## Live inference attempts

First run: https://github.com/KBRDevUz/LumiMini/actions/runs/51378839518

- Secret preflight: PASS — both required secret variables were present.
- Smoke script syntax: PASS — PHP 8.3 reported no syntax errors.
- Live API request: FAIL — PHP `file_get_contents()` returned no response body.
- No HTTP status or model response was received.

Repeat run: https://github.com/KBRDevUz/LumiMini/actions/runs/51379783441

- Secret preflight: PASS.
- Live API request: FAIL before an HTTP response.
- Live model inference: NOT PROVEN.

## Endpoint connectivity diagnosis

Initial diagnostic: https://github.com/KBRDevUz/LumiMini/actions/runs/51379523475

- The secret URL contained one trailing whitespace/control character (raw
  length 31; normalized length 30). No quotes, query, or fragment were present.
- The host and `/v1/chat` path were valid after trimming edge whitespace.
- Curl rejected the unnormalized value with exit code 3. The diagnostic was
  updated to trim only edge whitespace, matching the PHP smoke script behavior.

Normalized diagnostic: https://github.com/KBRDevUz/LumiMini/actions/runs/51379783368

- URL shape after trimming: PASS.
- Internal whitespace/control characters: none.
- Authenticated request: FAIL — `curl: (6) Could not resolve host: lumi.kirame.uz`.
- HTTP status: 000; remote IP empty; TLS handshake not reached.
- This proves the GitHub Actions runner cannot resolve the configured hostname.
  It does not yet establish whether the authoritative DNS answer is NXDOMAIN,
  missing, or affected by propagation/resolver configuration.

## CI

PostgreSQL rollback validation: https://github.com/KBRDevUz/LumiMini/actions/runs/51379213315

- PostgreSQL 16 and `pdo_pgsql`: PASS.
- `composer test`: **18 tests, 45 assertions — PASS** on the rollback validation branch.
- PHP 8.2/8.3/8.4 CI and FrankenPHP container build: PASS on the same validation
  branch (run: https://github.com/KBRDevUz/LumiMini/actions/runs/51379213272).

## Required next action

The owner must publish a working DNS record for `lumi.kirame.uz` pointing to
the actual API deployment (A/AAAA or CNAME as appropriate), or update the
secret to the correct publicly resolvable API hostname. Do not guess an IP.
After public DNS resolves from an external runner, rerun the two-turn smoke
test. A successful connectivity check alone is not a live-model PASS.

No credentials or full model conversation content are recorded here.
