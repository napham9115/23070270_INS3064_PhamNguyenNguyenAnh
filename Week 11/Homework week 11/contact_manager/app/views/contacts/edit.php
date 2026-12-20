<section class="page-head">
    <div>
        <h1 class="page-title">Edit Contact</h1>
        <p class="page-subtitle">Editing contact #<?php echo (int) $id; ?> &middot; created <?php echo e($contact['created_at']); ?></p>
    </div>
    <a href="<?php echo e(routeUrl('/delete', ['id' => (int) $id])); ?>" class="btn btn-danger-ghost">Delete this contact</a>
</section>
<?php
$action = routeUrl('/update', ['id' => (int) $id]);
$submitLabel = 'Update Contact';
$hiddenId = $id;
require dirname(__DIR__) . '/partials/contact_form.php';
?>
