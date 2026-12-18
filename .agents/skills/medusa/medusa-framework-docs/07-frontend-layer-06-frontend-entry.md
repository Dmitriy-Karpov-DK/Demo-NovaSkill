# Entry point

An entry point is the frontend file from which the build of a specific block starts.

## Entry filename

Entry filenames are set in `src[].vite.entries` of `www/config/frontend.json`. Values are specified in priority order. In the standard configuration, the list contains `entry.js`, `entry.jsx`, `entry.ts`, and `entry.tsx`. The build config recursively traverses directories from `src[].path` and includes only files with these names in the entry file list.

## Typical application entry file

If a block must mount a Vue component and its styles, the entry file can contain the following code:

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

If a block must mount a React component and its styles, the entry file can contain the following code:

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

## Style-only entry file

An entry file can also be used without a mount application, for example only for CSS:

```javascript
import '@shared/css/reset.css';
import './style.css';
```
