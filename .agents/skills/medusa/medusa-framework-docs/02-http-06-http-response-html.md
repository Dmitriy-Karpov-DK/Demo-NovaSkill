# Html HTTP response type

`Medusa\Http\Response\Html` forms a text or HTML response depending on the `escape` parameter.

## Constructor arguments

- `string`**`data`** — required response body string;
- `int`**`code`** — response HTTP code, default `200`;
- `bool`**`escape`** — whether to enable response body escaping, default `true`.

## Class methods

- `getHeaders()` — when `escape=true`, returns `Content-Type: text/plain; charset=UTF-8`; when `escape=false`, returns `Content-Type: text/html; charset=UTF-8`;
- `get()` — when `escape=true`, returns the escaped body; when `escape=false`, returns the original string without escaping;
- `getCode()` — returns the response HTTP code.

> [!WARNING]
> **Important**
>
> An empty string in `data` leads to an `InvalidArgumentException` with the text `Response data is empty` in the `new Html(...)` constructor.

> [!TIP]
> **Tip**
>
> To output HTML markup in the browser, pass the third argument as `false`: `new Html($html, 200, false)`.

**Code/Result:**

```php
$htmlRaw = new Medusa\Http\Response\Html('<h1>Hello, the framework!</h1>', 200, false);

echo $htmlRaw->getHeaders()['Content-Type'];
echo PHP_EOL . PHP_EOL;
echo $htmlRaw->getCode();
echo PHP_EOL . PHP_EOL;
echo $htmlRaw->get();
```

```plaintext
text/html; charset=UTF-8

200

<h1>Hello, the framework!</h1>
```
