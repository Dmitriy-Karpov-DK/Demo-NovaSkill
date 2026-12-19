<?php

use App\Controllers\ReportController;
use App\Controllers\SeoController;
use Medusa\Http\Request;
use Medusa\Http\Route;

Route::get('/', function (Request $request) {
    return (new ReportController())->index($request);
});

Route::get('/robots.txt', function (Request $request) {
    return (new SeoController())->robots($request);
});

Route::get('/sitemap.xml', function (Request $request) {
    return (new SeoController())->sitemap($request);
});
