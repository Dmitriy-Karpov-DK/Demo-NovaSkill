<?php

function env(string $key)
{
    return $_ENV[$key] ?? null;
}

function is_config_flag_enabled(string $key): bool
{
    $value = normalize_bool(env($key));

    if (is_null($value)) {
        return false;
    }

    return $value;
}

function is_constant_flag_enabled(string $key): bool
{
    if (!defined($key)) {
        return false;
    }

    $value = normalize_bool(constant($key));

    if (is_null($value)) {
        return false;
    }

    return $value;
}
