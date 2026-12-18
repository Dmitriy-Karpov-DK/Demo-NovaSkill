# Server URL

`Medusa\Http\Server` provides access to parts of the current request URL: scheme, host, port, path, query string, and full URL.

## Class initialization

During an HTTP request, the Server object is already available in the global `$SERVER` variable.

```php
/** @var Medusa\Http\Server $SERVER */

global $SERVER;
```

> [!WARNING]
> **Important**
>
> When manually creating `new Server()`, `REQUEST_URI`, `SERVER_PROTOCOL`, `HTTP_HOST`, and `SERVER_PORT` must already be defined in `$_SERVER`. If any of these values is missing, the constructor will throw a `LogicException` with the text `{key} is not defined`.

> [!TIP]
> **For reference**
>
> In CLI, after including `www/medusa/index.php`, the `$SERVER` object is not created because the HTTP layer is initialized only for web requests.

## Getting the URL scheme

**Request:**

```plaintext
GET / HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$scheme = $SERVER->getScheme();

echo $scheme;
```

```plaintext
http
```

## Getting the host

**Request:**

```plaintext
GET / HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$host = $SERVER->getHost();

echo $host;
```

```plaintext
localhost
```

## Getting the port

**Request:**

```plaintext
GET / HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$port = $SERVER->getPort();

echo $port;
```

```plaintext
8001
```

## Getting the path

**Request:**

```plaintext
GET /greeting HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$path = $SERVER->getPath();

echo $path;
```

```plaintext
/greeting
```

## Getting the query string

**Request:**

```plaintext
GET /?limit=1&offset=0 HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$query = $SERVER->getQuery();

echo $query;
```

```plaintext
limit=1&offset=0
```

## Getting the full URL

**Request:**

```plaintext
GET /greeting/?limit=1&offset=0 HTTP/1.1
Host: localhost:8001
```

**Code/Result:**

```php
$url = $SERVER->getURL();

echo $url;
```

```plaintext
http://localhost:8001/greeting/?limit=1&offset=0
```
