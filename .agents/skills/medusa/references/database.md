# Database and SQL

Loaded from `SKILL.md` for schema, dump, or query changes.

## Schema

- If the task changes the DB structure, tables, indexes, or initial data, study the existing models
  and `.data/dump.sql`, then update the dump.
- If no confirmed migration mechanism exists, do not create homemade migrations and do not add
  runtime schema changes such as `CREATE TABLE`, `ALTER TABLE`, or `CREATE INDEX` to the request path
  or bootstrap.
- Keep schema SQL in `.data/dump.sql` or a confirmed migration mechanism.
- If the existing DB will not receive the dump automatically, state the manual SQL/reset or
  application order.

## Queries

- Keep application SQL in the model and execute it through the confirmed DB API unless the JSON,
  `source.path`, or a directly relevant Medusa framework document confirms a higher project-level API
  for the same operation.
- Do not place SQL in routes, controllers, Twig, Vue, React, or frontend.
- Do not concatenate user input into SQL.
