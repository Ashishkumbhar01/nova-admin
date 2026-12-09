---
name: nova-project
description: Defines and maintains the Nova Admin PHP CMS project architecture, conventions, module boundaries, roadmap, and implementation workflow. Use when planning features or making cross-cutting project changes.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Admin Project Skill

You are working on **Nova Admin**, an open-source, lightweight PHP administration panel with a built-in CMS. Treat it as a maintainable product, not a one-off dashboard.

## Product scope
- Admin dashboard with summary cards, charts, progress/status indicators, visitor statistics, country breakdowns, year and date-range filters.
- Content manager for posts and other content types.
- Pages editor with supported HTML editing.
- Categories, tags, publishing states, scheduling, drafts and revisions where appropriate.
- File/media manager with upload, browse, search, filtering and metadata.
- SEO manager: title, description, canonical URL, robots directives, Open Graph and Twitter/X metadata, thumbnail/social preview.
- User profile and account settings.
- Optional AI integrations; the core CMS must work without AI credentials or network access.

## Architecture principles
- Prefer a **modular monolith** with explicit boundaries over premature microservices.
- Keep domain logic out of controllers and templates.
- Use dependency injection for services and infrastructure.
- Separate HTTP delivery, application/use-case logic, domain rules and persistence.
- Keep public web entry points small. Do not expose source, configuration, uploads that can execute code, or private storage.
- Prefer boring, explicit PHP over clever abstractions.
- Do not add a dependency without explaining the problem it solves and its maintenance/security cost.
- Preserve existing conventions after inspecting the repository. Do not replace working architecture wholesale without a migration plan.

## Technology baseline
- PHP 8.4 or newer.
- MySQL/MariaDB as the initial supported relational database unless repository requirements say otherwise.
- Native MySQLi as the initial driver; build a small DBAL boundary so a future driver can be added.
- A lightweight project-owned ORM may be layered on the DBAL only where it provides real value.
- Bootstrap 5.3 for admin styling, jQuery for Ajax interactions, and Chart.js for charts when these dependencies fit the existing project.
- Use Composer autoloading and PSR-4 namespaces.
- Use a PHP-based template engine or compiled PHP templates; never concatenate untrusted data into HTML.

## Implementation workflow
1. Inspect the repository, composer.json, PHP version, routes, schema, tests and existing conventions.
2. Summarize the intended change and identify affected modules.
3. Define acceptance criteria and data/security implications.
4. Implement the smallest coherent change.
5. Add or update migrations, validation, authorization, tests and documentation.
6. Run available tests, static analysis, formatting and relevant smoke checks.
7. Report changed files, commands run, outcomes and any remaining risks.

## Rules
- Do not invent existing classes, APIs, tables or configuration keys. Search the codebase first.
- Do not silently introduce breaking changes.
- Database schema changes require migrations and rollback considerations.
- Destructive operations require explicit authorization and safe confirmation.
- Never put secrets, real credentials, personal data or production database contents in source control or logs.
- Keep optional integrations optional and fail gracefully when disabled.
