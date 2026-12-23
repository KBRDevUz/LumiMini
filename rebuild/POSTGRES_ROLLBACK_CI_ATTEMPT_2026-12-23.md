# PostgreSQL rollback regression CI validation — 2026-12-23

This branch is based on the exact PR #16 head commit
`8e56e22301e9912d44f1a14a254460ba130230bc` and adds this record solely to
trigger the repository's `rebuild/**` push workflows against the new
`tests/php/PostgresConversationStoreRollbackTest.php` file.

## Result

- Workflow: https://github.com/KBRDevUz/LumiMini/actions/runs/51379213315
- PostgreSQL service: PostgreSQL 16.
- PHP extension: `pdo_pgsql`.
- Test DSN and test credentials were injected by the workflow environment.
- `composer test`: **PASS — 18 tests, 45 assertions**.
- Parent PR #8 baseline: 17 tests, 41 assertions. The extra test and four
  assertions confirm the new rollback regression test was discovered and run.
- No test skip was reported in the PHPUnit output.

The separate live-inference smoke workflow on this same commit failed before
receiving an HTTP response. That failure is unrelated to this PostgreSQL test
and is recorded separately in PR #20.

This branch exists as CI evidence for PR #16; it does not replace PR #16 and
must not be merged independently.
