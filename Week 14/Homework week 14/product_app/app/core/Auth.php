<?php

namespace App\Core;

use App\Models\UserModel;

final class Auth
{
    private const SESSION_TIMEOUT_SECONDS = 1800;

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['last_activity'] = time();
    }

    public static function validateSessionTimeout(): void
    {
        if (!self::check()) {
            $_SESSION['last_activity'] = time();
            return;
        }
        $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
        if ($lastActivity > 0 && time() - $lastActivity > self::SESSION_TIMEOUT_SECONDS) {
            self::logout();
            header('Location: index.php?route=' . rawurlencode('/login'));
            exit;
        }
        $_SESSION['last_activity'] = time();
    }

    public static function logout(): void
    {
        if (!empty($_COOKIE['remember_me'])) {
            self::clearRememberCookie();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function user(): ?array
    {
        if (!self::check()) return null;
        return (new UserModel())->find((int) $_SESSION['user_id']);
    }

    public static function rememberMe(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        (new UserModel())->updateRememberToken($userId, $hash);
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        setcookie('remember_me', $token, [
            'expires' => time() + 86400 * 30,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function validateRememberMe(): void
    {
        if (self::check() || empty($_COOKIE['remember_me'])) return;
        $hash = hash('sha256', (string) $_COOKIE['remember_me']);
        $user = (new UserModel())->findByRememberToken($hash);
        if ($user) self::login($user);
    }

    public static function clearRememberForUser(int $userId): void
    {
        (new UserModel())->updateRememberToken($userId, null);
    }

    private static function clearRememberCookie(): void
    {
        setcookie('remember_me', '', [
            'expires' => time() - 42000,
            'path' => '/',
            'domain' => '',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
