<?php
$flash = null;
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
$active = (string) ($_GET['route'] ?? '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(\App\Core\Csrf::token()); ?>">
    <title><?php echo e($pageTitle); ?> &middot; Product Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?php echo e(routeUrl('/')); ?>"><span class="brand-mark">P</span><span>Product Management</span></a>
        <nav class="main-nav">
            <a class="<?php echo str_starts_with($active, '/products') || $active === '/' ? 'is-active' : ''; ?>" href="<?php echo e(routeUrl('/')); ?>">Products</a>
            <a class="<?php echo str_starts_with($active, '/categories') ? 'is-active' : ''; ?>" href="<?php echo e(routeUrl('/categories')); ?>">Categories</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a class="<?php echo str_starts_with($active, '/profile') ? 'is-active' : ''; ?>" href="<?php echo e(routeUrl('/profile')); ?>">Profile</a>
                <form class="inline-form" method="post" action="<?php echo e(routeUrl('/logout')); ?>">
                    <?php echo \App\Core\Csrf::field(); ?>
                    <button class="btn btn-small" type="submit">Logout (<?php echo e((string) ($_SESSION['username'] ?? '')); ?>)</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash !== null): ?>
    <div class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
<?php endif; ?>
<?php require $viewFile; ?>
</main>
<div id="ajax-loading" class="loading-overlay" aria-hidden="true"><div class="spinner"></div></div>
<div id="notification" class="notification" role="status" aria-live="polite"></div>
<footer class="site-footer"><div class="container"><p>Product Management &middot; INS3064 Homework 15 &middot; PHP + jQuery AJAX</p></div></footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>
