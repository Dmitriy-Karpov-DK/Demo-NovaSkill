# array_isset

The `array_isset($array, $key)` function checks whether a key exists in an array by key or key path.

- `$array` — the array the function will work with;
- `$key` — key or dot-notated key path.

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

$messageExists = array_isset($responseData, 'info.message');

if ($messageExists) {
    echo 'Key "info.message" is present in the array';
}
```

```plaintext
Key "info.message" is present in the array
```
