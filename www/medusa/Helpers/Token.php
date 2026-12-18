<?php

namespace Medusa\Helpers;

final class Token
{
    private int $size = 16;

    public function __construct(int $size = 32)
    {
        if (in_array($size, [32, 64, 128, 256], true)) {
            $this->size = $size / 2;
        }
    }

    /**
     * @throws \Exception
     */
    public function generate(): string
    {
        return bin2hex(random_bytes($this->size));
    }

    public function __destruct()
    {
        unset($this->size);
    }
}
