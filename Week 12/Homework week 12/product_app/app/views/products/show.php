<div class="page-heading"><h1><?php echo e($product['name']); ?></h1><div class="actions"><a class="btn" href="<?php echo e(routeUrl('/')); ?>">Back</a><a class="btn btn-primary" href="<?php echo e(routeUrl('/products/edit', ['id' => $product['id']])); ?>">Edit</a></div></div>
<div class="card product-detail">
    <div><?php if (!empty($product['image'])): ?><img class="detail-image" src="<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>"><?php else: ?><p>No image</p><?php endif; ?></div>
    <div><p><strong>Category:</strong> <?php echo e((string) ($product['category_name'] ?? 'Uncategorized')); ?></p><p><strong>Price:</strong> $<?php echo e(number_format((float) $product['price'], 2)); ?></p><p><strong>Description:</strong></p><p><?php echo nl2br(e((string) ($product['description'] ?? ''))); ?></p></div>
</div>
