<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\RateLimiter;
use App\Models\UserModel;

final class AuthController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function login(): void
    {
        $this->render('auth/login', [
            'pageTitle' => 'Login',
            'error' => '',
            'value' => '',
        ]);
    }

    public function authenticate(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') $this->redirect('/login');
        $limiter = new RateLimiter();
        $lockSeconds = $limiter->remainingLockSeconds();
        if ($lockSeconds > 0) {
            $minutes = max(1, (int) ceil($lockSeconds / 60));
            $this->render('auth/login', [
                'pageTitle' => 'Login',
                'error' => 'Too many login attempts. Please try again in ' . $minutes . ' minute(s).',
                'value' => trim((string) ($_POST['username'] ?? $_POST['email'] ?? '')),
            ]);
            return;
        }
        $value = trim((string) ($_POST['username'] ?? $_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = $this->model->findByUsernameOrEmail($value);

        if (!$user || !password_verify($password, (string) $user['password'])) {
            $limiter->registerFailure();
            $this->render('auth/login', [
                'pageTitle' => 'Login',
                'error' => 'Invalid username/email or password.',
                'value' => $value,
            ]);
            return;
        }

        $limiter->reset();
        Auth::login($user);
        if (!empty($_POST['remember_me'])) Auth::rememberMe((int) $user['id']);
        $this->flash('Login successful.', 'success');
        $this->redirect('/');
    }

    public function register(): void
    {
        $this->render('auth/register', [
            'pageTitle' => 'Register',
            'values' => ['username' => '', 'email' => ''],
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') $this->redirect('/register');
        $values = [
            'username' => trim((string) ($_POST['username'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
            'confirm_password' => (string) ($_POST['confirm_password'] ?? ''),
        ];
        $errors = [];

        if ($values['username'] === '') $errors['username'] = 'Username is required.';
        elseif (mb_strlen($values['username']) > 50) $errors['username'] = 'Username must be 50 characters or fewer.';
        elseif ($this->model->usernameExists($values['username'])) $errors['username'] = 'Username is already taken.';
        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
        elseif (mb_strlen($values['email']) > 100) $errors['email'] = 'Email must be 100 characters or fewer.';
        elseif ($this->model->emailExists($values['email'])) $errors['email'] = 'Email is already registered.';
        if (strlen($values['password']) < 8) $errors['password'] = 'Password must be at least 8 characters.';
        if ($values['password'] !== $values['confirm_password']) $errors['confirm_password'] = 'Passwords must match.';

        if ($errors !== []) {
            $this->render('auth/register', [
                'pageTitle' => 'Register',
                'values' => ['username' => $values['username'], 'email' => $values['email']],
                'errors' => $errors,
            ]);
            return;
        }

        $hash = password_hash($values['password'], PASSWORD_DEFAULT);
        $this->model->create($values['username'], $values['email'], $hash);
        $this->flash('Registration successful. Please log in.', 'success');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        if (Auth::check()) Auth::clearRememberForUser((int) $_SESSION['user_id']);
        Auth::logout();
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->flash('You have been logged out.', 'success');
        $this->redirect('/login');
    }

    private function flash(string $message, string $type): void
    {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    }

    private function redirect(string $route): void
    {
        header('Location: index.php?route=' . rawurlencode($route));
        exit;
    }

    private function render(string $view, array $data): void
    {
        extract($data);
        $viewFile = dirname(__DIR__, 1) . '/views/' . $view . '.php';
        require dirname(__DIR__, 1) . '/views/layout.php';
    }
}
