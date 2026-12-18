# Vite

`Medusa\Helpers\Frontend\Vite` is responsible for connecting assets and preparing mount/state for frontend applications through the helper class fluent API.

## Selecting a frontend entity

To work with Vite, use the constructor `new Medusa\Helpers\Frontend\Vite($entity)`, where `$entity` is the name of a directory inside one of the registered frontend source directories:

```php
use Medusa\Helpers\Frontend;

$vite = new Frontend\Vite('themes');
```

> [!WARNING]
> **Important**
>
> The directory passed in `$entity` must exist in at least one registered frontend source directory, for example inside `www/frontend/` or another path from `src[].path`.

> [!TIP]
> **For reference**
>
> With the standard `src[].path`, the `themes` value corresponds to the `www/frontend/themes/` directory.

## Entry Filenames

The entry file search order inside `www/frontend/{entity}/{name}/` is defined by `src[].vite.entries`. Values are specified in priority order. In the standard configuration, the list contains `entry.js`, `entry.jsx`, `entry.ts`, and `entry.tsx`.

The entry filename list is set in `src[].vite.entries` of `www/config/frontend.json`. Values are specified in priority order. Names must match files inside the included block and entries in the Vite manifest.

## Registering an entry block

Entry block registration is performed with `$vite->include($name, $data = [])`, where `$name` is the name of a directory inside a registered frontend source directory, for example inside `www/frontend/{entity}/`, and `$data` is the state passed to the frontend:

```php
$vite->include('default', [
    'title' => 'Welcome!',
    'subTitle' => 'This is the greeting page!',
]);
```

The `include()` method returns the current object, so it can be called in a chain multiple times.

> [!WARNING]
> **Important**
>
> The directory passed in `$name` must exist in at least one registered frontend source directory, for example inside `www/frontend/{entity}/` or another path from `src[].path`.

> [!TIP]
> **For reference**
>
> From the example, the `default` value for `$name` corresponds to the path `www/frontend/themes/default/`.

## Getting preload tags

Tags are obtained with `$vite->preload($toString = false)`:

```php
$preload = $vite->preload(true);
```

By default, the `preload()` method returns an array of tags. If the `$toString` argument is passed with the value `true`, the method will return a ready HTML string.

## Getting CSS tags

Tags are obtained with `$vite->css($toString = false)`:

```php
$css = $vite->css(true);
```

By default, the `css()` method returns an array of tags. If the `$toString` argument is passed with the value `true`, the method will return a ready HTML string.

## Getting JavaScript tags

Tags are obtained with `$vite->js($toString = false)`:

```php
$js = $vite->js(true);
```

By default, the `js()` method returns an array of tags. If the `$toString` argument is passed with the value `true`, the method will return a ready HTML string.

## Getting state JSON data

Data is obtained with `$vite->json($toString = false)`:

```php
$json = $vite->json(true);
```

By default, the `json()` method returns an array of tags. If the `$toString` argument is passed with the value `true`, the method will return a ready HTML string.

## Getting the mount container

The container is obtained with `$vite->html($toString = false)`:

```php
$html = $vite->html(true);
```

By default, the `html()` method returns an array of tags. If the `$toString` argument is passed with the value `true`, the method will return a ready HTML string.

> [!TIP]
> **For reference**
>
> The `preload()`/`css()`/`js()`/`json()`/`html()` methods use the entry file found by the order from `src[].vite.entries`.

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
