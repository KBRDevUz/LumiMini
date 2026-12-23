# Rebuild change log

## 2026-12-23 — agent coordination and CI

- Added `rebuild/WORKSPACE_MAP.md`: records where the current ChatGPT coordinator works, explicitly states that other agents' environments are unknown, and defines reporting/coordination rules.
- Added `rebuild/AGENT_TASKS.md`: scoped tasks for PHP tests, inference runtime, integration and deployment. No unverified agent is listed as assigned.
- Added `rebuild/OWNER_GUIDE.md`: actions the project owner can perform and a handoff report template.
- Updated `rebuild/README.md` and `rebuild/AI_HANDOFF.md` with workspace boundaries, task links and the latest CI finding.
- Added `.github/workflows/php-ci.yml` with PHP 8.2, 8.3 and 8.4 matrix, Composer validation/install, PHP syntax checks and PHPUnit.
- Initial CI run `51327538255` failed in the syntax step on all three PHP versions. Log identified an extra backslash in the namespace declaration in `php/Runtime/StreamHttpTransport.php`.
- Fixed the namespace in commit `a3f870ecdf4410a9744d407cb811f6ca49996447`.
- A prior existing workflow `PHP tests` run `51327538199` passed: PHPUnit 11.5.58, 11 tests, 28 assertions. This was on the earlier commit and does not prove the corrected transport has passed CI.
- Added `workflow_dispatch` to `.github/workflows/php-ci.yml` so the owner can start a manual run from GitHub Actions.
- Corrected transport source was independently syntax-checked in the ChatGPT container with PHP 8.4.24: `php -l` — PASS.
- A new GitHub Actions run for the corrected source has not yet been observed; do not call CI green.

## 2026-12-23 — inference transport hardening

- Branch: `rebuild/real-inference-handoff`.
- Changed: `php/Runtime/StreamHttpTransport.php`.
- Replaced unbounded `file_get_contents()` response buffering with `fopen()` plus `stream_get_contents()` capped at 65,537 bytes (one byte over the adapter's 64 KiB maximum).
- Reason: the adapter rejected bodies larger than 64 KiB, but the previous transport loaded the entire body before checking. The transport now bounds the amount read.
- The corrected file was syntax-checked locally in the ChatGPT container with PHP 8.4.24: PASS. GitHub Actions must still be run manually to validate all PHP versions and PHPUnit on the corrected branch.

## 2026-12-23 — handoff documentation

- Added `rebuild/README.md`, `PROJECT_STATUS.md`, `ARCHITECTURE.md`, `TEST_PLAN.md`, and `AI_HANDOFF.md`.
- These documents distinguish verified source code from unverified live model behavior.

## Remaining blockers

- No inference endpoint/model ID or credentials have been configured.
- No live model answer has been verified.
- Corrected commit CI still needs a fresh successful run.
