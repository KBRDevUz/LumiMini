# Rebuild change log

## 2026-12-23 — inference transport hardening

- Branch: `rebuild/real-inference-handoff`.
- Changed: `php/Runtime/StreamHttpTransport.php`.
- Change: replaced unbounded `file_get_contents()` response buffering with `fopen()` plus `stream_get_contents()` capped at 65,537 bytes (one byte over the adapter's 64 KiB maximum).
- Reason: the adapter already rejected response bodies larger than 64 KiB, but the previous transport loaded the entire body into memory before that check. The transport now bounds the amount read from an inference endpoint.
- Validation actually run: `php -l` on the updated transport source — PASS (PHP 8.4.24).
- Not run: Composer validation, PHPUnit suite, SQLite integration tests, live inference. Composer is not installed in the execution environment; `pdo_sqlite` is also absent.
- Runtime behavior: not yet exercised against an HTTP endpoint. The code change is syntax-checked only.

## 2026-12-23 — handoff documentation

- Added `rebuild/README.md`, `PROJECT_STATUS.md`, `ARCHITECTURE.md`, `TEST_PLAN.md`, and `AI_HANDOFF.md`.
- These documents distinguish verified source code from unverified live model behavior.
