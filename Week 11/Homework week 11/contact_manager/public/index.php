<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$databaseConfig = require $root . '/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(function (string $class) use ($root): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = $root . '/app/' . $relative . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function routeUrl(string $route, array $params = []): string
{
    $query = array_merge(['route' => $route], $params);
    return 'index.php?' . http_build_query($query);
}

$route = (string) ($_GET['route'] ?? '');
if ($route === '') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
    $publicDir = rtrim(str_replace('/index.php', '', $script), '/');
    if ($publicDir !== '' && str_starts_with((string) $path, $publicDir)) {
        $route = substr((string) $path, strlen($publicDir));
    } else {
        $route = (string) $path;
    }
}
$route = parse_url($route, PHP_URL_PATH) ?: '/';

$router = new App\Core\Router();
$router->dispatch($route);
