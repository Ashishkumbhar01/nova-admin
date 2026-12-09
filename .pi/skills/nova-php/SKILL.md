---
name: nova-php
description: Implements Nova Admin backend features using modern PHP 8.4+, Composer, PSR-4, clean architecture, services, controllers, validation and maintainable error handling.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova PHP Engineering

## Before coding
Inspect `composer.json`, `composer.lock`, PHP runtime, namespace conventions, autoloading, routes, and existing abstractions. Follow the repository's actual design.

## PHP standards
- Target PHP 8.4+ unless the project explicitly sets another baseline.
- Use `declare(strict_types=1);` in new PHP source files where compatible with project conventions.
- Use typed properties, parameter and return types, enums, readonly properties/classes where appropriate, constructor property promotion, and explicit interfaces.
- Use PSR-4 autoloading and PSR-12-compatible formatting.
- Prefer composition, small services and explicit dependencies.
- Avoid global mutable state, service-locator access throughout business logic, giant controllers and god classes.
- Do not use deprecated APIs or suppress errors to hide defects.

## Suggested layers
- `src/Http/Controllers/` — request/response orchestration only.
- `src/Http/Middleware/` — authentication, authorization, CSRF, rate limits.
- `src/Application/` — use cases and application services.
- `src/Domain/` — entities, value objects, policies and domain exceptions.
- `src/Infrastructure/` — database, filesystem, mail and external adapters.
- `src/Support/` — narrowly scoped shared utilities.
- `templates/` or `resources/views/` — presentation only.
- `database/migrations/`, `database/seeders/`.
- `tests/` — unit, integration and feature tests.

Adapt this layout to the existing repository rather than duplicating layers.

## HTTP handling
- Validate method, route parameters, content type and request size.
- Keep request parsing separate from business rules.
- Return consistent status codes and response formats.
- Do not expose stack traces, SQL, filesystem paths or secrets in production responses.
- Centralize exception-to-response mapping and structured logging.

## Validation and errors
- Validate all input server-side, including IDs, enum values, uploaded files and pagination.
- Normalize input only where the domain requires it; do not silently mutate user content.
- Use domain-specific exceptions and a consistent validation error format.
- Escape output at the rendering boundary; validation is not output encoding.

## Completion criteria
Every feature should include appropriate types, authorization, validation, tests, migration changes if needed, and concise documentation.
