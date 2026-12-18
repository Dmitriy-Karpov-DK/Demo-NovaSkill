<?php

namespace Medusa\Storage;

use InvalidArgumentException;
use LogicException;
use RuntimeException;

class File
{
    protected string $file;

    public function __construct(string $directoryName, string $fileName)
    {
        if (!defined('ROOT_FULL_PATH')) {
            throw new LogicException('ROOT_FULL_PATH is not defined');
        }

        $rootPath = env('STORAGE_ROOT_PATH');
        if (!$rootPath) {
            throw new LogicException('STORAGE_ROOT_PATH is not configured');
        }

        $this->file = ROOT_FULL_PATH . $rootPath . '/' . $directoryName . '/' . $fileName;

        if (!str_contains(realpath(dirname($this->file)), ROOT_FULL_PATH . $rootPath)) {
            $this->file = '';
        }
    }

    public function create(): bool
    {
        if (is_file($this->file)) {
            return true;
        }

        $flag = file_put_contents($this->file, null, LOCK_EX) !== false;

        if ($flag && !chmod($this->file, normalize_permission_mode(env('STORAGE_FILE_PERMISSIONS')))) {
            throw new RuntimeException('File permission set error: ' . $this->file);
        }

        return $flag;
    }

    public function write(string $content, bool $isOverwrite = true): bool
    {
        if (!is_file($this->file)) {
            throw new RuntimeException('File does not exist: ' . $this->file);
        }

        $flags = LOCK_EX;

        if (!$isOverwrite) {
            $flags |= FILE_APPEND;
        }

        return file_put_contents($this->file, $content, $flags) !== false;
    }

    public function upload(string $file): bool
    {
        if (!is_file($file)) {
            throw new InvalidArgumentException('Source file does not exist: ' . $file);
        }

        if (is_file($this->file)) {
            throw new RuntimeException('Target file already exists: ' . $this->file);
        }

        $flag = copy($file, $this->file);

        if ($flag && !chmod($this->file, normalize_permission_mode(env('STORAGE_FILE_PERMISSIONS')))) {
            throw new RuntimeException('File permission set error: ' . $this->file);
        }

        return $flag;
    }

    public function exists(): bool
    {
        return is_file($this->file);
    }

    public function path(): string
    {
        return $this->file;
    }

    public function read(): bool|string
    {
        if (!is_file($this->file)) {
            throw new RuntimeException('File does not exist: ' . $this->file);
        }

        return file_get_contents($this->file);
    }

    public function remove(): bool
    {
        if (!is_file($this->file)) {
            return true;
        }

        return unlink($this->file);
    }

    public function __destruct()
    {
        unset($this->file);
    }
}
