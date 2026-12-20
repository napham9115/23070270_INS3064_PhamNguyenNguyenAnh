<?php
$flash = null;
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
$activeRoute = (string) ($_GET['route'] ?? '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> &middot; Contact Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?php echo e(routeUrl('/')); ?>">
            <span class="brand-mark">C</span>
            <span>Contact Manager</span>
        </a>
        <nav class="main-nav">
            <a class="<?php echo $activeRoute === '/' || $activeRoute === '' ? 'is-active' : ''; ?>" href="<?php echo e(routeUrl('/')); ?>">All contacts</a>
            <a class="<?php echo $activeRoute === '/create' ? 'is-active' : ''; ?>" href="<?php echo e(routeUrl('/create')); ?>">Add contact</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash !== null): ?>
    <div class="flash flash-<?php echo e($flash['type']); ?>">
        <span class="flash-icon"><?php echo $flash['type'] === 'success' ? '&#10003;' : '!'; ?></span>
        <?php echo e($flash['message']); ?>
    </div>
<?php endif; ?>
<?php require $viewFile; ?>
</main>
<footer class="site-footer">
    <div class="container">
        <p>Contact Manager &middot; INS3064 Homework 11 &middot; PHP + MySQL with PDO prepared statements.</p>
    </div>
</footer>
</body>
</html>
