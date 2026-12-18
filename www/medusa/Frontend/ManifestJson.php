<?php

namespace Medusa\Frontend;

class ManifestJson
{
    protected Path $path;

    protected string $directory;

    protected string $name = 'manifest.json';

    public function __construct(Path $path, string $directory = '.vite')
    {
        $this->path = $path;
        $this->directory = $directory;
    }

    public function getPath(): string
    {
        return $this->path->get() . '/' . $this->directory . '/' . $this->name;
    }

    public function getFullPath(): string
    {
        return $this->path->getFull() . '/' . $this->directory . '/' . $this->name;
    }
}
