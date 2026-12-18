<?php

namespace Medusa\Http\Client;

use InvalidArgumentException;
use RuntimeException;

class Curl
{
    public const GET = 'GET';

    public const POST = 'POST';

    public const PUT = 'PUT';

    public const PATCH = 'PATCH';

    public const DELETE = 'DELETE';

    protected $chRes;

    protected string $method;

    protected array $options = [];

    protected array $headers = [];

    protected array $requestHeaders = [];

    protected array $responseHeaders = [];

    protected int $errorCode = 0;

    protected ?string $error = null;

    protected ?string $result = null;

    public function __construct(string $url, string $method = self::GET)
    {
        if (!function_exists('curl_init')) {
            throw new RuntimeException('cURL extension is not available');
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('URL is invalid');
        }

        if (!in_array($method, [self::GET, self::POST, self::PUT, self::PATCH, self::DELETE], true)) {
            throw new InvalidArgumentException('Method not allowed');
        }

        $this->chRes = curl_init();
        $this->method = $method;
        $this->options = [
            CURLOPT_URL => $url,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_VERBOSE => true,
            CURLOPT_DEBUGFUNCTION => function ($chRes, int $type, string $data) {
                if (in_array($type, [CURLINFO_HEADER_OUT, CURLINFO_HEADER_IN], true)) {
                    if ($type === CURLINFO_HEADER_OUT) {
                        $headers = preg_split("/\r\n|\n|\r/", trim($data));

                        foreach ($headers as $header) {
                            $splitHeader = explode(':', $header, 2);

                            if (isset($splitHeader[0], $splitHeader[1])) {
                                $this->requestHeaders[trim($splitHeader[0])] = trim($splitHeader[1]);
                            }
                        }
                    }

                    if ($type === CURLINFO_HEADER_IN) {
                        $header = trim($data);

                        if ($header !== '') {
                            $splitHeader = explode(':', $header, 2);

                            if (isset($splitHeader[0], $splitHeader[1])) {
                                $this->responseHeaders[trim($splitHeader[0])] = trim($splitHeader[1]);
                            }
                        }
                    }
                }

                return 0;
            }
        ];
    }

    public function addOption($field, $value): self
    {
        if ($field === '') {
            throw new InvalidArgumentException('Curl field is empty');
        }

        $this->options[$field] = $value;

        return $this;
    }

    public function addHeader(string $key, string $value): self
    {
        if ($key === '') {
            throw new InvalidArgumentException('Curl key is empty');
        }

        if ($value === '') {
            throw new InvalidArgumentException('Curl value is empty');
        }

        $this->headers[$key] = $value;

        return $this;
    }

    public function getRequestHeaders(?string $key = null): array|string|null
    {
        if (!is_null($key)) {
            return $this->requestHeaders[$key] ?? null;
        }

        return $this->requestHeaders;
    }

    public function getResponseHeaders(?string $key = null): array|string|null
    {
        if (!is_null($key)) {
            return $this->responseHeaders[$key] ?? null;
        }

        return $this->responseHeaders;
    }

    public function send(?array $body = null): void
    {
        $this->requestHeaders = [];
        $this->responseHeaders = [];
        $this->errorCode = 0;
        $this->error = null;
        $this->result = null;

        $options = $this->options;
        $headers = $this->headers;
        $headerLines = [];

        if ($this->method === self::POST) {
            $options[CURLOPT_POST] = true;
        }

        if (in_array($this->method, [self::PUT, self::PATCH, self::DELETE], true)) {
            $options[CURLOPT_CUSTOMREQUEST] = $this->method;
        }

        if (is_array($body)) {
            if ($this->method === self::POST) {
                if (isset($body['multipart'])) {
                    $options[CURLOPT_POSTFIELDS] = $body['multipart'];
                }
            }

            if (in_array($this->method, [self::POST, self::PUT, self::PATCH, self::DELETE], true)) {
                if (isset($body['form'])) {
                    if (!isset($headers['Content-Type'])) {
                        $headers['Content-Type'] = 'application/x-www-form-urlencoded';
                    }

                    $options[CURLOPT_POSTFIELDS] = http_build_query(
                        $body['form'], '', '&', PHP_QUERY_RFC3986
                    );
                }

                if (isset($body['json'])) {
                    $json = json_encode($body['json'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    if ($json === false) {
                        throw new InvalidArgumentException('JSON request encode error: ' . json_last_error_msg());
                    }

                    if (!isset($headers['Content-Type'])) {
                        $headers['Content-Type'] = 'application/json';
                    }

                    $options[CURLOPT_POSTFIELDS] = $json;
                }
            }
        }

        foreach ($headers as $headerKey => $headerValue) {
            $headerLines[] = $headerKey . ': ' . $headerValue;
        }

        if (!empty($headerLines)) {
            $options[CURLOPT_HTTPHEADER] = $headerLines;
        }

        // reset нужен, чтобы не тянулись старые POSTFIELDS / HTTPHEADER / METHOD
        curl_reset($this->chRes);
        curl_setopt_array($this->chRes, $options);

        $response = curl_exec($this->chRes);
        $this->errorCode = curl_errno($this->chRes);

        if ($this->errorCode) {
            $this->error = curl_error($this->chRes);
        } else {
            $this->result = is_string($response) ? $response : null;
        }
    }

    public function getErrorCode(): int
    {
        return $this->errorCode;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function getResult(): ?string
    {
        return $this->result;
    }

    public function getInfo($key)
    {
        return curl_getinfo($this->chRes, $key);
    }

    public function __destruct()
    {
        if (function_exists('curl_close')) {
            curl_close($this->chRes);
        }
    }
}
