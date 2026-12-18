# State

State is the `www/frontend/_shared/js/state.js` module for reading pre-prepared raw data.

## State data format

Data must be prepared in advance in an HTML block of the document markup with an `id` attribute. Example script block with raw JSON data:

```html
<script type="application/json" id="medusa-state-default-1">
  {"title":"Welcome!","subTitle":"This is the greeting page!"}
</script>
```

> [!TIP]
> **For reference**
>
> Any value can be specified in the `id` attribute of the HTML block with data.

## State initialization

To initialize, import and call the `state(id)` module, where the `id` argument receives the value of the `id` attribute of the HTML block with raw data. Example:

```javascript
import {state} from '@shared/js/state';

const stateModule = state('medusa-state-default-1');
```

## Getting raw data

Raw data is obtained by calling the `raw()` method:

```javascript
const rawData = stateModule.raw();
```

## Getting JSON data

JSON data is obtained by calling the `json()` method:

```javascript
const jsonData = stateModule.json();
```
