<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Router;

const BASE_PATH = __DIR__ . '/..';

require BASE_PATH . '/vendor/autoload.php';

Config::load(BASE_PATH . '/.env');

/** @var Router $router */
$router = require BASE_PATH . '/src/routes.php';

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
