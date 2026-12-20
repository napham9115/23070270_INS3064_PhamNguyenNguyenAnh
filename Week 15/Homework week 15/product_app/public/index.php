<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$databaseConfig = require $root . '/config/database.php';

spl_autoload_register(function (string $class) use ($root): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = $root . '/app/' . $relative . '.php';
        if (is_file($file)) require $file;
    }
});

\App\Core\Security::sendHeaders();

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

\App\Core\Csrf::token();
\App\Core\Csrf::requireValid();
\App\Core\Auth::validateSessionTimeout();
\App\Core\Auth::validateRememberMe();

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function routeUrl(string $route, array $params = []): string
{
    return 'index.php?' . http_build_query(array_merge(['route' => $route], $params));
}

$route = (string) ($_GET['route'] ?? '');
if ($route === '') $route = '/';
$route = parse_url($route, PHP_URL_PATH) ?: '/';

$router = new App\Core\Router();
$router->dispatch($route);
