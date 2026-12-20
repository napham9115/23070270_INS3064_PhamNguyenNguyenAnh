<section class="page-head">
    <div>
        <h1 class="page-title">Add New Contact</h1>
        <p class="page-subtitle">Fields marked <span class="required">*</span> are required.</p>
    </div>
    <a href="<?php echo e(routeUrl('/')); ?>" class="btn btn-link">&larr; Back to list</a>
</section>
<?php
$action = routeUrl('/store');
$submitLabel = 'Save Contact';
$hiddenId = null;
require dirname(__DIR__) . '/partials/contact_form.php';
?>
