<?php

namespace Medusa\Http;

use Closure;
use InvalidArgumentException;
use Medusa\Base\Abstracts\Response as ResponseObject;
use ReflectionFunction;
use ReflectionParameter;
use UnexpectedValueException;

class Route
{
    protected const GET = 'GET';

    protected const POST = 'POST';

    protected const PUT = 'PUT';

    protected const PATCH = 'PATCH';

    protected const DELETE = 'DELETE';

    protected static Server $server;

    protected static Request $request;

    protected static array $routes = [];

    public static function initialize(Server $server, Request $request)
    {
        self::$server = $server;
        self::$request = $request;
    }

    public static function get(string $path, $action)
    {
        static::view(static::call([self::GET], $path, $action));
    }

    public static function post(string $path, $action)
    {
        static::view(static::call([self::POST], $path, $action));
    }

    public static function put(string $path, $action)
    {
        static::view(static::call([self::PUT], $path, $action));
    }

    public static function patch(string $path, $action)
    {
        static::view(static::call([self::PATCH], $path, $action));
    }

    public static function delete(string $path, $action)
    {
        static::view(static::call([self::DELETE], $path, $action));
    }

    public static function any(string $path, $action)
    {
        static::view(static::call([self::GET, self::POST, self::PUT, self::PATCH, self::DELETE], $path, $action));
    }

    public static function match(array $methods, string $path, $action)
    {
        static::view(static::call(array_map('strtoupper', $methods), $path, $action));
    }

    public static function resource(string $name, $resource)
    {
        static::view(static::callResource($name, $resource));
    }

    public static function _getRoutes(): array
    {
        return static::$routes;
    }

    public static function _404(): void
    {
        $code = 404;
        $message = 'Not Found';

        require ROOT_FULL_PATH . '/error.php';
    }

    public static function _405(): void
    {
        $code = 405;
        $message = 'Method Not Allowed';

        require ROOT_FULL_PATH . '/error.php';
    }

    public static function _500(): void
    {
        $code = 500;
        $message = 'Internal Server Error';

        require ROOT_FULL_PATH . '/error.php';
    }

    protected static function call(array $methods, string $path, $action)
    {
        if (empty($methods) || empty($path) || empty($action) || !is_callable($action)) {
            throw new InvalidArgumentException('Invalid web route definition');
        }

        $path = self::preparePath($path);
        $correct = [
            'method' => in_array(self::$request->getMethod(), $methods, true),
            'path' => self::cmpPaths($path, self::$server->getPath()),
        ];
        $isCorrect = $correct['method'] && $correct['path'];
        $data = null;

        $route = $path;
        if ($correct['path']) {
            $route = self::$server->getPath();
        }

        static::$routes[$route] = [
            'correct' => $correct
        ];

        if ($isCorrect) {
            $actionArgs = array_slice((new ReflectionFunction(Closure::fromCallable($action)))
                ->getParameters(), 1);
            $actionArgNames = array_map(static function (ReflectionParameter $parameter): string {
                return $parameter->getName();
            }, $actionArgs);
            $params = self::getParamsByPaths($path, self::$server->getPath());

            if (array_keys($params) !== $actionArgNames) {
                throw new InvalidArgumentException('Web route parameters do not match handler arguments');
            }

            $data = call_user_func($action, self::$request, ...array_values($params));

            if (!($data instanceof ResponseObject)) {
                throw new UnexpectedValueException('Unexpected web response type');
            }
        }

        return $data ? new Response($data) : null;
    }

    protected static function callResource(string $name, $resource)
    {
        if (empty($name) || !class_exists($resource) || !(new $resource instanceof \Medusa\Base\Interfaces\Resource)) {
            throw new InvalidArgumentException('Invalid web resource route definition');
        }

        $resourceItem = self::getResource($name, $resource);
        if (is_null($resourceItem)) {
            return null;
        }

        [$methods, $path, $action, $args] = $resourceItem;
        $correct = [
            'method' => in_array(self::$request->getMethod(), $methods, true),
            'path' => self::cmpPaths($path, self::$server->getPath()),
        ];
        $isCorrect = $correct['method'] && $correct['path'];
        $data = null;

        $route = $path;
        if ($correct['path']) {
            $route = self::$server->getPath();
        }

        static::$routes[$route] = [
            'correct' => $correct
        ];

        if ($isCorrect && is_callable($action)) {
            $params = self::getParamsByPaths($path, self::$server->getPath());
            $paramList = [];

            if (in_array('request', $args, true)) {
                $paramList['request'] = self::$request;
            }

            foreach ($params as $paramName => $paramValue) {
                if (in_array($paramName, $args, true)) {
                    $paramList[$paramName] = $paramValue;
                }
            }

            $data = call_user_func($action, ...array_values($paramList));

            if (!($data instanceof ResponseObject)) {
                throw new UnexpectedValueException('Unexpected web resource response type');
            }
        }

        return $data ? new Response($data) : null;
    }

    protected static function view($response): void
    {
        if ($response instanceof Response) {
            $response->view();
        }
    }

    protected static function preparePath(string $path): string
    {
        $path = preg_replace('/\/+/', '/', trim($path));
        $path = trim($path, '/');

        return '/' . urldecode($path);
    }

    protected static function cmpPaths(string $routePath, string $serverPath): bool
    {
        $routePath = trim(self::preparePath($routePath), '/');
        $serverPath = trim(self::preparePath($serverPath), '/');

        if ($routePath === $serverPath) {
            return true;
        }

        $routePathList = explode('/', $routePath);
        $serverPathList = explode('/', $serverPath);

        if (empty($routePathList) || empty($serverPathList) || sizeof($routePathList) !== sizeof($serverPathList)) {
            return false;
        }

        $pathList = array_combine($routePathList, $serverPathList);
        $lenMatches = 0;

        foreach ($pathList as $key => $value) {
            if ($key === $value) {
                $lenMatches++;
            } elseif (preg_match('/^{\w+}$/', $key) && !empty($value)) {
                $lenMatches++;
            }
        }

        return sizeof($pathList) === $lenMatches;
    }

    protected static function getParamsByPaths(string $routePath, string $serverPath): array
    {
        $routePath = trim(self::preparePath($routePath), '/');
        $serverPath = trim(self::preparePath($serverPath), '/');

        if ($routePath === $serverPath) {
            return [];
        }

        $routePathList = explode('/', $routePath);
        $serverPathList = explode('/', $serverPath);

        if (empty($routePathList) || empty($serverPathList) || sizeof($routePathList) !== sizeof($serverPathList)) {
            return [];
        }

        $pathList = array_combine($routePathList, $serverPathList);
        $paramList = [];

        foreach ($pathList as $key => $value) {
            if (preg_match('/^{(\w+)}$/', $key, $param) && !empty($param[1]) && !empty($value)) {
                $paramList[$param[1]] = $value;
            }
        }

        return $paramList;
    }

    protected static function getResource(string $name, $resource)
    {
        $method = self::$request->getMethod();
        $serverPath = trim(self::preparePath(self::$server->getPath()), '/');
        $map = [
            self::GET => [
                [
                    'pattern' => '{items}/create',
                    'path' => '{items}/create',
                    'callback' => 'create',
                    'args' => [],
                ],
                [
                    'pattern' => '{items}/[^/]+/edit',
                    'path' => '{items}/{id}/edit',
                    'callback' => 'edit',
                    'args' => ['id'],
                ],
                [
                    'pattern' => '{items}',
                    'path' => '{items}',
                    'callback' => 'index',
                    'args' => ['request'],
                ],
                [
                    'pattern' => '{items}/[^/]+',
                    'path' => '{items}/{id}',
                    'callback' => 'show',
                    'args' => ['id'],
                ],
            ],
            self::POST => [
                [
                    'pattern' => '{items}',
                    'path' => '{items}',
                    'callback' => 'store',
                    'args' => ['request'],
                ],
            ],
            self::PUT => [
                [
                    'pattern' => '{items}/[^/]+',
                    'path' => '{items}/{id}',
                    'callback' => 'update',
                    'args' => ['request', 'id'],
                ],
            ],
            self::PATCH => [
                [
                    'pattern' => '{items}/[^/]+',
                    'path' => '{items}/{id}',
                    'callback' => 'update',
                    'args' => ['request', 'id'],
                ],
            ],
            self::DELETE => [
                [
                    'pattern' => '{items}/[^/]+',
                    'path' => '{items}/{id}',
                    'callback' => 'destroy',
                    'args' => ['id'],
                ],
            ],
        ];
        $mapItems = $map[$method];
        $name = trim(self::preparePath($name), '/');
        $result = null;

        if (empty($mapItems)) {
            return null;
        }

        foreach ($mapItems as $mapItem) {
            $pattern = str_replace('/', '\\/', str_replace('{items}', $name, $mapItem['pattern']));
            $path = str_replace('{items}', $name, $mapItem['path']);
            $action = [$resource, $mapItem['callback']];
            $args = $mapItem['args'];

            if (!preg_match("/^{$pattern}$/", $serverPath)) {
                continue;
            }

            $result = [[$method], $path, $action, $args];
            break;
        }

        return $result;
    }
}
