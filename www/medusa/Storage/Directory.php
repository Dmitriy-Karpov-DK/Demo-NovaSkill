<?php

namespace Medusa\Storage;

use LogicException;

class Directory
{
    protected string $directory;

    public function __construct(string $directoryName)
    {
        if (!defined('ROOT_FULL_PATH')) {
            throw new LogicException('ROOT_FULL_PATH is not defined');
        }

        $rootPath = env('STORAGE_ROOT_PATH');
        if (!$rootPath) {
            throw new LogicException('STORAGE_ROOT_PATH is not configured');
        }

        $this->directory = ROOT_FULL_PATH . $rootPath . '/' . $directoryName;

        if (!str_contains(realpath(dirname($this->directory)), ROOT_FULL_PATH . $rootPath)) {
            $this->directory = '';
        }
    }

    public function create(): bool
    {
        if (is_dir($this->directory)) {
            return true;
        }

        return mkdir($this->directory, normalize_permission_mode(env('STORAGE_DIR_PERMISSIONS')), true);
    }

    public function exists(): bool
    {
        return is_dir($this->directory);
    }

    public function path(): string
    {
        return $this->directory;
    }

    public function remove(): bool
    {
        if (!is_dir($this->directory)) {
            return true;
        }

        return rmdir($this->directory);
    }

    public function __destruct()
    {
        unset($this->directory);
    }
}
