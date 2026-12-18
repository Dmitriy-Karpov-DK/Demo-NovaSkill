# Hash generation

`Medusa\Helpers\Hash` generates a string hash from `10` to `40` characters long.

## Initialization

Create a class instance and pass the desired hash length:

```php
use Medusa\Helpers\Hash;

$hash = new Hash(40);
```

> [!TIP]
> **Hint**
>
> If you pass a value less than `10` or greater than `40`, the framework will automatically clamp the length to the nearest allowed boundary.

## Hash generation

**Code/Result:**

```php
$hashValue = $hash->generate();

echo $hashValue;
```

```plaintext
5ce0b63762b8cf618e349c2a097f56c03a4f8efe
```
