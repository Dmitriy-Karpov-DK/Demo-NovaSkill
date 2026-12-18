<?php

namespace Medusa\Http;

use InvalidArgumentException;
use Medusa\Base\Abstracts\Response as ResponseObject;
use UnexpectedValueException;

class Response
{
    protected ResponseObject $response;

    protected array $headers = [];

    public function __construct(ResponseObject $response)
    {
        $this->response = $response;
        $this->headers = $response->getHeaders();
    }

    public function addHeader($key, $value): void
    {
        if ($key === '') {
            throw new InvalidArgumentException('Response key is empty');
        }

        if ($value === '') {
            throw new InvalidArgumentException('Response value is empty');
        }

        $this->headers[$key] = $value;
    }

    public function getHeaders(?string $key = null): array|string|null
    {
        if (!is_null($key)) {
            return $this->headers[$key] ?? null;
        }

        return $this->headers;
    }

    public function view(): void
    {
        if (!empty($this->headers)) {
            foreach ($this->headers as $key => $value) {
                header($key . ': ' . $value);
            }
        }

        http_response_code($this->response->getCode());

        echo $this->response->get();
    }

    public function __destruct()
    {
        unset($this->response);
        unset($this->headers);
    }
}
