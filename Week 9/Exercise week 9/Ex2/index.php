
<?php

// 1. Define custom exceptions
class DatabaseException extends Exception {
    public function __construct($message = "Database error occurred") {
        parent::__construct($message);
    }
}

class ValidationException extends Exception {
    private array $errors;

    public function __construct(array $errors) {
        $this->errors = $errors;
        parent::__construct("Validation failed");
    }

    public function getErrors(): array {
        return $this->errors;
    }
}

// 2. Service: Handle registration logic
class UserService {

    public function register($name, $email) {
        $errors = [];

        if (empty(trim($name))) {
            $errors["name"] = "Name is required.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email address.";
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }

        // Simulate database operation
        try {
            $connected = true;

            if (!$connected) {
                throw new PDOException("Connection failed");
            }

            return "User registered successfully!";

        } catch (PDOException $e) {
            error_log($e->getMessage());

            throw new DatabaseException(
                "Unable to register user. Please try again later."
            );
        }
    }
}

// 3. Controller: Handle form submission
$message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $service = new UserService();

        $message = $service->register(
            $_POST["name"] ?? "",
            $_POST["email"] ?? ""
        );

    } catch (ValidationException $e) {
        $errors = $e->getErrors();

    } catch (DatabaseException $e) {
        $message = $e->getMessage();

    } catch (Exception $e) {
        error_log($e->getMessage());
        $message = "An unexpected error occurred.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

    <h2>Register User</h2>

    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name">
        <br><br>

        <label>Email:</label><br>
        <input type="text" name="email">
        <br><br>

        <button type="submit">Register</button>
    </form>

</body>
</html>