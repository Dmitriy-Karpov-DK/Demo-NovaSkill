# normalize_value

The `normalize_value($value)` function trims string values and converts numeric strings to `int` or `float` where possible.

> [!WARNING]
> **Important**
>
> Because of automatic `trim()` and numeric normalization, the function can change the original string format, for example by removing leading zeros or significant spaces.

## Example

**Code/Result:**

```php
$normalizedValue = normalize_value('0');

var_dump($normalizedValue);
```

```plaintext
int(0)
```
