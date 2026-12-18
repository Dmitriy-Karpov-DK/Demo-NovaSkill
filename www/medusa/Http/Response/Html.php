<?php

namespace Medusa\Http\Response;

use InvalidArgumentException;
use Medusa\Base\Abstracts\Response as ResponseObject;

final class Html extends ResponseObject
{
    private bool $escape;

    public function __construct(string $data, int $code = 200, bool $escape = true)
    {
        if ($data === '') {
            throw new InvalidArgumentException('Response data is empty');
        }

        $this->data = $data;
        $this->code = $code;
        $this->escape = $escape;
    }

    public function getHeaders(): array
    {
        $contentType = 'text/html';

        if ($this->escape) {
            $contentType = 'text/plain';
        }

        return [
            'Content-Type' => "{$contentType}; charset=UTF-8",
        ];
    }

    public function get(): string
    {
        if ($this->escape) {
            return $this->escapeHtmlBody($this->data);
        }

        return $this->data;
    }
}
