---
name: nova-database
description: Designs Nova Admin persistence: MySQLi connections, a small DBAL/query builder, optional ORM, transactions, migrations, indexes and safe SQL practices.
compatibility: Pi coding agent; Nova Admin PHP 8.4+ repository.
---

# Nova Database Engineering

## Database baseline
Use MySQL or MariaDB initially. The initial driver is native MySQLi in object-oriented mode. Do not introduce PDO unless the project owner explicitly changes this requirement.

## Connection layer
- Centralize connection creation and configuration.
- Read credentials from environment/configuration outside version control.
- Keep TLS verification enabled in production.
- Set connection charset to `utf8mb4`.
- Set explicit connection and query error handling; never echo raw database errors to users.
- Support clean connection lifecycle and predictable shutdown.

## DBAL boundary
If building Nova's DBAL, keep it small and explicit:
- Connection abstraction for query execution and transactions.
- Prepared-statement binding with correct parameter types.
- Result abstraction with typed fetch helpers.
- Transaction API with commit/rollback and nested-transaction policy documented.
- Query builder with allow-listed identifiers and bound values.
- Driver-specific SQL isolated behind adapters.

Never attempt to bind table names, column names or sort directions as ordinary values. Validate identifiers against schema/allow-lists.

## ORM policy
An ORM is optional and must be built on the DBAL, not coupled to HTTP. Start with explicit repositories and query objects. Add entity mapping, relations, hydration and unit-of-work behavior only when justified. Avoid a broad, fragile Active Record API.

## Schema and migrations
- Every schema change gets a versioned migration.
- Include indexes for foreign keys, lookup fields, status/date filters and unique constraints.
- Use foreign keys where supported and appropriate.
- Use UTC timestamps consistently.
- Use UUID identifiers where the established Nova schema calls for them; do not change identifier strategy casually.
- Define rollback behavior and note migrations that cannot safely be reversed.
- Test migrations against a disposable database.

## Query safety and performance
- Use prepared statements for all user-controlled values.
- Avoid N+1 queries; use explicit joins or batched reads.
- Paginate large result sets; cap page size.
- Add indexes based on actual query patterns and query plans.
- Do not use `SELECT *` in performance-sensitive or stable repository queries.
- Never trust client-provided tenant/user scope; derive authorization scope on the server.

## Data integrity
Use transactions for multi-step writes such as publishing content plus metadata, deleting a media record plus relations, or changing role assignments. Define unique constraints and conflict behavior at the database layer as well as in application validation.
