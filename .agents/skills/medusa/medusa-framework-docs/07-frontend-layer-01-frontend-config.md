# Configuration

In the frontend layer, configuration defines where sources are taken from, where the build output goes, and how entry files are formed.

## Main config

The main frontend-layer parameters are set in `www/config/frontend.json`:

```json
{
  "src": [
    {
      "path": "/frontend",
      "twig": {
        "entries": [
          "index.html.twig",
          "index.html",
          "template.html.twig",
          "template.html",
          "view.html.twig",
          "view.html"
        ]
      },
      "vite": {
        "entries": [
          "entry.js",
          "entry.jsx",
          "entry.ts",
          "entry.tsx"
        ]
      }
    }
  ],
  "out": {
    "path": "/build"
  },
  "vite": {
    "alias": {
      "@shared": "/frontend/_shared"
    }
  }
}
```

- `src[].path` — list of frontend source directories relative to `www/`. The HTTP bootstrap registers these directories as source paths for `TwigView` and `ViteEntry`;
- `src[].twig.entries` — list of Twig filenames to search for inside a block. Values are specified in priority order;
- `src[].vite.entries` — list of entry filenames to search for inside a block. Values are specified in priority order;
- `out.path` — build result directory relative to `www/`. It is used as the base path for Vite and `ViteEntry`;
- `vite.alias` — map of Vite aliases and paths relative to `www/`.

## Source and build paths

In the standard configuration, sources are searched in `www/frontend/`, and the build output goes to `www/build/`.

## Vite build

The `www/vite.config.js` config reads `www/config/frontend.json`, builds the list of entry files from `src[].path` directories by the names from `src[].vite.entries`, and creates the build in `www/{out.path}/.vite/manifest.json`. With the standard `out.path = /build`, the manifest is created at `www/build/.vite/manifest.json`.
