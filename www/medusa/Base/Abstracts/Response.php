<?php

namespace Medusa\Base\Abstracts;

use UnexpectedValueException;

abstract class Response
{
    protected int $code;

    protected $data;

    abstract public function getHeaders(): array;

    abstract public function get(): string;

    public function getCode(): int
    {
        return $this->code;
    }

    protected function encodeJsonBody(array $data): string
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            throw new UnexpectedValueException('JSON response encode error: ' . json_last_error_msg());
        }

        return $json;
    }

    protected function escapeHtmlBody(string $data): string
    {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}
