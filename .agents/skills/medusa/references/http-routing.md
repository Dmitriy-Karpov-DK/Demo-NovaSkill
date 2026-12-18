# HTTP, routing, and responses

Loaded from `SKILL.md` for routes, resources, controllers, and response objects.

## Contents

1. Route files
2. CRUD resources
3. Regular routes
4. Handler signature
5. Response objects

## 1. Route files

- Confirm Web/API route files and usage pattern through routing docs; confirm route API and
  signatures through the selected API entry and `source.path`.
- Web and API route declarations must be minimal. Pass business logic to the controller/model.

## 2. CRUD resources

- For CRUD entities, first design a separate resource controller using the confirmed Resource
  interface, then register it through the resource routing API.
- A task-provided REST endpoint list such as `GET/POST /api/items` and
  `GET/PATCH/DELETE /api/items/{id}` is still a CRUD resource requirement; it is not permission to
  replace resources with custom regular routes.
- If the selected Resource API entry or attached Medusa framework documents do not list separate
  resource actions, keep the required interface methods and return a confirmed API error response
  with HTTP 405 instead of moving to custom routes.
- Do not replace a set of CRUD resources with one generic-dispatcher controller or an entity-config
  table. Multiple CRUD modules in one MVP are still multiple resource controllers/models. Shared
  helper methods are allowed only after each resource has its own controller boundary. The exception
  is an explicit task requirement that does not fit the resource contract.

## 3. Regular routes

- Use regular routes for non-standard actions, separate pages, webhooks, and scenarios that do not
  fit the resource contract.

## 4. Handler signature

- A regular `Route`/`Api` handler accepts `Request $request` as the first argument; subsequent
  action/controller arguments must exactly match `{param}` names in the URI.
- Do not add hidden non-URI action arguments such as `$entity`, `$model`, or `$config`.
- For a regular non-CRUD route-local constant, bind it in a route closure with `use (...)` and call an
  explicit controller method whose public action signature still matches `Request` plus URI params.
- Do not use that closure pattern to replace CRUD resource controllers with a generic entity
  dispatcher.

## 5. Response objects

- Route/API handlers and resource methods must return concrete response objects allowed by the
  selected API entry at runtime.
- A type hint may use `Medusa\Base\Abstracts\Response` if this is confirmed by the selected JSON
  entry, `source.path`, or `source.doc`.
- Do not return arrays, strings, `null`, or a framework wrapper from a handler.
- Choose the HTML response escape mode by payload type according to the selected API entry; do not
  guess it from generic PHP practice.
