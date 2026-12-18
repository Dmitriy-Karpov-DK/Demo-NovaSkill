<?php

namespace Medusa\Helpers;

final class Code
{
    private int $size;

    private string $format;

    public function __construct(int $size = 4, ?string $format = null)
    {
        $this->size = $size < 4 ? 4 : ($size > 9 ? 9 : $size);
        $this->format = trim($format ?? '');
    }

    public function generate(): int|string
    {
        $code = (string)random_int(1, 9);

        for ($i = 0; $i < $this->size - 1; $i++) {
            $code .= (string)random_int(0, 9);
        }

        if ($this->format === '') {
            return (int)$code;
        }

        $format = $this->format;
        $formatLength = strlen($format);
        $codeIndex = 0;

        for ($i = 0; $i < $formatLength; $i++) {
            if ($format[$i] === 'x' && isset($code[$codeIndex])) {
                $format[$i] = $code[$codeIndex];

                $codeIndex++;
            }
        }

        return $format;
    }

    public function __destruct()
    {
        unset($this->size, $this->format);
    }
}
