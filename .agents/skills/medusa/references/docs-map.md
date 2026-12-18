# Document map for topics outside the knowledge base

Loaded from `SKILL.md`. Use it only for topics not covered by a selected JSON entry in
`medusa_api_and_contract_knowledge_base.json`, or for cross-zone project workflow topics.

The knowledge base attaches `source.doc` to 50 of the 62 documents in `medusa-framework-docs/`.
For those, read the page named by `source.doc` and do not consult this file.

The 12 documents below have no `source.doc` attachment:

| Topic | Document | Read when |
|---|---|---|
| Installation | `medusa-framework-docs/01-start-01-installation.md` | environment, services, or first run is in scope |
| Configuration | `medusa-framework-docs/01-start-02-configuration.md` | config keys, `$_ENV`, or loader mapping change |
| Architecture | `medusa-framework-docs/01-start-03-architecture.md` | a decision depends on layer or directory placement |
| Request lifecycle | `medusa-framework-docs/01-start-04-request-lifecycle.md` | a change depends on bootstrap or request order |
| Modules | `medusa-framework-docs/01-start-05-modules.md` | module loading, module config, or module init is involved |
| Cron | `medusa-framework-docs/04-infrastructure-04-cron.md` | a scheduled entrypoint or crontab change |
| Frontend config | `medusa-framework-docs/07-frontend-layer-01-frontend-config.md` | frontend entity or Vite source registration changes |
| Frontend architecture | `medusa-framework-docs/07-frontend-layer-02-frontend-architecture.md` | a new frontend entity or block layout is designed |
| Shared aliases | `medusa-framework-docs/07-frontend-layer-03-frontend-shared-alias.md` | an import alias or shared module path changes |
| Frontend entry point | `medusa-framework-docs/07-frontend-layer-06-frontend-entry.md` | `entry.js` wiring or app mounting changes |
| Twig template | `medusa-framework-docs/07-frontend-layer-07-frontend-twig-template.md` | server-rendered template structure changes |
| Frontend and backend contract | `medusa-framework-docs/07-frontend-layer-08-frontend-backend-contract.md` | any UI reads or sends data through the backend contract |

Rules:

- Read only rows that a current decision depends on. Do not load the whole map as context.
- Never infer a document from an API name or source layer. If a topic is not listed here and has no
  `source.doc`, confirm the API by `source.path` instead.
