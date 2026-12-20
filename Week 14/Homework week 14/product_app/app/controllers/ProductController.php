<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController
{
    private ProductModel $model;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->model = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $categoryId = (int) ($_GET['category_id'] ?? 0);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $this->model->paginate($search, $categoryId, $page, 10);
        $this->render('products/index', [
            'pageTitle' => 'Products',
            'products' => $result['items'],
            'categories' => $this->categoryModel->all(),
            'search' => $search,
            'categoryId' => $categoryId,
            'page' => $result['page'],
            'totalPages' => $result['totalPages'],
            'total' => $result['total'],
        ]);
    }

    public function create(): void
    {
        $this->render('products/create', [
            'pageTitle' => 'Add Product',
            'categories' => $this->categoryModel->all(),
            'values' => $this->emptyValues(),
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') $this->redirect('/products/create');
        $values = $this->collect();
        $errors = $this->validate($values);
        $upload = $this->handleUpload(null);
        if ($upload['error'] !== '') $errors['image'] = $upload['error'];
        if ($errors === []) {
            $values['image'] = $upload['path'];
            $this->model->create($values);
            $this->flash('Product created successfully.', 'success');
            $this->redirect('/');
        }
        $this->render('products/create', ['pageTitle' => 'Add Product', 'categories' => $this->categoryModel->all(), 'values' => $values, 'errors' => $errors]);
    }

    public function show(?int $id): void
    {
        $product = $id ? $this->model->find($id) : null;
        if (!$product) {
            $this->render('products/not_found', ['pageTitle' => 'Product Not Found']);
            return;
        }
        $this->render('products/show', ['pageTitle' => $product['name'], 'product' => $product]);
    }

    public function edit(?int $id): void
    {
        $product = $id ? $this->model->find($id) : null;
        if (!$product) {
            $this->flash('Product not found.', 'error');
            $this->redirect('/');
        }
        $this->render('products/edit', [
            'pageTitle' => 'Edit Product',
            'product' => $product,
            'categories' => $this->categoryModel->all(),
            'values' => $product,
            'errors' => [],
        ]);
    }

    public function update(?int $id): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !$id) $this->redirect('/');
        $product = $this->model->find($id);
        if (!$product) {
            $this->flash('Product not found.', 'error');
            $this->redirect('/');
        }
        $values = $this->collect();
        $errors = $this->validate($values);
        $upload = $this->handleUpload($product['image']);
        if ($upload['error'] !== '') $errors['image'] = $upload['error'];
        if ($errors === []) {
            $values['image'] = $upload['path'];
            $this->model->update($id, $values);
            if ($upload['path'] !== $product['image'] && $upload['replaced']) $this->deleteOldImage($product['image']);
            $this->flash('Product updated successfully.', 'success');
            $this->redirect('/');
        }
        $this->render('products/edit', ['pageTitle' => 'Edit Product', 'product' => $product, 'categories' => $this->categoryModel->all(), 'values' => $values, 'errors' => $errors]);
    }

    public function delete(?int $id): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !$id) $this->redirect('/');
        $product = $this->model->find($id);
        if (!$product) {
            $this->flash('Product not found.', 'error');
        } else {
            $this->model->delete($id);
            $this->deleteOldImage($product['image']);
            $this->flash('Product deleted successfully.', 'success');
        }
        $this->redirect('/');
    }

    public function renderText(string $text): void
    {
        $this->render('text', ['pageTitle' => 'Not Found', 'text' => $text]);
    }

    private function emptyValues(): array
    {
        return ['name' => '', 'description' => '', 'price' => '', 'category_id' => '', 'image' => ''];
    }

    private function collect(): array
    {
        return [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'category_id' => (($_POST['category_id'] ?? '') === '') ? null : (int) ($_POST['category_id'] ?? 0),
            'image' => '',
        ];
    }

    private function validate(array $values): array
    {
        $errors = [];
        if ($values['name'] === '') $errors['name'] = 'Product name is required.';
        elseif (mb_strlen($values['name']) > 200) $errors['name'] = 'Product name must be 200 characters or fewer.';
        if (mb_strlen($values['description']) > 5000) $errors['description'] = 'Description must be 5000 characters or fewer.';
        if (!is_numeric($values['price']) || (float) $values['price'] < 0) $errors['price'] = 'Enter a valid non-negative price.';
        elseif ((float) $values['price'] > 99999999.99) $errors['price'] = 'Price is too large.';
        if ($values['category_id'] !== null) {
            $valid = false;
            foreach ($this->categoryModel->all() as $category) {
                if ((int) $category['id'] === $values['category_id']) $valid = true;
            }
            if (!$valid) $errors['category_id'] = 'Choose a valid category.';
        }
        return $errors;
    }

    private function handleUpload(?string $oldImage): array
    {
        $result = ['path' => $oldImage ?? '', 'error' => '', 'replaced' => false];
        if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) return $result;
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $result['error'] = 'The image upload failed.';
            return $result;
        }
        if ((int) $file['size'] > 2 * 1024 * 1024) {
            $result['error'] = 'Image size must be 2 MB or less.';
            return $result;
        }
        $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/gif'];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $imageInfo = @getimagesize($file['tmp_name']);
        if (!in_array($extension, $allowedExtensions, true)
            || !in_array($mime, $allowedMime, true)
            || $imageInfo === false
            || !in_array((string) ($imageInfo['mime'] ?? ''), $allowedMime, true)) {
            $result['error'] = 'Only JPEG, PNG, and GIF images are allowed.';
            return $result;
        }
        $uploadDir = dirname(__DIR__, 3) . '/public/uploads';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = 'product_' . bin2hex(random_bytes(8)) . '.' . ($extension === 'jpeg' ? 'jpg' : $extension);
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $filename)) {
            $result['error'] = 'Could not save the uploaded image.';
            return $result;
        }
        $result['path'] = 'uploads/' . $filename;
        $result['replaced'] = true;
        return $result;
    }

    private function deleteOldImage(?string $image): void
    {
        if (!$image || !str_starts_with($image, 'uploads/')) return;
        $path = dirname(__DIR__, 3) . '/public/' . str_replace('/', DIRECTORY_SEPARATOR, $image);
        if (is_file($path)) unlink($path);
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
