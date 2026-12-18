<?php

namespace Medusa\Module;

use DirectoryIterator;
use RuntimeException;

class Module
{
    protected const ROOT = '/modules';

    protected static $map = [];

    public static function init(): void
    {
        static::$map = static::getContent(static::getList());
    }

    public static function include(string $key, ?callable $callback = null): void
    {
        foreach (static::$map as $module => $content) {
            if ($key === 'constants') {
                include_file(
                    file: $content['constants'],
                    required: true,
                );
            }

            if ($key === 'functions') {
                include_file(
                    file: $content['functions'],
                    required: true,
                );
            }

            if ($key === 'config.module') {
                include_file(
                    file: $content['config']['module'],
                    required: true,
                );
            }

            if ($key === 'config.frontend') {
                if (!is_file(ROOT_FULL_PATH . $content['config']['frontend'])) {
                    throw new RuntimeException('Required file not found: ' . $content['config']['frontend']);
                }

                $frontendConfigJson = file_get_contents(ROOT_FULL_PATH . $content['config']['frontend']);

                if (!empty($frontendConfigJson)) {
                    $frontendConfigArray = json_decode($frontendConfigJson, true);

                    if (is_array($frontendConfigArray)) {
                        if (!is_null($callback)) {
                            if (isset($frontendConfigArray['out'])) {
                                unset($frontendConfigArray['out']);
                            }

                            $callback($frontendConfigArray);
                        }
                    }
                }
            }

            if ($key === 'init') {
                include_file(
                    file: $content['init'],
                    required: true,
                );
            }

            if ($key === 'routes.api') {
                include_file(
                    file: $content['routes']['api'],
                    required: true,
                );
            }

            if ($key === 'routes.web') {
                include_file(
                    file: $content['routes']['web'],
                    required: true,
                );
            }
        }
    }

    protected static function getList(): array
    {
        $list = [];

        foreach (new DirectoryIterator(ROOT_FULL_PATH . self::ROOT) as $item) {
            if ($item->isDot() || !$item->isDir()) {
                continue;
            }

            $list[] = $item->getFilename();
        }

        sort($list);

        return $list;
    }

    protected static function getContent(array $list): array
    {
        $items = [];

        if (empty($list)) {
            return $items;
        }

        foreach ($list as $module) {
            $items[$module] = [
                'constants' => self::ROOT . '/' . $module . '/constants.php',
                'functions' => self::ROOT . '/' . $module . '/functions.php',
                'config' => [
                    'module' => self::ROOT . '/' . $module . '/config/module.php',
                    'frontend' => self::ROOT . '/' . $module . '/config/frontend.json',
                ],
                'init' => self::ROOT . '/' . $module . '/init.php',
                'routes' => [
                    'api' => self::ROOT . '/' . $module . '/routes/api.php',
                    'web' => self::ROOT . '/' . $module . '/routes/web.php',
                ],
            ];
        }

        return $items;
    }
}
