<?php

namespace Medusa\Http;

use LogicException;

class Server implements \Medusa\Base\Interfaces\ServerUrl
{
    protected bool $ssl;

    protected string $scheme;

    protected string $host;

    protected int $port;

    protected string $path;

    protected string $query;

    public function __construct()
    {
        foreach (['REQUEST_URI', 'SERVER_PROTOCOL', 'HTTP_HOST', 'SERVER_PORT'] as $key) {
            if (!isset($_SERVER[$key])) {
                throw new LogicException("{$key} is not defined");
            }
        }

        $requestUri = trim($_SERVER['REQUEST_URI']);
        if (!empty($requestUri)) {
            $requestUri = preg_replace('/\/+/', '/', $requestUri);
        }

        $this->ssl = (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');

        $protocol = substr($_SERVER['SERVER_PROTOCOL'], 0, strpos($_SERVER['SERVER_PROTOCOL'], '/'));
        $this->scheme = strtolower($protocol) . ($this->ssl ? 's' : '');

        $this->host = (string)parse_url('//' . trim($_SERVER['HTTP_HOST']), PHP_URL_HOST);

        $this->port = (int)($_SERVER['HTTP_X_FORWARDED_PORT'] ?? $_SERVER['SERVER_PORT']);

        $this->path = (string)parse_url($requestUri, PHP_URL_PATH);

        $this->query = (string)parse_url($requestUri, PHP_URL_QUERY);
    }

    public function getScheme(): string
    {
        return $this->scheme;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getPort(): int
    {
        return $this->port;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getQuery(): string
    {
        return $this->query;
    }

    public function getURL(): string
    {
        $url = $this->scheme . '://' . $this->host;
        $port = ((!$this->ssl && $this->port === 80) || ($this->ssl && $this->port === 443)) ? 0 : $this->port;

        if ($port) {
            $url .= ':' . $port;
        }

        if ($this->path) {
            $url .= $this->path;
        }

        if ($this->query) {
            $url .= '?' . $this->query;
        }

        return trim($url);
    }

    public function __destruct()
    {
        unset($this->ssl);
        unset($this->scheme);
        unset($this->host);
        unset($this->port);
        unset($this->path);
        unset($this->query);
    }
}
