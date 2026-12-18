<?php

function write_log_throwable(Throwable $throwable): bool
{
    return write_log([
        'sapi' => PHP_SAPI,
        'method' => $_SERVER['REQUEST_METHOD'] ?? null,
        'uri' => $_SERVER['REQUEST_URI'] ?? null,
        'exception' => get_class($throwable),
        'message' => $throwable->getMessage(),
        'code' => $throwable->getCode(),
        'trace' => PHP_EOL . $throwable->getTraceAsString(),
        'file' => $throwable->getFile(),
        'line' => $throwable->getLine(),
    ], 'error');
}

function write_log($data, string $type = 'error'): bool
{
    $type = strtolower(trim($type));
    $prefix = '';

    if ($type === 'error') {
        $prefix = '_errors';
    } elseif ($type === 'info') {
        $prefix = '_info';
    }

    $path = ROOT_FULL_PATH . '/logs/';
    $file = $path . 'medusa' . $prefix . '.log';

    if (!is_file($file)) {
        if (@file_put_contents($file, null, LOCK_EX) === false) {
            return false;
        }

        @chmod($file, 0666);
    }

    $data = date('d.m.Y H:i:s') . PHP_EOL . print_r($data, true) . PHP_EOL;

    return @file_put_contents($file, $data, LOCK_EX | FILE_APPEND) !== false;
}