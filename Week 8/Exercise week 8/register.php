
<?php
$errors = [];
$success = "";

$name = "";
$email = "";
$age = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $age = trim($_POST["age"] ?? "");

    // Validate full name
    if (empty($name)) {
        $errors[] = "Full name is required.";
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
        $errors[] = "Full name must be between 2 and 50 characters.";
    }

    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Validate age
    if ($age === "") {
        $errors[] = "Age is required.";
    } elseif (!filter_var($age, FILTER_VALIDATE_INT)) {
        $errors[] = "Age must be an integer.";
    } elseif ($age < 18 || $age > 100) {
        $errors[] = "Age must be between 18 and 100.";
    }

    // Check result
    if (empty($errors)) {
        $success = "Registration successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<body>

<h2>Registration Form</h2>

<?php if (!empty($errors)): ?>
    <div style="color: red;">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color: green;">
        <?= htmlspecialchars($success) ?>
    </p>

    <p>Name: <?= htmlspecialchars($name) ?></p>
    <p>Email: <?= htmlspecialchars($email) ?></p>
    <p>Age: <?= htmlspecialchars($age) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Full Name:</label>
    <input type="text" name="name"
        value="<?= htmlspecialchars($name) ?>" required>
    <br><br>

    <label>Email:</label>
    <input type="email" name="email"
        value="<?= htmlspecialchars($email) ?>" required>
    <br><br>

    <label>Age:</label>
    <input type="number" name="age"
        value="<?= htmlspecialchars($age) ?>" required>
    <br><br>

    <button type="submit">Register</button>
</form>

</body>
</html>
