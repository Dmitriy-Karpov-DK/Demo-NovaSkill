<?php

namespace Medusa\Http;

use InvalidArgumentException;
use LogicException;

final class Cookie
{
    private string $name;

    private ?string $value;

    private int $expires;

    private string $path;

    private string $domain;

    private bool $secure;

    private bool $httponly;

    private string $samesite;

    public function __construct(string $name, ?string $value = null, array $options = [])
    {
        $this->name = $name;
        $this->value = $value;
        $this->expires = isset($options['expires'])
            ? $this->normalizeExpires($options['expires'])
            : $this->normalizeExpires('+30 day');
        $this->path = $options['path'] ?? '/';
        $this->domain = $options['domain'] ?? '';
        $this->secure = $options['secure'] ?? false;
        $this->httponly = $options['httponly'] ?? true;
        $this->samesite = $this->normalizeSameSite($options['samesite'] ?? 'Lax');

        if ($this->samesite === 'None' && !$this->secure) {
            throw new InvalidArgumentException('SameSite=None requires Secure=true');
        }
    }

    public function set(): bool
    {
        if (headers_sent($file, $line)) {
            throw new LogicException("Headers already sent in {$file}:{$line}");
        }

        $result = setcookie($this->name, $this->value, [
            'expires' => $this->expires,
            'path' => $this->path,
            'domain' => $this->domain,
            'secure' => $this->secure,
            'httponly' => $this->httponly,
            'samesite' => $this->samesite,
        ]);

        if ($result) {
            $_COOKIE[$this->name] = $this->value;
        }

        return $result;
    }

    public function has(): bool
    {
        return isset($_COOKIE[$this->name]);
    }

    public function get($default = null)
    {
        return $_COOKIE[$this->name] ?? $default;
    }

    public function remove(): bool
    {
        if (headers_sent($file, $line)) {
            throw new LogicException("Headers already sent in {$file}:{$line}");
        }

        $result = setcookie($this->name, '', [
            'expires' => time() - 3600,
            'path' => $this->path,
            'domain' => $this->domain,
            'secure' => $this->secure,
            'httponly' => $this->httponly,
            'samesite' => $this->samesite,
        ]);

        if ($result) {
            unset($_COOKIE[$this->name]);
        }

        return $result;
    }

    private function normalizeExpires(int|string $expires): int
    {
        if (is_int($expires)) {
            return $expires;
        }

        $timestamp = strtotime($expires);
        if ($timestamp === false) {
            throw new InvalidArgumentException('Invalid expires value');
        }

        return $timestamp;
    }

    private function normalizeSameSite(string $samesite): string
    {
        if (!in_array($samesite, ['Lax', 'Strict', 'None'], true)) {
            throw new InvalidArgumentException('Invalid samesite value');
        }

        return $samesite;
    }

    public function __destruct()
    {
        unset($this->name, $this->value, $this->expires, $this->path, $this->domain, $this->secure, $this->httponly, $this->samesite);
    }
}
