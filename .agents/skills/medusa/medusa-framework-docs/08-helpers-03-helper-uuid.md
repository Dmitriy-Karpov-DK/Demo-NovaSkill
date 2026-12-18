# UUID generation

`Medusa\Helpers\Uuid` generates UUID version 4.

## Initialization

Create a class instance:

```php
use Medusa\Helpers\Uuid;

$uuidGenerator = new Uuid();
```

## UUID generation

The `$uuidGenerator->v4()` method returns a UUID version 4 in string format.

**Code/Result:**

```php
$uuid = $uuidGenerator->v4();

echo $uuid;
```

```plaintext
bfa28a11-c226-44ac-8e5f-d85e24ac52c5
```
