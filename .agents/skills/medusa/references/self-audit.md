# Self-audit checklist

Loaded from `SKILL.md` before the final response of any task that changed or reviewed project code.

Each row is a check with one source of truth. The rule itself lives in the named section; this file
only lists what to verify, so a rule is never restated in two places.

## How to use

- Run every row whose `Applies to` matches the task.
- A row that fails is a violation: fix it before responding.
- For review/explanation-only tasks, report the violation instead of changing files.
- State in the final response what was run, what could not be checked, and why.

## A. Contract and boundaries

| ID | Check | Applies to | Source |
|---|---|---|---|
| A1 | Every used namespace, class, method, function, signature, and return type is confirmed by the selected JSON entry, its `source.path`, or core/shared-layer code | any code change | `references/api-contract.md` section 5 |
| A2 | No `source.doc` page was inferred from an API name or source layer when `source.doc` is absent | any API use | `references/api-contract.md` section 3 |
| A3 | Documents were selected from `source.doc` first and `references/docs-map.md` only for uncovered topics | any API use | `references/api-contract.md` section 3 |
| A4 | Changed code does not replace a confirmed API/contract with raw PHP, SQL, Twig, Vite, JS, Vue, or React | any code change | `references/api-contract.md` section 5 |
| A5 | `www/medusa`, `www/frontend/_shared`, `.aiignore` paths, and `www/init.php` outside its bootstrap purpose are untouched | any code change | `references/api-contract.md` section 6 |
| A6 | No parallel architecture was introduced where the zone already has a confirmed pattern | any code change | `references/api-contract.md` section 6 |
| A7 | Solution order was followed: Medusa mechanism, same-zone pattern, installed package, gate fallback | any code change | `references/api-contract.md` section 7 |

## B. Change mode and scope

| ID | Check | Applies to | Source |
|---|---|---|---|
| B1 | From-scratch or Patch mode was chosen correctly for the task | any code change | `SKILL.md` section 2 |
| B2 | Patterns were taken only from the same zone/entity/runtime context | any code change | `SKILL.md` section 1 |
| B3 | Existing naming, style, and public contract were preserved unless the fix requires otherwise | patch | `SKILL.md` section 2 |
| B4 | No generic service, repository, manager, use-case, DTO, or domain-layer directory was added | backend | `references/backend.md` |
| B5 | Every new directory, namespace, or frontend entity is required by the task and allowed by the mode | any code change | `SKILL.md` section 2 |
| B6 | The first added project class also registered its namespace in `LOADER_ASSOC_NAMESPACE_DIRECTORY`, so the created directory actually autoloads | backend | `AGENTS.md` R3.2, `references/backend.md` |

## C. HTTP, data, and infrastructure

| ID | Check | Applies to | Source |
|---|---|---|---|
| C1 | CRUD entities follow the resource contract; custom routes are used only outside it | routes | `references/http-routing.md` |
| C2 | Route declarations are minimal; handlers take `Request` plus URI params only | routes | `references/http-routing.md` |
| C3 | Handlers and resource methods return confirmed concrete response objects | routes | `references/http-routing.md` |
| C4 | HTML escape mode follows the selected API entry | routes | `references/http-routing.md` |
| C5a | DB, Redis, storage, session/cookie, mail, and queue use confirmed APIs and bootstrap globals | backend | `references/backend.md`, `references/database.md` |
| C5b | Helpers, functions, constants use confirmed APIs (not invented) | backend | `references/backend.md` |
| C5c | Frontend code uses the backend contract, not raw AJAX or direct DB calls | frontend | `references/frontend.md` |
| C6 | Schema changes are reflected in `.data/dump.sql` or a confirmed migration mechanism | database | `references/database.md` |
| C7 | Application SQL stays in models and never concatenates user input | database | `references/database.md` |
| C8 | Long queue/cron work is outside the request path | backend | `references/backend.md` |
| C9 | Mail and notification producers and handlers use confirmed mail/queue/cron APIs | backend | `references/backend.md` |

## D. Security, texts, and UI

| ID | Check | Applies to | Source |
|---|---|---|---|
| D1 | Auth/security, validation, and upload logic use confirmed APIs plus endpoint/model-scoped local code only | security | `references/security.md` |
| D2 | Required limits, TTLs, CSRF/captcha/lockout decisions are explicit, not hidden constants | security | `references/security.md` |
| D3 | Validation runs server-side before DB/storage/mail/queue effects | security | `references/security.md` |
| D4 | Field validation errors use the existing project format or one `JsonError` `errors` map | security | `references/security.md` |
| D5 | Upload policy is explicit; no arbitrary upload types are accepted | security | `references/security.md` |
| D6 | User-facing texts use registered localization, split by semantic zone/entity | localization | `references/localization.md` |
| D7 | Frontend labels and messages come from the backend contract, not a local dictionary | localization | `references/localization.md` |
| D8 | Frontend code stays in `www/frontend/`, uses Vue by default, and does not bypass the contract with a separate SPA | frontend | `references/frontend.md` |
| D9 | UI code is split by entity/sections; prop schemas live in `props.js`, logic in `script.js` | frontend | `references/frontend.md` |
| D10 | Both directions were checked: the zone has no project UI component or installed UI library → PrimeVue/PrimeReact is used for every interactive control; the zone already has one → Prime UI was not added in parallel | frontend | `references/prime-ui.md` |
| D11 | Prime UI imports match the target framework, the selected package line, and the installed version | frontend | `references/prime-ui.md` |
| D12 | Blocked install/verification was reported as unverified, without host or generic runtime fallback | frontend | `references/frontend.md` |

## E. Artifacts and execution

| ID | Check | Applies to | Source |
|---|---|---|---|
| E1 | Config, dump, SEO, dependencies, public URLs, and public API/state contracts changed only when required | any code change | `SKILL.md` section 2, `references/backend.md` |
| E2 | Restricted env files were read or changed only with an explicit user requirement; `.env.example` was updated only for a new task env key and never read as the key source | any code change | `AGENTS.md` R1.7-R1.9, `references/backend.md` |
| E3 | New env/config keys have defaults and no hidden runtime fallback | backend | `references/backend.md` |
| E4 | Dependency additions are justified and installed in the container when lock files changed | dependencies | `references/backend.md` |
| E5 | Documentation placeholder values are not treated as project defaults | any code change | `references/backend.md` |
| E6 | Commands ran in the `web` container from `/var/www/html` after the bind-mount gate passed | any command | `references/docker-first.md` |
| E7 | No host or generic-image runtime fallback was used | any command | `references/docker-first.md` |
| E8 | Checks from `SKILL.md` section 4 were performed, or the reason and limitation are stated | any code change | `SKILL.md` section 4 |
| E9 | No key matching `PASSWORD`, `PASS`, `SECRET`, or `KEY` reached frontend state JSON, Twig context, responses, logs, or committed files | any code change | `AGENTS.md` R1.9, `references/backend.md` |
