# Frontend and backend contract

The frontend and backend contract is a set of agreements about directory structure, block names, and HTML fragments that are formed on the backend and used on the frontend.

## Structure

The backend expects a structure of the form `www/{source-path}/{entity}/{name}/{file}`, where `{source-path}` is one of the paths set in `src[].path` of `www/config/frontend.json`:

- `www/frontend/` — standard path from `src[].path`;
- `{entity}` — name of the frontend-layer entity (for example, `themes`, `templates`, `apps`, `components`, etc.);
- `{name}` — name of the block inside the entity (for example, `light`, `default`, `hero`, `sidebar`, etc.);
- `{file}` — name of the entry file from `src[].vite.entries` or Twig template from `src[].twig.entries` (for example, `entry.js`, `entry.jsx`, `index.html.twig`, `view.html.twig`, etc.).

## Mount and state

The backend forms linked fragments:

- **mount container**:

  ```html
  <div data-medusa-app-id="{app-id}" data-medusa-state-id="medusa-state-{name}-{index}"></div>
  ```
- **state script with raw JSON data**:

  ```html
  <script type="application/json" id="medusa-state-{name}-{index}">{json}</script>
  ```

The frontend reads these values through the chain:

```javascript
mount('{app-id}')
  .state(state)
  .each((node, props) => {...});
```

JSON data is read with the `state('medusa-state-{name}-{index}').json()` method.

## Twig sections

In the mixed approach, Vite sections are passed to the Twig context according to a fixed mapping:

- section `preload` -> context `head.preload`;
- section `css` -> context `head.styles`;
- section `html` -> context `body.content`;
- section `js` -> context `body.scripts`;
- section `json` -> context `body.state`.

## Build result

The frontend build creates artifacts in the `out.path` directory from `www/config/frontend.json`. With the standard `out.path = /build`, this is `www/build/` and the `www/build/.vite/manifest.json` manifest. The backend receives final asset tags with hashes from the manifest.

## Mixed approach example

```php
use Medusa\Helpers\Frontend;

$html = Frontend::twig('themes')
    ->include('default', [
        'html' => [
            'lang' => 'en',
        ],
        'head' => [
            'title' => 'Greeting',
        ],
    ])
    ->with(
        Frontend::vite('themes')->include('default', [
            'title' => 'Welcome!',
            'subTitle' => 'This is the greeting page!',
        ])
    )
    ->html(true);
```

Example contents of `www/frontend/themes/default/index.html.twig`:

```html
<!doctype html>
<html lang="{{ html.lang | default('en') }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ head.title | default('Page') }}</title>

  {{ head.preload | join('\n\t') | raw }}

  {{ head.styles | join('\n\t') | raw }}
</head>
<body>
  {{ body.content | join('\n\t') | raw }}

  {{ body.scripts | join('\n\t') | raw }}

  {{ body.state | join('\n\t') | raw }}
</body>
</html>
```

Example contents of the `www/frontend/themes/default/entry.js` entry file for a Vue application:

```javascript
import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import DefaultTheme from './DefaultTheme.vue';
import './style.css';

mount('default')
   .state(state)
   .each((node, props) => {
       createApp(DefaultTheme, props).mount(node);
   });
```

Analogous example contents of the `www/frontend/themes/default/entry.jsx` entry file for a React application:

```jsx
import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createRoot} from 'react-dom/client';
import DefaultTheme from './DefaultTheme.jsx';
import './style.css';

mount('default')
   .state(state)
   .each((node, props) => {
       createRoot(node).render(<DefaultTheme {...props} />);
   });
```

Example contents of the Vue component `www/frontend/themes/default/DefaultTheme.vue`:

```html
<script setup>
const {title, subTitle} = defineProps(['title', 'subTitle']);
</script>

<template>
 <h1>{{ title }}</h1>
 <p>{{ subTitle }}</p>
</template>
```

Analogous example contents of the React component `www/frontend/themes/default/DefaultTheme.jsx`:

```jsx
export default function DefaultTheme({title, subTitle}) {
  return (
    <>
      <h1>{title}</h1>
      <p>{subTitle}</p>
    </>
  );
}
```

Example contents of `www/frontend/themes/default/style.css`:

```css
h1 {
   color: blue;
}

p {
   color: green;
}
```

> [!WARNING]
> **Important**
>
> If one of the contract elements is violated (block path, entry filename, data attributes, or Twig sections), frontend fragments stop building or mounting correctly.
