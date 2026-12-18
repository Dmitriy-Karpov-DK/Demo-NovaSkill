# Web Routing

Web routes are declared in the `www/routes/web.php` file:

```php
use Medusa\Http\Route;
use Medusa\Http\Request;
use Medusa\Http\Response;

Route::any('/greeting', function (Request $request) {
    return new Response\Html('Hello, the framework!', 200);
});
```

## Route Handler Types

A route can be handled by a closure, a static controller method, or an object method.

**1. Closure**

```php
Route::any('/greeting', function (Request $request) {
    return new Response\Html('Hello, the framework!', 200);
});
```

**2. Static Controller Method**

```php
Route::any('/greeting', [App\Controllers\GreetingController::class, 'index']);

// or

Route::any('/greeting', 'App\Controllers\GreetingController::index');
```

Controller example:

```php
namespace App\Controllers;

use Medusa\Base\Abstracts\Response as WebResponse;
use Medusa\Http\Request;
use Medusa\Http\Response;

class GreetingController
{
    public static function index(Request $request): WebResponse
    {
        return new Response\Html('Hello, the framework!', 200);
    }
}
```

**3. Object Method**

```php
Route::any('/greeting', [new App\Controllers\GreetingController(), 'index']);
```

Controller example:

```php
namespace App\Controllers;

use Medusa\Base\Abstracts\Response as WebResponse;
use Medusa\Http\Request;
use Medusa\Http\Response;

class GreetingController
{
    public function index(Request $request): WebResponse
    {
        return new Response\Html('Hello, the framework!', 200);
    }
}
```

> [!WARNING]
> **Important**
>
> Web route registration methods expect a non-empty path, and the handler must be a valid `callable`. For `Route::match()`, the list of HTTP methods must also not be empty. If these conditions are violated, an `InvalidArgumentException` will be thrown with the text `Invalid web route definition`.

## Handler Contract

A Web route handler must return an object that implements the abstract class `Medusa\Base\Abstracts\Response`, for example `Medusa\Http\Response\Html` for a regular Web page. For JSON responses, it is better to use API routes and the `Medusa\Http\Response\JsonResult`/`Medusa\Http\Response\JsonError` types.

> [!WARNING]
> **Important**
>
> Returning a string, number, array, `null`, or another unsupported type will lead to an `UnexpectedValueException` with the text `Unexpected web response type`.

## HTTP Methods

The `Route::any()` method registers a route for all supported HTTP methods. If needed, you can specify a specific method.

```php
Route::get($uri, $callback);
Route::post($uri, $callback);
Route::put($uri, $callback);
Route::patch($uri, $callback);
Route::delete($uri, $callback);
```

If one route must respond to multiple methods, use `Route::match()`.

```php
Route::match(['get', 'post'], '/greeting', function (Request $request) {
    return new Response\Html('Hello, the framework!', 200);
});
```

## Route Parameters

Route parameters let you pass data through dynamic URL segments. Parameters are enclosed in curly braces `{}`.

> [!WARNING]
> **Important**
>
> After the first `Request $request` argument, handler argument names must exactly match the parameter names in the path. If the names do not match, an `InvalidArgumentException` will be thrown with the text `Web route parameters do not match handler arguments`.

```php
Route::any('/user/{id}', function (Request $request, int $id) {
    return new Response\Html("User #$id", 200);
});
```

When navigating to [http://localhost:8001/user/1](http://localhost:8001/user/1), the `$id` value will be `1`, and the response will be:

```plaintext
User #1
```

You can declare multiple parameters in one route:

```php
Route::any('/posts/{postId}/comments/{commentId}', function (Request $request, int $postId, int $commentId) {
    return new Response\Html("Post #$postId; Comment #$commentId", 200);
});
```
