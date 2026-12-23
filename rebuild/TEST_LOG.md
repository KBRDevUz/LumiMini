# Test log — 2026-12-23

## Verified results

| Check | Commit | Result | Evidence |
|---|---|---|---|
| PHP 8.2/8.3/8.4 Composer validation, install, syntax and PHPUnit | d99f013347cf9eaabc599b134840592e93d0147c | PASS | GitHub Actions run 51328308281; all three matrix jobs succeeded |
| PostgreSQL-enabled PHP tests | run 51328615273 on commit `29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e` | PASS | `composer validate --no-check-publish` and PHPUnit completed; PHPUnit 11.5.58: 17 tests, 41 assertions. Includes the PostgreSQL workflow. |
| PHP syntax and PHPUnit matrix | d99f013347cf9eaabc599b134840592e93d0147c | PASS | Run 51328308281: PHP 8.2, 8.3 and 8.4 all passed Composer validation, install, syntax and PHPUnit. This predates later adapter-test additions and the composer license fix |
| Docker image build | latest branch changes | NOT RUN | Docker daemon unavailable in coordinator environment |
| Vercel Preview deployment | latest branch changes | NOT RUN | Project authorization/configuration unavailable |
| Live model inference | no endpoint configured | BLOCKED | No inference URL/model ID/credentials |

## CI links

- PHP 8.2/8.3/8.4 matrix PASS on earlier implementation commit: https://github.com/KBRDevUz/LumiMini/actions/runs/51328308281
- PostgreSQL-enabled PHP test workflow: https://github.com/KBRDevUz/LumiMini/actions/runs/51328387782
- PHP matrix and additional checks are also triggered by later pushes; always verify the latest run against the latest branch SHA.

## Important distinction

The passing matrix validates the implementation as of its recorded commit only. It does not validate the subsequent PostgreSQL/Vercel commits. A queued or in-progress run is not a pass. A successful health endpoint is not a live model test. Do not record an AI answer as verified until the API returns mode=model with a meaningful response to a novel prompt.

## Next test actions

1. Inspect the newest PHP tests workflow and PHP CI matrix after the latest push.
2. Fix any failures and re-run.
3. Build the Docker image locally or in a dedicated CI job.
4. Deploy a Vercel Preview after owner credentials/database are configured.
5. Run the live inference acceptance test after an endpoint/model ID is configured.


## Current ChatGPT session — additional local checks

- PHP 8.4.24 `php -l` on corrected `php/Runtime/StreamHttpTransport.php`: PASS.
- PHP 8.4.24 `php -l` on updated `tests/php/OpenAiCompatibleChatModelTest.php`: PASS.
- Four adapter test cases were added after the passing matrix: oversized body, invalid JSON, sanitized transport exception, and no Authorization header without API key. PHPUnit for these new cases is pending.
- Added `license: proprietary` to `composer.json` because the repository's LICENSE is a proprietary source-visible license and `composer validate --strict` failed without the metadata. The PostgreSQL workflow must be rerun after this fix.
- No Docker build, Vercel Preview, or live inference was run by this session.


## Latest run after Composer license fix

- Commit: `29b0c957a0024bb9d06b7be2f96a9e8fe2582a1e`.
- PostgreSQL-enabled **PHP tests** workflow: run `51328615273` — SUCCESS.
- PHPUnit: `OK (17 tests, 41 assertions)`.
- This run includes the PostgreSQL-backed test suite and the four new inference adapter cases.
- New PHP 8.2/8.3/8.4 matrix plus FrankenPHP build workflow: run `51328615192` was still queued when last checked; result pending.
- Vercel commit status currently reports a build rate-limit failure; no successful Vercel Preview has been confirmed.
