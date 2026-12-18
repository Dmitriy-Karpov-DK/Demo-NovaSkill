<?php

namespace Medusa\Http;

use InvalidArgumentException;
use LogicException;
use UnexpectedValueException;

class Request
{
    public const string GET = 'GET';

    public const string POST = 'POST';

    public const string PUT = 'PUT';

    public const string PATCH = 'PATCH';

    public const string DELETE = 'DELETE';

    public const string FILE = 'FILE';

    protected array $headers = [];

    protected string $method;

    protected array $data = [
        self::GET => [],
        self::POST => [],
        self::PUT => [],
        self::PATCH => [],
        self::DELETE => [],
        self::FILE => [],
    ];

    public function __construct()
    {
        $headers = getallheaders();
        if (is_array($headers)) {
            foreach ($headers as $key => $value) {
                $key = implode('-', array_map('ucfirst', explode('-', strtolower($key))));

                $this->headers[$key] = $value;
            }
        }

        if (!isset($_SERVER['REQUEST_METHOD'])) {
            throw new LogicException('REQUEST_METHOD is not defined');
        }

        $this->method = $_SERVER['REQUEST_METHOD'];

        if ($this->method === self::GET) {
            foreach ($_GET as $key => $value) {
                $this->set($key, $value, self::GET);
            }
        }

        if ($this->method === self::POST) {
            // application/x-www-form-urlencoded
            // multipart/form-data
            foreach ($_POST as $key => $value) {
                $this->set($key, $value, self::POST);
            }

            // multipart/form-data
            if (!empty($_FILES)) {
                $fileList = [];

                foreach ($_FILES as $param => $info) {
                    $fileList[$param] = $fileList[$param] ?? [];

                    foreach ($info as $key => $value) {
                        if (is_array($value)) {
                            foreach ($value as $i => $v) {
                                $fileList[$param][$i][$key] = $v;
                            }
                        } else {
                            $fileList[$param][0][$key] = $value;
                        }
                    }
                }

                foreach ($fileList as $param => $files) {
                    foreach ($files as $key => $file) {
                        if ($file['error'] !== UPLOAD_ERR_OK) {
                            unset($files[$key]);
                        }
                    }

                    $this->set($param, array_values($files), self::FILE);
                }
            }
        }

        if (in_array($this->method, [self::POST, self::PUT, self::PATCH, self::DELETE], true)) {
            $contentType = $this->headers['Content-Type'] ?? '';
            $contentType = strtolower(trim(explode(';', $contentType)[0]));

            if ($contentType === 'application/x-www-form-urlencoded') {
                // Пропускаем, т.к. для POST логика обрабатывается выше
                if ($this->method === self::POST) {
                    return;
                }
            }

            if ($contentType === 'multipart/form-data') {
                // Пропускаем, т.к. для POST логика обрабатывается выше
                if ($this->method === self::POST) {
                    return;
                }

                if (in_array($this->method, [self::PUT, self::PATCH, self::DELETE], true)) {
                    throw new UnexpectedValueException('Unsupported Media Type', 415);
                }
            }

            $data = file_get_contents('php://input');

            if (!empty($data)) {
                // POST; PUT/PATCH; DELETE
                if ($contentType === 'application/json') {
                    $_DATA = json_decode($data, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        throw new UnexpectedValueException('Invalid JSON', 400);
                    }
                }

                // PUT/PATCH; DELETE
                if ($contentType === 'application/x-www-form-urlencoded') {
                    parse_str($data, $_DATA);
                }

                // POST; PUT/PATCH
                if (!isset($_DATA)) {
                    if (
                        $contentType !== 'application/octet-stream' ||
                        $this->method === self::DELETE
                    ) {
                        throw new UnexpectedValueException('Unsupported Media Type', 415);
                    }

                    $_DATA = $data;
                    $binary = true;
                }

                if (is_array($_DATA)) {
                    foreach ($_DATA as $key => $value) {
                        $this->set($key, $value, $this->method);
                    }
                } elseif (isset($binary) && !empty($_DATA)) {
                    $this->set('binary', $_DATA, self::FILE);
                }
            }
        }
    }

    public function getHeaders(?string $key = null)
    {
        if (!is_null($key)) {
            return $this->headers[$key] ?? null;
        }

        return $this->headers;
    }

    public function getMethod()
    {
        return $this->method;
    }

    public function get(?string $key = null, string $method = self::GET)
    {
        if (!in_array($method, [self::GET, self::POST, self::PUT, self::PATCH, self::DELETE, self::FILE], true)) {
            throw new InvalidArgumentException('Request method is invalid');
        }

        if (is_null($key)) {
            return $this->data[$method];
        }

        return $this->data[$method][$key] ?? null;
    }

    public function set(string $key, $value, string $method = self::GET)
    {
        if ($key === '') {
            throw new InvalidArgumentException('Request key is empty');
        }

        if (!in_array($method, [self::GET, self::POST, self::PUT, self::PATCH, self::DELETE, self::FILE], true)) {
            throw new InvalidArgumentException('Request method is invalid');
        }

        $this->data[$method][$key] = $value;
    }

    public function __destruct()
    {
        unset($this->method, $this->data);
    }
}
