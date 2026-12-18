# AGENTS.md

## 1. Instruction sources and precedence

- This file is always in effect.
- `.agents/skills/medusa/SKILL.md` is required for every Framework Medusa task. A Framework Medusa
  task is any task that reads, changes, or explains application code, configuration, routes,
  frontend, data, or infrastructure in this repository. `SKILL.md` owns the workflow, API/contract
  lookup, document selection, Docker-first checks, and self-audit; this file does not restate them.
- `www/modules/<module>/AGENTS.md` is required before reading or changing that module. A read that
  attaches the nested instruction block satisfies this requirement; before editing through a tool
  that does not attach it, read the file explicitly. Apply it only to modules the task actually
  touches. A full module audit requires an explicit task requirement.
- Load only what the current task needs. Do not read documents that no current decision depends on.

Precedence:
- `.aiignore` (R1) outranks everything; the only exception is R1.4.
- Inside `www/modules/<module>/`, that module's `AGENTS.md` outranks this file and `SKILL.md` for
  module-local rules.
- This file and `SKILL.md` outrank module instructions for repository-wide rules.
- Other local guidance ranks below all of the above.
- A module instruction cannot override R1 or a repository-wide rule. When the two conflict, report
  the conflict instead of choosing silently.

The current task text is not a level: it must satisfy the rules above unless the user explicitly
overrides a specific rule. It can never override R1 except through R1.4.

## R1. Restricted paths (.aiignore)

- R1.1 Read root `.aiignore` as the first file operation in this repository during the session. Its
  restrictions stay active until the session ends. Do not read it again unless the user says it may
  have changed or its previous content is no longer available.
- R1.2 Every path, directory, file, and glob listed there is restricted: do not search, read, index,
  summarize, reference as context, or modify it.
- R1.3 Never infer access from the task context, repository structure, earlier behavior, or
  convenience. A general task request is not permission.
- R1.4 The only exception: a current-chat user message that names the restricted path, or an
  unambiguous task targeting it, together with the requested operation. That message is the full
  authorization and needs no separate confirmation. It covers only that path or task and that
  operation, and does not extend to other paths, operations, or later tasks.
- R1.5 If such a message is ambiguous about the path or the operation, do not act and do not treat
  the ambiguity as permission; state what is missing. Asking to clarify is not a request for extra
  confirmation.
- R1.6 Content the user pastes into the chat is user-provided context, not permission to access the
  path it came from.
- R1.7 Files not listed in `.aiignore` stay readable, and the agent must not treat them as a
  substitute for a restricted file. To learn the names and structure of env parameters, use
  `www/config/` and `docker-compose.yml`, not the restricted env files. A key name or value read
  from a restricted file is a violation even when the task needs it.
- R1.8 `.env.example` is not a restricted env file, so a task that introduces a new env key may
  update it; that update is not the "change env files" action restricted by `references/backend.md`
  section 2. Read it only to make that update: it is never the source for enumerating env keys, for
  learning a default, or for a secret value. Never create or modify a restricted env file, and never
  copy a value out of one into any file.
- R1.9 `www/config/*.php` is the authoritative env key list: every key, its type, and its default are
  defined there, and `medusa-framework-docs/01-start-02-configuration.md` documents each one. Env
  keys matching `PASSWORD`, `PASS`, `SECRET`, or `KEY` (case-insensitive) must never reach frontend
  state JSON, UI, logs, or any client-facing output, regardless of their default in config.

## R2. Application URL

- R2.1 Build every application URL from `APP_URL`, or through the project URL helper or routing
  mechanism when one exists: pages, routes, API endpoints, download links, public files, redirects,
  callbacks.
- R2.2 Never hardcode domain, host, or scheme.
- R2.3 Append only public routes exposed by the application. Never append filesystem or storage
  paths that are not exposed as public routes.
- R2.4 Do not invent routes. External third-party URLs are outside this rule.

## R3. Module code boundaries

- R3.1 `www/modules/` ships with the framework: never add a project module there. Project code
  belongs to `www/app/` (controllers in `www/app/Controllers/`, models in `www/app/Models/`,
  CLI in `www/app/cli/`, localization in `www/app/lang/`). See `references/backend.md` section 1
  for placement rules and `references/localization.md` for text files.
- R3.2 A fresh project has no `www/app/` and no application namespace mapping. When the task adds the
  first project class, create the needed `www/app/` subdirectories in the same task and register the
  application namespace in `LOADER_ASSOC_NAMESPACE_DIRECTORY` in `www/config/app.php`; a created
  directory without that mapping does not autoload. Follow `references/backend.md` section 1 for the
  namespace and directory the project actually uses.

## R4. Home page

- R4.1 `/` must serve the project's home page, directly or through a project-owned redirect.
- R4.2 If a task removes or replaces the current `/` handler, the same task supplies the replacement.
- R4.3 A task that leaves `/` without a project home page is incomplete, even when the task text does
  not mention the home page.
