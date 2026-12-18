# JsonError HTTP response type

`Medusa\Http\Response\JsonError` forms the response body with the `error` key.

## Constructor arguments

- `string`**`message`** — error text, default `Internal server error`;
- `int`**`code`** — response HTTP code, default `500`;
- `array`**`data`** — optional array of additional data that will be merged with the `code` and `message` keys. If `data` already contains the `code` or `message` keys, they will be overwritten by values from the constructor;
- `bool`**`keysToLower`** — flag for converting keys to lowercase, default `false`.

  > [!TIP]
  > **Tip**
  >
  > If `true` is passed, all keys of the additional array will be converted to lowercase.

## Class methods

- `getHeaders()` — returns the base header `Content-Type: application/json; charset=UTF-8`;
- `get()` — returns the response body in the `error` key;
- `getCode()` — returns the response HTTP code.

> [!WARNING]
> **Important**
>
> If the response data cannot be serialized through `json_encode()`, an `UnexpectedValueException` with the text `JSON response encode error: {message}` will be thrown when calling the `get()` method.

**Code/Result:**

```php
$error = new Medusa\Http\Response\JsonError('Unknown error', 500, ['status' => false]);

echo $error->getCode();
echo PHP_EOL . PHP_EOL;
echo $error->get();
```

```plaintext
500

{"error":{"status":false,"code":500,"message":"Unknown error"}}
```
