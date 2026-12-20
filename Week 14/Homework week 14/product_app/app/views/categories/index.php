<div class="page-heading">
    <h1>Categories</h1>
    <a class="btn btn-primary" href="<?php echo e(routeUrl('/categories/create')); ?>">Add Category</a>
</div>
<div class="card table-wrap">
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Created</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($categories === []): ?>
            <tr><td colspan="5">No categories found.</td></tr>
        <?php endif; ?>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?php echo e((string) $category['id']); ?></td>
                <td><?php echo e($category['name']); ?></td>
                <td><?php echo e((string) ($category['description'] ?? '')); ?></td>
                <td><?php echo e((string) $category['created_at']); ?></td>
                <td class="actions">
                    <a class="btn btn-small" href="<?php echo e(routeUrl('/categories/edit', ['id' => $category['id']])); ?>">Edit</a>
                    <form class="inline-form" method="post" action="<?php echo e(routeUrl('/categories/delete', ['id' => $category['id']])); ?>" onsubmit="return confirm('Delete this category?');">
                        <?php echo \App\Core\Csrf::field(); ?>
                        <button class="btn btn-danger btn-small" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
