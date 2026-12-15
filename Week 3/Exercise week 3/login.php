
<?php
$correctUsername = "admin";
$correctPassword = "123456";

$message = "";
$success = false;

if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION["failed_attempts"])) {
    $_SESSION["failed_attempts"] = 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($username == $correctUsername &&
        $password == $correctPassword) {

        $message = "Login successful! Welcome, admin.";
        $success = true;
        $_SESSION["failed_attempts"] = 0;

    } else {
        $_SESSION["failed_attempts"]++;
        $message = "Login failed! Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
</head>
<body>
    <h2>Login</h2>

    <form method="POST">
        Username:
        <input type="text" name="username" required><br><br>

        Password:
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <?php if ($message): ?>
        <p style="color:<?= $success ? 'green' : 'red' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <p>
        Failed login attempts:
        <?= $_SESSION["failed_attempts"] ?>
    </p>
</body>
</html>
