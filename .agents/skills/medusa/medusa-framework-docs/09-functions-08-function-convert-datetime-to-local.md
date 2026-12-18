# convert_datetime_to_local

The `convert_datetime_to_local($date)` function converts a string to the `Y-m-d\TH:i:s.u\Z` format. In the current implementation, the `Z` suffix is added as a literal to the resulting string.

## Example

**Code/Result:**

```php
$localDateTime = convert_datetime_to_local('2026-03-28 12:37:58');

echo $localDateTime;
```

```plaintext
2026-03-28T12:37:58.000000Z
```
