<?php

namespace Medusa\Lang;

use InvalidArgumentException;
use LogicException;

class Loc
{
    protected static array $fileList = [];

    protected static array $readyFileList = [];

    protected static array $messages = [];

    public static function addFile(string $file): void
    {
        if (!defined('ROOT_FULL_PATH')) {
            throw new LogicException('ROOT_FULL_PATH is not defined');
        }

        $file = ROOT_FULL_PATH . $file;

        if (!is_file($file)) {
            throw new InvalidArgumentException("File \"{$file}\" not found");
        }

        static::$fileList[] = $file;
    }

    public static function init(): void
    {
        static::$fileList = array_unique(static::$fileList);
        $fileList = array_diff(static::$fileList, static::$readyFileList);

        foreach ($fileList as $file) {
            $data = require $file;

            if (is_array($data) && !empty($data)) {
                static::$messages = array_merge(static::$messages, $data);
            } else {
                write_log_throwable(new \RuntimeException('Content not found: ' . $file));
            }

            static::$readyFileList[] = $file;
        }
    }

    public static function getMessage(string $key, $default = null)
    {
        return static::$messages[$key] ?? $default;
    }
}
