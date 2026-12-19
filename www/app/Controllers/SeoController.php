<?php

namespace App\Controllers;

use Medusa\Http\Request;
use Medusa\Http\Response;

class SeoController
{
    public function robots(Request $request): Response\Html
    {
        $text = "User-agent: *\nAllow: /\nSitemap: {$this->appUrl()}/sitemap.xml\n";

        return new Response\Html($text, 200, true);
    }

    public function sitemap(Request $request): Response\Html
    {
        $loc = htmlspecialchars($this->appUrl() . '/', ENT_QUOTES | ENT_XML1, 'UTF-8');

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
            . "    <url>\n"
            . "        <loc>{$loc}</loc>\n"
            . "    </url>\n"
            . "</urlset>\n";

        return new Response\Html($xml, 200, false);
    }

    private function appUrl(): string
    {
        return rtrim((string) env('APP_URL'), '/');
    }
}
