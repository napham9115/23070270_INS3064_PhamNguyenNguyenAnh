<section class="page-head">
    <div>
        <h1 class="page-title">Contacts</h1>
        <p class="page-subtitle">
            Total contacts: <strong><?php echo (int) $totalContacts; ?></strong>
            <?php if ($search !== ''): ?>
                &middot; Showing <strong><?php echo count($contacts); ?></strong> result<?php echo count($contacts) === 1 ? '' : 's'; ?>
                for &ldquo;<em><?php echo e($search); ?></em>&rdquo;
            <?php endif; ?>
        </p>
    </div>
    <a href="<?php echo e(routeUrl('/create')); ?>" class="btn btn-primary">+ Add New Contact</a>
</section>

<form class="search-bar" action="index.php" method="get">
    <input type="hidden" name="route" value="/">
    <input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Search by name or email..." aria-label="Search contacts">
    <?php if ($sort !== 'name' || $direction !== 'ASC'): ?>
        <input type="hidden" name="sort" value="<?php echo e($sort); ?>">
        <input type="hidden" name="dir" value="<?php echo strtolower($direction); ?>">
    <?php endif; ?>
    <button type="submit" class="btn btn-secondary">Search</button>
    <?php if ($search !== '' || $sort !== 'name' || $direction !== 'ASC'): ?>
        <a href="<?php echo e(routeUrl('/')); ?>" class="btn btn-link">Reset</a>
    <?php endif; ?>
</form>

<section class="table-wrap">
    <table class="contacts-table">
        <thead>
        <tr>
            <?php foreach (['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'group_name' => 'Group', 'created_at' => 'Created At'] as $column => $label): ?>
                <th>
                    <a href="<?php echo e(routeUrl('/', [
                        'search' => $search,
                        'sort' => $column,
                        'dir' => $sort === $column ? $nextDirection : 'asc',
                    ])); ?>">
                        <?php echo e($label); ?>
                        <?php if ($sort === $column): ?><span class="arrow"><?php echo $direction === 'ASC' ? '&#9650;' : '&#9660;'; ?></span><?php endif; ?>
                    </a>
                </th>
            <?php endforeach; ?>
            <th class="col-actions">Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if (count($contacts) === 0): ?>
            <tr class="empty-row"><td colspan="6"><?php echo $search !== '' ? 'No contacts match &ldquo;' . e($search) . '&rdquo;.' : 'No contacts yet. Click &ldquo;Add New Contact&rdquo; to create the first one.'; ?></td></tr>
        <?php else: ?>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td class="cell-name"><?php echo e($contact['name']); ?></td>
                    <td><a class="mailto" href="mailto:<?php echo e($contact['email']); ?>"><?php echo e($contact['email']); ?></a></td>
                    <td><?php echo $contact['phone'] !== null && $contact['phone'] !== '' ? e($contact['phone']) : '<span class="muted">&mdash;</span>'; ?></td>
                    <td><span class="badge badge-<?php echo e(strtolower(str_replace(' ', '-', $contact['group_name']))); ?>"><?php echo e($contact['group_name']); ?></span></td>
                    <td class="cell-date"><?php echo e($contact['created_at']); ?></td>
                    <td class="col-actions">
                        <a class="action-link" href="<?php echo e(routeUrl('/edit', ['id' => (int) $contact['id']])); ?>">Edit</a>
                        <span class="sep">|</span>
                        <a class="action-link action-delete" href="<?php echo e(routeUrl('/delete', ['id' => (int) $contact['id']])); ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>
