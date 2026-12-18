# JsonResult HTTP response type

`Medusa\Http\Response\JsonResult` forms a successful response body with the `result` key.

## Constructor arguments

- `array`**`data`** — required array with response data;
- `int`**`code`** — response HTTP code, default `200`;
- `bool`**`keysToLower`** — flag for converting keys to lowercase, default `false`.

  > [!TIP]
  > **Tip**
  >
  > If `true` is passed, all keys in the result array will be converted to lowercase.

## Class methods

- `getHeaders()` — returns the base header `Content-Type: application/json; charset=UTF-8`;
- `get()` — returns the response body in the `result` key;
- `getCode()` — returns the response HTTP code.

> [!WARNING]
> **Important**
>
> If the response data cannot be serialized through `json_encode()`, an `UnexpectedValueException` with the text `JSON response encode error: {message}` will be thrown when calling the `get()` method.

**Code/Result:**

```php
$result = new Medusa\Http\Response\JsonResult(['success' => true], 200);

echo $result->getCode();
echo PHP_EOL . PHP_EOL;
echo $result->get();
```

```plaintext
200

{"result":{"success":true}}
```
