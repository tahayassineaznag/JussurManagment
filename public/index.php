<?php

declare(strict_types=1);

$config = require dirname(__DIR__) . '/bootstrap/app.php';
$GLOBALS['config'] = $config;
require dirname(__DIR__) . '/src/Core/Helpers.php';

use App\Core\Router;

$router = new Router();

foreach (glob(dirname(__DIR__) . '/routes/*.php') ?: [] as $routeFile) {
    require $routeFile;
}

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
