# HTTP responses

`Medusa\Http\Response` is used to form HTTP responses based on response objects.

## Class initialization

Create a `Response` object and pass one of the response types into it.

```php
use Medusa\Http\Response;

$successResponse = new Response(
    new Response\JsonResult(['success' => true], 200)
);

$errorResponse = new Response(
    new Response\JsonError('Unknown error', 500)
);
```

## Setting response headers

The `$response->addHeader($key, $value)` method adds one header:

**Code:**

```php
$response->addHeader('Cache-Control', 'no-cache');
```

> [!WARNING]
> **Important**
>
> Empty `$key` and `$value` values are not allowed and lead to `InvalidArgumentException` exceptions with the messages `Response key is empty`/`Response value is empty`.

## Getting response headers

The `$response->getHeaders()` method returns all headers that will be sent to the client.

**Code/Result:**

```php
$headers = $response->getHeaders();

echo print_r($headers, true);
```

```plaintext
Array
(
  [Content-Type] => application/json; charset=UTF-8
  [Cache-Control] => no-cache
)
```

The `$response->getHeaders($key)` method returns a specific header.

**Code/Result:**

```php
$contentType = $response->getHeaders('Content-Type');

echo $contentType;
```

```plaintext
application/json; charset=UTF-8
```

## Outputting the response

The `$response->view()` method sends response headers, sets the HTTP code, and outputs the response body.

**Code/Result:**

```php
$response = new Response(
    new Response\JsonResult(['success' => true], 200)
);

$response->view();
```

```json
{"result":{"success":true}}
```
