<div class="page-heading">
    <h1>Products <small>(<?php echo e((string) $total); ?>)</small></h1>
    <a class="btn btn-primary" href="<?php echo e(routeUrl('/products/create')); ?>">Add Product</a>
</div>
<form class="card filters" method="get" action="index.php">
    <input type="hidden" name="route" value="/">
    <input type="text" name="search" placeholder="Search by product name..." value="<?php echo e($search); ?>">
    <select name="category_id">
        <option value="0">All categories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?php echo e((string) $category['id']); ?>" <?php echo $categoryId === (int) $category['id'] ? 'selected' : ''; ?>><?php echo e($category['name']); ?></option>
        <?php endforeach; ?>
    </select>
    <div class="actions"><button class="btn btn-primary" type="submit">Search</button><a class="btn" href="<?php echo e(routeUrl('/')); ?>">Reset</a></div>
</form>
<div class="card table-wrap">
    <table>
        <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($products === []): ?>
            <tr><td colspan="5">No products found.</td></tr>
        <?php endif; ?>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?php if (!empty($product['image'])): ?><img class="product-thumb" src="<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>"><?php else: ?>No image<?php endif; ?></td>
                <td><a href="<?php echo e(routeUrl('/products/show', ['id' => $product['id']])); ?>"><?php echo e($product['name']); ?></a></td>
                <td><?php echo e((string) ($product['category_name'] ?? 'Uncategorized')); ?></td>
                <td>$<?php echo e(number_format((float) $product['price'], 2)); ?></td>
                <td class="actions">
                    <a class="btn btn-small" href="<?php echo e(routeUrl('/products/edit', ['id' => $product['id']])); ?>">Edit</a>
                    <form class="inline-form" method="post" action="<?php echo e(routeUrl('/products/delete', ['id' => $product['id']])); ?>" onsubmit="return confirm('Delete this product?');"><?php echo \App\Core\Csrf::field(); ?><button class="btn btn-danger btn-small" type="submit">Delete</button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if ($totalPages > 1): ?>
<ul class="pagination">
    <?php $query = ['route' => '/', 'search' => $search, 'category_id' => $categoryId]; ?>
    <li class="<?php echo $page <= 1 ? 'disabled' : ''; ?>"><?php if ($page <= 1): ?><span>Previous</span><?php else: ?><a href="?<?php echo e(http_build_query(array_merge($query, ['page' => $page - 1]))); ?>">Previous</a><?php endif; ?></li>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="<?php echo $i === $page ? 'active' : ''; ?>"><span><?php if ($i === $page): ?><?php echo e((string) $i); ?><?php else: ?><a href="?<?php echo e(http_build_query(array_merge($query, ['page' => $i]))); ?>"><?php echo e((string) $i); ?></a><?php endif; ?></span></li>
    <?php endfor; ?>
    <li class="<?php echo $page >= $totalPages ? 'disabled' : ''; ?>"><?php if ($page >= $totalPages): ?><span>Next</span><?php else: ?><a href="?<?php echo e(http_build_query(array_merge($query, ['page' => $page + 1]))); ?>">Next</a><?php endif; ?></li>
</ul>
<?php endif; ?>
