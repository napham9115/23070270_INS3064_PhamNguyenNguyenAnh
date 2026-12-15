<?php
/**
 * Contact Manager - Homework 10 (INS3064)
 * index.php : READ operation. Lists all contacts with search and sorting.
 */

require_once __DIR__ . '/config.php';

$pdo = db();

// ---- Search term (kept in the input after submit) ---------------------
$search = trim((string) (filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW) ?? ''));

// ---- Sorting: only whitelisted columns are accepted -------------------
$rawSort = (string) (filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW) ?? '');
$sort    = in_array($rawSort, SORTABLE_COLUMNS, true) ? $rawSort : 'name';
$dir     = strtolower((string) (filter_input(INPUT_GET, 'dir', FILTER_UNSAFE_RAW) ?? '')) === 'desc' ? 'DESC' : 'ASC';
$nextDir = $dir === 'ASC' ? 'desc' : 'asc';

// ---- Query (all user values go through placeholders) ------------------
$where  = '';
$params = [];

if ($search !== '') {
    // Two distinct placeholders: a repeated named parameter is not portable
    // when PDO_ATTR_EMULATE_PREPARES is off.
    $where = ' WHERE name LIKE :name_search OR email LIKE :email_search';
    $params = [
        'name_search'  => '%' . $search . '%',
        'email_search' => '%' . $search . '%',
    ];
}

// $sort/$dir come from the whitelist above, never straight from the query string.
$sql = 'SELECT id, name, email, phone, group_name, created_at
        FROM contacts' . $where .
        ' ORDER BY `' . $sort . '` ' . $dir . ', id ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

// ---- Totals -----------------------------------------------------------
$totalStmt = $pdo->query('SELECT COUNT(*) FROM contacts');
$totalContacts = (int) $totalStmt->fetchColumn();

$pageTitle = 'All Contacts';
require __DIR__ . '/header.php';
?>

<section class="page-head">
    <div>
        <h1 class="page-title">Contacts</h1>
        <p class="page-subtitle">
            Total contacts: <strong><?php echo $totalContacts; ?></strong>
            <?php if ($search !== ''): ?>
                &middot; Showing <strong><?php echo count($contacts); ?></strong> result<?php echo count($contacts) === 1 ? '' : 's'; ?>
                for &ldquo;<em><?php echo e($search); ?></em>&rdquo;
                <a class="clear-link" href="index.php<?php echo $sort !== 'name' ? '?sort=' . e($sort) . '&amp;dir=' . e($nextDir) : ''; ?>">Clear search</a>
            <?php endif; ?>
        </p>
    </div>
    <a href="add.php" class="btn btn-primary">+ Add New Contact</a>
</section>

<form class="search-bar" action="index.php" method="get">
    <input type="search" name="search" value="<?php echo e($search); ?>"
           placeholder="Search by name or email..." aria-label="Search contacts">
    <?php if ($sort !== 'name' || $dir !== 'ASC'): ?>
        <input type="hidden" name="sort" value="<?php echo e($sort); ?>">
        <input type="hidden" name="dir" value="<?php echo strtolower($dir); ?>">
    <?php endif; ?>
    <button type="submit" class="btn btn-secondary">Search</button>
    <?php if ($search !== '' || $sort !== 'name' || $dir !== 'ASC'): ?>
        <a href="index.php" class="btn btn-link">Reset</a>
    <?php endif; ?>
</form>

<section class="table-wrap">
    <table class="contacts-table">
        <thead>
        <tr>
            <th>
                <a href="<?php echo e(url_with(['sort' => 'name', 'dir' => $sort === 'name' ? $nextDir : 'asc'])); ?>">
                    Name<?php if ($sort === 'name'): ?><span class="arrow"><?php echo $dir === 'ASC' ? '&#9650;' : '&#9660;'; ?></span><?php endif; ?>
                </a>
            </th>
            <th>
                <a href="<?php echo e(url_with(['sort' => 'email', 'dir' => $sort === 'email' ? $nextDir : 'asc'])); ?>">
                    Email<?php if ($sort === 'email'): ?><span class="arrow"><?php echo $dir === 'ASC' ? '&#9650;' : '&#9660;'; ?></span><?php endif; ?>
                </a>
            </th>
            <th>
                <a href="<?php echo e(url_with(['sort' => 'phone', 'dir' => $sort === 'phone' ? $nextDir : 'asc'])); ?>">
                    Phone<?php if ($sort === 'phone'): ?><span class="arrow"><?php echo $dir === 'ASC' ? '&#9650;' : '&#9660;'; ?></span><?php endif; ?>
                </a>
            </th>
            <th>
                <a href="<?php echo e(url_with(['sort' => 'group_name', 'dir' => $sort === 'group_name' ? $nextDir : 'asc'])); ?>">
                    Group<?php if ($sort === 'group_name'): ?><span class="arrow"><?php echo $dir === 'ASC' ? '&#9650;' : '&#9660;'; ?></span><?php endif; ?>
                </a>
            </th>
            <th>
                <a href="<?php echo e(url_with(['sort' => 'created_at', 'dir' => $sort === 'created_at' ? $nextDir : 'asc'])); ?>">
                    Created At<?php if ($sort === 'created_at'): ?><span class="arrow"><?php echo $dir === 'ASC' ? '&#9650;' : '&#9660;'; ?></span><?php endif; ?>
                </a>
            </th>
            <th class="col-actions">Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if (count($contacts) === 0): ?>
            <tr class="empty-row">
                <td colspan="6">
                    <?php if ($search !== ''): ?>
                        No contacts match &ldquo;<?php echo e($search); ?>&rdquo;.
                    <?php else: ?>
                        No contacts yet. Click &ldquo;Add New Contact&rdquo; to create the first one.
                    <?php endif; ?>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td class="cell-name"><?php echo e($contact['name']); ?></td>
                    <td><a class="mailto" href="mailto:<?php echo e($contact['email']); ?>"><?php echo e($contact['email']); ?></a></td>
                    <td><?php echo $contact['phone'] !== null && $contact['phone'] !== '' ? e($contact['phone']) : '<span class="muted">&mdash;</span>'; ?></td>
                    <td><span class="badge badge-<?php echo e(strtolower(str_replace(' ', '-', $contact['group_name']))); ?>"><?php echo e($contact['group_name']); ?></span></td>
                    <td class="cell-date"><?php echo e($contact['created_at']); ?></td>
                    <td class="col-actions">
                        <a class="action-link" href="edit.php?id=<?php echo (int) $contact['id']; ?>">Edit</a>
                        <span class="sep">|</span>
                        <a class="action-link action-delete" href="delete.php?id=<?php echo (int) $contact['id']; ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require __DIR__ . '/footer.php'; ?>
