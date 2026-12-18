<?php

namespace Medusa\Helpers\Frontend;

use Medusa\Frontend as BaseFrontend;

class Twig
{
    protected BaseFrontend\TwigView $object;

    protected array $includes = [];

    protected array $result = [];

    protected array $fragments = [];

    protected static array $autoWith = [];

    public static function autoWith(Vite $object): void
    {
        static::$autoWith[] = $object;
    }

    public function __construct(string $entity)
    {
        $this->object = BaseFrontend\TwigView::from($entity);
    }

    public function include(string $name, array $data = []): self
    {
        $this->includes[] = [
            'name' => $name,
            'data' => $data,
        ];

        return $this;
    }

    public function with(Vite $object): self
    {
        $this->mergeFragments([
            'preload' => $object->preload(),
            'css' => $object->css(),
            'js' => $object->js(),
            'json' => $object->json(),
            'html' => $object->html(),
        ]);

        return $this;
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

        foreach (static::$autoWith as $object) {
            $this->with($object);
        }

        foreach ($this->includes as $include) {
            $data = $include['data'];

            $data['head']['preload'] = $this->fragments['preload'] ?? [];
            $data['head']['styles'] = $this->fragments['css'] ?? [];
            $data['body']['content'] = $this->fragments['html'] ?? [];
            $data['body']['scripts'] = $this->fragments['js'] ?? [];
            $data['body']['state'] = $this->fragments['json'] ?? [];

            $this->mergeResult((array)$this->object->render($include['name'], $data));
        }
    }

    protected function mergeResult(array $value): void
    {
        foreach ($value as $key => $items) {
            $this->result[$key] = array_merge($this->result[$key] ?? [], (array)$items);
        }
    }

    protected function mergeFragments(array $value): void
    {
        foreach ($value as $key => $items) {
            $this->fragments[$key] = array_merge($this->fragments[$key] ?? [], (array)$items);
        }
    }
}
