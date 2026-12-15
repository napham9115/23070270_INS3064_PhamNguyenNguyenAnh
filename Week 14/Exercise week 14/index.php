
<?php
session_start();

require_once __DIR__ . '/db.php';

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Escape output to prevent XSS
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Redirect
function redirect($page) {
    header("Location: index.php?page=" . $page);
    exit;
}

// Generate CSRF token
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCsrf() {
    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        die('CSRF token validation failed.');
    }
}

$page = $_GET['page'] ?? 'login';
$message = '';

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $action = $_POST['action'] ?? '';

    // REGISTER
    if ($action === 'register') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($username) < 3) {
            $message = 'Username must have at least 3 characters.';
        } elseif (strlen($password) < 8) {
            $message = 'Password must have at least 8 characters.';
        } elseif (
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[!@#$%^&*]/', $password)
        ) {
            $message = 'Password must contain uppercase, lowercase, number and special character.';
        } elseif ($password !== $confirm) {
            $message = 'Passwords do not match.';
        } else {
            $stmt = $conn->prepare(
                "SELECT id FROM users WHERE username = ?"
            );
            $stmt->execute([$username]);

            if ($stmt->fetch()) {
                $message = 'Username already exists.';
            } else {
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "INSERT INTO users (username, password) VALUES (?, ?)"
                );
                $stmt->execute([$username, $hashedPassword]);

                redirect('login&registered=1');
            }
        }

        $page = 'register';
    }

    // LOGIN
    elseif ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE username = ?"
        );
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Refresh CSRF token after login
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            redirect('upload');
        } else {
            $message = 'Invalid username or password.';
            $page = 'login';
        }
    }

    // UPLOAD FILE
    elseif ($action === 'upload') {
        if (empty($_SESSION['user_id'])) {
            redirect('login');
        }

        if (
            !isset($_FILES['image']) ||
            $_FILES['image']['error'] !== UPLOAD_ERR_OK
        ) {
            $message = 'Please select a valid file.';
            $page = 'upload';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $message = 'File size must not exceed 5MB.';
            $page = 'upload';
        } else {
            $file = $_FILES['image'];

            // Detect actual MIME type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            // Only allow specific image formats
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif'
            ];

            if (!isset($allowedTypes[$mime])) {
                $message = 'Only JPG, PNG and GIF files are allowed.';
                $page = 'upload';
            } else {
                $uploadDir = __DIR__ . '/uploads';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Generate a random and safe filename
                $newName = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$mime];

                $destination = $uploadDir . '/' . $newName;

                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $originalName = basename($file['name']);

                    $stmt = $conn->prepare(
                        "INSERT INTO uploads
                        (user_id, original_name, stored_name)
                        VALUES (?, ?, ?)"
                    );

                    $stmt->execute([
                        $_SESSION['user_id'],
                        $originalName,
                        $newName
                    ]);

                    redirect('upload&success=1');
                } else {
                    $message = 'Failed to save file.';
                    $page = 'upload';
                }
            }
        }
    }
}

// LOGOUT
if ($page === 'logout') {
    $_SESSION = [];
    session_destroy();
    redirect('login');
}

// Check login status
$isLoggedIn = isset($_SESSION['user_id']);

if ($page === 'upload' && !$isLoggedIn) {
    redirect('login');
}

if ($isLoggedIn && ($page === 'login' || $page === 'register')) {
    redirect('upload');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Security Practice</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 40px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
        }

        input, button {
            padding: 10px;
            margin: 8px 0;
            width: 100%;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        a {
            color: #2563eb;
        }

        .message {
            color: #dc2626;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>PHP Security Practice</h1>

    <?php if ($message): ?>
        <p class="message"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
        <p>Registration successful. Please log in.</p>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <p>File uploaded successfully!</p>
    <?php endif; ?>

    <?php if ($page === 'register'): ?>

        <h2>Register</h2>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="action" value="register">

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account?
            <a href="index.php?page=login">Login</a>
        </p>

    <?php elseif ($page === 'login'): ?>

        <h2>Login</h2>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="action" value="login">

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p>Don't have an account?
            <a href="index.php?page=register">Register</a>
        </p>

    <?php elseif ($page === 'upload' && $isLoggedIn): ?>

        <h2>Welcome, <?= e($_SESSION['username']) ?>!</h2>

        <h3>Exercise 2: Secure File Upload</h3>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="action" value="upload">

            <label>Select an image (JPG, PNG, GIF – maximum 5MB)</label>
            <input type="file" name="image"
                   accept=".jpg,.jpeg,.png,.gif" required>

            <button type="submit">Upload</button>
        </form>

        <h3>Your uploaded files</h3>

        <?php
        $stmt = $conn->prepare(
            "SELECT * FROM uploads
             WHERE user_id = ?
             ORDER BY created_at DESC"
        );
        $stmt->execute([$_SESSION['user_id']]);
        $files = $stmt->fetchAll();
        ?>

        <?php if ($files): ?>
            <?php foreach ($files as $file): ?>
                <p>
                    <?= e($file['original_name']) ?>
                    <small>
                        (<?= e($file['created_at']) ?>)
                    </small>
                </p>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No files uploaded yet.</p>
        <?php endif; ?>

        <p><a href="index.php?page=logout">Logout</a></p>

    <?php endif; ?>

</div>
</body>
</html>
