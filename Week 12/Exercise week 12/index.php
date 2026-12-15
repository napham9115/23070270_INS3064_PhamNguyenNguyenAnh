<?php
require_once __DIR__ . '/db.php';

// CREATE UPLOAD DIRECTORY
$uploadDir = __DIR__ . '/uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// HELPER FUNCTION
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// HANDLE DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)$_POST['id'];

    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);

        if (!empty($product['image'])) {
            $imagePath = __DIR__ . '/' . $product['image'];
            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }
    }

    header("Location: index.php?success=deleted");
    exit;
}

// HANDLE CREATE AND UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && in_array($_POST['action'] ?? '', ['create', 'update'])) {

    $action = $_POST['action'];
    $id = (int)($_POST['id'] ?? 0);

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? 0;
    $categoryId = $_POST['category_id'] ?? null;

    $errors = [];

    if ($name === '') {
        $errors[] = "Product name is required.";
    }

    if (!is_numeric($price) || $price <= 0) {
        $errors[] = "Price must be greater than 0.";
    }

    if (!filter_var($stock, FILTER_VALIDATE_INT) || $stock < 0) {
        $errors[] = "Stock must be a non-negative integer.";
    }

    if ($categoryId === '') {
        $categoryId = null;
    } else {
        $categoryId = (int)$categoryId;
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);

        if (!$stmt->fetch()) {
            $errors[] = "Invalid category.";
        }
    }

    // GET CURRENT IMAGE WHEN EDITING
    $oldImage = '';

    if ($action === 'update') {
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $oldProduct = $stmt->fetch();

        if (!$oldProduct) {
            $errors[] = "Product not found.";
        } else {
            $oldImage = $oldProduct['image'] ?? '';
        }
    }

    // IMAGE UPLOAD
    $image = $oldImage;

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Image upload failed.";
        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            $errors[] = "Image must be smaller than 2MB.";
        } else {
            $mime = mime_content_type($_FILES['image']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                $errors[] = "Only JPG, PNG, GIF and WEBP images are allowed.";
            } else {
                $fileName = uniqid('product_', true) . '.' . $allowedTypes[$mime];

                if (move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    $uploadDir . $fileName
                )) {
                    $image = 'uploads/' . $fileName;
                } else {
                    $errors[] = "Could not save uploaded image.";
                }
            }
        }
    }

    if (empty($errors)) {
        if ($action === 'create') {
            $sql = "INSERT INTO products
                    (name, description, price, stock, category_id, image)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $description, $price,
                $stock, $categoryId, $image
            ]);

            header("Location: index.php?success=created");
            exit;

        } else {
            $sql = "UPDATE products SET
                    name = ?, description = ?, price = ?,
                    stock = ?, category_id = ?, image = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $description, $price,
                $stock, $categoryId, $image, $id
            ]);

            if ($image !== $oldImage && !empty($oldImage)) {
                $oldPath = __DIR__ . '/' . $oldImage;
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header("Location: index.php?success=updated");
            exit;
        }
    }
}

// GET CATEGORIES
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// DASHBOARD STATISTICS
$totalProducts = $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

$totalStock = $pdo->query(
    "SELECT COALESCE(SUM(stock), 0) FROM products"
)->fetchColumn();

$totalValue = $pdo->query(
    "SELECT COALESCE(SUM(price * stock), 0) FROM products"
)->fetchColumn();

// SEARCH AND FILTER
$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "p.name LIKE ?";
    $params[] = "%$search%";
}

if ($category !== '') {
    $where[] = "p.category_id = ?";
    $params[] = (int)$category;
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

// PAGINATION
$perPage = 5;

$countSQL = "SELECT COUNT(*) FROM products p $whereSQL";
$stmt = $pdo->prepare($countSQL);
$stmt->execute($params);
$totalFiltered = $stmt->fetchColumn();

$totalPages = max(1, (int)ceil($totalFiltered / $perPage));
$page = max(1, min((int)($_GET['page'] ?? 1), $totalPages));
$offset = ($page - 1) * $perPage;

// GET PRODUCTS
$sql = "SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        $whereSQL
        ORDER BY p.created_at DESC
        LIMIT $perPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// EDIT MODE
$editProduct = null;

if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $editProduct = $stmt->fetch();
}

// FORM ERRORS
$errors = $errors ?? [];
$isEdit = $editProduct !== null;

// PRESERVE FORM DATA AFTER VALIDATION ERROR
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && in_array($_POST['action'] ?? '', ['create', 'update'])) {

    $isEdit = ($_POST['action'] === 'update');

    $editProduct = [
        'id' => $_POST['id'] ?? '',
        'name' => $_POST['name'] ?? '',
        'description' => $_POST['description'] ?? '',
        'price' => $_POST['price'] ?? '',
        'stock' => $_POST['stock'] ?? '',
        'category_id' => $_POST['category_id'] ?? '',
        'image' => $image ?? ''
    ];
}

$pageTitle = "Product Management";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Product Management</a>
    </div>
</nav>

<div class="container">

    <h2 class="mb-4">Dashboard</h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <h6>Total Products</h6>
                <h3><?= $totalProducts ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Total Stock</h6>
                <h3><?= $totalStock ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h6>Total Stock Value</h6>
                <h3>$<?= number_format($totalValue, 2) ?></h3>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            Operation <?= e($_GET['success']) ?> successfully!
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p class="mb-1"><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- PRODUCT FORM -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $isEdit ? 'Edit Product' : 'Add Product' ?>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <input type="hidden" name="action"
                       value="<?= $isEdit ? 'update' : 'create' ?>">

                <?php if ($isEdit): ?>
                    <input type="hidden" name="id"
                           value="<?= e($editProduct['id']) ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control"
                           required
                           value="<?= e($editProduct['name'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              rows="3"><?= e($editProduct['description'] ?? '') ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Price *</label>
                        <input type="number" name="price" step="0.01"
                               min="0.01" class="form-control" required
                               value="<?= e($editProduct['price'] ?? '') ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" min="0"
                               class="form-control"
                               value="<?= e($editProduct['stock'] ?? 0) ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">-- Select Category --</option>

                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"
                                    <?= ($editProduct['category_id'] ?? '') == $cat['id']
                                        ? 'selected' : '' ?>>
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image" class="form-control"
                           accept="image/jpeg,image/png,image/gif,image/webp">

                    <?php if (!empty($editProduct['image'])): ?>
                        <p class="mt-2">Current image:</p>
                        <img src="<?= e($editProduct['image']) ?>"
                             width="100" alt="Product image">
                    <?php endif; ?>

                    <small class="text-muted">Maximum size: 2MB.</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? 'Update Product' : 'Add Product' ?>
                </button>

                <?php if ($isEdit): ?>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>

            </form>
        </div>
    </div>

    <!-- SEARCH AND FILTER -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2">

                <div class="col-md-5">
                    <input type="text" name="search"
                           class="form-control"
                           placeholder="Search product..."
                           value="<?= e($search) ?>">
                </div>

                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>

                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= $category == $cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="index.php" class="btn btn-secondary">Reset</a>
                </div>

            </form>
        </div>
    </div>

    <!-- PRODUCT LIST -->
    <div class="card mb-4">
        <div class="card-header">
            Products (<?= $totalFiltered ?>)
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                No products found.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= $product['id'] ?></td>

                            <td>
                                <?php if (!empty($product['image'])): ?>
                                    <img src="<?= e($product['image']) ?>"
                                         width="60" height="60"
                                         style="object-fit:cover"
                                         alt="Product">
                                <?php else: ?>
                                    No image
                                <?php endif; ?>
                            </td>

                            <td><?= e($product['name']) ?></td>
                            <td><?= e($product['category_name'] ?? 'N/A') ?></td>
                            <td>$<?= number_format($product['price'], 2) ?></td>
                            <td><?= $product['stock'] ?></td>

                            <td>
                                <a href="index.php?action=edit&id=<?= $product['id'] ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this product?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id"
                                           value="<?= $product['id'] ?>">

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- PAGINATION -->
    <?php if ($totalPages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">

                <?php
                $queryParams = [
                    'search' => $search,
                    'category' => $category
                ];
                ?>

                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link"
                       href="?<?= http_build_query(array_merge($queryParams, ['page' => $page - 1])) ?>">
                        Previous
                    </a>
                </li>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                        <a class="page-link"
                           href="?<?= http_build_query(array_merge($queryParams, ['page' => $i])) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link"
                       href="?<?= http_build_query(array_merge($queryParams, ['page' => $page + 1])) ?>">
                        Next
                    </a>
                </li>

            </ul>
        </nav>
    <?php endif; ?>

</div>

<footer class="text-center mt-5 py-3 bg-white">
    <p>&copy; <?= date('Y') ?> Product Management - INS3064</p>
</footer>

</body>
</html>
