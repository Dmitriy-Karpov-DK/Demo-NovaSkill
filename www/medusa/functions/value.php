<?php

function normalize_value($value)
{
    if (is_string($value)) {
        $value = trim($value);
    }

    if (is_numeric($value)) {
        if (is_float($value + 0)) {
            settype($value, 'float');
        }

        if (is_integer($value + 0)) {
            settype($value, 'integer');
        }
    }

    return $value;
}

function normalize_bool($value): ?bool
{
    if (is_bool($value)) {
        return $value;
    }

    if (is_int($value)) {
        return match ($value) {
            1 => true,
            0 => false,
            default => null,
        };
    }

    if (!is_string($value)) {
        return null;
    }

    return match (strtolower(trim($value))) {
        'true', '1', 'y', 'yes', 'on' => true,
        'false', '0', 'n', 'no', 'off' => false,
        default => null,
    };
}

function normalize_permission_mode(int|string $value): int
{
    if (is_int($value)) {
        return $value;
    }

    return octdec($value);
}
