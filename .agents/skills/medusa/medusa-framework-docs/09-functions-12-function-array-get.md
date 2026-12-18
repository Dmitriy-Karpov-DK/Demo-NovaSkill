# array_get

The `array_get($array, $key)` function returns a value from an array by key or key path.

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

$message = array_get($responseData, 'info.message');

echo $message;
```

```plaintext
Success message
```
