<?php

use Medusa\DataBase;
use Medusa\Frontend;
use Medusa\Http;
use Medusa\Lang;
use Medusa\Module;
use Medusa\Queue;
use Medusa\Start;
use Medusa\Storage;
use Dotenv\Dotenv;

try {
    require_once __DIR__ . '/constants.php';
    require_once __DIR__ . '/functions.php';

    include_file('/vendor/autoload.php');

    include_file('/config/app.php');
    include_file('/config/database.php');
    include_file('/config/mail.php');
    include_file('/config/storage.php');
    include_file('/config/queue.php');

    include_file('/medusa/Start/Loader.php', function ($status) {
        $status && Start\Loader::init();
    });

    Module\Module::init();

    Module\Module::include('constants');
    Module\Module::include('functions');

    Module\Module::include('config.module');

    Dotenv::createMutable(ROOT_FULL_PATH)->load();

    if (is_config_flag_enabled('APP_SET_UTC_TIME_ZONE')) {
        date_default_timezone_set('UTC');
    }

    if (
        (!defined('BOOTSTRAP_OVERRIDE_PDO_AUTOCONNECT') && is_config_flag_enabled('BOOTSTRAP_PDO_AUTOCONNECT'))
        || (defined('BOOTSTRAP_OVERRIDE_PDO_AUTOCONNECT') && is_constant_flag_enabled('BOOTSTRAP_OVERRIDE_PDO_AUTOCONNECT'))
    ) {
        $PDO = new DataBase\PDO(
            env('PDO_NAME'),
            env('PDO_USER'),
            env('PDO_PASSWORD'),
            env('PDO_TYPE'),
            env('PDO_HOST'),
            env('PDO_PORT'),
            env('PDO_CHARSET'),
            env('PDO_OPTIONS')
        );

        $PDO->execute('SET wait_timeout = ' . env('DB_WAIT_TIMEOUT'));

        if (is_config_flag_enabled('DB_SET_UTC_TIME_ZONE')) {
            try {
                $PDO->execute("SET time_zone = 'UTC'");
            } catch (\Exception $ignored) {
                $PDO->execute("SET time_zone = '+00:00'");
            }
        }
    }

    if (
        (!defined('BOOTSTRAP_OVERRIDE_REDIS_AUTOCONNECT') && is_config_flag_enabled('BOOTSTRAP_REDIS_AUTOCONNECT'))
        || (defined('BOOTSTRAP_OVERRIDE_REDIS_AUTOCONNECT') && is_constant_flag_enabled('BOOTSTRAP_OVERRIDE_REDIS_AUTOCONNECT'))
    ) {
        $REDIS = new Storage\Redis([
            'prefix' => env('REDIS_PREFIX'),
        ]);
    }

    if (
        (!defined('BOOTSTRAP_OVERRIDE_RMQ_AUTOCONNECT') && is_config_flag_enabled('BOOTSTRAP_RMQ_AUTOCONNECT'))
        || (defined('BOOTSTRAP_OVERRIDE_RMQ_AUTOCONNECT') && is_constant_flag_enabled('BOOTSTRAP_OVERRIDE_RMQ_AUTOCONNECT'))
    ) {
        $RMQ = new Queue\RabbitMQ();
    }

    include_file('/init.php');

    Module\Module::include('init');
    Lang\Loc::init();

    if (PHP_SAPI !== 'cli') {
        $SERVER = new Http\Server();
        $REQUEST = new Http\Request();

        Http\Route::initialize($SERVER, $REQUEST);

        $frontendConfigArray = ['src' => [], 'out' => [], 'vite' => ['alias' => []]];

        $frontendConfigJson = file_get_contents(ROOT_FULL_PATH . '/config/frontend.json');
        if (!empty($frontendConfigJson)) {
            $json = json_decode($frontendConfigJson, true);

            if (isset($json['src'])) {
                $frontendConfigArray['src'] = array_merge($frontendConfigArray['src'], $json['src']);
            }

            if (isset($json['out'])) {
                $frontendConfigArray['out'] = $json['out'];
            }

            if (isset($json['vite']['alias'])) {
                $frontendConfigArray['vite']['alias'] = array_merge($frontendConfigArray['vite']['alias'], $json['vite']['alias']);
            }
        }

        Module\Module::include('config.frontend', function (array $json) use (&$frontendConfigArray): void {
            if (isset($json['src'])) {
                $frontendConfigArray['src'] = array_merge($frontendConfigArray['src'], $json['src']);
            }

            if (isset($json['vite']['alias'])) {
                $frontendConfigArray['vite']['alias'] = array_merge($frontendConfigArray['vite']['alias'], $json['vite']['alias']);
            }
        });

        $twigEntries = [];
        $viteEntries = [];

        foreach ($frontendConfigArray['src'] ?? [] as $src) {
            if (!$src['path']) {
                continue;
            }

            $entries = $src['twig']['entries'] ?? null;

            if (!is_null($entries) && !is_array($entries)) {
                continue;
            }

            if (is_null($entries)) {
                $entries = ['index.html.twig', 'index.html', 'template.html.twig', 'template.html', 'view.html.twig', 'view.html'];
            }

            $twigEntries = array_merge($twigEntries, $entries);

            $entries = $src['vite']['entries'] ?? null;

            if (!is_null($entries) && !is_array($entries)) {
                continue;
            }

            if (is_null($entries)) {
                $entries = ['entry.js', 'entry.jsx', 'entry.ts', 'entry.tsx'];
            }

            $viteEntries = array_merge($viteEntries, $entries);

            $sourcePath = new Frontend\Path($src['path']);

            Frontend\TwigView::addSrcPath($sourcePath);
            Frontend\ViteEntry::addSrcPath($sourcePath);
        }

        Frontend\TwigView::setEntries($twigEntries);
        Frontend\ViteEntry::setEntries($viteEntries);

        if (isset($frontendConfigArray['out']) && $frontendConfigArray['out']['path']) {
            $targetPath = new Frontend\Path($frontendConfigArray['out']['path']);

            Frontend\ViteEntry::setOutPath($targetPath);
        }

        Module\Module::include('routes.api');
        Module\Module::include('routes.web');

        include_file('/medusa/routes.php');

        if (!Http\Api::_isPath($SERVER->getPath())) {
            $webRoute = Http\Route::_getRoutes()[$SERVER->getPath()] ?? null;

            if (is_null($webRoute) || !$webRoute['correct']['path']) {
                Http\Route::_404();
            } elseif (!$webRoute['correct']['method']) {
                Http\Route::_405();
            }
        } else {
            $apiRoute = Http\Api::_getRoutes()[$SERVER->getPath()] ?? null;

            if (is_null($apiRoute) || !$apiRoute['correct']['path']) {
                Http\Api::_404();
            } elseif (!$apiRoute['correct']['method']) {
                Http\Api::_405();
            }
        }
    }
} catch (Throwable $throwable) {
    write_log_throwable($throwable);

    if (PHP_SAPI !== 'cli') {
        $SERVER = new Http\Server();

        $code = (int)$throwable->getCode();
        $message = htmlspecialchars((string)$throwable->getMessage(), ENT_QUOTES, 'UTF-8');

        if ($code < 400 || $code > 599) {
            $code = 500;
            $message = 'Internal Server Error';
        }

        if ($message === '') {
            $message = 'Unknown Error';
        }

        if (!Http\Api::_isPath($SERVER->getPath())) {
            require ROOT_FULL_PATH . '/error.php';
        } else {
            new Http\Response(
                new Http\Response\JsonError($message, $code)
            )->view();
        }
    }
}
