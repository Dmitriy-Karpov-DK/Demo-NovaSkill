<?php

namespace Medusa\Base\Traits;

trait SecurePassword
{
    protected static array $passwordOptions = [
        'cost' => 10,
    ];

    public static function hashPassword(string $password)
    {
        if (!$password || !is_string($password)) {
            return null;
        }

        $options = array_merge(static::$passwordOptions, [
            'salt' => random_bytes(32),
        ]);

        return password_hash($password, PASSWORD_BCRYPT, $options);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        if (!$password || !is_string($password) || !$hash || !is_string($hash)) {
            return false;
        }

        return password_verify($password, $hash);
    }
}
