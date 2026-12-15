
<?php
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $age = trim($_POST["age"] ?? "");

        // Validate name
        if (empty($name)) {
            throw new Exception("Please enter your name.");
        }

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please enter a valid email address.");
        }

        // Validate age
        if (!filter_var($age, FILTER_VALIDATE_INT) || $age < 18) {
            throw new Exception("You must be at least 18 years old.");
        }

        $success = "Registration successful!";

    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<body>
    <h2>Register</h2>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <p style="color: red;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color: green;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="text" name="email" required>
        <br><br>

        <label>Age:</label><br>
        <input type="number" name="age" required>
        <br><br>

        <button type="submit">Register</button>
    </form>
</body>
</html>
