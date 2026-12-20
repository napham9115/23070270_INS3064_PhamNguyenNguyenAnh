<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ApiController
{
    private ProductModel $products;
    private CategoryModel $categories;

    public function __construct()
    {
        $this->products = new ProductModel();
        $this->categories = new CategoryModel();
    }

    public function products(?int $id): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        if ($method === 'GET') {
            if ($id !== null) {
                $product = $this->products->find($id);
                if (!$product) {
                    $this->respond(404, false, null, [], 'Product not found');
                }
                $this->respond(200, true, $product, [], 'Product loaded successfully');
            }
            $search = trim((string) ($_GET['search'] ?? ''));
            $categoryId = (int) ($_GET['category_id'] ?? 0);
            $this->respond(200, true, $this->products->search($search, $categoryId), [], 'Products loaded successfully');
        }

        if ($method === 'POST' && $id === null) {
            if (!Csrf::validate()) {
                $this->respond(403, false, null, [], 'Invalid or missing CSRF token');
            }
            $values = [
                'name' => trim((string) ($_POST['name'] ?? '')),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'price' => trim((string) ($_POST['price'] ?? '')),
                'category_id' => (($_POST['category_id'] ?? '') === '') ? null : (int) ($_POST['category_id'] ?? 0),
            ];
            $errors = $this->validate($values);
            $upload = $this->handleUpload();
            if ($upload['error'] !== '') $errors['image'] = $upload['error'];
            if ($errors !== []) {
                $this->respond(400, false, null, $errors, 'Validation failed');
            }
            $values['image'] = $upload['path'];
            $newId = $this->products->insert($values);
            $product = $newId ? $this->products->find($newId) : null;
            if (!$product) {
                $this->respond(500, false, null, [], 'Could not create product');
            }
            $this->respond(201, true, $product, [], 'Product created successfully');
        }

        if ($method === 'DELETE' && $id !== null) {
            if (!Csrf::validate()) {
                $this->respond(403, false, null, [], 'Invalid or missing CSRF token');
            }
            $product = $this->products->find($id);
            if (!$product) {
                $this->respond(404, false, null, [], 'Product not found');
            }
            if (!$this->products->delete($id)) {
                $this->respond(500, false, null, [], 'Could not delete product');
            }
            $this->deleteOldImage($product['image']);
            $this->respond(200, true, null, [], 'Product deleted successfully');
        }

        $this->respond(405, false, null, [], 'Method not allowed');
    }

    public function categories(): void
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            $this->respond(405, false, null, [], 'Method not allowed');
        }
        $this->respond(200, true, $this->categories->all(), [], 'Categories loaded successfully');
    }

    private function validate(array $values): array
    {
        $errors = [];
        if ($values['name'] === '') $errors['name'] = 'Name is required';
        elseif (mb_strlen($values['name']) > 200) $errors['name'] = 'Name must be 200 characters or fewer';
        if (mb_strlen($values['description']) > 5000) $errors['description'] = 'Description must be 5000 characters or fewer';
        if (!is_numeric($values['price']) || (float) $values['price'] < 0) $errors['price'] = 'Price must be a non-negative number';
        elseif ((float) $values['price'] > 99999999.99) $errors['price'] = 'Price is too large';
        if ($values['category_id'] !== null) {
            $valid = false;
            foreach ($this->categories->all() as $category) {
                if ((int) $category['id'] === $values['category_id']) $valid = true;
            }
            if (!$valid) $errors['category_id'] = 'Choose a valid category';
        }
        return $errors;
    }

    private function handleUpload(): array
    {
        $result = ['path' => '', 'error' => ''];
        if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) return $result;
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $result['error'] = 'The image upload failed';
            return $result;
        }
        if ((int) $file['size'] > 2 * 1024 * 1024) {
            $result['error'] = 'Image size must be 2 MB or less';
            return $result;
        }
        $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $mimeAllowed = ['image/jpeg', 'image/png', 'image/gif'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $imageInfo = @getimagesize($file['tmp_name']);
        if (!in_array($extension, $allowed, true) || !in_array($mime, $mimeAllowed, true)
            || $imageInfo === false || !in_array((string) ($imageInfo['mime'] ?? ''), $mimeAllowed, true)) {
            $result['error'] = 'Only JPEG, PNG, and GIF images are allowed';
            return $result;
        }
        $uploadDir = dirname(__DIR__, 2) . '/public/uploads';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = 'product_' . bin2hex(random_bytes(8)) . '.' . ($extension === 'jpeg' ? 'jpg' : $extension);
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $filename)) {
            $result['error'] = 'Could not save the uploaded image';
            return $result;
        }
        $result['path'] = 'uploads/' . $filename;
        return $result;
    }

    private function deleteOldImage(?string $image): void
    {
        if (!$image || !str_starts_with($image, 'uploads/')) return;
        $path = dirname(__DIR__, 2) . '/public/' . str_replace('/', DIRECTORY_SEPARATOR, $image);
        if (is_file($path)) unlink($path);
    }

    private function respond(int $status, bool $success, mixed $data, array $errors, string $message): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $success,
            'data' => $data,
            'errors' => $errors,
            'message' => $message,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
