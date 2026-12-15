
<?php

// Set database connection details
$host = '127.0.0.1';
$dbname = 'midterm';
$username = 'root';
$password = '';

// Connect to the MySQL database using PDO
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            // Set PDO error handling and default fetch mode
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

// Handle database connection errors
} catch (PDOException $e) {
    die('Database connection failed. Please check db.php settings.');
}
