<?php

namespace App\Core;

use App\Controllers\CategoryController;
use App\Controllers\ProductController;

class Router
{
    public function dispatch(string $route): void
    {
        $route = '/' . trim($route, '/');
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        $categoryController = new CategoryController();
        $productController = new ProductController();

        switch ($route) {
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
