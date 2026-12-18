<?php

namespace Medusa\Helpers;

final class Frontend
{
    public static function twig(string $entity): Frontend\Twig
    {
        return new Frontend\Twig($entity);
    }

    public static function vite(string $entity): Frontend\Vite
    {
        return new Frontend\Vite($entity);
    }
}
