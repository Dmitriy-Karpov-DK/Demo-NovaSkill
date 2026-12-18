# HTTP Requests

`Medusa\Http\Request` is used to read incoming HTTP request data.

## Class Initialization

During an HTTP request, the Request object is already available in the global `$REQUEST` variable.

```php
/** @var Medusa\Http\Request $REQUEST */

global $REQUEST;
```

> [!WARNING]
> **Important**
>
> When manually creating `new Request()` outside an HTTP context, `REQUEST_METHOD` must already be defined in `$_SERVER`. Otherwise, the constructor will throw a `LogicException` with the text `REQUEST_METHOD is not defined`.

> [!TIP]
> **For Reference**
>
> In CLI, after including `www/medusa/index.php`, the `$REQUEST` object is not created because the HTTP layer is initialized only for web requests.

## Getting Request Headers

The `$REQUEST->getHeaders()` method returns all request headers.

**Request:**

```plaintext
GET / HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$headers = $REQUEST->getHeaders();

echo print_r($headers, true);
```

```plaintext
Array
(
  [User-Agent] => PostmanRuntime/7.37.3
  [Accept] => */*
  [Postman-Token] => 5ef52a6e-74cb-4717-a4cc-ac244118a90d
  [Host] => localhost:8001
  [Accept-Encoding] => gzip, deflate, br
  [Connection] => keep-alive
)
```

The `$REQUEST->getHeaders($key)` method returns a specific header.

**Request:**

```plaintext
GET / HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$userAgent = $REQUEST->getHeaders('User-Agent');

echo $userAgent;
```

```plaintext
PostmanRuntime/7.37.3
```

## Getting the Request Method

The `$REQUEST->getMethod()` method returns the HTTP method of the current request.

**Request:**

```plaintext
POST / HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$method = $REQUEST->getMethod();

echo $method;
```

```plaintext
POST
```

## Getting Request Parameters

> [!WARNING]
> **Important**
>
> The `$REQUEST->get($key = null, $method = Request::GET)` method accepts only the `Request::GET`, `Request::POST`, `Request::PUT`, `Request::PATCH`, `Request::DELETE`, and `Request::FILE` sets. With any other `$method` argument value, an `InvalidArgumentException` will be thrown with the text `Request method is invalid`.

- Getting **GET** parameters:

  - **Request:**

    ```plaintext
    GET /?limit=1&offset=0 HTTP/1.1
    Host: localhost:8001
    ```
  - **Code/Result:**

    ```php
    $limit = $REQUEST->get('limit', Request::GET);
    $offset = $REQUEST->get('offset', Request::GET);

    echo sprintf("limit %d\noffset %d", $limit, $offset);
    ```

    ```plaintext
    limit 1
    offset 0
    ```
- Getting **POST** multipart/form-data:

  - **Request:**

    ```plaintext
    POST / HTTP/1.1
    Host: localhost:8001
    Content-Length: 250
    Content-Type: multipart/form-data; boundary=----WebKitFormBoundary7MA4YWxkTrZu0gW

    ------WebKitFormBoundary7MA4YWxkTrZu0gW
    ------WebKitFormBoundary7MA4YWxkTrZu0gW
    Content-Disposition: form-data; name="file"; filename="photo.png"
    Content-Type: <Content-Type header here>

    (data)
    ------WebKitFormBoundary7MA4YWxkTrZu0gW--
    ```
  - **Code/Result:**

    ```php
    $name = $REQUEST->get('name', Request::POST);
    $uploadedFile = $REQUEST->get('file', Request::FILE);

    echo sprintf("name %s\nfile %s", $name, $uploadedFile[0]['tmp_name']);
    ```

    ```plaintext
    name photo-1
    file /tmp/phpg1k6rsml8fob5VF9kvf
    ```
- Getting **POST** x-www-form-urlencoded parameters:

  - **Request:**

    ```plaintext
    POST / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/x-www-form-urlencoded
    Content-Length: 20

    name=App&email=app%40mail.ru
    ```
  - **Code/Result:**

    ```php
    $name = $REQUEST->get('name', Request::POST);
    $email = $REQUEST->get('email', Request::POST);

    echo sprintf("name %s\nemail %s", $name, $email);
    ```

    ```plaintext
    name App
    email app@mail.ru
    ```
- Getting JSON data from a **POST** request:

  - **Request:**

    ```plaintext
    POST / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/json
    Content-Length: 65

    {
      "data": {
        "name": "App",
        "email": "app@mail.ru"
      }
    }
    ```
  - **Code/Result:**

    ```php
    $payload = $REQUEST->get('data', Request::POST);

    echo json_encode($payload);
    ```

    ```json
    {"name":"App","email":"app@mail.ru"}
    ```
- Getting **PUT** x-www-form-urlencoded parameters:

  - **Request:**

    ```plaintext
    PUT / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/x-www-form-urlencoded
    Content-Length: 20

    name=App&email=app%40mail.ru
    ```
  - **Code/Result:**

    ```php
    $name = $REQUEST->get('name', Request::PUT);
    $email = $REQUEST->get('email', Request::PUT);

    echo sprintf("name %s\nemail %s", $name, $email);
    ```

    ```plaintext
    name App
    email app@mail.ru
    ```
- Getting JSON data from a **PUT** request:

  - **Request:**

    ```plaintext
    PUT / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/json
    Content-Length: 65

    {
      "data": {
        "name": "App",
        "email": "app@mail.ru"
      }
    }
    ```
  - **Code/Result:**

    ```php
    $payload = $REQUEST->get('data', Request::PUT);

    echo json_encode($payload);
    ```

    ```json
    {"name":"App","email":"app@mail.ru"}
    ```
- Getting **PATCH** x-www-form-urlencoded parameters:

  - **Request:**

    ```plaintext
    PATCH / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/x-www-form-urlencoded
    Content-Length: 20

    name=App&email=app%40mail.ru
    ```
  - **Code/Result:**

    ```php
    $name = $REQUEST->get('name', Request::PATCH);
    $email = $REQUEST->get('email', Request::PATCH);

    echo sprintf("name %s\nemail %s", $name, $email);
    ```

    ```plaintext
    name App
    email app@mail.ru
    ```
- Getting JSON data from a **PATCH** request:

  - **Request:**

    ```plaintext
    PATCH / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/json
    Content-Length: 65

    {
      "data": {
        "name": "App",
        "email": "app@mail.ru"
      }
    }
    ```
  - **Code/Result:**

    ```php
    $payload = $REQUEST->get('data', Request::PATCH);

    echo json_encode($payload);
    ```

    ```json
    {"name":"App","email":"app@mail.ru"}
    ```
- Getting **DELETE** x-www-form-urlencoded parameters:

  - **Request:**

    ```plaintext
    DELETE / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/x-www-form-urlencoded
    Content-Length: 20

    name=App&email=app%40mail.ru
    ```
  - **Code/Result:**

    ```php
    $name = $REQUEST->get('name', Request::DELETE);
    $email = $REQUEST->get('email', Request::DELETE);

    echo sprintf("name %s\nemail %s", $name, $email);
    ```

    ```plaintext
    name App
    email app@mail.ru
    ```
- Getting JSON data from a **DELETE** request:

  - **Request:**

    ```plaintext
    DELETE / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/json
    Content-Length: 65

    {
      "data": {
        "name": "App",
        "email": "app@mail.ru"
      }
    }
    ```
  - **Code/Result:**

    ```php
    $payload = $REQUEST->get('data', Request::DELETE);

    echo json_encode($payload);
    ```

    ```json
    {"name":"App","email":"app@mail.ru"}
    ```
- Getting binary data for **POST**/**PUT**/**PATCH** with the `Content-Type: application/octet-stream` header:

  - **Requests with data:**

    ```plaintext
    POST / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/octet-stream
    Content-Length: 25

    test text string
    ```

    ```plaintext
    PUT / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/octet-stream
    Content-Length: 25

    test text string
    ```

    ```plaintext
    PATCH / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/octet-stream
    Content-Length: 25

    test text string
    ```
  - **Code/Result:**

    ```php
    $binaryContent = $REQUEST->get('binary', Request::FILE);

    echo $binaryContent;
    ```

    ```plaintext
    test text string
    ```

  - **Requests with a file:**

    ```plaintext
    POST / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/octet-stream
    Content-Length: 20

    "<file contents here>"
    ```

    ```plaintext
    PUT / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/octet-stream
    Content-Length: 20

    "<file contents here>"
    ```

    ```plaintext
    PATCH / HTTP/1.1
    Host: localhost:8001
    Content-Type: application/octet-stream
    Content-Length: 20

    "<file contents here>"
    ```
  - **Code/Result:**

    ```php
    $binaryFile = $REQUEST->get('binary', Request::FILE);

    echo $binaryFile;
    ```

    ```plaintext
    (binary)
    ```

### Request Body Parsing Limitations and Errors

- `multipart/form-data` is supported only for **POST** requests. For **PUT**, **PATCH**, and **DELETE**, this content type is not supported, and when these HTTP methods are used, the `Request` constructor will throw an `UnexpectedValueException` with the text `Unsupported Media Type` and code `415`.
- When processing `multipart/form-data`, `$_FILES` items with errors are discarded, are not included in the `Request::FILE` set, and are not returned by `$REQUEST->get($key, Request::FILE)`.
- If the request body with the `Content-Type: application/json` header contains invalid JSON, the `Request` constructor will throw an `UnexpectedValueException` with the text `Invalid JSON` and code `400`.
- If the content type is not supported for the current HTTP method, the `Request` constructor throws an `UnexpectedValueException` with the text `Unsupported Media Type` and code `415`.
- `application/octet-stream` is supported only for **POST**, **PUT**, and **PATCH** HTTP methods. Data is saved in the `Request::FILE` set under the `binary` key, which can be retrieved with `$REQUEST->get('binary', Request::FILE)`. For **DELETE**, this content type is not supported, and when this HTTP method is used, the `Request` constructor throws an `UnexpectedValueException` with the text `Unsupported Media Type` and code `415`.

### Working with Arrays

#### Getting a Parameter Array

If `$key` is not passed to `$REQUEST->get($key = null, $method = Request::GET)` or is passed as `null`, it returns the entire parameter set as an array.

- **Request:**

  ```plaintext
  POST / HTTP/1.1
  Host: localhost:8001
  Content-Type: application/json
  Content-Length: 65

  {
    "data": {
      "name": "App",
      "email": "app@mail.ru"
    }
  }
  ```
- **Code/Result:**

  ```php
  $payload = $REQUEST->get(null, Request::POST);

  print_r($payload);
  ```

  ```plaintext
  Array
  (
    [data] => Array
      (
        [name] => App
        [email] => app@mail.ru
      )
  )
  ```

## Setting Request Parameters

The `$REQUEST->set($key, $value, $method)` method lets you programmatically write a value into the required request data set.

**Code/Result:**

```php
$REQUEST->set('index', 1, Request::GET);
$REQUEST->set('index', 2, Request::POST);
$REQUEST->set('index', 3, Request::PUT);
$REQUEST->set('index', 4, Request::PATCH);
$REQUEST->set('index', 5, Request::DELETE);
$REQUEST->set('index', 6, Request::FILE);

$getIndex = $REQUEST->get('index', Request::GET);
$postIndex = $REQUEST->get('index', Request::POST);
$putIndex = $REQUEST->get('index', Request::PUT);
$patchIndex = $REQUEST->get('index', Request::PATCH);
$deleteIndex = $REQUEST->get('index', Request::DELETE);
$fileIndex = $REQUEST->get('index', Request::FILE);

echo sprintf(
    "getIndex %d\npostIndex %d\nputIndex %d\npatchIndex %d\ndeleteIndex %d\nfileIndex %d",
    $getIndex, $postIndex, $putIndex, $patchIndex, $deleteIndex, $fileIndex
);
```

```plaintext
getIndex 1
postIndex 2
putIndex 3
patchIndex 4
deleteIndex 5
fileIndex 6
```

> [!WARNING]
> **Important**
>
> The `$REQUEST->set($key, $value, $method = Request::GET)` method does not accept an empty key and supports only the `Request::GET`, `Request::POST`, `Request::PUT`, `Request::PATCH`, `Request::DELETE`, and `Request::FILE` sets. With an empty `$key`, an `InvalidArgumentException` will be thrown with the text `Request key is empty`; with an invalid `$method`, an `InvalidArgumentException` will be thrown with the text `Request method is invalid`.
