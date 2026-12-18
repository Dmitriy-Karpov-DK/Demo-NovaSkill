# array_change_key_case_recursive

The `array_change_key_case_recursive($array, $case = CASE_LOWER)` function recursively changes the case of keys in an array.

- `$array` — the array the function will work with;
- `$case` — the `CASE_UPPER` or `CASE_LOWER` constant (default value).

## Example

**Code/Result:**

```php
$source = [
    'STATUS' => true,
    'DATA' => [
        'MESSAGE' => 'Success message',
    ],
];

$result = array_change_key_case_recursive($source, CASE_LOWER);

echo print_r($result, true);
```

```plaintext
Array
(
  [status] => 1
  [data] => Array
    (
      [message] => Success message
    )
)
```
