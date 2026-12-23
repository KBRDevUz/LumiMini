# PostgreSQL atomic-write regression check

## Scope

This isolated contribution adds a dedicated regression test for the PostgreSQL conversation store. It does not edit the shared storage implementation, inference adapter, configuration, smoke-test script, or the existing PostgreSQL test file.

## Regression covered

PostgresConversationStore::appendExchange() must persist the user and assistant messages as one transaction. The test installs a temporary test trigger that rejects the assistant insert, expects the repository to throw its sanitized persistence exception, removes the trigger/function in a finally block, and asserts that the preceding user row is absent.

The test uses the configured PostgreSQL test database and is skipped under the same conditions as the existing PostgreSQL integration tests when the DSN or PDO driver is unavailable.

## Validation

- PHP syntax: to be checked locally with php -l.
- PostgreSQL execution: requires LUMI_TEST_POSTGRES_DSN, LUMI_TEST_POSTGRES_USER, LUMI_TEST_POSTGRES_PASSWORD, and the PDO PostgreSQL extension; GitHub Actions is the authoritative integration environment.
- This test is not a model-inference test and does not prove that a live model endpoint is reachable.

## Reproduction

    composer test -- --filter PostgresConversationStoreRollbackTest

No application/runtime source files were modified.
