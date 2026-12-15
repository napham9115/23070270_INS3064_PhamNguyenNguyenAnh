
<?php
require_once __DIR__ . '/../../Week 10/Exercise week 10/Ex1/db.php';

// MODEL
class ProductModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM products");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $price) {
        $stmt = $this->conn->prepare(
            "INSERT INTO products (name, price) VALUES (?, ?)"
        );
        return $stmt->execute([$name, $price]);
    }

    public function update($id, $name, $price) {
        $stmt = $this->conn->prepare(
            "UPDATE products SET name = ?, price = ? WHERE id = ?"
        );
        return $stmt->execute([$name, $price, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

// CONTROLLER
class ProductController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function handleRequest() {
        $action = $_GET['action'] ?? 'list';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $name = trim($_POST['name'] ?? '');
            $price = $_POST['price'] ?? '';

            if ($name !== '' && is_numeric($price) && $price >= 0) {
                if ($action === 'create') {
                    $this->model->create($name, $price);
                } elseif ($action === 'update' && $id) {
                    $this->model->update($id, $name, $price);
                }
            }

            header("Location: ex2.php");
            exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header("Location: ex2.php");
            exit;
        }

        if ($action === 'edit' && isset($_GET['id'])) {
            $product = $this->model->getById($_GET['id']);
            $this->view('form', ['product' => $product]);
            return;
        }

        if ($action === 'add') {
            $this->view('form', ['product' => null]);
            return;
        }

        $products = $this->model->getAll();
        $this->view('list', ['products' => $products]);
    }

    private function view($view, $data = []) {
        extract($data);

        // VIEW
        if ($view === 'form') {
            $isEdit = $product !== null;
            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <title><?= $isEdit ? 'Edit' : 'Add' ?> Product</title>
            </head>
            <body>
                <h2><?= $isEdit ? 'Edit' : 'Add' ?> Product</h2>

                <form method="POST"
                      action="ex2.php?action=<?= $isEdit ? 'update' : 'create' ?>">
                    <?php if ($isEdit): ?>
                        <input type="hidden" name="id"
                               value="<?= htmlspecialchars($product['id']) ?>">
                    <?php endif; ?>

                    <p>
                        Name:
                        <input type="text" name="name" required
                               value="<?= htmlspecialchars($product['name'] ?? '') ?>">
                    </p>

                    <p>
                        Price:
                        <input type="number" name="price" step="0.01"
                               min="0" required
                               value="<?= htmlspecialchars($product['price'] ?? '') ?>">
                    </p>

                    <button type="submit">Save</button>
                </form>

                <p><a href="ex2.php">Back to Products</a></p>
            </body>
            </html>
            <?php
        } else {
            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <title>Product Management</title>
            </head>
            <body>
                <h2>Product Management</h2>

                <p><a href="ex2.php?action=add">Add Product</a></p>

                <table border="1" cellpadding="10">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>

                    <?php foreach ($products as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['id']) ?></td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= htmlspecialchars($item['price']) ?></td>
                            <td>
                                <a href="ex2.php?action=edit&id=<?= $item['id'] ?>">
                                    Edit
                                </a>
                                |
                                <a href="ex2.php?action=delete&id=<?= $item['id'] ?>"
                                   onclick="return confirm('Delete this product?')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </body>
            </html>
            <?php
        }
    }
}

// RUN APPLICATION
$model = new ProductModel($conn);
$controller = new ProductController($model);
$controller->handleRequest();
?>
