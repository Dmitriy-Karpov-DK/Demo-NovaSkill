# Redis

`Medusa\Storage\Redis` is used to store and read data from a Redis server.

## Class Initialization

If the `BOOTSTRAP_REDIS_AUTOCONNECT` parameter is enabled in configuration, the Redis server object is already available in the global `$REDIS` variable.

For a separate CLI script or worker, the final autoconnect flag can also be overridden with the special PHP constant `BOOTSTRAP_OVERRIDE_REDIS_AUTOCONNECT` before including `www/medusa/index.php`. If this constant is defined, it has priority over the `BOOTSTRAP_REDIS_AUTOCONNECT` configuration parameter.

```php
/** @var Medusa\Storage\Redis $REDIS */

global $REDIS;
```

> [!TIP]
> **For reference**
>
> During automatic connection, the `REDIS_PREFIX` parameter is passed to the Redis client as the key prefix. If the parameter is set, the prefix is automatically added to keys used by the `set()`, `has()`, `get()`, and `remove()` methods; it does not need to be added to `$key` manually.

## Setting a Value

The `$REDIS->set($key, $value, $ttl = null)` method saves a value by key.

> [!WARNING]
> **Important**
>
> The `$REDIS->set($key, $value, $ttl = null)` method does not accept an empty key and serializes the value through `json_encode()`. With an empty `$key`, an `InvalidArgumentException` will be thrown with the text `Redis key is empty`; on serialization error, an `InvalidArgumentException` will be thrown with the text `Redis encode error: {message}`.

> [!TIP]
> **For Reference**
>
> Before saving, the value is automatically serialized to JSON.

```php
$valueSet = $REDIS->set('user_id', 1);

if ($valueSet) {
    echo 'Key "user_id" saved';
} else {
    echo 'Failed to save key "user_id"';
}
```

## Checking Key Existence

The `$REDIS->has($key)` method checks whether a key exists in Redis.

```php
$valueExists = $REDIS->has('user_id');

if ($valueExists) {
    echo 'Key "user_id" exists';
} else {
    echo 'Key "user_id" does not exist';
}
```

## Getting a Value

The `$REDIS->get($key, $default = null)` method returns a value by key or the default value if the key is missing.

> [!WARNING]
> **Attention**
>
> If the saved value cannot be decoded from JSON, the `get()` method will throw an `UnexpectedValueException` with the text `Invalid JSON` and code `400`.

```php
$userId = $REDIS->get('user_id', 0);

echo sprintf('Key "user_id" contains value %d', $userId);
```

## Deleting a Value

The `$REDIS->remove($key)` method deletes the key together with its value.

```php
$valueRemoved = $REDIS->remove('user_id');

if ($valueRemoved) {
    echo 'Key "user_id" deleted';
} else {
    echo 'Failed to delete key "user_id"';
}
```
