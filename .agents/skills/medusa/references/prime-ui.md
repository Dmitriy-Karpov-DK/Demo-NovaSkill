# Prime UI components

Loaded from `SKILL.md` when interactive Vue or React UI needs controls and the zone has no project
component or installed library for them.

## 1. When to use

- Vue UI with forms, tables, menus, modals, or controls: if the same frontend entity/zone has no
  existing project UI components or installed UI library for the required controls, use PrimeVue and
  PrimeIcons. If packages are absent, first add them through `www/package.json`, connect them in
  `entry.js`, and use components/icons rather than a custom control library.
- React UI with the same needs: use PrimeReact and PrimeIcons. If packages are absent, first add them
  through `www/package.json`, connect them in the React entry file, and use components/icons rather
  than a custom control library.
- Do not use Vue-only UI components in React code.

## 2. Documentation lookup

- PrimeVue API details: `references/primevue-llms-full.txt`.
- PrimeReact API details: `references/primereact-llms-full.txt`.
- Use only the reference matching the target framework unless the task spans both.
- These snapshots are large and contain repeated overview/LLMs sections. Locate the relevant
  component or API with a bounded text search for a concrete component name, package import path,
  prop, event, or example, then read only the surrounding range.
- Never read a whole snapshot. Do not use repeated overview sections as API evidence.

## 3. Version matching

- Match APIs to the installed package version. Installed exports and types take precedence over the
  snapshots.
- Do not mix Prime UI package or import lines from different major versions, installation modes, or
  docs sections in the same implementation.
- Use scoped companion packages only when the installed package metadata or the selected snapshot
  section confirms that they belong to the same setup.
- Choose the package or import line confirmed by the installed package or by the dependency added for
  the task.
