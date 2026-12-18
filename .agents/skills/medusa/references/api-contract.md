# API contract and change gates

Loaded from `SKILL.md` before any Medusa project-code change, API/contract review, API/contract
debugging, or API/contract explanation.

## Contents

1. Project facts
2. Sources of truth
3. Document selection
4. Knowledge base usage
5. API contract gate
6. Change boundaries
7. Solution priority

## 1. Project facts

- Framework Medusa is a compact solution for small and medium projects.
- Key paths:
  - core: `www/medusa`;
  - shared frontend: `www/frontend/_shared`;
  - project bootstrap file: `www/init.php`;
  - web and API routes: `www/routes/web.php`, `www/routes/api.php`;
  - logs: `www/logs`.

## 2. Sources of truth

Sources of truth, in order: API/Contract Knowledge Base, core/shared-layer code, and selected Medusa
framework documents.

If the JSON or a selected Medusa framework document conflicts with `source.path` or with
core/shared-layer code, the code has priority.

Stable project-level patterns confirm placement and usage pattern only. They never confirm
namespaces, signatures, or return types. Do not use fresh, disputed, or already marked-as-violating
project code as an example.

## 3. Document selection

- For every actually used JSON entry that has `source.doc`, read the matching page before
  implementing, reviewing, or explaining that API.
- If `source.doc` is an array, read only the entries whose topic matches the actually used
  method/contract. Read several entries only when that method/contract spans them.
- If `source.doc` is absent, do not search for an artificial document. Confirm the API by
  `source.path` instead.
- For broad tasks, process zones one by one and do not front-load all candidate documents.
- Use `references/docs-map.md` only for topics not covered by a selected JSON entry, or for
  cross-zone project workflow topics.
- Read additional Medusa framework documents only when they are required to make or verify the
  specific change.

## 4. Knowledge base usage

Required structured reference for API/contract lookup, signatures, call style, and project-code
restrictions: `medusa_api_and_contract_knowledge_base.json`.

Read the whole JSON structure once per task - top-level keys, `agent_contract`, and the entry list -
through structured queries or bounded range reads, then query individual entries by API name.
Never print the whole file in one tool output. Treat truncated output as unread until the missing
ranges are checked.

The file is pretty-printed, so bounded reads by line range work. Read it in this order:

1. `agent_contract` as one bounded range (it precedes `api_tools`).
2. Entry boundaries: search the line-anchored pattern `^    \{`; each match starts one `api_tools`
   entry, and the match lines form the index of the file.
3. The needed entry: search `"fqcn"` or `"name"` or `"key"` combined with the short API name (for
   example `"fqcn".*Request`), then read from the boundary line at or before the match to the next
   boundary. Entries vary widely in size, so never assume a fixed read length.

FQCN values in the JSON use double backslashes (`Medusa\\Http\\Request`), so searching a full
namespace with single backslashes returns nothing: search by the short name.

Follow `agent_contract.must_read_for` and `agent_contract.interpretation`. If a suitable API is
absent from the JSON, apply section 5.

## 5. API contract gate

It is forbidden to invent namespaces, classes, methods, functions, signatures, and return types.

If the needed symbols are not confirmed by the selected JSON entry, its `source.path`, or
core/shared-layer code:

1. Find a confirmed API from the same task area in the JSON, in `source.path`, or in a directly
   relevant Medusa framework document. Do not choose an API by a similar name or generic purpose.
2. For the usage pattern, verify `source.doc` if present, plus only pre-existing patterns from the
   same project zone that were not created by the current task and are not marked as violations.
   They must not conflict with the JSON, `source.path`, core/shared-layer code, or this guide.
3. If the API is absent, use a minimal project-local implementation for the missing task-specific
   application logic only, inside the project application zone this guide allows for the task type.
   Do not add a reusable framework-like layer, reimplement the
   framework/bootstrap/DB/storage/session/cookie/mail/localization/frontend-contract layer, or wrap
   an existing Medusa/bootstrap API in a custom facade for the sake of a familiar MVC layer.
4. Do not create pseudo-Medusa APIs in `www/medusa`.
5. State in the final response that a standard API was not found.

## 6. Change boundaries

- Do not change `www/medusa` and `www/frontend/_shared`. Only reuse of their classes, traits,
  interfaces, helpers, and shared code through the intended extension mechanisms is allowed.
- Outside those two paths, change only files directly related to the task.
- Use `www/init.php` only as the project bootstrap file and for its intended purpose.
- Do not create a parallel architecture if the same project zone already has a confirmed pattern
  for this task.

## 7. Solution priority

Apply in order:

1. standard Framework Medusa mechanism;
2. existing implementation from the same zone/entity in the project that does not conflict with this
   guide;
3. already installed package;
4. only the fallback allowed by section 5 for missing task-specific application logic.

If the selected task area has an entry in the API/Contract Knowledge Base, follow it before moving
to the next option.
