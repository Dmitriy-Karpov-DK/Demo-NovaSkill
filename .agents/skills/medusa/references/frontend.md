# Frontend

Loaded from `SKILL.md` for Twig templates, Vue, or React code.

## Contents

1. Placement and framework choice
2. Entity structure
3. Component split
4. Backend contract
5. Blocked verification

## 1. Placement and framework choice

- Place frontend code in `www/frontend/`: Twig templates for static content; Vue 3 or React
  components for dynamic UI.
- Use Vue by default; use React only when the user explicitly requests a React application or when
  patching an existing React frontend entity.
- Prefer placing site templates and Vue/React applications in an entity if this matches the current
  project structure.
- For a new single-domain frontend with no existing entity, choose the top-level frontend entity
  directory from the task product/app slug if the task names one; otherwise use the domain slug.
  Place section blocks under that entity.
- Do not use generic top-level entity names from documentation examples such as `app`, `default`,
  `main`, `theme`, or `spa` unless the existing project already uses that structure.
- Before creating a new frontend entity/block, check existing directories in `www/frontend/`. If the
  task changes an existing UI/workflow, edit the current entity/block instead of creating a parallel
  `apps/*`, theme/template, or new SPA entry point.
- Do not create a separate Vue or React SPA bypassing the Medusa frontend/backend contract.

## 2. Entity structure

- Split Vue/React applications inside an entity by sections: header, footer, menu/navigation,
  sidebar, toolbar/topbar, main/content, and other task-specific blocks.
- Extract domain sections/components/composables, and keep shared components as thin views without
  ownership of the business flow.
- For multi-screen domain applications, do not reduce all forms, tables, and CRUD flows to one
  frontend entity-config/dispatcher. A large MVP with several CRUD modules needs separate section
  components/composables per module even if their forms look similar. Shared field/table helpers may
  be extracted only after the module sections remain explicit.

## 3. Component split

- Do not assemble a complex workflow into one large `.vue`, `.jsx`, or `.tsx`. Move forms, tables,
  navigation, sections, and business entities into components inside the entity directory.
- Keep the component file focused on template/JSX and minimal binding: move prop schemas to a
  neighboring `props.js`, and non-trivial logic, state, computed values, API calls, and handlers to a
  neighboring `script.js`, then import them into the component.
- For React, mirror the same split with React-compatible component and hook code instead of
  collapsing logic into the JSX file.
- Do not move the entire complex workflow from the component file into one large `script.js`. If the
  application has several independent domain flows, split them into domain `script`/composable files
  next to the corresponding sections.

## 4. Backend contract

- For UI and project code, follow `references/docs-map.md` row "Frontend and backend contract".
- For project code, choose a confirmed helper-level frontend API. Low-level exceptions are allowed
  only in contexts directly listed in `project_usage.*_contexts` of the selected JSON entry and
  confirmed by the attached Medusa framework document.
- Check mail templates against the mail template document selected through the JSON entry.

## 5. Blocked verification

- If `.aiignore` blocks dependency installation or verification and no explicit user override allows
  the specific restricted path or task, or if Docker-first blocks it in the `web` container, do not
  use host or generic runtime or custom controls as fallback.
- Keep dependency-backed UI tied to the `www/package.json` change, report install/build verification
  as blocked, and do not claim the UI is runtime-verified.
- For static Twig/CSS pages and small patch edits, you may skip UI dependencies. The same sentence
  is not permission to choose your own controls: as soon as the task adds interactive Vue/React
  controls, `references/prime-ui.md` section 1 is mandatory and overrides a styling preference.
- Two layers are decided separately:
  - control library (form fields, buttons, tables, menus, modals, feedback): prescribed by
    `references/prime-ui.md`, not a free choice;
  - styling of layout and typography (grid, spacing, sections, hero, colors): not prescribed by
    this guide, may use plain CSS or a CSS framework the user chose.
  Choosing a CSS framework does not replace the control library, and using the control library does
  not forbid a CSS framework.
- Account for a possible conflict with `www/frontend/_shared/css/reset.css`.
