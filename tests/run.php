<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/bootstrap/app.php';
require $root . '/src/Core/Helpers.php';
require $root . '/src/Core/Router.php';

use App\Core\Router;

$tests = 0;
$assert = static function (bool $condition, string $message): void {
    if (!$condition) {
        throw new RuntimeException($message);
    }
};

$router = new Router();
$called = false;
$router->get('/teste', static function () use (&$called): void {
    $called = true;
});
$router->dispatch('GET', '/teste');
$assert($called, 'O router não executou uma rota GET.');
$tests++;

$_SESSION['_csrf'] = 'token-de-teste';
$assert(csrf_token() === 'token-de-teste', 'O token CSRF não foi disponibilizado.');
$tests++;

$assert(e('<script>') === '&lt;script&gt;', 'O escape HTML não está seguro.');
$tests++;

$assert(is_file($root . '/database/schema.sql'), 'O esquema MySQL não existe.');
$assert(is_file($root . '/public/index.php'), 'O ponto de entrada público não existe.');
$assert(!str_contains(file_get_contents($root . '/composer.json'), 'supabase'), 'O projeto contém uma referência ao Supabase.');
$tests += 3;

echo "OK: {$tests} testes passaram.\n";
