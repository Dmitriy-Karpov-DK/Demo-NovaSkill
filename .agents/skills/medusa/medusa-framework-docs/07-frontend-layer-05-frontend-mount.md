# Mount

Mount is the `www/frontend/_shared/js/mount.js` module for initializing a mount container and binding state data.

## Preparing the mount container

The mount container must be prepared in advance in an HTML block with the `[data-medusa-app-id="{id}"]` attribute in the document markup, where `{id}` is the container identifier. Example:

```html
<div data-medusa-app-id="default"></div>
```

## Mount container initialization

To initialize, import and call the `mount(id)` module, where the `id` argument receives the value of the `data-medusa-app-id` attribute of the mount-container HTML block. Example:

```javascript
import {mount} from '@shared/js/mount';

const mountModule = mount('default');
```

## Mount container state initialization

Before state initialization, the mount-container HTML block must have the `[data-medusa-state-id="{id}"]` attribute, where `{id}` is the identifier of the HTML block with raw state data. Example:

```html
<div data-medusa-app-id="default" data-medusa-state-id="medusa-state-default-1"></div>
```

Then the `state` module is imported and passed to the `mount(id).state(module)` method as the `module` argument. Example:

```javascript
import {state} from '@shared/js/state';

mountModule.state(state);
```

## Mounting into the container

The container is mounted by calling the `each(callback)` method, where the `callback` argument receives a function with two arguments:

- **node** — DOM element of the mount container;
- **props** — JavaScript object with data from the state block.

Example of mounting a Vue component:

```javascript
import {createApp} from 'vue';
import DefaultTheme from './DefaultTheme.vue';
import './style.css';

mountModule.each((node, props) => {
   createApp(DefaultTheme, props).mount(node);
});
```

Example of mounting a React component:

```jsx
import {createRoot} from 'react-dom/client';
import DefaultTheme from './DefaultTheme.jsx';
import './style.css';

mountModule.each((node, props) => {
   createRoot(node).render(<DefaultTheme {...props} />);
});
```
