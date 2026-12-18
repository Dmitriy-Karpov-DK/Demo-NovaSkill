<?php

namespace Medusa\Http;

use InvalidArgumentException;
use RuntimeException;

final class Session
{
    protected static Session $instance;

    protected function __construct(array $options = [])
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (!session_start($options)) {
            throw new RuntimeException('Failed to start session');
        }

        if (!is_array($_SESSION)) {
            $_SESSION = [];
        }
    }

    public static function getInstance(array $options = []): self
    {
        if (!isset(self::$instance)) {
            self::$instance = new self($options);
        }

        return self::$instance;
    }

    public function set(string $key, $value): bool
    {
        if ($key === '') {
            throw new InvalidArgumentException('Session key is empty');
        }

        $_SESSION[$key] = $value;

        return array_key_exists($key, $_SESSION);
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $_SESSION);
    }

    public function get(string $key, $default = null)
    {
        if (array_key_exists($key, $_SESSION)) {
            return $_SESSION[$key];
        }

        return $default;
    }

    public function remove(string $key): bool
    {
        if ($key === '') {
            throw new InvalidArgumentException('Session key is empty');
        }

        if (array_key_exists($key, $_SESSION)) {
            unset($_SESSION[$key]);
        }

        return !array_key_exists($key, $_SESSION);
    }

    public function __destruct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        if (!session_write_close()) {
            throw new RuntimeException('Failed to close session');
        }
    }
}
