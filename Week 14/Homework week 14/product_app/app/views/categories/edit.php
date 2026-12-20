<div class="page-heading"><h1>Edit Category</h1></div>
<div class="card">
    <form method="post" action="<?php echo e(routeUrl('/categories/update', ['id' => $category['id']])); ?>">
        <?php echo \App\Core\Csrf::field(); ?>
        <div class="field"><label for="name">Name *</label><input id="name" name="name" value="<?php echo e($values['name']); ?>" maxlength="100"><span class="error-text"><?php echo e($errors['name'] ?? ''); ?></span></div>
        <div class="field"><label for="description">Description</label><textarea id="description" name="description"><?php echo e($values['description'] ?? ''); ?></textarea><span class="error-text"><?php echo e($errors['description'] ?? ''); ?></span></div>
        <div class="actions"><button class="btn btn-primary" type="submit">Update</button><a class="btn" href="<?php echo e(routeUrl('/categories')); ?>">Cancel</a></div>
    </form>
</div>
