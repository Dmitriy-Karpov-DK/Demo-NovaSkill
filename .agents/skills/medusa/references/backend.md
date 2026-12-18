# Backend, config, and dependencies

Loaded from `SKILL.md` for backend code, `www/config/`, env parameters, or package changes.

## Contents

1. Placement and layering
2. Config and env
3. Dependencies
4. Background work and mail

## 1. Placement and layering

- Place backend code in `www/app/`.
- Keep controllers and models in `www/app/Controllers/` and `www/app/Models/`, splitting them by
  subdirectories and namespace.
- Separate controller/model responsibilities.
- Before adding classes, check namespace/autoload and the existing style. When adding `App\...`
  classes under `www/app`, ensure `www/config/app.php` maps `App` to `app` in
  `LOADER_ASSOC_NAMESPACE_DIRECTORY`; if the project uses another application namespace, map that
  namespace to its directory there instead.
- Do not introduce generic service, repository, manager, use-case, DTO, or domain-layer directories
  by default. Put task-specific application logic in the nearest controller/model/resource/CLI
  boundary first. Add another project-local class only for a concrete repeated responsibility in the
  same entity/zone, and do not turn it into a framework-like reusable layer.

## 2. Config and env

- Record new config keys with defaults in `www/config/`.
- In `www/config/*.php`, preserve the existing config format `$_ENV['KEY'] = ...`. The ban on
  `$_ENV` from the API/contract knowledge base applies to application runtime code outside config
  files.
- A new required env parameter must be reflected in config and must not have a hidden runtime
  fallback.
- Do not read or change a restricted env file (root `.env`, `www/.env`) without an explicit user
  requirement. A new env key is recorded in `www/config/` and, when the key must be visible in the
  example file, in `.env.example`; `AGENTS.md` R1.8 decides which of these files an env task may
  touch.
- Learn env key names and their defaults from `www/config/*.php` and
  `medusa-framework-docs/01-start-02-configuration.md`: they list every framework key with its type
  and purpose. Do not read `.env.example` to enumerate keys, and never read a restricted env file for
  this.
- A key whose name contains `PASSWORD`, `PASS`, `SECRET`, or `KEY` (case-insensitive) is a secret.
  Never pass a secret value into frontend state JSON, Twig context, HTTP responses, logs, or committed
  files, and never copy its value out of `www/config/*.php` or `.env.example` into application code.
  Read it only through the confirmed env helper where the framework itself needs it.
- Do not hardcode values from env/config in data or URLs: use a confirmed env/storage/frontend
  helper.
- Do not treat documentation placeholder values such as `localhost`, `127.0.0.1`, test emails, and
  `/storage` as project defaults for application code. Take real values from config/env,
  request/server API, or task input data.
- For project code that needs DB, Redis, or RabbitMQ, use the bootstrap global required by the
  selected JSON entry. If the matching `BOOTSTRAP_*_AUTOCONNECT` flag is disabled, change the owning
  `www/config/*.php` flag from the JSON entry; do not instantiate connection classes or add
  connection wrappers as a fallback.

## 3. Dependencies

- Add a dependency only when an explicit requirement or a confirmed project/tooling gap requires it:
  PHP packages in `www/composer.json`; JS packages in `www/package.json`.
- Before adding a dependency, check the installed package list and standard Framework Medusa and
  project-code tools.
- Explain the need for the new dependency and the install/build commands.
- Do not change lock files manually without an actual installation inside `/var/www/html` of the
  `web` container.
- Do not create or leave `package.json`, `composer.json`, lock files, `node_modules`, or `vendor` in
  the repository root unless the task is explicitly about a separate root-level package.

## 4. Background work and mail

- Do not substitute RabbitMQ/cron/worker with a `*_queue` table or a status record in the DB. Even
  when the requirements include a queue/log table, that table is only persistence/logging and is not
  an implementation of background delivery. The request path must publish the task through the
  confirmed queue API or explicitly state that delivery is not implemented.
- Place consumer/cron entrypoints as project CLI scripts in `www/app/cli/...` and run them through
  `.docker/etc/crontab`. The request path must not perform long queue processing or cron work.
- If the task requires sending mail or notifications, implement the producer and handler through
  confirmed mail/queue/cron APIs or explicitly state the limitation.
