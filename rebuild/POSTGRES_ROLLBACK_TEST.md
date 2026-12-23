# PostgreSQL atomic-write regression check

## Scope

This isolated contribution adds a dedicated regression test for the PostgreSQL conversation store. It does not edit the shared storage implementation, inference adapter, configuration, smoke-test script, or the existing PostgreSQL test file.

## Regression covered

`PostgresConversationStore::appendExchange()` must persist the user and assistant messages as one transaction. The test installs a temporary PostgreSQL trigger that rejects the assistant insert, expects the repository to throw its sanitized persistence exception, removes the trigger/function in a `finally` block, and asserts that the preceding user row is absent.

The test uses the configured PostgreSQL test database and is skipped when the DSN or PDO PostgreSQL driver is unavailable.

## Validation

- PHP syntax: PASS — checked locally with PHP 8.4.24 (`php -l`).
- PostgreSQL integration: PASS — GitHub Actions run [51379213315](https://github.com/KBRDevUz/LumiMini/actions/runs/51379213315).
- The run used PostgreSQL 16, `pdo_pgsql`, and the configured `LUMI_TEST_POSTGRES_DSN`.
- PHPUnit result: **18 tests, 45 assertions — PASS**. The parent PR #8 baseline was 17 tests and 41 assertions, so this contribution adds one discovered test and four assertions.
- The test suite was executed through `composer test`; it was not skipped for missing PostgreSQL configuration.
- This is a database atomicity test, not evidence of live model inference.

## Reproduction

    composer test -- --filter PostgresConversationStoreRollbackTest

No application/runtime source files were modified.
