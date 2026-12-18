<?php

use Medusa\Helpers\Frontend;
use Medusa\Http\Request;
use Medusa\Http\Response;
use Medusa\Http\Route;
use Medusa\Lang\Loc;

Route::get('/marketplace/install', static function (Request $request) {
    return new Response\Html(
        Frontend::twig('pages')->include('install', [
            'html' => [
                'lang' => 'ru',
            ],
            'head' => [
                'title' => Loc::getMessage('MARKETPLACE_INSTALL_UNSUPPORTED_TITLE'),
            ],
        ])
            ->with(
                Frontend::vite('pages')->include('install', [
                    'title' => Loc::getMessage('MARKETPLACE_INSTALL_UNSUPPORTED_TITLE'),
                    'eyebrow' => Loc::getMessage('MARKETPLACE_INSTALL_EYEBROW'),
                    'message' => Loc::getMessage('MARKETPLACE_INSTALL_UNSUPPORTED_MESSAGE'),
                    'action' => Loc::getMessage('MARKETPLACE_INSTALL_UNSUPPORTED_ACTION'),
                ])
            )
            ->html(true),
        200, false
    );
});
