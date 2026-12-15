
<?php
require_once "db.php";

$message = "";
$editProduct = null;

// 1. Handle CREATE
if (isset($_POST["add"])) {
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = $_POST["price"];
    $stock = $_POST["stock"];

    if ($name === "" || !is_numeric($price) || $price < 0
        || filter_var($stock, FILTER_VALIDATE_INT) === false
        || $stock < 0) {
        $message = "Please enter valid product information.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO products (name, description, price, stock)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$name, $description, $price, $stock]);

        header("Location: index.php?message=added");
        exit;
    }
}

// 2. Handle UPDATE
if (isset($_POST["update"])) {
    $id = $_POST["id"];
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = $_POST["price"];
    $stock = $_POST["stock"];

    if ($name === "" || !is_numeric($price) || $price < 0
        || filter_var($stock, FILTER_VALIDATE_INT) === false
        || $stock < 0) {
        $message = "Please enter valid product information.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE products
             SET name = ?, description = ?, price = ?, stock = ?
             WHERE id = ?"
        );
        $stmt->execute([$name, $description, $price, $stock, $id]);

        header("Location: index.php?message=updated");
        exit;
    }
}

// 3. Handle DELETE
if (isset($_POST["delete"])) {
    $id = $_POST["id"];

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php?message=deleted");
    exit;
}

// 4. Show success messages
if (isset($_GET["message"])) {
    $messages = [
        "added" => "Product added successfully!",
        "updated" => "Product updated successfully!",
        "deleted" => "Product deleted successfully!"
    ];

    $message = $messages[$_GET["message"]] ?? "";
}

// 5. Get product for editing
if (isset($_GET["edit"])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET["edit"]]);
    $editProduct = $stmt->fetch();
}

// 6. Search products
$keyword = trim($_GET["search"] ?? "");

if ($keyword !== "") {
    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC"
    );
    $stmt->execute(["%$keyword%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
}

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product CRUD</title>
</head>
<body>

<h1>Product Management</h1>

<?php if ($message): ?>
    <p style="color:green;">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?>

<!-- CREATE / UPDATE FORM -->
<h2><?= $editProduct ? "Edit Product" : "Add Product" ?></h2>

<form method="POST">
    <?php if ($editProduct): ?>
        <input type="hidden" name="id"
               value="<?= $editProduct["id"] ?>">
    <?php endif; ?>

    <label>Name:</label><br>
    <input type="text" name="name"
           value="<?= htmlspecialchars($editProduct["name"] ?? "") ?>"
           required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description"><?= htmlspecialchars($editProduct["description"] ?? "") ?></textarea>
    <br><br>

    <label>Price:</label><br>
    <input type="number" name="price" step="0.01" min="0"
           value="<?= htmlspecialchars($editProduct["price"] ?? "") ?>"
           required>
    <br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" min="0"
           value="<?= htmlspecialchars($editProduct["stock"] ?? "") ?>"
           required>
    <br><br>

    <?php if ($editProduct): ?>
        <button type="submit" name="update">Update Product</button>
        <a href="index.php">Cancel</a>
    <?php else: ?>
        <button type="submit" name="add">Add Product</button>
    <?php endif; ?>
</form>

<hr>

<!-- SEARCH FORM -->
<h2>Product List</h2>

<form method="GET">
    <input type="text" name="search"
           placeholder="Search product..."
           value="<?= htmlspecialchars($keyword) ?>">
    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>

<br>

<!-- DISPLAY PRODUCTS -->
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($products as $product): ?>
    <tr>
        <td><?= $product["id"] ?></td>
        <td><?= htmlspecialchars($product["name"]) ?></td>
        <td><?= htmlspecialchars($product["description"] ?? "") ?></td>
        <td><?= number_format($product["price"]) ?></td>
        <td><?= $product["stock"] ?></td>
        <td>
            <a href="?edit=<?= $product["id"] ?>">Edit</a>

            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Are you sure?');">
                <input type="hidden" name="id"
                       value="<?= $product["id"] ?>">
                <button type="submit" name="delete">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php if (empty($products)): ?>
    <p>No products found.</p>
<?php endif; ?>

</body>
</html>
