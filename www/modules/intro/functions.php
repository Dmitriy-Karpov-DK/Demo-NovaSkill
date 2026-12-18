<?php

function intro_docs(?string $slug = null): array
{
    static $navigation = null;

    if ($navigation === null) {
        $contents = file_get_contents(MODULE_INTRO_ROOT_FULL_PATH . '/storage/docs/navigation.data');
        $decoded = $contents === false ? null : json_decode($contents, true);
        $navigation = is_array($decoded) ? $decoded : [
            'default' => null,
            'sections' => [],
        ];
    }

    $sections = $navigation['sections'] ?? [];
    $sections = is_array($sections) ? $sections : [];
    $defaultId = $navigation['default'] ?? null;

    foreach ($sections as $section) {
        foreach ($section['items'] ?? [] as $item) {
            $itemId = $item['id'] ?? null;
            $itemSlug = basename((string)($item['url'] ?? ''));

            if (($slug !== null || $itemId !== $defaultId) && $slug !== $itemSlug) {
                continue;
            }

            if (!is_scalar($itemId) || !ctype_digit((string)$itemId)) {
                continue;
            }

            $content = file_get_contents(
                MODULE_INTRO_ROOT_FULL_PATH . '/storage/docs/pages/' . $itemId . '.data'
            );

            return [
                'navigation' => $sections,
                'page' => $content === false ? null : [
                    ...$item,
                    'content' => $content,
                ],
            ];
        }
    }

    return [
        'navigation' => $sections,
        'page' => null,
    ];
}
