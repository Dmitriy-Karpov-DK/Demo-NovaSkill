# Resource Web Routing

The `Route::resource()` method registers a set of CRUD routes for one controller.

> [!TIP]
> **Tip**
>
> In resource routes, the `{id}` parameter is matched to any non-empty URI segment (for example, `1`, `photo-1`, `550e8400-e29b-41d4-a716-446655440000`).

**Route:**

```php
use Medusa\Http\Route;

Route::resource('photos', App\Controllers\PhotoController::class);
```

**Controller:**

```php
namespace App\Controllers;

use Medusa\Base\Abstracts\Response as WebResponse;
use Medusa\Base\Interfaces\Resource;
use Medusa\Http\Request;
use Medusa\Http\Response;

class PhotoController implements Resource
{
    public static function index(Request $request): WebResponse
    {
        return new Response\Html(
            sprintf(
                'GET /photos | Method: index | Query params: limit %d; offset %d',
                $request->get('limit', Request::GET),
                $request->get('offset', Request::GET)
            ),
            200
        );
    }

    public static function create(): WebResponse
    {
        return new Response\Html('GET /photos/create | Method: create', 200);
    }

    public static function store(Request $request): WebResponse
    {
        $payload = $request->get('data', Request::POST);

        return new Response\Html(
            sprintf('POST /photos | Method: store | Json: %s', json_encode($payload)),
            200
        );
    }

    public static function show(string|int $id): WebResponse
    {
        return new Response\Html(
            sprintf('GET /photos/{id} | Method: show | id: #%s', $id),
            200
        );
    }

    public static function edit(string|int $id): WebResponse
    {
        return new Response\Html(
            sprintf('GET /photos/{id}/edit | Method: edit | id: #%s', $id),
            200
        );
    }

    public static function update(Request $request, string|int $id): WebResponse
    {
        $payload = $request->get('data', Request::PUT) ?? $request->get('data', Request::PATCH);

        return new Response\Html(
            sprintf('PUT/PATCH /photos/{id} | Method: update | id: #%s; Json: %s', $id, json_encode($payload)),
            200
        );
    }

    public static function destroy(string|int $id): WebResponse
    {
        return new Response\Html(
            sprintf('DELETE /photos/{id} | Method: destroy | id: #%s', $id),
            200
        );
    }
}
```

**Result:**

**Request:**

```plaintext
GET /photos?limit=1&offset=0 HTTP/1.1
Host: localhost:8001
```

**Response:**

```plaintext
GET /photos | Method: index | Query params: limit 1; offset 0
```

---

**Request:**

```plaintext
GET /photos/create HTTP/1.1
Host: localhost:8001
```

**Response:**

```plaintext
GET /photos/create | Method: create
```

---

**Request:**

```plaintext
POST /photos HTTP/1.1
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

```plaintext
POST /photos | Method: store | Json: {"name":"photo-1","type":"jpg"}
```

---

**Request:**

```plaintext
GET /photos/1 HTTP/1.1
Host: localhost:8001
```

**Response:**

```plaintext
GET /photos/{id} | Method: show | id: #1
```

---

**Request:**

```plaintext
GET /photos/1/edit HTTP/1.1
Host: localhost:8001
```

**Response:**

```plaintext
GET /photos/{id}/edit | Method: edit | id: #1
```

---

**Request:**

```plaintext
PUT /photos/1 HTTP/1.1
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

```plaintext
PUT/PATCH /photos/{id} | Method: update | id: #1; Json: {"name":"photo-2","type":"jpg"}
```

---

**Request:**

```plaintext
PATCH /photos/1 HTTP/1.1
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

```plaintext
PUT/PATCH /photos/{id} | Method: update | id: #1; Json: {"name":"photo-3"}
```

---

**Request:**

```plaintext
DELETE /photos/1 HTTP/1.1
Host: localhost:8001
```

**Response:**

```plaintext
DELETE /photos/{id} | Method: destroy | id: #1
```

> [!CAUTION]
> **Important**
>
> The resource name in `Route::resource()` must not be empty, and the controller class must exist and implement the `Medusa\Base\Interfaces\Resource` interface. Otherwise, an `InvalidArgumentException` will be thrown with the text `Invalid web resource route definition`.
>
> The handler of a matched resource Web route must return an object that implements the abstract class `Medusa\Base\Abstracts\Response`. Returning any other value will lead to an `UnexpectedValueException` with the text `Unexpected web resource response type`.
