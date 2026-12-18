# API Routing

API routes are declared in the `www/routes/api.php` file:

> [!TIP]
> **For Reference**
>
> The `Api` class automatically adds the fixed `/api` prefix to routes. For example, `Api::any('/greeting', ...)` will be available at `/api/greeting`.

```php
use Medusa\Http\Api;
use Medusa\Http\Request;
use Medusa\Http\Response;

Api::any('/greeting', function (Request $request) {
    return new Response\JsonResult(['message' => 'Hello, the framework!'], 200);
});
```

## Route Handler Types

A route can be handled by a closure, a static controller method, or an object method.

**1. Closure**

```php
Api::any('/greeting', function (Request $request) {
    return new Response\JsonResult(['message' => 'Hello, the framework!'], 200);
});
```

**2. Static Controller Method**

```php
Api::any('/greeting', [App\Controllers\GreetingController::class, 'index']);

// or

Api::any('/greeting', 'App\Controllers\GreetingController::index');
```

Controller example:

```php
namespace App\Controllers;

use Medusa\Base\Abstracts\Response as ApiResponse;
use Medusa\Http\Request;
use Medusa\Http\Response;

class GreetingController
{
    public static function index(Request $request): ApiResponse
    {
        return new Response\JsonResult(['message' => 'Hello, the framework!'], 200);
    }
}
```

**3. Object Method**

```php
Api::any('/greeting', [new App\Controllers\GreetingController(), 'index']);
```

Controller example:

```php
namespace App\Controllers;

use Medusa\Base\Abstracts\Response as ApiResponse;
use Medusa\Http\Request;
use Medusa\Http\Response;

class GreetingController
{
    public function index(Request $request): ApiResponse
    {
        return new Response\JsonResult(['message' => 'Hello, the framework!'], 200);
    }
}
```

> [!WARNING]
> **Important**
>
> API route registration methods expect a non-empty path, and the handler must be a valid `callable`. For `Api::match()`, the list of HTTP methods must also not be empty. If these conditions are violated, an `InvalidArgumentException` will be thrown with the text `Invalid API route definition`.

## Handler Contract

An API route handler must return an object that implements the abstract class `Medusa\Base\Abstracts\Response`, for example `Medusa\Http\Response\JsonResult` or `Medusa\Http\Response\JsonError`. For regular Web pages, it is better to use Web routes and the `Medusa\Http\Response\Html` response type.

> [!WARNING]
> **Important**
>
> Returning a string, number, array, `null`, or another unsupported type will lead to an `UnexpectedValueException` with the text `Unexpected API response type`.

## HTTP Methods

The `Api::any()` method registers a route for all supported HTTP methods. If needed, you can specify a specific method.

```php
Api::get($uri, $callback);
Api::post($uri, $callback);
Api::put($uri, $callback);
Api::patch($uri, $callback);
Api::delete($uri, $callback);
```

If one route must respond to multiple methods, use `Api::match()`.

```php
Api::match(['get', 'post'], '/greeting', function (Request $request) {
    return new Response\JsonResult(['message' => 'Hello, the framework!'], 200);
});
```

## Route Parameters

Route parameters let you pass data through dynamic URL segments. Parameters are enclosed in curly braces `{}`.

> [!WARNING]
> **Important**
>
> After the first `Request $request` argument, handler argument names must exactly match the parameter names in the path. If the names do not match, an `InvalidArgumentException` will be thrown with the text `API route parameters do not match handler arguments`.

```php
Api::any('/user/{id}', function (Request $request, int $id) {
    return new Response\JsonResult(["User #$id"], 200);
});
```

When navigating to [http://localhost:8001/api/user/1](http://localhost:8001/api/user/1), the `$id` value will be `1`, and the response will be:

```json
{
  "result": [
    "User #1"
  ]
}
```

You can declare multiple parameters in one route:

```php
Api::any('/posts/{postId}/comments/{commentId}', function (Request $request, int $postId, int $commentId) {
    return new Response\JsonResult([
        "Post #$postId", "Comment #$commentId"
    ], 200);
});
```
