
<?php
require_once __DIR__ . "/Ex1/db.php";

// 1. Set records per page
$limit = 10;

// 2. Get current page
$page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

// 3. Count total records
$totalRecords = $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

// 4. Calculate total pages
$totalPages = (int) ceil($totalRecords / $limit);

// Prevent requesting a page beyond the last page
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

// 5. Calculate OFFSET
$offset = ($page - 1) * $limit;

// 6. Get records for current page
$stmt = $pdo->prepare(
    "SELECT * FROM products ORDER BY id DESC LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Pagination</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .pagination a {
            display: inline-block;
            padding: 8px 12px;
            margin: 3px;
            border: 1px solid #ddd;
            text-decoration: none;
        }

        .pagination .active {
            background: #4CAF50;
            color: white;
        }

        .disabled {
            color: gray;
            pointer-events: none;
        }
    </style>
</head>
<body>

<h1>Product List</h1>

<p>
    Page <?= $page ?> of <?= $totalPages ?>
    (Total: <?= $totalRecords ?> products)
</p>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
    </tr>

    <?php foreach ($products as $product): ?>
    <tr>
        <td><?= $product["id"] ?></td>
        <td><?= htmlspecialchars($product["name"]) ?></td>
        <td><?= number_format($product["price"]) ?></td>
        <td><?= $product["stock"] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="pagination">

    <!-- Previous -->
    <a href="?page=<?= max(1, $page - 1) ?>"
       class="<?= $page <= 1 ? 'disabled' : '' ?>">
        Previous
    </a>

    <!-- Page numbers -->
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>"
           class="<?= $i == $page ? 'active' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <!-- Next -->
    <a href="?page=<?= min($totalPages, $page + 1) ?>"
       class="<?= $page >= $totalPages ? 'disabled' : '' ?>">
        Next
    </a>

</div>

</body>
</html>
