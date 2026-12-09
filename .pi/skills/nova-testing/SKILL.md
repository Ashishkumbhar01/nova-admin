---
name: nova-testing
description: Creates and runs Nova Admin automated tests, PHPUnit suites, PHPStan analysis, migration checks, security regression tests and release quality gates.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Testing and Quality

## Testing layers
- Unit tests for domain rules, validators, formatters and services.
- Integration tests for DBAL, repositories, migrations, storage and mail adapters.
- Feature tests for HTTP routes, authentication, authorization, CMS workflows and Ajax endpoints.
- Regression tests for every fixed bug.
- Security tests for negative and abuse cases.

## Test discipline
- Inspect the existing test framework and scripts before adding tools.
- Use isolated test configuration and disposable databases.
- Never run destructive tests against production data.
- Use factories/fixtures with deterministic data.
- Avoid tests that depend on real external APIs; mock adapters or use local fakes.
- Test both success and failure paths.
- Assert authorization failures, not just successful admin flows.

## Quality gates
Run the project's available commands for:
- PHPUnit or the established test runner.
- PHPStan at the configured level.
- Code formatter/linter.
- Composer validation and dependency checks.
- Migration up/down checks against a disposable database.
- Frontend lint/build checks if configured.

Do not invent command names. Read `composer.json` scripts and project documentation first.

## Feature acceptance
A feature is not complete until relevant tests pass, validation and authorization are covered, schema changes have migrations, and documentation is updated. Report tests that could not be run and why; never claim they passed without running them.
