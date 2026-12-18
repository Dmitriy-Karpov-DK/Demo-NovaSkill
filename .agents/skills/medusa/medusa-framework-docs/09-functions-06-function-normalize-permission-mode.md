# normalize_permission_mode

The `normalize_permission_mode(int|string $value)` function converts the permission mode to `int` for later use.

## How it works

- if an `int` is passed, the value is returned unchanged;
- if a string is passed, conversion is performed through `octdec()`.

## Example

```php
$modeA = normalize_permission_mode(0755);
$modeB = normalize_permission_mode('0755');

var_dump($modeA, $modeB);
```

```plaintext
int(493)
int(493)
```
