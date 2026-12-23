# PostgreSQL rollback regression CI validation — 2026-12-23

This branch is based on the exact PR #16 head commit
`8e56e22301e9912d44f1a14a254460ba130230bc` and adds this record solely to
trigger the repository's `rebuild/**` push workflows against the new
`tests/php/PostgresConversationStoreRollbackTest.php` file.

The test must be discovered and executed by PHPUnit with the PostgreSQL service
and `pdo_pgsql` enabled. A green workflow that checks out the parent PR #8
commit or omits the new test is not sufficient evidence.

Run result: pending.
