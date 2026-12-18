<?php

namespace Medusa\Frontend;

use mindplay\vite\Manifest;
use mindplay\vite\Tags;
use stdClass;

class ViteEntry
{
    protected static array $srcPaths = [];

    protected static Path $outPath;

    protected static array $entries = [];

    protected static ?Manifest $manifest = null;

    protected static bool $assetPreloadConfigured = false;

    protected static array $emittedTags = [
        'preload' => [],
        'css' => [],
        'js' => [],
    ];

    protected static array $instances = [];

    protected function __construct(
        protected string $entity
    )
    {
    }

    public static function addSrcPath(Path $srcPath): void
    {
        static::$srcPaths[] = $srcPath;
    }

    public static function setOutPath(Path $outPath): void
    {
        static::$outPath = $outPath;
    }

    public static function setEntries(array $entries): void
    {
        static::$entries = $entries;
    }

    public static function from(string $entity): static
    {
        return new static($entity);
    }

    public function mount(string $name, array $data = []): object
    {
        $this->configureAssetPreload();

        $index = (static::$instances[$this->entity][$name] ?? 0) + 1;

        static::$instances[$this->entity][$name] = $index;

        $stateId = 'medusa-state-' . $name . '-' . $index;
        $tags = $this->createTags($name);
        $json = json_encode(
            $data ?: new stdClass(),
            JSON_THROW_ON_ERROR
            | JSON_HEX_TAG
            | JSON_HEX_AMP
            | JSON_HEX_APOS
            | JSON_HEX_QUOT
            | JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_PRESERVE_ZERO_FRACTION
            | JSON_INVALID_UTF8_SUBSTITUTE
        );

        return (object)[
            'preload' => $this->deduplicateTags($tags->preload, 'preload'),
            'css' => $this->deduplicateTags($tags->css, 'css'),
            'js' => $this->deduplicateTags($tags->js, 'js'),
            'json' => sprintf('<script type="application/json" id="%s">%s</script>', $stateId, $json),
            'html' => sprintf('<div data-medusa-app-id="%s" data-medusa-state-id="%s"></div>', $name, $stateId),
        ];
    }

    protected function createTags(string $name): Tags
    {
        $paths = [];

        foreach (static::$srcPaths as $srcPath) {
            foreach (static::$entries as $entry) {
                $file = $srcPath->get() . '/' . $this->entity . '/' . $name . '/' . $entry;

                if (is_file(ROOT_FULL_PATH . $file)) {
                    $paths[] = ltrim($file, '/');

                    break;
                }
            }
        }

        return static::manifest()->createTags(...$paths);
    }

    protected static function manifest(): Manifest
    {
        if (isset(static::$manifest)) {
            return static::$manifest;
        }

        $manifestJson = new ManifestJson(static::$outPath);

        static::$manifest = new Manifest(
            dev: false,
            manifest_path: $manifestJson->getFullPath(),
            base_path: static::$outPath->get() . '/'
        );

        return static::$manifest;
    }

    protected function configureAssetPreload(): void
    {
        if (static::$assetPreloadConfigured) {
            return;
        }

        static::manifest()->preloadImages();
        static::manifest()->preloadFonts();

        static::$assetPreloadConfigured = true;
    }

    protected function deduplicateTags(string $tags, string $type): array
    {
        $tags = trim($tags);

        if ($tags === '') {
            return [];
        }

        $items = [];

        foreach (preg_split('/\R+/', $tags) ?: [] as $tag) {
            $tag = trim($tag);

            if ($tag === '' || isset(static::$emittedTags[$type][$tag])) {
                continue;
            }

            static::$emittedTags[$type][$tag] = true;

            $items[] = $tag;
        }

        return $items;
    }
}
