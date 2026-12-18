<?php

namespace Medusa\Base\Interfaces;

interface ServerUrl
{
    public function getScheme(): string;

    public function getHost(): string;

    public function getPort(): int;

    public function getPath(): string;

    public function getQuery(): string;

    public function getURL(): string;
}
