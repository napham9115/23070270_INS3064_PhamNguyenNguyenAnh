
<?php
require_once __DIR__ . '/db.php';

// Handle AJAX requests
if (isset($_GET['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    $action = $_GET['action'];

    try {
        // LOAD AND SEARCH PRODUCTS
        if ($action === 'load' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $search = trim($_GET['search'] ?? '');

            if ($search !== '') {
                $stmt = $conn->prepare(
                    "SELECT * FROM products
                     WHERE name LIKE ?
                     ORDER BY id DESC"
                );
                $stmt->execute(['%' . $search . '%']);
            } else {
                $stmt = $conn->query(
                    "SELECT * FROM products ORDER BY id DESC"
                );
            }

            echo json_encode([
                'success' => true,
                'products' => $stmt->fetchAll()
            ]);
            exit;
        }

        // ADD PRODUCT
        if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = $_POST['price'] ?? '';

            if (
                $name === '' ||
                !is_numeric($price) ||
                $price < 0
            ) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Please enter a valid name and price.'
                ]);
                exit;
            }

            $stmt = $conn->prepare(
                "INSERT INTO products (name, price) VALUES (?, ?)"
            );
            $stmt->execute([$name, $price]);

            echo json_encode([
                'success' => true,
                'message' => 'Product added successfully.'
            ]);
            exit;
        }

        // DELETE PRODUCT
        if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_var(
                $_POST['id'] ?? 0,
                FILTER_VALIDATE_INT
            );

            if (!$id || $id < 1) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid product ID.'
                ]);
                exit;
            }

            $stmt = $conn->prepare(
                "DELETE FROM products WHERE id = ?"
            );
            $stmt->execute([$id]);

            echo json_encode([
                'success' => $stmt->rowCount() > 0,
                'message' => $stmt->rowCount() > 0
                    ? 'Product deleted successfully.'
                    : 'Product not found.'
            ]);
            exit;
        }

        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action.'
        ]);
        exit;

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database operation failed.'
        ]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>jQuery and AJAX Practice</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        button {
            padding: 9px 15px;
            cursor: pointer;
            margin: 4px;
        }

        .accordion-content {
            display: none;
            padding: 12px;
            background: #eee;
        }

        .tab-content {
            display: none;
            padding: 15px;
            background: #eee;
        }

        .tab-content.active {
            display: block;
        }

        .tab-button.active {
            background: #2563eb;
            color: white;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background: white;
            padding: 25px;
            width: 300px;
            margin: 15% auto;
            border-radius: 8px;
        }

        input {
            padding: 9px;
            margin: 6px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            border: none;
        }

        #message {
            margin: 10px 0;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Exercise 1: Interactive UI</h1>

    <!-- Accordion -->
    <h2>Accordion Menu</h2>

    <button class="accordion">Section 1</button>
    <div class="accordion-content">
        <p>This is the content of section 1.</p>
    </div>

    <button class="accordion">Section 2</button>
    <div class="accordion-content">
        <p>This is the content of section 2.</p>
    </div>

    <button class="accordion">Section 3</button>
    <div class="accordion-content">
        <p>This is the content of section 3.</p>
    </div>

    <!-- Tabs -->
    <h2>Tab Navigation</h2>

    <button class="tab-button active" data-tab="tab1">Home</button>
    <button class="tab-button" data-tab="tab2">About</button>
    <button class="tab-button" data-tab="tab3">Contact</button>

    <div id="tab1" class="tab-content active">
        <h3>Home</h3>
        <p>Welcome to the home page.</p>
    </div>

    <div id="tab2" class="tab-content">
        <h3>About</h3>
        <p>This is the about page.</p>
    </div>

    <div id="tab3" class="tab-content">
        <h3>Contact</h3>
        <p>Contact us for more information.</p>
    </div>

    <!-- Modal -->
    <h2>Modal Popup</h2>

    <button id="openModal">Open Modal</button>

    <div class="modal" id="myModal">
        <div class="modal-content">
            <h3>Modal Popup</h3>
            <p>This modal is created using jQuery.</p>
            <button id="closeModal">Close</button>
        </div>
    </div>

    <hr>

    <h1>Exercise 2: AJAX CRUD</h1>

    <!-- Add Product -->
    <h2>Add Product</h2>

    <form id="productForm">
        <input type="text" name="name"
               placeholder="Product name" required>

        <input type="number" name="price"
               placeholder="Price" min="0" step="0.01" required>

        <button type="submit" id="submitBtn">Add Product</button>
    </form>

    <p id="message"></p>

    <!-- Search -->
    <h2>Product List</h2>

    <input type="text" id="search"
           placeholder="Search products...">

    <!-- Product Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="productList"></tbody>
    </table>

</div>

<script>
$(document).ready(function() {

    // EXERCISE 1: ACCORDION
    $('.accordion').click(function() {
        $(this).next('.accordion-content').slideToggle();
    });

    // EXERCISE 1: TABS
    $('.tab-button').click(function() {
        var tabId = $(this).data('tab');

        $('.tab-button').removeClass('active');
        $(this).addClass('active');

        $('.tab-content').removeClass('active');
        $('#' + tabId).addClass('active');
    });

    // EXERCISE 1: MODAL
    $('#openModal').click(function() {
        $('#myModal').fadeIn();
    });

    $('#closeModal').click(function() {
        $('#myModal').fadeOut();
    });

    $('#myModal').click(function(e) {
        if (e.target === this) {
            $(this).fadeOut();
        }
    });

    // EXERCISE 2: LOAD AND SEARCH PRODUCTS
    function loadProducts(search = '') {
        $.ajax({
            url: 'index.php',
            method: 'GET',
            data: {
                action: 'load',
                search: search
            },
            dataType: 'json',

            success: function(response) {
                $('#productList').empty();

                if (response.success && response.products.length > 0) {
                    $.each(response.products, function(index, product) {
                        var row = $('<tr>')
                            .attr('id', 'product-' + product.id);

                        $('<td>').text(product.id).appendTo(row);
                        $('<td>').text(product.name).appendTo(row);
                        $('<td>').text(product.price).appendTo(row);

                        var button = $('<button>')
                            .addClass('delete-btn')
                            .attr('data-id', product.id)
                            .text('Delete');

                        $('<td>').append(button).appendTo(row);

                        $('#productList').append(row);
                    });
                } else {
                    $('#productList').html(
                        '<tr><td colspan="4">No products found.</td></tr>'
                    );
                }
            },

            error: function() {
                $('#message').text('Failed to load products.');
            }
        });
    }

    // Load products when page opens
    loadProducts();

    // ADD PRODUCT WITHOUT RELOADING
    $('#productForm').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: 'index.php?action=add',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            beforeSend: function() {
                $('#submitBtn')
                    .prop('disabled', true)
                    .text('Adding...');
            },

            success: function(response) {
                $('#message').text(response.message);

                if (response.success) {
                    $('#productForm')[0].reset();
                    loadProducts($('#search').val());
                }
            },

            error: function() {
                $('#message').text('Failed to add product.');
            },

            complete: function() {
                $('#submitBtn')
                    .prop('disabled', false)
                    .text('Add Product');
            }
        });
    });

    // DELETE PRODUCT WITH CONFIRMATION
    $(document).on('click', '.delete-btn', function() {
        if (!confirm('Are you sure you want to delete this product?')) {
            return;
        }

        var id = $(this).data('id');

        $.ajax({
            url: 'index.php?action=delete',
            method: 'POST',
            data: { id: id },
            dataType: 'json',

            success: function(response) {
                $('#message').text(response.message);

                if (response.success) {
                    $('#product-' + id).fadeOut(function() {
                        $(this).remove();
                    });
                }
            },

            error: function() {
                $('#message').text('Failed to delete product.');
            }
        });
    });

    // LIVE SEARCH
    $('#search').keyup(function() {
        loadProducts($(this).val());
    });

});
</script>

</body>
</html>
