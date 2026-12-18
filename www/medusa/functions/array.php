<?php

function array_change_key_case_recursive(array $array, $case = CASE_LOWER): array
{
    return array_map(function ($item) use ($case) {
        if (is_array($item)) {
            $item = array_change_key_case_recursive($item, $case);
        }

        return $item;
    }, array_change_key_case($array, $case));
}

function array_remove_empty_keys_recursive(array $array): array
{
    $result = [];

    foreach ($array as $key => $item) {
        if (is_array($item)) {
            $item = array_remove_empty_keys_recursive($item);

            if ($item === []) {
                continue;
            }

            $result[$key] = $item;

            continue;
        }

        if ($item === '' || is_null($item)) {
            continue;
        }

        $result[$key] = $item;
    }

    return $result;
}

function array_get(array $array, string $key)
{
    $keys = explode('.', $key);

    foreach ($keys as $key) {
        if (empty($key)) {
            break;
        }

        if (array_key_exists($key, $array)) {
            $array = $array[$key];
        } else {
            return null;
        }
    }

    return $array;
}

function array_set(array &$array, string $key, $value): array
{
    $keys = explode('.', $key);

    foreach ($keys as $index => $key) {
        if (count($keys) === 1) {
            break;
        }

        if (empty($key)) {
            continue;
        }

        unset($keys[$index]);

        $array = &$array[$key];
    }

    $array[array_shift($keys)] = $value;

    return $array;
}

function array_unset(array &$array, $key): void
{
    $keys = (array)$key;

    if (count($keys) === 0) {
        return;
    }

    foreach ($keys as $key) {
        if (empty($key)) {
            continue;
        }

        if (array_key_exists($key, $array)) {
            unset($array[$key]);

            continue;
        }

        $parts = explode('.', $key);
        $target = &$array;

        while (count($parts) > 1) {
            $part = array_shift($parts);

            if (!is_array($target) || !array_key_exists($part, $target)) {
                continue 2;
            }

            $target = &$target[$part];
        }

        unset($target[array_shift($parts)]);
    }
}

function array_isset(array $array, string $key): bool
{
    $keys = explode('.', $key);

    foreach ($keys as $key) {
        if (!array_key_exists($key, $array)) {
            return false;
        }

        $array = $array[$key];
    }

    return true;
}
