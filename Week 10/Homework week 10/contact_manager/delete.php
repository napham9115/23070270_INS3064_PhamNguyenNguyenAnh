<?php
/**
 * Contact Manager - Homework 10 (INS3064)
 * delete.php : DELETE operation.
 * GET  -> shows the contact details and a confirmation question.
 * POST -> performs the deletion, so a link crawler can never remove data.
 */

require_once __DIR__ . '/config.php';

$rawId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($rawId === false || $rawId === null) {
    $rawId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
$id = ($rawId !== false && $rawId !== null && $rawId > 0) ? (int) $rawId : null;

$contact = $id === null ? null : find_contact($id);

// ---- The real deletion only happens on POST ---------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($contact === null) {
        set_flash('That contact no longer exists. The list has been refreshed.', 'warning');
    } else {
        $stmt = db()->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        set_flash('Contact "' . $contact['name'] . '" has been deleted.', 'success');
    }

    header('Location: index.php');
    exit;
}

$pageTitle = $contact === null ? 'Contact Not Found' : 'Delete Contact';
require __DIR__ . '/header.php';
?>

<?php if ($contact === null): ?>

<section class="notice-panel">
    <h1 class="page-title">Contact not found</h1>
    <p class="page-subtitle">
        <?php echo $id === null ? 'A valid contact id is required.' : 'No contact exists with id ' . (int) $id . '.'; ?>
    </p>
    <a href="index.php" class="btn btn-primary">Back to all contacts</a>
</section>

<?php else: ?>

<section class="confirm-panel">
    <h1 class="page-title confirm-title">Delete this contact?</h1>
    <p class="page-subtitle">Are you sure you want to delete this contact? This action cannot be undone.</p>

    <dl class="detail-list">
        <dt>Name</dt><dd><?php echo e($contact['name']); ?></dd>
        <dt>Email</dt><dd><?php echo e($contact['email']); ?></dd>
        <dt>Phone</dt><dd><?php echo $contact['phone'] !== null && $contact['phone'] !== '' ? e($contact['phone']) : '&mdash;'; ?></dd>
        <dt>Group</dt><dd><?php echo e($contact['group_name']); ?></dd>
        <dt>Notes</dt><dd><?php echo $contact['notes'] !== null && $contact['notes'] !== '' ? nl2br(e($contact['notes'])) : '&mdash;'; ?></dd>
        <dt>Created</dt><dd><?php echo e($contact['created_at']); ?></dd>
    </dl>

    <form action="delete.php" method="post" class="form-actions">
        <input type="hidden" name="id" value="<?php echo (int) $contact['id']; ?>">
        <input type="hidden" name="confirm" value="1">
        <button type="submit" class="btn btn-danger">Yes, delete this contact</button>
        <a href="index.php" class="btn btn-secondary">Cancel, keep it</a>
    </form>
</section>

<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
