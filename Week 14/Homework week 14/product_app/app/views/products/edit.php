<div class="page-heading"><h1>Edit Product</h1></div>
<div class="card">
    <form method="post" action="<?php echo e(routeUrl('/products/update', ['id' => $product['id']])); ?>" enctype="multipart/form-data">
        <?php echo \App\Core\Csrf::field(); ?>
        <div class="form-grid">
            <div class="field"><label for="name">Name *</label><input id="name" name="name" value="<?php echo e($values['name']); ?>" maxlength="200"><span class="error-text"><?php echo e($errors['name'] ?? ''); ?></span></div>
            <div class="field"><label for="price">Price *</label><input id="price" name="price" type="number" step="0.01" min="0" value="<?php echo e((string) $values['price']); ?>"><span class="error-text"><?php echo e($errors['price'] ?? ''); ?></span></div>
            <div class="field full"><label for="description">Description</label><textarea id="description" name="description"><?php echo e((string) ($values['description'] ?? '')); ?></textarea><span class="error-text"><?php echo e($errors['description'] ?? ''); ?></span></div>
            <div class="field"><label for="category_id">Category</label><select id="category_id" name="category_id"><option value="">Uncategorized</option><?php foreach ($categories as $category): ?><option value="<?php echo e((string) $category['id']); ?>" <?php echo (string) ($values['category_id'] ?? '') === (string) $category['id'] ? 'selected' : ''; ?>><?php echo e($category['name']); ?></option><?php endforeach; ?></select><span class="error-text"><?php echo e($errors['category_id'] ?? ''); ?></span></div>
            <div class="field"><label for="image">Replace image (optional)</label><input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif"><span class="error-text"><?php echo e($errors['image'] ?? ''); ?></span><?php if (!empty($product['image'])): ?><img class="product-thumb" src="<?php echo e($product['image']); ?>" alt="Current image"><?php endif; ?></div>
        </div>
        <div class="actions"><button class="btn btn-primary" type="submit">Update</button><a class="btn" href="<?php echo e(routeUrl('/')); ?>">Cancel</a></div>
    </form>
</div>
