# Sessions

`Medusa\Http\Session` is used to store and read session data.

## Class initialization

The `Session::getInstance(array $options = [])` method returns a `Session` instance. On the first call, the method starts the PHP session; the `$options` parameter is passed to `session_start($options)`. Repeated calls return the same instance.

```php
use Medusa\Http\Session;

$session = Session::getInstance();
```

> [!WARNING]
> **Important**
>
> If the PHP session is already active, `Session::getInstance()` uses the current session.
>
> If the session cannot be started, a `RuntimeException` with the text `Failed to start session` will be thrown.
>
> When the object is destroyed, an active session is closed. If the session cannot be closed, a `RuntimeException` with the text `Failed to close session` will be thrown.

## Setting a value

The `$session->set($key, $value)` method saves a value by key.

```php
$sessionSet = $session->set('user_id', 1);

if ($sessionSet) {
    echo 'Session "user_id" is set';
} else {
    echo 'Failed to set session "user_id"';
}
```

> [!WARNING]
> **Important**
>
> An empty key is not allowed. If an empty string is passed to `$session->set($key, $value)`, the method will throw an `InvalidArgumentException` with the text `Session key is empty`.

## Checking whether a key exists

The `$session->has($key)` method checks whether the key exists in the session.

```php
$sessionExists = $session->has('user_id');

if ($sessionExists) {
    echo 'Session "user_id" exists';
} else {
    echo 'Session "user_id" does not exist';
}
```

## Getting a value

The `$session->get($key, $default = null)` method returns the value by key or the default value if the key is missing.

```php
$userId = $session->get('user_id', 0);

echo sprintf('Session "user_id" contains the value %d', $userId);
```

## Removing a value

The `$session->remove($key)` method removes the key together with its value.

```php
$sessionRemoved = $session->remove('user_id');

if ($sessionRemoved) {
    echo 'Session "user_id" was deleted';
} else {
    echo 'Failed to delete session "user_id"';
}
```

> [!WARNING]
> **Important**
>
> An empty key is not allowed. If an empty string is passed to `$session->remove($key)`, the method will throw an `InvalidArgumentException` with the text `Session key is empty`.
