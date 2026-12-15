
<?php
require_once __DIR__ . '/../../Week 10/Exercise week 10/Ex1/db.php';

// 1. Base Model class
abstract class Model {
    protected PDO $db;
    protected string $table;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Read all records
    public function all(): array {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->table} ORDER BY id DESC"
        );
        return $stmt->fetchAll();
    }

    // Find one record
    public function find(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Create record
    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (name, description, price, stock)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $data["name"],
            $data["description"],
            $data["price"],
            $data["stock"]
        ]);
    }

    // Update record
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET name = ?, description = ?, price = ?, stock = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $data["name"],
            $data["description"],
            $data["price"],
            $data["stock"],
            $id
        ]);
    }

    // Delete record
    public function delete(int $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    // Validation method
    abstract public function validate(array $data): array;
}


// 2. ProductModel extends Model
class ProductModel extends Model {

    protected string $table = "products";

    public function validate(array $data): array {
        $errors = [];

        if (empty(trim($data["name"] ?? ""))) {
            $errors["name"] = "Product name is required.";
        }

        if (!isset($data["price"]) ||
            !is_numeric($data["price"]) ||
            $data["price"] < 0) {
            $errors["price"] = "Price must be a valid non-negative number.";
        }

        if (!isset($data["stock"]) ||
            filter_var($data["stock"], FILTER_VALIDATE_INT) === false ||
            $data["stock"] < 0) {
            $errors["stock"] = "Stock must be a non-negative integer.";
        }

        return $errors;
    }
}


// 3. Usage
$productModel = new ProductModel($pdo);

// Example: Display all products
$products = $productModel->all();

echo "<h2>Product List</h2>";

foreach ($products as $product) {
    echo htmlspecialchars($product["name"]) . " - ";
    echo number_format($product["price"]) . "<br>";
}

// Example: Validate and create a product
$newProduct = [
    "name" => "Tablet",
    "description" => "Android tablet",
    "price" => 5000000,
    "stock" => 10
];

$errors = $productModel->validate($newProduct);

if (empty($errors)) {
    $productModel->create($newProduct);
    echo "<p>Product created successfully!</p>";
} else {
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
}
?>
