<?php

namespace Medusa\Http;

use Closure;
use InvalidArgumentException;
use Medusa\Base\Abstracts\Response as ResponseObject;
use ReflectionFunction;
use ReflectionParameter;
use UnexpectedValueException;

class Api extends Route
{
    public static function _isPath(string $path): bool
    {
        $path = self::preparePath($path);

        return $path === '/api' || str_starts_with($path, '/api/');
    }

    public static function _404(): void
    {
        static::view(new Response(
            new Response\JsonError('Not Found', 404)
        ));
    }

    public static function _405(): void
    {
        static::view(new Response(
            new Response\JsonError('Method Not Allowed', 405)
        ));
    }

    public static function _500(): void
    {
        static::view(new Response(
            new Response\JsonError('Internal Server Error', 500)
        ));
    }

    protected static function call(array $methods, string $path, $action)
    {
        if (empty($methods) || empty($path) || empty($action) || !is_callable($action)) {
            throw new InvalidArgumentException('Invalid API route definition');
        }

        $path = self::preparePath('/api/' . $path);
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
                throw new InvalidArgumentException('API route parameters do not match handler arguments');
            }

            $data = call_user_func($action, self::$request, ...array_values($params));

            if (!($data instanceof ResponseObject)) {
                throw new UnexpectedValueException('Unexpected API response type');
            }
        }

        return $data ? new Response($data) : null;
    }

    protected static function callResource(string $name, $resource)
    {
        if (empty($name) || !class_exists($resource) || !(new $resource instanceof \Medusa\Base\Interfaces\Resource)) {
            throw new InvalidArgumentException('Invalid API resource route definition');
        }

        $resourceItem = self::getResource('api/' . $name, $resource);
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
                throw new UnexpectedValueException('Unexpected API resource response type');
            }
        }

        return $data ? new Response($data) : null;
    }
}
