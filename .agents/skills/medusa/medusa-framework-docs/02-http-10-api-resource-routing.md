# Resource API Routing

The `Api::resource()` method registers a set of CRUD routes for one controller.

> [!TIP]
> **Tip**
>
> In resource routes, the `{id}` parameter is matched to any non-empty URI segment (for example, `1`, `photo-1`, `550e8400-e29b-41d4-a716-446655440000`).

**Route:**

```php
use Medusa\Http\Api;

Api::resource('photos', App\Controllers\PhotoController::class);
```

**Controller:**

```php
namespace App\Controllers;

use Medusa\Base\Abstracts\Response as ApiResponse;
use Medusa\Base\Interfaces\Resource;
use Medusa\Http\Request;
use Medusa\Http\Response;

class PhotoController implements Resource
{
    public static function index(Request $request): ApiResponse
    {
        return new Response\JsonResult([
            'GET /photos',
            'Method: index',
            sprintf(
                'Query params: limit %d; offset %d',
                $request->get('limit', Request::GET),
                $request->get('offset', Request::GET)
            ),
        ], 200);
    }

    public static function create(): ApiResponse
    {
        return new Response\JsonError('Method Not Allowed', 405);
    }

    public static function store(Request $request): ApiResponse
    {
        $payload = $request->get('data', Request::POST);

        return new Response\JsonResult([
            'POST /photos',
            'Method: store',
            sprintf('Json: %s', json_encode($payload)),
        ], 200);
    }

    public static function show(string|int $id): ApiResponse
    {
        return new Response\JsonResult([
            'GET /photos/{id}',
            'Method: show',
            sprintf('id: #%s', $id),
        ], 200);
    }

    public static function edit(string|int $id): ApiResponse
    {
        return new Response\JsonError('Method Not Allowed', 405);
    }

    public static function update(Request $request, string|int $id): ApiResponse
    {
        $payload = $request->get('data', Request::PUT) ?? $request->get('data', Request::PATCH);

        return new Response\JsonResult([
            'PUT/PATCH /photos/{id}',
            'Method: update',
            sprintf('id: #%s; Json: %s', $id, json_encode($payload)),
        ], 200);
    }

    public static function destroy(string|int $id): ApiResponse
    {
        return new Response\JsonResult([
            'DELETE /photos/{id}',
            'Method: destroy',
            sprintf('id: #%s', $id),
        ], 200);
    }
}
```

**Result:**

**Request:**

```plaintext
GET /api/photos?limit=1&offset=0 HTTP/1.1
Host: localhost:8001
```

**Response:**

```json
{
  "result": [
    "GET /photos",
    "Method: index",
    "Query params: limit 1; offset 0"
  ]
}
```

---

**Request:**

```plaintext
GET /api/photos/create HTTP/1.1
Host: localhost:8001
```

**Response:**

```json
{
  "error": {
    "code": 405,
    "message": "Method Not Allowed"
  }
}
```

---

**Request:**

```plaintext
POST /api/photos HTTP/1.1
Host: localhost:8001
Content-Type: application/json
Content-Length: 60

{
  "data": {
    "name": "photo-1",
    "type": "jpg"
  }
}
```

**Response:**

```json
{
  "result": [
    "POST /photos",
    "Method: store",
    "Json: {\"name\":\"photo-1\",\"type\":\"jpg\"}"
  ]
}
```

---

**Request:**

```plaintext
GET /api/photos/1 HTTP/1.1
Host: localhost:8001
```

**Response:**

```json
{
  "result": [
    "GET /photos/{id}",
    "Method: show",
    "id: #1"
  ]
}
```

---

**Request:**

```plaintext
GET /api/photos/1/edit HTTP/1.1
Host: localhost:8001
```

**Response:**

```json
{
  "error": {
    "code": 405,
    "message": "Method Not Allowed"
  }
}
```

---

**Request:**

```plaintext
PUT /api/photos/1 HTTP/1.1
Host: localhost:8001
Content-Type: application/json
Content-Length: 60

{
  "data": {
    "name": "photo-2",
    "type": "jpg"
  }
}
```

**Response:**

```json
{
  "result": [
    "PUT/PATCH /photos/{id}",
    "Method: update",
    "id: #1; Json: {\"name\":\"photo-2\",\"type\":\"jpg\"}"
  ]
}
```

---

**Request:**

```plaintext
PATCH /api/photos/1 HTTP/1.1
Host: localhost:8001
Content-Type: application/json
Content-Length: 41

{
  "data": {
    "name": "photo-3"
  }
}
```

**Response:**

```json
{
  "result": [
    "PUT/PATCH /photos/{id}",
    "Method: update",
    "id: #1; Json: {\"name\":\"photo-3\"}"
  ]
}
```

---

**Request:**

```plaintext
DELETE /api/photos/1 HTTP/1.1
Host: localhost:8001
```

**Response:**

```json
{
  "result": [
    "DELETE /photos/{id}",
    "Method: destroy",
    "id: #1"
  ]
}
```

> [!CAUTION]
> **Important**
>
> The resource name in `Api::resource()` must not be empty, and the controller class must exist and implement the `Medusa\Base\Interfaces\Resource` interface. Otherwise, an `InvalidArgumentException` will be thrown with the text `Invalid API resource route definition`.
>
> The handler of a matched resource API route must return an object that implements the abstract class `Medusa\Base\Abstracts\Response`. Returning any other value will lead to an `UnexpectedValueException` with the text `Unexpected API resource response type`.
