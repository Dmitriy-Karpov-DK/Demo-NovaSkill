<?php

function include_file(string $file, ?Closure $callback = null, bool $required = true)
{
    $data = null;
    $status = false;

    if ($file && is_file(ROOT_FULL_PATH . $file)) {
        $data = require ROOT_FULL_PATH . $file;
        $status = true;
    } else {
        if ($required) {
            throw new \RuntimeException('Required file not found: ' . $file);
        }

        write_log_throwable(new \RuntimeException('File not found: ' . $file));
    }

    if ($callback instanceof Closure) {
        $callback($status, $data);
    }

    return $data;
}

function get_resource_path(string $file): string
{
    if ($file && is_file(ROOT_FULL_PATH . $file)) {
        $file .= '?' . filemtime(ROOT_FULL_PATH . $file);
    }

    return $file;
}
