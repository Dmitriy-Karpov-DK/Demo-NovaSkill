# array_set

The `array_set(&$array, $key, $value)` function adds or changes a value in an array by the specified key.

- `$array` — the array the function will work with;
- `$key` — key or dot-notated key path;
- `$value` — the value to write.

## Example

**Code/Result:**

```php
$responseData = [
    'status' => true,
];

array_set($responseData, 'info.message', 'Success message');
array_set($responseData, 'info.code', 200);

echo print_r($responseData, true);
```

```plaintext
Array
(
  [status] => 1
  [info] => Array
    (
      [message] => Success message
      [code] => 200
    )
)
```
