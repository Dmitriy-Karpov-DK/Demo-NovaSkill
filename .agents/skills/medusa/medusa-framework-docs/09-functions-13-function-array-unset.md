# array_unset

The `array_unset(&$array, $key)` function removes one or more keys with values from an array.

- `$array` — the array the function will work with;
- `$key` — key, dot-notated key path, or an array of such keys/paths.

## Example

**Code/Result:**

```php
$responseData = [
    'status' => true,
    'info' => [
        'message' => 'Success message',
        'code' => 200,
    ],
];

array_unset($responseData, 'info.message');

echo print_r($responseData, true);
```

```plaintext
Array
(
  [status] => 1
  [info] => Array
    (
      [code] => 200
    )
)
```
