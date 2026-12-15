<?php
/**
 * Contact Manager - Homework 10 (INS3064)
 * add.php : CREATE operation. Shows the empty form, validates the input
 *           server-side, inserts with a prepared statement, then redirects.
 */

require_once __DIR__ . '/config.php';

$errors = [];
$values = [
    'name'       => '',
    'email'      => '',
    'phone'      => '',
    'group_name' => 'General',
    'notes'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = collect_contact_input();
    $errors = validate_contact($values);

    if (count($errors) === 0) {
        $sql = 'INSERT INTO contacts (name, email, phone, group_name, notes)
                VALUES (:name, :email, :phone, :group_name, :notes)';
        $stmt = db()->prepare($sql);
        $stmt->execute([
            'name'       => $values['name'],
            'email'      => $values['email'],
            'phone'      => $values['phone'] === '' ? null : $values['phone'],
            'group_name' => $values['group_name'],
            'notes'      => $values['notes'] === '' ? null : $values['notes'],
        ]);

        set_flash('Contact "' . $values['name'] . '" added successfully!', 'success');
        header('Location: index.php');
        exit;
    }

    set_flash('The contact was not added. Please check the highlighted fields.', 'error');
}

$pageTitle = 'Add Contact';
$action    = 'add.php';
$submitLabel = 'Save Contact';
require __DIR__ . '/header.php';
?>

<section class="page-head">
    <div>
        <h1 class="page-title">Add New Contact</h1>
        <p class="page-subtitle">Fields marked <span class="required">*</span> are required.</p>
    </div>
    <a href="index.php" class="btn btn-link">&larr; Back to list</a>
</section>

<?php require __DIR__ . '/contact_form.php'; ?>

<?php require __DIR__ . '/footer.php'; ?>
