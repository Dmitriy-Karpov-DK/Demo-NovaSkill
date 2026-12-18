<?php

namespace Medusa\Helpers;

final class Phone
{
    private string $phone;

    private string $format;

    private string $countryCode;

    private int $length;

    public function __construct(
        string $phone,
        string $format = '+x xxx xxx-xx-xx',
        string $countryCode = '7',
        int    $length = 11
    )
    {
        $this->phone = trim($phone);
        $this->format = $format;
        $this->countryCode = $countryCode;
        $this->length = $length;
    }

    public function prepareForSave(): ?string
    {
        if (!$this->isValid()) {
            return null;
        }

        return $this->normalize($this->digits($this->phone));
    }

    public function prepareForOutput(): ?string
    {
        if (!$this->isValid()) {
            return null;
        }

        return $this->applyFormat($this->normalize($this->digits($this->phone)));
    }

    public function isValid(): bool
    {
        $phone = $this->normalize($this->digits($this->phone));

        return strlen($phone) === $this->length && str_starts_with($phone, $this->countryCode);
    }

    private function digits(string $phone): string
    {
        return preg_replace('/\D/', '', $phone) ?? '';
    }

    private function normalize(string $phone): string
    {
        $codeLength = strlen($this->countryCode);
        $localLength = $this->length - $codeLength;

        if (strlen($phone) === $localLength) {
            return $this->countryCode . $phone;
        }

        if (strlen($phone) === $this->length && str_starts_with($phone, $this->countryCode)) {
            return $phone;
        }

        return $phone;
    }

    private function applyFormat(string $phone): string
    {
        $result = $this->format;
        $length = strlen($result);
        $digits = str_split($phone);
        $index = 0;

        for ($i = 0; $i < $length; $i++) {
            if ($result[$i] === 'x' && isset($digits[$index])) {
                $result[$i] = $digits[$index];

                $index++;
            }
        }

        return $result;
    }

    public function __destruct()
    {
        unset($this->phone, $this->format, $this->countryCode, $this->length);
    }
}
