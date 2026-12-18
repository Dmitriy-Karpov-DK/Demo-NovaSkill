# Architecture

The frontend-layer architecture consists of two zones: sources from the `src[].path` paths of `www/config/frontend.json`, and build artifacts in the `out.path` directory.

## Base directories

- `www/frontend/` — stores interface sources: entry files, Vue/React components, Twig templates, styles, scripts, and shared utilities;
- `www/build/` — stores `.vite/manifest.json` (the map between sources and build result) and build artifacts: styles, scripts, and asset files.

## Source directory structure

Any folder and file structure can be organized inside directories from `src[].path`.

> [!WARNING]
> **Important**
>
> If `build.manifest = true` is enabled in `www/vite.config.js`, the structure must contain files with names from `src[].vite.entries`. Otherwise, the list of build input files will be empty.

> [!TIP]
> **For reference**
>
> The structure can also store HTML or Twig template files.
>
> In the standard `www/vite.config.js`, the entry file list is formed from files named `entry.js`, `entry.jsx`, `entry.ts`, and `entry.tsx`.
>
> Additional directories that participate in the entry-file search are set in the `src` array of `www/config/frontend.json`.

### Shared directory

Reusable files are placed in `_shared/`:

- `css/reset.css` — base CSS reset;
- `js/state.js` — reading state data;
- `js/mount.js` — helper for mounting frontend applications.

> [!TIP]
> **For reference**
>
> To access the shared directory, you can use the `@shared` alias configured in `www/config/frontend.json`.

## Build directory layer

With the standard `out.path = /build`, the `.vite/manifest.json` file is placed in `www/build/`, and build artifacts are placed in the root of the `www/build/` directory.
