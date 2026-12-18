<?php

namespace Medusa\Helpers;

final class Hash
{
    private int $size;

    public function __construct(int $size = 32)
    {
        $this->size = $size < 10 ? 10 : ($size > 40 ? 40 : $size);
    }

    public function generate(): string
    {
        return substr(bin2hex(random_bytes((int)ceil($this->size / 2))), 0, $this->size);
    }

    public function __destruct()
    {
        unset($this->size);
    }
}
