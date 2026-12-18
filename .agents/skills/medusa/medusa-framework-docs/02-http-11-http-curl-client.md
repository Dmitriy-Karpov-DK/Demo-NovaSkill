# cURL HTTP Client

`Medusa\Http\Client\Curl` is used to perform outgoing HTTP requests to other applications and services.

## Class Initialization

Create a `Curl` object by passing the request address and HTTP method (`Curl::GET` by default).

```php
use Medusa\Http\Client\Curl;

$client = new Curl('http://127.0.0.1', Curl::GET);
```

After that, all necessary methods for working will be available from the `$client` variable.

> [!WARNING]
> **Important**
>
> The constructor throws exceptions:
>
> - `RuntimeException` with the text `cURL extension is not available` if the cURL extension is unavailable;
> - `InvalidArgumentException` with the text `URL is invalid` if the URL is invalid;
> - `InvalidArgumentException` with the text `Method not allowed` if an unsupported HTTP method is passed.

> [!TIP]
> **Tip**
>
> SSL certificate and host name verification are enabled by default. For requests to HTTPS services with self-signed certificates, explicitly override the corresponding cURL options when needed.
>
> By default, the wrapper saves the response body into the internal result, so you usually do not need to disable `CURLOPT_RETURNTRANSFER`. If you force it to `false`, the body will be output directly, and `$client->getResult()` will no longer be a reliable source of response content.

## Adding Options

The `$client->addOption($field, $value)` method adds a cURL option to the request.

```php
$client->addOption(CURLOPT_FOLLOWLOCATION, true)
    ->addOption(CURLOPT_TIMEOUT, 10);
```

> [!WARNING]
> **Important**
>
> An empty string in `$field` is not allowed and leads to an `InvalidArgumentException` with the message `Curl field is empty`.

## Adding Outgoing Headers

The `$client->addHeader($key, $value)` method adds a header to the outgoing request.

```php
$client->addHeader('Content-Type', 'application/json')
    ->addHeader('Accept', 'application/json');
```

> [!WARNING]
> **Important**
>
> Empty `$key` and `$value` values are not allowed and lead to `InvalidArgumentException` exceptions with the messages `Curl key is empty`/`Curl value is empty`.

## Executing Requests with Different HTTP Methods

To execute a request, create a `Curl` object with the required URL and method, then call `$client->send($body = null)`.

```php
$client = new Curl($url, Curl::GET);

$client->send();
```

```php
$client = new Curl($url, Curl::POST);

$client->send([
    'multipart' => [...]
]);
```

```php
$client = new Curl($url, Curl::PUT);

$client->send([
    'form' => [...]
]);
```

```php
$client = new Curl($url, Curl::PATCH);

$client->send([
    'json' => [...]
]);
```

```php
$client = new Curl($url, Curl::DELETE);

$client->send();
```

> [!WARNING]
> **Important**
>
> The `multipart` key is supported only for `POST` requests. The `form` and `json` keys are supported for `POST`, `PUT`, `PATCH`, and `DELETE`.

> [!TIP]
> **Tip**
>
> If the body is passed in the `json` key, the array will be serialized through `json_encode()`. A serialization error leads to an `InvalidArgumentException` with the text `JSON request encode error: {message}`.

## Getting Sent Headers

To get the headers that were sent in the request, use the `$client->getRequestHeaders($key = null)` method.

**Getting all headers:**

```php
$headers = $client->getRequestHeaders();

echo print_r($headers, true);
```

**Getting a specific header:**

```php
$contentType = $client->getRequestHeaders('Content-Type');

echo $contentType;
```

## Getting Response Headers

To get the headers that were received after executing the request, use the `$client->getResponseHeaders($key = null)` method.

**Getting all headers:**

```php
$headers = $client->getResponseHeaders();

echo print_r($headers, true);
```

**Getting a specific header:**

```php
$contentType = $client->getResponseHeaders('Content-Type');

echo $contentType;
```

> [!WARNING]
> **Important**
>
> In the current class implementation, capturing sent and response headers depends on cURL verbose mode. If `CURLOPT_VERBOSE` is explicitly disabled, the `$client->getRequestHeaders($key = null)` and `$client->getResponseHeaders($key = null)` methods may not return the expected data.

## Getting the Error Code

The error code after request execution is retrieved with the `$client->getErrorCode()` method:

```php
$errorCode = $client->getErrorCode();

echo $errorCode;
```

## Getting the Error

The error after request execution is retrieved with the `$client->getError()` method:

```php
$error = $client->getError();

echo $error;
```

## Getting the Result

The result after request execution is retrieved with the `$client->getResult()` method:

> [!WARNING]
> **Important**
>
> The method returns `''` (an empty string) for a successful response with an empty body.
>
> The `null` value means there is no result: before calling `send()` or when a cURL error occurs. To diagnose the error, additionally check `$client->getErrorCode()` and `$client->getError()`.

```php
$result = $client->getResult();

echo $result;
```

## Getting Additional Information

Additional information after request execution is retrieved with the `$client->getInfo($key)` method:

```php
$httpCode = $client->getInfo(CURLINFO_HTTP_CODE);

echo $httpCode;
```

## Request Examples

> [!TIP]
> **For Reference**
>
> Below are examples of the `Curl` client itself working with a test endpoint that returns parsed input data. The exact response body, header set, and `Content-Length` depend on the remote service you are accessing.

- **GET** request with query parameters:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1/?limit=1&offset=0', Curl::GET);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send();

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $limit = $request->get('limit', Request::GET);
    $offset = $request->get('offset', Request::GET);

    echo sprintf('limit %d | offset %d', $limit, $offset);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => limit 1 | offset 0
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:08:42 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 18
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **POST** request with multipart/form-data:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::POST);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'multipart' => [
            'name' => 'photo-1',
            'file' => new CURLFile(ROOT_FULL_PATH . env('STORAGE_ROOT_PATH') . '/photo.jpg')
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $name = $request->get('name', Request::POST);
    $uploadedFile = $request->get('file', Request::FILE);

    echo sprintf('name %s | file %s', $name, $uploadedFile[0]['tmp_name']);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Length] => 344
          [Content-Type] => multipart/form-data; boundary=------------------------s7mZfMeEkch4F8AOj5uyPl
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => name photo-1 | file /tmp/phpg1k6rsml8fob5VF9kvf
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:12:32 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 47
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **POST** request with x-www-form-urlencoded:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::POST);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'form' => [
            'name' => 'App',
            'email' => 'app@mail.ru'
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $name = $request->get('name', Request::POST);
    $email = $request->get('email', Request::POST);

    echo sprintf('name %s | email %s', $name, $email);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Type] => application/x-www-form-urlencoded
          [Content-Length] => 28
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => name App | email app@mail.ru
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:15:57 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 28
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **POST** request with application/json:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::POST);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'json' => [
            'data' => [
                'name' => 'App',
                'email' => 'app@mail.ru'
            ]
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $payload = $request->get('data', Request::POST);

    echo json_encode($payload);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Type] => application/json
          [Content-Length] => 45
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => {"name":"App","email":"app@mail.ru"}
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:18:32 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 36
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **PUT** request with x-www-form-urlencoded:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::PUT);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'form' => [
            'name' => 'App',
            'email' => 'app@mail.ru'
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $name = $request->get('name', Request::PUT);
    $email = $request->get('email', Request::PUT);

    echo sprintf('name %s | email %s', $name, $email);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Type] => application/x-www-form-urlencoded
          [Content-Length] => 28
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => name App | email app@mail.ru
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:21:20 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 28
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **PUT** request with application/json:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::PUT);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'json' => [
            'data' => [
                'name' => 'App',
                'email' => 'app@mail.ru'
            ]
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $payload = $request->get('data', Request::PUT);

    echo json_encode($payload);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Type] => application/json
          [Content-Length] => 45
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => {"name":"App","email":"app@mail.ru"}
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:23:47 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 36
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **PATCH** request with x-www-form-urlencoded:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::PATCH);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'form' => [
            'name' => 'App',
            'email' => 'app@mail.ru'
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $name = $request->get('name', Request::PATCH);
    $email = $request->get('email', Request::PATCH);

    echo sprintf('name %s | email %s', $name, $email);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Type] => application/x-www-form-urlencoded
          [Content-Length] => 28
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => name App | email app@mail.ru
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:26:29 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 28
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **PATCH** request with application/json:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::PATCH);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'json' => [
            'data' => [
                'name' => 'App',
                'email' => 'app@mail.ru'
            ]
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $payload = $request->get('data', Request::PATCH);

    echo json_encode($payload);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Type] => application/json
          [Content-Length] => 45
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => {"name":"App","email":"app@mail.ru"}
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:28:48 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 36
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **DELETE** request with x-www-form-urlencoded:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::DELETE);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'form' => [
            'name' => 'App',
            'email' => 'app@mail.ru'
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $name = $request->get('name', Request::DELETE);
    $email = $request->get('email', Request::DELETE);

    echo sprintf('name %s | email %s', $name, $email);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Type] => application/x-www-form-urlencoded
          [Content-Length] => 28
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => name App | email app@mail.ru
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:31:20 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 28
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
- **DELETE** request with application/json:

  - **Code with request:**

    ```php
    $client = new Curl('http://127.0.0.1', Curl::DELETE);

    $client->addOption(CURLOPT_FOLLOWLOCATION, true);
    $client->addHeader('Accept', '*/*');
    $client->send([
        'json' => [
            'data' => [
                'name' => 'App',
                'email' => 'app@mail.ru'
            ]
        ]
    ]);

    echo print_r([
        'RequestHeaders' => $client->getRequestHeaders(),
        'ErrorCode' => $client->getErrorCode(),
        'HttpCode' => $client->getInfo(CURLINFO_HTTP_CODE),
        'Error' => $client->getError(),
        'Result' => $client->getResult(),
        'ResponseHeaders' => $client->getResponseHeaders(),
    ], true);
    ```
  - **Code/Result:**

    ```php
    $payload = $request->get('data', Request::DELETE);

    echo json_encode($payload);
    ```

    ```plaintext
    Array
    (
      [RequestHeaders] => Array
        (
          [Host] => 127.0.0.1
          [Accept] => */*
          [Content-Type] => application/json
          [Content-Length] => 45
        )
      [ErrorCode] => 0
      [HttpCode] => 200
      [Error] =>
      [Result] => {"name":"App","email":"app@mail.ru"}
      [ResponseHeaders] => Array
        (
          [Date] => Wed, 11 Mar 2026 13:33:35 GMT
          [Server] => Apache/2.4.66 (Debian)
          [X-Powered-By] => PHP/8.4.18
          [Content-Length] => 36
          [Content-Type] => text/html; charset=UTF-8
        )
    )
    ```
