<?php

declare(strict_types=1);

define('LARAVEL_START', microtime(true));

if (file_exists(__DIR__.'/../vendor/autoload.php')) {
    require_once __DIR__.'/../vendor/autoload.php';
}

$app = require_once __DIR__.'/../bootstrap/app.php';

$response = $app->handle(
    Illuminate\Http\Request::capture()
);

$response->send();

$app->terminate($response);
