# Cookie

`Medusa\Http\Cookie` is used to set, read, and delete browser cookies.

## Class initialization

Create a `Cookie` object by passing a name, value, and, if necessary, an options array.

```php
use Medusa\Http\Cookie;

$cookie = new Cookie('preferred_theme', 'light', [
    'expires' => '2026-06-15 23:59:59',
    'path' => '/',
    'domain' => '127.0.0.1',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax',
]);
```

> [!WARNING]
> **Important**
>
> The constructor throws exceptions:
>
> - `InvalidArgumentException` with the text `Invalid expires value` if an invalid date is passed;
> - `InvalidArgumentException` with the text `Invalid samesite value` if an unsupported `samesite` value is passed;
> - `InvalidArgumentException` with the text `SameSite=None requires Secure=true` if `None` is passed in `samesite` and `false` is passed in `secure`.

> [!TIP]
> **Tip**
>
> The `expires` option can receive both a date string and the result of `strtotime($datetime)`. Example: `'expires' => strtotime('2026-06-15 23:59:59')`.

## Setting a cookie

The `$cookie->set()` method sends the cookie to the browser.

```php
$cookieSet = $cookie->set();

if ($cookieSet) {
    echo 'Cookie "preferred_theme" is set';
} else {
    echo 'Failed to set cookie "preferred_theme"';
}
```

> [!WARNING]
> **Important**
>
> If HTTP headers have already been sent at the moment `$cookie->set()` is called, a `LogicException` with the text `Headers already sent in {file}:{line}` will be thrown.

## Checking whether a cookie exists

The `$cookie->has()` method checks whether the cookie is set.

```php
$cookie = new Cookie('preferred_theme');
$cookieExists = $cookie->has();

if ($cookieExists) {
    echo 'Cookie "preferred_theme" is set';
} else {
    echo 'Cookie "preferred_theme" is not set';
}
```

## Getting a cookie value

The `$cookie->get($default = null)` method returns the cookie value or the default value if the cookie is missing.

```php
$cookie = new Cookie('preferred_theme');
$theme = $cookie->get('system');

echo sprintf('Cookie "preferred_theme" contains the value %s', $theme);
```

## Deleting a cookie

The `$cookie->remove()` method deletes the cookie from the browser.

```php
$cookie = new Cookie('preferred_theme', null, [
     'path' => '/',
     'domain' => '127.0.0.1',
     'secure' => false,
     'httponly' => true,
     'samesite' => 'Lax',
 ]);

$cookieRemoved = $cookie->remove();

if ($cookieRemoved) {
    echo 'Cookie "preferred_theme" was deleted';
} else {
    echo 'Failed to delete cookie "preferred_theme"';
}
```

> [!WARNING]
> **Important**
>
> If HTTP headers have already been sent at the moment `$cookie->remove()` is called, a `LogicException` with the text `Headers already sent in {file}:{line}` will be thrown.

> [!TIP]
> **Hint**
>
> To delete a browser cookie, use the same set of `path`, `domain`, `secure`, `httponly`, and `samesite` parameters with which it was set.
