<tr data-product-id="<?php echo e((string) $product['id']); ?>">
    <td><?php if (!empty($product['image'])): ?><img class="product-thumb" src="<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>"><?php else: ?>No image<?php endif; ?></td>
    <td><a href="<?php echo e(routeUrl('/products/show', ['id' => $product['id']])); ?>"><?php echo e($product['name']); ?></a></td>
    <td><?php echo e((string) ($product['category_name'] ?? 'Uncategorized')); ?></td>
    <td>$<?php echo e(number_format((float) $product['price'], 2)); ?></td>
    <td class="actions">
        <a class="btn btn-small" href="<?php echo e(routeUrl('/products/edit', ['id' => $product['id']])); ?>">Edit</a>
        <form class="inline-form" method="post" action="<?php echo e(routeUrl('/products/delete', ['id' => $product['id']])); ?>" onsubmit="return confirm('Delete this product?');"><?php echo \App\Core\Csrf::field(); ?><button class="btn btn-danger btn-small" type="submit">Delete</button></form>
    </td>
</tr>
