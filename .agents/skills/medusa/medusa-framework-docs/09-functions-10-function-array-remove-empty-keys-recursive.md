# array_remove_empty_keys_recursive

The `array_remove_empty_keys_recursive($array)` function recursively removes `null` values, empty strings, and empty arrays from an array. Values `0`, `false`, and `'0'` are preserved.

- `$array` — the array the function will work with.

## Example

**Code/Result:**

```php
$source = [
    'status' => true,
    'data' => [
        'message' => 'Success message',
        'code' => '',
        'action' => [
            'url' => '/?success=true',
            'btn' => null,
            'info' => [],
        ],
    ],
];

$result = array_remove_empty_keys_recursive($source);

echo print_r($result, true);
```

```plaintext
Array
(
  [status] => 1
  [data] => Array
    (
      [message] => Success message
      [action] => Array
        (
          [url] => /?success=true
        )
    )
)
```
