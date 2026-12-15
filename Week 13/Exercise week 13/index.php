
<?php
session_start();
require_once __DIR__ . '/db.php';

// HELPER
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($page) {
    header("Location: index.php?page=$page");
    exit;
}

// REMEMBER ME: RESTORE LOGIN
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];

    if (preg_match('/^[a-f0-9]{64}$/', $token)) {
        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE remember_token = ?"
        );
        $stmt->execute([hash('sha256', $token)]);
        $user = $stmt->fetch();

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
        }
    }
}

// LOGOUT
if (($_GET['page'] ?? '') === 'logout') {
    if (isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare(
            "UPDATE users SET remember_token = NULL WHERE id = ?"
        );
        $stmt->execute([$_SESSION['user_id']]);
    }

    $_SESSION = [];

    setcookie('remember_token', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_destroy();
    redirect('login');
}

// CURRENT PAGE
$page = $_GET['page'] ?? 'login';
$errors = [];
$success = '';

// REGISTER
if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    $stmt = $conn->prepare(
        "SELECT id FROM users WHERE username = ? OR email = ?"
    );
    $stmt->execute([$username, $email]);

    if ($stmt->fetch()) {
        $errors[] = "Username or email already exists.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO users (username, email, password)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $username,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        ]);

        redirect('login&registered=1');
    }
}

// LOGIN
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($login === '' || $password === '') {
        $errors[] = "Please enter username and password.";
    } else {
        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE username = ? OR email = ?"
        );
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($remember) {
                $token = bin2hex(random_bytes(32));

                $stmt = $conn->prepare(
                    "UPDATE users SET remember_token = ? WHERE id = ?"
                );
                $stmt->execute([
                    hash('sha256', $token),
                    $user['id']
                ]);

                setcookie('remember_token', $token, [
                    'expires' => time() + (86400 * 30),
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            }

            redirect('dashboard');
        } else {
            $errors[] = "Invalid username or password.";
        }
    }
}

// AUTHENTICATION CHECK
$isLoggedIn = isset($_SESSION['user_id']);

if (in_array($page, ['dashboard', 'profile', 'change_password', 'admin', 'user'])) {
    if (!$isLoggedIn) {
        redirect('login');
    }
}

// ROLE-BASED ACCESS
if ($page === 'admin' && ($_SESSION['role'] ?? '') !== 'admin') {
    $page = 'unauthorized';
}

if ($page === 'user' && ($_SESSION['role'] ?? '') !== 'user') {
    $page = 'unauthorized';
}

// CHANGE PASSWORD
if ($page === 'change_password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!password_verify($current, $user['password'])) {
        $errors[] = "Current password is incorrect.";
    } elseif (strlen($new) < 6) {
        $errors[] = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "UPDATE users SET password = ?, remember_token = NULL WHERE id = ?"
        );
        $stmt->execute([
            password_hash($new, PASSWORD_DEFAULT),
            $_SESSION['user_id']
        ]);

        // Invalidate other remembered logins
        setcookie('remember_token', '', time() - 3600, '/');

        $success = "Password changed successfully.";
    }
}

// PROFILE
$currentUser = null;

if ($isLoggedIn) {
    $stmt = $conn->prepare(
        "SELECT id, username, email, role, created_at
         FROM users WHERE id = ?"
    );
    $stmt->execute([$_SESSION['user_id']]);
    $currentUser = $stmt->fetch();
}

if ($page === 'dashboard' && $isLoggedIn) {
    $page = ($_SESSION['role'] === 'admin') ? 'admin' : 'user';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentication System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Authentication System</a>

        <div>
            <?php if ($isLoggedIn): ?>
                <a href="index.php?page=dashboard" class="btn btn-light btn-sm">Dashboard</a>
                <a href="index.php?page=profile" class="btn btn-light btn-sm">Profile</a>
                <a href="index.php?page=logout" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="index.php?page=login" class="btn btn-light btn-sm">Login</a>
                <a href="index.php?page=register" class="btn btn-light btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p class="mb-1"><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">
            Registration successful! Please login.
        </div>
    <?php endif; ?>

    <?php if ($page === 'register'): ?>

        <div class="card mx-auto" style="max-width: 450px">
            <div class="card-header"><h4>Register</h4></div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required
                               value="<?= e($_POST['username'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required
                               value="<?= e($_POST['email'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password"
                               class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100">Register</button>
                </form>

                <p class="mt-3 text-center">
                    Already have an account?
                    <a href="index.php?page=login">Login</a>
                </p>
            </div>
        </div>

    <?php elseif ($page === 'login'): ?>

        <div class="card mx-auto" style="max-width: 450px">
            <div class="card-header"><h4>Login</h4></div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Username or Email</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" class="form-check-input"
                               id="remember">
                        <label for="remember" class="form-check-label">Remember me</label>
                    </div>

                    <button class="btn btn-primary w-100">Login</button>
                </form>

                <p class="mt-3 text-center">
                    Don't have an account?
                    <a href="index.php?page=register">Register</a>
                </p>
            </div>
        </div>

    <?php elseif ($page === 'admin'): ?>

        <div class="card">
            <div class="card-body">
                <h2>Admin Dashboard</h2>
                <p>Welcome, <?= e($currentUser['username']) ?>!</p>
                <p>You have administrator access.</p>
                <p>Total users:
                    <strong><?= $conn->query("SELECT COUNT(*) FROM users")->fetchColumn() ?></strong>
                </p>
                <a href="index.php?page=profile" class="btn btn-primary">My Profile</a>
            </div>
        </div>

    <?php elseif ($page === 'user'): ?>

        <div class="card">
            <div class="card-body">
                <h2>User Dashboard</h2>
                <p>Welcome, <?= e($currentUser['username']) ?>!</p>
                <p>You are logged in as a regular user.</p>
                <a href="index.php?page=profile" class="btn btn-primary">My Profile</a>
            </div>
        </div>

    <?php elseif ($page === 'profile'): ?>

        <div class="card">
            <div class="card-body">
                <h2>My Profile</h2>

                <p><strong>Username:</strong> <?= e($currentUser['username']) ?></p>
                <p><strong>Email:</strong> <?= e($currentUser['email']) ?></p>
                <p><strong>Role:</strong> <?= e($currentUser['role']) ?></p>
                <p><strong>Created:</strong> <?= e($currentUser['created_at']) ?></p>

                <a href="index.php?page=change_password"
                   class="btn btn-warning">Change Password</a>
            </div>
        </div>

    <?php elseif ($page === 'change_password'): ?>

        <div class="card mx-auto" style="max-width: 450px">
            <div class="card-header"><h4>Change Password</h4></div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Current Password</label>
                        <input type="password" name="current_password"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>New Password</label>
                        <input type="password" name="new_password"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password"
                               class="form-control" required>
                    </div>

                    <button class="btn btn-primary">Change Password</button>
                    <a href="index.php?page=profile" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>

    <?php elseif ($page === 'unauthorized'): ?>

        <div class="alert alert-danger text-center">
            <h2>403 - Unauthorized</h2>
            <p>You do not have permission to access this page.</p>
            <a href="index.php?page=dashboard" class="btn btn-primary">
                Back to Dashboard
            </a>
        </div>

    <?php else: ?>

        <div class="alert alert-warning">
            Page not found.
        </div>

    <?php endif; ?>

</div>

<footer class="text-center mt-5 py-3 bg-white">
    <p>&copy; <?= date('Y') ?> INS3064 - Authentication System</p>
</footer>

</body>
</html>
