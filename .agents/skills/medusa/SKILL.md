---
name: ai-skills
description: "Guide for developing projects on Framework Medusa. Use it when creating, changing, debugging, or explaining a Medusa project. For API/contract lookup, first use medusa_api_and_contract_knowledge_base.json, and select only directly relevant Medusa framework documents."
---

# Medusa Project Guide

Project specification for **Framework Medusa** projects and the entry point for
`references/*.md` and `medusa-framework-docs/*.md`.

Sources of truth and document selection: `references/api-contract.md` sections 2-3.

## Contents

1. Workflow
2. Change modes
3. Zone index
4. Testing
5. Audit and documents

## 1. Workflow

Run these phases in order.

| Phase | Action | Output |
|---|---|---|
| 1. Classify | Determine the work type: new functionality, patch, debugging, code explanation, or another explicitly requested Medusa project task | work type |
| 2. Zone | Split the task by zones and open the matching reference from section 3 | zone list with the matched reference and the read/no-need decision for every row of section 3 |
| 3. Contract | Match the task with `medusa_api_and_contract_knowledge_base.json` and apply `references/api-contract.md` | confirmed API set |
| 4. Implement | Apply section 2 mode and the loaded zone references | scoped change |
| 5. Check | Run section 4 checks for the changed zones | check results |
| 6. Audit | Run every applicable row of `references/self-audit.md` | pass or fixed violations |

### Phase 2 gate (blocking)

Section 3 is a closed list, not a menu: evaluate every row against the task and record it as
`read` or `not required + reason`. The gate passes only when all rows are recorded and every `read`
reference was actually opened.

Until the gate passes, do not: choose a stack, library, framework, or styling approach; propose
implementation options; ask the user a tooling question; create or edit files. Clarifying task
requirements that do not name a tool (content, language, target address, scope) is not a tooling
question and stays allowed.

A question asked before the gate passes is invalid even if the user answered it: the answer cannot
authorize a choice the mandatory references forbid. Re-ask it after the gate, limited to the layer
the references leave to the user.

Phase 3 rules:

- Apply `references/api-contract.md` in this order: section 4 (knowledge base usage) → section 3
  (document selection) → section 5 (API contract gate). Do not run the section 5 gate before the
  documents required by section 3 are read.
- Section 3 and section 5 form one chain: no `source.doc` → confirm by `source.path`; `source.path`
  absent or not confirming → only then apply the section 5 fallback. Never stop at "no document
  found" and never jump to a project-local implementation while a confirming `source.path` or JSON
  entry was not checked.
- Do not dump the full JSON into one tool output. Treat truncated output as unread until the missing
  bounded ranges or structured queries are checked.
- For broad tasks, process zones one by one and do not front-load all candidate documents.

Phase 4 rules:

- Check files from the same zone, entity, backend/frontend entity, or runtime context. Do not
  transfer patterns from another area only because of a similar name or generic purpose.
- Make scoped changes only in allowed zones.

Phase 6 rules:

- Phase 6 is the self-audit itself, not a summary of it: load `references/self-audit.md`, evaluate
  every row whose `Applies to` matches the task, fix every failing row, and only then respond.
- Reporting what was run does not replace the row-by-row evaluation. A skipped row is an unrun audit.
- Before the final response, state what was run, what could not be checked, and why.

## 2. Change modes

| Mode | Use when | Rules |
|---|---|---|
| From-scratch | the task creates new functionality or a new project component in an existing project layer | apply phase 4 to the new feature area first; create new files only in allowed zones; add backend, routes, frontend, `.data/dump.sql`, config, dependencies, and SEO files only when an explicit requirement or the changed behavior requires that artifact |
| Patch | the task changes an existing implementation, fixes a bug, or clarifies behavior | study existing files before editing; preserve namespace, naming, style, public URLs, and API/state format unless they conflict with this guide or cause the violation being fixed; change the public contract only when explicitly required; change only the lines or blocks required for the fix; update `.data/dump.sql`, config, dependencies, or SEO files only if the edit actually affects the DB, env/config, dependencies, public URLs, indexing, or site structure |

## 3. Zone index

Read the reference before editing the zone. A zone not listed here still requires
`references/api-contract.md` section 5.

| Zone | Reference |
|---|---|
| API contract, project facts, boundaries, solution priority, document selection | `references/api-contract.md` |
| Docker, PHP/Composer/Node/npm runs, install, build, HTTP checks | `references/docker-first.md` |
| Backend, `www/app`, config, env, dependencies, cron, queue, mail | `references/backend.md` |
| Database, `.data/dump.sql`, SQL | `references/database.md` |
| Routes, resources, handlers, responses | `references/http-routing.md` |
| Twig, Vue, React, frontend entity layout | `references/frontend.md` |
| PrimeVue, PrimeReact, PrimeIcons | `references/prime-ui.md` |
| Auth, security controls, validation, uploads | `references/security.md` |
| Localization | `references/localization.md` |
| SEO, `robots.txt`, `sitemap.xml` | `references/seo.md` |
| Document selection fallback: topics with no `source.doc`, cross-zone workflow | `references/docs-map.md` |

## 4. Testing

Run project checks inside the `web` container only after the bind-mount gate from
`references/docker-first.md` section 3 has passed and required Docker services are running or can be started
without violating `.aiignore`.

Minimum checks:

- after changing executable PHP code: `docker compose exec -T web php -l /var/www/html/<path>`;
- after changes in routes, controllers, views, and status logic:
  `docker compose exec -T web curl -s -o /dev/null -w '%{http_code}' http://127.0.0.1/<route>`;
- if page rendering or frontend changed: `docker compose exec -T web curl -s http://127.0.0.1/<route>`;
- after changes to JS/Vue/React/Vite/npm dependencies: run npm lint/build/test commands declared in
  `www/package.json` that match the changed area, from `/var/www/html`;
- for `.data/dump.sql`, run DB and SQL lint checks only through an existing project command executed
  in the `web` or `db` container that owns that command. Do not add host or generic SQL tooling.

The no-host and no-generic-runtime rule from `references/docker-first.md` section 2 and section 4 still applies.

## 5. Audit and documents

- Before the final response, run `references/self-audit.md` and fix any failing row.
- For API/contract lookup, `medusa_api_and_contract_knowledge_base.json` comes first. Its
  `source.doc` selects the framework document.
- Use `references/docs-map.md` only for topics with no `source.doc` attachment or for cross-zone
  workflow topics.
