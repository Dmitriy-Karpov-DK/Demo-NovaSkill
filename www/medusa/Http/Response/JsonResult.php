<?php

namespace Medusa\Http\Response;

use Medusa\Base\Abstracts\Response as ResponseObject;

final class JsonResult extends ResponseObject
{
    public function __construct(array $data, int $code = 200, bool $keysToLower = false)
    {
        $this->data = $keysToLower ? array_change_key_case_recursive($data) : $data;
        $this->code = $code;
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
            'result' => $this->data
        ]);
    }
}
