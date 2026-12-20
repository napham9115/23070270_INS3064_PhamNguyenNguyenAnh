<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\UserModel;

final class UserController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function profile(): void
    {
        $user = Auth::user();
        $this->render('user/profile', [
            'pageTitle' => 'My Profile',
            'user' => $user,
            'errors' => [],
        ]);
    }

    public function updateEmail(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') $this->redirect('/profile');
        $user = Auth::user();
        $email = trim((string) ($_POST['email'] ?? ''));
        $errors = [];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } elseif ($this->model->emailExists($email, (int) $user['id'])) {
            $errors['email'] = 'Email is already registered.';
        }
        if ($errors !== []) {
            $this->render('user/profile', [
                'pageTitle' => 'My Profile',
                'user' => $user,
                'errors' => $errors,
            ]);
            return;
        }
        $this->model->updateEmail((int) $user['id'], $email);
        $this->flash('Email updated successfully.', 'success');
        $this->redirect('/profile');
    }

    public function changePassword(): void
    {
        $this->render('user/change-password', [
            'pageTitle' => 'Change Password',
            'errors' => [],
        ]);
    }

    public function updatePassword(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') $this->redirect('/change-password');
        $user = Auth::user();
        $current = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        if (!password_verify($current, (string) $user['password'])) {
            $errors['current_password'] = 'Current password is incorrect.';
        }
        if (strlen($newPassword) < 8) {
            $errors['new_password'] = 'New password must be at least 8 characters.';
        }
        if ($newPassword !== $confirm) {
            $errors['confirm_password'] = 'Passwords must match.';
        }
        if ($errors !== []) {
            $this->render('user/change-password', [
                'pageTitle' => 'Change Password',
                'errors' => $errors,
            ]);
            return;
        }
        $this->model->updatePassword((int) $user['id'], password_hash($newPassword, PASSWORD_DEFAULT));
        $this->flash('Password changed successfully.', 'success');
        $this->redirect('/profile');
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
