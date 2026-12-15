<?php
/**
 * Contact Manager - Homework 10 (INS3064)
 * header.php : common page opening, navigation bar and flash message area.
 * Set $pageTitle before including this file.
 */

require_once __DIR__ . '/config.php';

$pageTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle : 'Contact Manager';
$flash     = take_flash();
$script    = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> &middot; Contact Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark">C</span>
            <span>Contact Manager</span>
        </a>
        <nav class="main-nav">
            <a href="index.php" class="<?php echo $script === 'index.php' ? 'is-active' : ''; ?>">All contacts</a>
            <a href="add.php" class="<?php echo $script === 'add.php' ? 'is-active' : ''; ?>">Add contact</a>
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
