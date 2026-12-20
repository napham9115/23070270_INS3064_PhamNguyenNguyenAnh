<?php

namespace App\Core;

use App\Controllers\ContactController;

class Router
{
    public function dispatch(string $route): void
    {
        $route = '/' . trim($route, '/');
        if ($route === '//') {
            $route = '/';
        }

        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        $controller = new ContactController();

        switch ($route) {
            case '/':
            case '/index':
            case '/index.php':
                $controller->index();
                break;
            case '/create':
            case '/add':
                $controller->create();
                break;
            case '/store':
                $controller->store();
                break;
            case '/edit':
                $controller->edit($id);
                break;
            case '/update':
                $controller->update($id);
                break;
            case '/delete':
                $controller->delete($id);
                break;
            default:
                http_response_code(404);
                $controller->renderText('Page not found');
        }
    }
}
