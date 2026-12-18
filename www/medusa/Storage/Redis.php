<?php

namespace Medusa\Storage;

use InvalidArgumentException;
use Predis\Client;
use UnexpectedValueException;

class Redis
{
    protected Client $client;

    public function __construct(array $options = [])
    {
        $this->client = new Client([
            'scheme' => env('REDIS_SCHEME'),
            'host' => env('REDIS_HOST'),
            'port' => env('REDIS_PORT'),
            'username' => env('REDIS_USER'),
            'password' => env('REDIS_PASS'),
        ], $options);
    }

    public function set(string $key, $value, ?int $ttl = null): bool
    {
        if ($key === '') {
            throw new InvalidArgumentException('Redis key is empty');
        }

        $payload = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($payload === false) {
            throw new InvalidArgumentException('Redis encode error: ' . json_last_error_msg());
        }

        if ($ttl === null) {
            $res = $this->client->set($key, $payload)->getPayload();
        } else {
            $res = $this->client->setex($key, $ttl, $payload)->getPayload();
        }

        return $res === 'OK';
    }

    public function has(string $key): bool
    {
        return (bool)$this->client->exists($key);
    }

    public function get(string $key, $default = null)
    {
        $value = $this->client->get($key);
        if ($value === null) {
            return $default;
        }

        $decoded = json_decode($value, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new UnexpectedValueException('Invalid JSON', 400);
        }

        return $decoded;
    }

    public function remove(string $key): bool
    {
        return $this->client->del([$key]) > 0;
    }

    public function __destruct()
    {
        if ($this->client !== null) {
            $this->client->disconnect();
        }

        unset ($this->client);
    }
}
