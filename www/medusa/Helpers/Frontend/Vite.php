<?php

namespace Medusa\Helpers\Frontend;

use Medusa\Frontend as BaseFrontend;

class Vite
{
    protected BaseFrontend\ViteEntry $object;

    protected array $includes = [];

    protected array $result = [];

    public function __construct(string $entity)
    {
        $this->object = BaseFrontend\ViteEntry::from($entity);
    }

    public function include(string $name, array $data = []): self
    {
        $this->includes[] = [
            'name' => $name,
            'data' => $data,
        ];

        return $this;
    }

    public function preload(bool $toString = false): array|string
    {
        return $this->section('preload', $toString);
    }

    public function css(bool $toString = false): array|string
    {
        return $this->section('css', $toString);
    }

    public function js(bool $toString = false): array|string
    {
        return $this->section('js', $toString);
    }

    public function json(bool $toString = false): array|string
    {
        return $this->section('json', $toString);
    }

    public function html(bool $toString = false): array|string
    {
        return $this->section('html', $toString);
    }

    protected function section(string $key, bool $toString): array|string
    {
        $this->make();

        $result = $this->result[$key] ?? [];

        return $toString ? implode(PHP_EOL, $result) : $result;
    }

    protected function make(): void
    {
        if ($this->result !== []) {
            return;
        }

        foreach ($this->includes as $include) {
            $data = $include['data'];

            $this->mergeResult((array)$this->object->mount($include['name'], $data));
        }
    }

    protected function mergeResult(array $value): void
    {
        foreach ($value as $key => $items) {
            $this->result[$key] = array_merge($this->result[$key] ?? [], (array)$items);
        }
    }
}
