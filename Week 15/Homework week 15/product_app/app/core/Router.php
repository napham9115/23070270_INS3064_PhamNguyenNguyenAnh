<?php

namespace App\Core;

use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\ApiController;
use App\Core\Auth;

class Router
{
    public function dispatch(string $route): void
    {
        $route = '/' . trim($route, '/');
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        $categoryController = new CategoryController();
        $productController = new ProductController();
        $authController = new AuthController();
        $userController = new UserController();
        $apiController = new ApiController();

        $publicRoutes = ['/login', '/login/process', '/register', '/register/process', '/logout'];
        if (in_array($route, $publicRoutes, true)) {
            if ($route !== '/logout' && Auth::check()) {
                header('Location: index.php?route=' . rawurlencode('/'));
                exit;
            }
        } elseif (!Auth::check()) {
            header('Location: index.php?route=' . rawurlencode('/login'));
            exit;
        }

        if (preg_match('#^/api/products(?:/(\d+))?$#', $route, $matches)) {
            $apiController->products(isset($matches[1]) && $matches[1] !== '' ? (int) $matches[1] : null);
            return;
        }
        if ($route === '/api/categories') {
            $apiController->categories();
            return;
        }

        switch ($route) {
            case '/login':
                $authController->login();
                break;
            case '/login/process':
                $authController->authenticate();
                break;
            case '/register':
                $authController->register();
                break;
            case '/register/process':
                $authController->store();
                break;
            case '/logout':
                $authController->logout();
                break;
            case '/profile':
                $userController->profile();
                break;
            case '/profile/update':
                $userController->updateEmail();
                break;
            case '/change-password':
                $userController->changePassword();
                break;
            case '/change-password/process':
                $userController->updatePassword();
                break;
            case '/':
            case '/products':
            case '/index':
                $productController->index();
                break;
            case '/categories':
                $categoryController->index();
                break;
            case '/categories/create':
                $categoryController->create();
                break;
            case '/categories/store':
                $categoryController->store();
                break;
            case '/categories/edit':
                $categoryController->edit($id);
                break;
            case '/categories/update':
                $categoryController->update($id);
                break;
            case '/categories/delete':
                $categoryController->delete($id);
                break;
            case '/products/create':
                $productController->create();
                break;
            case '/products/store':
                $productController->store();
                break;
            case '/products/show':
                $productController->show($id);
                break;
            case '/products/edit':
                $productController->edit($id);
                break;
            case '/products/update':
                $productController->update($id);
                break;
            case '/products/delete':
                $productController->delete($id);
                break;
            default:
                http_response_code(404);
                $productController->renderText('Page not found');
        }
    }
}
