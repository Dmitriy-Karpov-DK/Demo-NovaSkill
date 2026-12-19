<?php

namespace App\Controllers;

use App\Models\ReportModel;
use Medusa\Helpers\Frontend;
use Medusa\Http\Request;
use Medusa\Http\Response;
use Medusa\Lang\Loc;

class ReportController
{
    public function index(Request $request): Response\Html
    {
        $model = new ReportModel();

        return new Response\Html(
            Frontend::twig('novaskill')->include('report', [
                'html' => ['lang' => 'ru'],
                'head' => [
                    'title' => Loc::getMessage('META_TITLE'),
                    'description' => Loc::getMessage('META_DESCRIPTION'),
                    'canonical' => rtrim((string) env('APP_URL'), '/') . '/',
                ],
            ])
            ->with(Frontend::vite('novaskill')->include('report', $model->getState()))
            ->html(true),
            200,
            false
        );
    }
}
