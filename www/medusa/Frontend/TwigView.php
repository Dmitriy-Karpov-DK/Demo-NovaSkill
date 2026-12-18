<?php

namespace Medusa\Frontend;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class TwigView
{
    protected static array $srcPaths = [];

    protected static array $entries = [];

    protected function __construct(
        protected string $entity
    )
    {
    }

    public static function addSrcPath(Path $srcPath): void
    {
        static::$srcPaths[] = $srcPath;
    }

    public static function setEntries(array $entries): void
    {
        static::$entries = $entries;
    }

    public static function from(string $entity): static
    {
        return new static($entity);
    }

    public function render(string $name, array $data = []): object
    {
        $paths = [];

        foreach (static::$srcPaths as $srcPath) {
            $path = $srcPath->getFull() . '/' . $this->entity . '/' . $name;

            if (is_dir($path)) {
                $paths[] = $path;
            }
        }

        $filename = null;

        foreach ($paths as $path) {
            foreach (static::$entries as $entry) {
                $file = $path . '/' . $entry;

                if (is_file($file)) {
                    $filename = $entry;

                    break;
                }
            }
        }

        $loader = new FilesystemLoader($paths);
        $twig = new Environment($loader, [
            'cache' => ROOT_FULL_PATH . '/cache',
            'auto_reload' => true,
        ]);
        $content = $twig->render(
            name: $filename,
            context: $data
        );

        return (object)[
            'html' => $content,
        ];
    }
}
