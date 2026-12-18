# ViteEntry

`Medusa\Frontend\ViteEntry` is responsible for connecting assets and preparing mount/state for frontend applications.

## Class Initialization

Within an HTTP request, the class is initialized automatically when the application is loaded: `Medusa\Frontend\ViteEntry::addSrcPath(Medusa\Frontend\Path $srcPath)` and `Medusa\Frontend\ViteEntry::setEntries(array $entries)`. The methods receive the source path from `src[].path` and the entry filename list from `src[].vite.entries` in `www/config/frontend.json`. The `out.path` path is passed to `Medusa\Frontend\ViteEntry::setOutPath(Medusa\Frontend\Path $outPath)`.

## Choosing a Frontend Entity

To work with Vite, use the factory method `Medusa\Frontend\ViteEntry::from($entity)`, where `$entity` is the directory name inside one of the registered frontend source paths:

```php
use Medusa\Frontend;

$viteEntry = Frontend\ViteEntry::from('themes');
```

> [!WARNING]
> **Important**
>
> The directory passed in `$entity` must exist in at least one registered frontend source directory, for example inside `www/frontend/` or another path from `src[].path`.

> [!TIP]
> **For Reference**
>
> With the standard `src[].path`, the `themes` value will correspond to the `www/frontend/themes/` directory.

## Mounting an Entry Application

Mounting is performed by the `$viteEntry->mount($name, $data = [])` method, where `$name` is the directory name inside a registered frontend source directory, for example inside `www/frontend/{entity}/`, and `$data` is the state passed to the frontend:

```php
$result = $viteEntry->mount('default', [
    'title' => 'Welcome!',
    'subTitle' => 'This is the greeting page!',
]);

$preload = $result->preload;
$css = $result->css;
$js = $result->js;
$json = $result->json;
$html = $result->html;

$defaultTheme = sprintf('<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greeting</title>
    %s
    %s
</head>
<body>
    %s
    %s
    %s
</body>
</html>',
    implode("\n\t", $preload),
    implode("\n\t", $css),
    $html,
    implode("\n\t", $js),
    $json
);
```

The `mount()` method returns an object with the following fields:

- `preload` — array of preload tags;
- `css` — array of CSS tags;
- `js` — array of JavaScript tags;
- `json` — ready `<script type="application/json" id="medusa-state-{name}-{index}">{data}</script>` tag with JSON state data;
- `html` — mount container `<div data-medusa-app-id="{name}" data-medusa-state-id="medusa-state-{name}-{index}"></div>`.

> [!WARNING]
> **Important**
>
> The directory passed in `$name` must exist in at least one registered frontend source directory, for example inside `www/frontend/{entity}/` or another path from `src[].path`.

> [!TIP]
> **For Reference**
>
> The entry file search order inside `www/frontend/{entity}/{name}/` is defined by `src[].vite.entries`. Values are specified in priority order. In the standard configuration, the list contains `entry.js`, `entry.jsx`, `entry.ts`, and `entry.tsx`.
>
> From the example, the `default` value for `$name` corresponds to the `www/frontend/themes/default/` path.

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

Example contents of the `www/frontend/themes/default/style.css` file:

```css
h1 {
   color: blue;
}

p {
   color: green;
}
```

## Entry Filenames

The entry filename list is set in `src[].vite.entries` of `www/config/frontend.json`. Values are specified in priority order. Names must match files inside the included block and entries in the Vite manifest.

The list is registered with `Medusa\Frontend\ViteEntry::setEntries(array $entries)`.
