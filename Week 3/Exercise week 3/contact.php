
<?php
$errors = [];
$success = "";

$name = "";
$email = "";
$phone = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Validate all fields
    if (empty($name)) {
        $errors[] = "Please enter your full name.";
    }

    if (empty($email)) {
        $errors[] = "Please enter your email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($phone)) {
        $errors[] = "Please enter your phone number.";
    } elseif (!preg_match("/^[0-9]{9,11}$/", $phone)) {
        $errors[] = "Phone number must contain 9-11 digits.";
    }

    if (empty($message)) {
        $errors[] = "Please enter your message.";
    }

    if (empty($errors)) {
        $success = "Thank you, $name! Your message has been received.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
</head>
<body>
    <h2>Contact Us</h2>

    <?php if ($success): ?>
        <p style="color:green;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="POST">
        Full Name:
        <input type="text" name="name"
        value="<?= htmlspecialchars($name) ?>"><br><br>

        Email:
        <input type="email" name="email"
        value="<?= htmlspecialchars($email) ?>"><br><br>

        Phone Number:
        <input type="text" name="phone"
        value="<?= htmlspecialchars($phone) ?>"><br><br>

        Message:
        <textarea name="message"><?= htmlspecialchars($message) ?></textarea><br><br>

        <button type="submit">Send Message</button>
    </form>
</body>
</html>
