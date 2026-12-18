# Shared aliases

Shared aliases are used for short and stable imports of common frontend files without binding to relative paths such as `../../`.

## Alias list

### Shared directory

In the standard configuration, `@shared` is set in `www/config/frontend.json` and points to `/frontend/_shared/`. Therefore, reusable files from `www/frontend/_shared/` can be accessed through the alias:

```javascript
import '@shared/css/reset.css';
import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';
```

> [!TIP]
> **For reference**
>
> Vite aliases are set in the `vite.alias` object of `www/config/frontend.json` and apply only in frontend-layer sources.
