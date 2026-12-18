<?php

namespace Medusa\Frontend;

class Path
{
    protected string $path = '';

    public function __construct(string $path)
    {
        $this->path = '/' . trim($path, '/');
    }

    public function get(): string
    {
        return $this->path;
    }

    public function getFull(): string
    {
        return ROOT_FULL_PATH . $this->path;
    }
}
