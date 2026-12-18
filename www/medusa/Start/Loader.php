<?php

namespace Medusa\Start;

final class Loader
{
    private static bool $isInit = false;

    public static function init()
    {
        if (self::$isInit) {
            return;
        }

        self::$isInit = spl_autoload_register(function ($class) {
            $directory = self::getDirectoryByClass($class);

            if (is_null($directory)) {
                return;
            }

            $fileName = self::getFilenameByClass($class);

            if (is_null($fileName)) {
                return;
            }

            self::connectFile(ROOT_FULL_PATH . $directory . $fileName);
        });
    }

    private static function getDirectoryByClass($class): ?string
    {
        if (empty($class)) {
            return null;
        }

        $items = explode('\\', $class);
        unset($items[array_key_last($items)]);

        if (empty($items)) {
            return null;
        }

        $items[0] = env('LOADER_ASSOC_NAMESPACE_DIRECTORY')[$items[0]] ?? $items[0];

        return '/' . implode('/', $items) . '/';
    }

    private static function getFilenameByClass($class): ?string
    {
        if (empty($class)) {
            return null;
        }

        $items = explode('\\', $class);

        if (empty($items)) {
            return null;
        }

        return end($items) . '.php';
    }

    private static function connectFile($file): void
    {
        if ($file && is_file($file)) {
            require_once($file);
        }
    }
}
