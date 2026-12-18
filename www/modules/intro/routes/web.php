<?php

use Medusa\Helpers\Frontend;
use Medusa\Http\Request;
use Medusa\Http\Response;
use Medusa\Http\Route;

Route::get('/', static function (Request $request) {
    $data = include_file(MODULE_INTRO_ROOT_PATH . '/storage/data.php');

    return new Response\Html(
        Frontend::twig('templates')->include('medusa', $data['twig']['templates']['medusa'])
            ->with(
                Frontend::vite('templates')->include('medusa')
            )
            ->with(
                Frontend::vite('apps')
                    ->include('medusa-header', $data['vite']['apps']['medusa-header'])
                    ->include('medusa-hero', $data['vite']['apps']['medusa-hero'])
                    ->include('medusa-capabilities', $data['vite']['apps']['medusa-capabilities'])
                    ->include('medusa-ai-agents', $data['vite']['apps']['medusa-ai-agents'])
                    ->include('medusa-contract', $data['vite']['apps']['medusa-contract'])
                    ->include('medusa-footer', $data['vite']['apps']['medusa-footer'])
            )
            ->html(true),
        200, false
    );
});

$introDocsResponse = static function (?string $slug = null): Response\Html {
    $data = include_file(MODULE_INTRO_ROOT_PATH . '/storage/data.php');
    $config = $data['docs'];
    $docs = intro_docs($slug);
    $page = $docs['page'];

    if ($page === null) {
        $page = [
            'id' => null,
            'title' => $config['notFound']['title'],
            'description' => $config['notFound']['description'],
            'notFound' => true,
        ];
    }

    $view = $config['view'];
    $view['head']['title'] = $page['title'] . $config['titleSuffix'];

    return new Response\Html(
        Frontend::twig('templates')->include('docs', $view)
            ->with(
                Frontend::vite('templates')->include('docs')
            )
            ->with(
                Frontend::vite('apps')
                    ->include('medusa-header', $config['header'])
                    ->include('medusa-docs', [
                        'navigation' => $docs['navigation'],
                        'page' => $page,
                        'copy' => $config['copy'],
                    ])
            )
            ->html(true),
        $page['id'] === null ? 404 : 200,
        false
    );
};

Route::get('/docs', static function (Request $request) use ($introDocsResponse) {
    return $introDocsResponse();
});

Route::get('/docs/{slug}', static function (Request $request, string $slug) use ($introDocsResponse) {
    return $introDocsResponse($slug);
});
