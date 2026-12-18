# Token generation

`Medusa\Helpers\Token` generates cryptographically secure tokens `32`, `64`, `128`, or `256` characters long.

## Initialization

Create a class instance and pass the token length:

```php
use Medusa\Helpers\Token;

$token = new Token(128);
```

> [!TIP]
> **Hint**
>
> If you pass an invalid length, the default value will be used: `32` characters.

## Token generation

**Code/Result:**

```php
$accessToken = $token->generate();

echo $accessToken;
```

```plaintext
b4cc5f3233561738a90d43736d4901e19a4d1bf49e8585420bae307e9afb99353fe3f0774923c9811a1b57e837eb7814a01035823f509e12b7f8bc4458cd611b
```
