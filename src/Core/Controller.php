<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Database;
use PDO;

abstract class Controller
{
    protected PDO $db;

    public function __construct(array $config)
    {
        $this->db = Database::connection($config);
    }

    protected function render(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        View::render($view, $data, $layout);
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}
