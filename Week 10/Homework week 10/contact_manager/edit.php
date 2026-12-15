<?php
/**
 * Contact Manager - Homework 10 (INS3064)
 * edit.php : UPDATE operation. Loads a contact by id, pre-fills the form,
 *            re-validates on submit and updates with a prepared statement.
 */

require_once __DIR__ . '/config.php';

// The id arrives in the query string on GET and in a hidden field on POST.
$rawId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($rawId === false || $rawId === null) {
    $rawId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
$id = ($rawId !== false && $rawId !== null && $rawId > 0) ? (int) $rawId : null;

$contact = $id === null ? null : find_contact($id);

$errors = [];
$values = [];

if ($contact !== null) {
    // Pre-fill from the stored row.
    $values = [
        'name'       => $contact['name'],
        'email'      => $contact['email'],
        'phone'      => (string) ($contact['phone'] ?? ''),
        'group_name' => $contact['group_name'],
        'notes'      => (string) ($contact['notes'] ?? ''),
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $values = collect_contact_input();
        $errors = validate_contact($values, $id);

        if (count($errors) === 0) {
            $sql = 'UPDATE contacts
                    SET name = :name, email = :email, phone = :phone,
                        group_name = :group_name, notes = :notes
                    WHERE id = :id';
            $stmt = db()->prepare($sql);
            $stmt->execute([
                'name'       => $values['name'],
                'email'      => $values['email'],
                'phone'      => $values['phone'] === '' ? null : $values['phone'],
                'group_name' => $values['group_name'],
                'notes'      => $values['notes'] === '' ? null : $values['notes'],
                'id'         => $id,
            ]);

            set_flash('Contact "' . $values['name'] . '" updated successfully!', 'success');
            header('Location: index.php');
            exit;
        }

        set_flash('The contact was not updated. Please check the highlighted fields.', 'error');
    }
}

$pageTitle = $contact === null ? 'Contact Not Found' : 'Edit Contact';
$action    = 'edit.php?id=' . (int) $id;
$hiddenId  = $id;
$submitLabel = 'Update Contact';
require __DIR__ . '/header.php';
?>

<?php if ($contact === null): ?>

<section class="notice-panel">
    <h1 class="page-title">Contact not found</h1>
    <p class="page-subtitle">
        <?php echo $id === null ? 'A valid contact id is required.' : 'No contact exists with id ' . (int) $id . '.'; ?>
        It may have been deleted by another action.
    </p>
    <a href="index.php" class="btn btn-primary">Back to all contacts</a>
</section>

<?php else: ?>

<section class="page-head">
    <div>
        <h1 class="page-title">Edit Contact</h1>
        <p class="page-subtitle">Editing contact #<?php echo (int) $id; ?> &middot; created <?php echo e($contact['created_at']); ?></p>
    </div>
    <a href="delete.php?id=<?php echo (int) $id; ?>" class="btn btn-danger-ghost">Delete this contact</a>
</section>

<?php require __DIR__ . '/contact_form.php'; ?>

<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
