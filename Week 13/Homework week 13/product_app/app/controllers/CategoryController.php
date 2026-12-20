<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index(): void
    {
        $this->render('categories/index', ['pageTitle' => 'Categories', 'categories' => $this->model->all()]);
    }

    public function create(): void
    {
        $this->render('categories/create', ['pageTitle' => 'Add Category', 'values' => ['name' => '', 'description' => ''], 'errors' => []]);
    }

    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect('/categories/create');
        }
        $values = $this->collect();
        $errors = $this->validate($values);
        if ($errors === []) {
            $this->model->create($values['name'], $values['description']);
            $this->flash('Category created successfully.', 'success');
            $this->redirect('/categories');
        }
        $this->render('categories/create', ['pageTitle' => 'Add Category', 'values' => $values, 'errors' => $errors]);
    }

    public function edit(?int $id): void
    {
        $category = $id ? $this->model->find($id) : null;
        if (!$category) {
            $this->flash('Category not found.', 'error');
            $this->redirect('/categories');
        }
        $this->render('categories/edit', ['pageTitle' => 'Edit Category', 'category' => $category, 'values' => $category, 'errors' => []]);
    }

    public function update(?int $id): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !$id) {
            $this->redirect('/categories');
        }
        $category = $this->model->find($id);
        if (!$category) {
            $this->flash('Category not found.', 'error');
            $this->redirect('/categories');
        }
        $values = $this->collect();
        $errors = $this->validate($values);
        if ($errors === []) {
            $this->model->update($id, $values['name'], $values['description']);
            $this->flash('Category updated successfully.', 'success');
            $this->redirect('/categories');
        }
        $this->render('categories/edit', ['pageTitle' => 'Edit Category', 'category' => $category, 'values' => $values, 'errors' => $errors]);
    }

    public function delete(?int $id): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !$id) {
            $this->redirect('/categories');
        }
        $category = $this->model->find($id);
        if (!$category) {
            $this->flash('Category not found.', 'error');
        } elseif ($this->model->hasProducts($id)) {
            $this->flash('Category could not be deleted because products still use it.', 'error');
        } else {
            $this->model->delete($id);
            $this->flash('Category deleted successfully.', 'success');
        }
        $this->redirect('/categories');
    }

    private function collect(): array
    {
        return ['name' => trim((string) ($_POST['name'] ?? '')), 'description' => trim((string) ($_POST['description'] ?? ''))];
    }

    private function validate(array $values): array
    {
        $errors = [];
        if ($values['name'] === '') $errors['name'] = 'Category name is required.';
        elseif (mb_strlen($values['name']) > 100) $errors['name'] = 'Category name must be 100 characters or fewer.';
        if (mb_strlen($values['description']) > 5000) $errors['description'] = 'Description must be 5000 characters or fewer.';
        return $errors;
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
