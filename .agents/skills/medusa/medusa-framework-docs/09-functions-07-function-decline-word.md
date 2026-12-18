# decline_word

The `decline_word($number, $forms)` function selects the correct word form for the specified number.

## Example

**Code/Result:**

```php
$forms = ['one-form', 'few-form', 'many-form'];

echo '1 ' . decline_word(1, $forms);
echo PHP_EOL;
echo '3 ' . decline_word(3, $forms);
echo PHP_EOL;
echo '5 ' . decline_word(5, $forms);
```

```plaintext
1 one-form
3 few-form
5 many-form
```
