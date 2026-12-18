<?php

namespace Medusa\Http\Response;

use Medusa\Base\Abstracts\Response as ResponseObject;

final class JsonError extends ResponseObject
{
    private string $message;

    public function __construct(string $message = 'Internal server error', int $code = 500, array $data = [], bool $keysToLower = false)
    {
        $this->message = $message;
        $this->code = $code;
        $this->data = $keysToLower ? array_change_key_case_recursive($data) : $data;
    }

    public function getHeaders(): array
    {
        return [
            'Content-Type' => 'application/json; charset=UTF-8',
        ];
    }

    public function get(): string
    {
        return $this->encodeJsonBody([
            'error' => array_replace($this->data, [
                'code' => $this->code,
                'message' => $this->message
            ])
        ]);
    }
}
