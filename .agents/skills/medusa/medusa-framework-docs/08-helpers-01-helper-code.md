# Code generation

`Medusa\Helpers\Code` generates numeric codes from `4` to `9` characters long and formats them by mask when necessary.

## Initialization

Create a class instance and pass the code length and formatting mask:

```php
use Medusa\Helpers\Code;

$code = new Code(6, 'xxx-xxx');
```

> [!TIP]
> **Hint**
>
> If you pass a value less than `4` or greater than `9`, the framework will automatically clamp the length to the nearest allowed boundary.

## Code generation

The `$code->generate()` method returns `int` if the formatting mask is not specified, and `string` if the mask is used.

**Code/Result:**

```php
$confirmationCode = $code->generate();

echo $confirmationCode;
```

```plaintext
613-333
```

> [!TIP]
> **For reference**
>
> Only `x` characters are replaced in the mask while there are code digits. If there are fewer `x` characters than the code length, extra digits will not be included in the result; if there are more, the remaining `x` characters will stay in the string.
