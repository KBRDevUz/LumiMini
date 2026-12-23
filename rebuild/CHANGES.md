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


## 2026-12-23 — inference adapter test coverage

- Extended `tests/php/OpenAiCompatibleChatModelTest.php` with tests for oversized response bodies, invalid JSON, transport exceptions (including safe error-message behavior), and omission of the Authorization header when no API key is configured.
- PHP syntax check for the updated test file: PASS on PHP 8.4.24 in the ChatGPT container.
- PHPUnit has not yet been run on this updated test file because Composer/PHPUnit and PDO database drivers are unavailable in the ChatGPT container. The manual GitHub Actions workflow is the next verification step.

## Branch review note

- Compared `rebuild/real-inference-handoff` against `feature/real-inference-phase2`: GitHub reports the branches have diverged (rebuild branch ahead by 50 commits, behind by 30 at the time of comparison).
- The comparison includes additional Docker/FrankenPHP, Vercel, PostgreSQL repository and test changes. Their authors/agent workspaces are not identified by the available GitHub metadata.
- Updated `ARCHITECTURE.md`, `PROJECT_STATUS.md`, and `VERCEL_DEPLOYMENT.md` so they reflect the current branch contents rather than older SQLite-only status notes.
- Do not merge this branch into the feature branch or main until the divergence and all extra changes are reviewed.
