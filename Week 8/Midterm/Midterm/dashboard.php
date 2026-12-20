<?php
// Include the database connection file
require_once __DIR__ . '/db.php';

// Function to safely display data and prevent XSS attacks
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Initialize variables for error messages, success messages and edit records
$error = '';
$success = '';
$editRecord = null;

// Check if the form is submitted using the POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get the requested action from the form
    $action = $_POST['action'] ?? '';

    // Handle adding a new document type or updating an existing one
    if ($action === 'save') {

        // Get form data and remove unnecessary spaces
        $id = $_POST['id'] ?? '';
        $typeCode = strtoupper(trim($_POST['type_code'] ?? ''));
        $name = trim($_POST['name'] ?? '');
        $estimatedDays = $_POST['estimated_days'] ?? '';
        $isActive = $_POST['is_active'] ?? 'active';
        $templatePath = trim($_POST['template_file_path'] ?? '');

        // Validate required fields
        if ($typeCode === '' || $name === '' || $estimatedDays === '') {
            $error = 'Please fill in all required fields.';

        // Validate type code format: letters, numbers, underscores and hyphens
        } elseif (!preg_match('/^[A-Z0-9_-]{1,20}$/', $typeCode)) {
            $error = 'Type code must contain only letters, numbers, underscores or hyphens (maximum 20 characters).';

        // Check that estimated days is a positive integer
        } elseif (filter_var($estimatedDays, FILTER_VALIDATE_INT) === false || (int)$estimatedDays < 1) {
            $error = 'Estimated days must be a positive whole number.';

        // Allow only active or inactive status
        } elseif (!in_array($isActive, ['active', 'inactive'], true)) {
            $error = 'Invalid status.';

        // Check the maximum length of the document name and template URL
        } elseif (mb_strlen($name) > 100 || mb_strlen($templatePath) > 255) {
            $error = 'Name or template URL exceeds the allowed length.';

        } else {
            try {

                // Check whether an ID exists to determine UPDATE or INSERT
                if ($id !== '') {

                    // Prepare an UPDATE statement to modify an existing document type
                    // WHERE limits the update to the selected record
                    $stmt = $pdo->prepare(
                        "UPDATE document_types
                         SET type_code = ?, name = ?, estimated_days = ?,
                             is_active = ?, template_file_path = ?
                         WHERE id = ?"
                    );

                    // Execute the prepared statement with form values
                    $stmt->execute([$typeCode, $name, (int)$estimatedDays, $isActive,
                        $templatePath !== '' ? $templatePath : null, (int)$id]);

                    // Set a success message after updating
                    $success = 'Document type updated successfully.';

                } else {

                    // Prepare an INSERT statement to add a new document type
                    $stmt = $pdo->prepare(
                        "INSERT INTO document_types
                         (type_code, name, estimated_days, is_active, template_file_path)
                         VALUES (?, ?, ?, ?, ?)"
                    );

                    // Execute the prepared statement with new document type data
                    $stmt->execute([$typeCode, $name, (int)$estimatedDays, $isActive,
                        $templatePath !== '' ? $templatePath : null]);

                    // Set a success message after inserting
                    $success = 'Document type added successfully.';
                }

            // Catch database errors during INSERT or UPDATE
            } catch (PDOException $ex) {

                // Handle duplicate values or database constraint violations
                $error = $ex->getCode() === '23000'
                    ? 'This type code already exists or the record violates a database relationship.'
                    : 'Unable to save the record.';
            }
        }

    // Handle deleting a document type
    } elseif ($action === 'delete') {

        // Get and validate the record ID from the POST request
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $error = 'Invalid record ID.';

        } else {
            try {

                // Prepare a DELETE statement for the selected document type
                $stmt = $pdo->prepare("DELETE FROM document_types WHERE id = ?");

                // Execute the DELETE statement using the selected ID
                $stmt->execute([$id]);

                // Check whether a record was deleted
                $success = $stmt->rowCount() ? 'Document type deleted successfully.' : 'Record not found.';

            // Catch errors when a document type cannot be deleted
            } catch (PDOException $ex) {
                $error = 'This document type cannot be deleted because it is referenced by an existing request.';
            }
        }
    }
}

// Check whether the user selected a record for editing through the URL
if (isset($_GET['edit'])) {

    // Get and validate the ID from the URL
    $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if ($editId) {

        // Retrieve the selected document type from the database
        $stmt = $pdo->prepare("SELECT * FROM document_types WHERE id = ?");
        $stmt->execute([$editId]);

        // Fetch the selected record for the edit form
        $editRecord = $stmt->fetch();
    }
}

// Retrieve all document types and sort them by ID
$documentTypes = $pdo->query("SELECT * FROM document_types ORDER BY id")->fetchAll();

// QUERY 1: Retrieve requests with their corresponding document type information
// INNER JOIN returns only records that have matching type codes in both tables
$query1 = $pdo->query(
    "SELECT dr.request_code, dr.purpose, dr.copies_count, dr.status,
            dt.type_code, dt.name AS document_name
     FROM document_requests dr
     INNER JOIN document_types dt ON dr.type_code = dt.type_code
     ORDER BY dr.request_code"
)->fetchAll();

// QUERY 2: Count the number of requests for each document type
// LEFT JOIN keeps all document types, including those without any requests
// COUNT ignores NULL request codes, so document types with no requests have a count of 0
$query2 = $pdo->query(
    "SELECT dt.type_code, dt.name AS document_name,
            COUNT(dr.request_code) AS total_requests
     FROM document_types dt
     LEFT JOIN document_requests dr ON dt.type_code = dr.type_code
     GROUP BY dt.type_code, dt.name
     ORDER BY dt.type_code"
)->fetchAll();

// QUERY 3: Summarize the number of requests and copies for each status
// GROUP BY creates a group for each request status
// COUNT calculates the number of requests and SUM calculates the total copies
// HAVING filters groups that contain at least two requests
$query3 = $pdo->query(
    "SELECT status, COUNT(request_code) AS total_requests,
            SUM(copies_count) AS total_copies
     FROM document_requests
     GROUP BY status
     HAVING COUNT(request_code) >= 2
     ORDER BY total_requests DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Certificate Request System</title>

<style>
/* Set the general page layout and text appearance */
body{font-family:Arial,sans-serif;background:#f4f6f9;color:#222;margin:0;padding:24px}

/* Center the main content and limit its maximum width */
main{max-width:1200px;margin:auto}

/* Style each content section */
section{background:#fff;padding:20px;margin:20px 0;border-radius:8px}

/* Set heading colors */
h1,h2{color:#203354}

/* Arrange form fields in a responsive grid */
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px}

/* Style form labels and input fields */
label{display:block;font-weight:bold;margin:10px 0 6px}
input,select{width:100%;padding:9px;border:1px solid #ccd2dc;border-radius:4px;box-sizing:border-box}

/* Style buttons and links */
button,.btn{display:inline-block;padding:9px 13px;border:0;border-radius:4px;background:#2457a6;color:white;text-decoration:none;cursor:pointer}

/* Set different colors for delete and cancel buttons */
.delete{background:#b42318}
.cancel{background:#667085}

/* Allow tables to scroll horizontally on smaller screens */
.table-wrap{overflow-x:auto}

/* Set table layout and cell appearance */
table{border-collapse:collapse;width:100%;margin-top:12px}
th,td{border:1px solid #ddd;padding:9px;text-align:left;vertical-align:top}
th{background:#edf1f7}

/* Style error and success messages */
.msg{padding:12px;margin:12px 0;border-radius:4px}
.error{background:#fee4e2;color:#912018}
.success{background:#dcfae6;color:#05603a}

/* Arrange action buttons in a row */
.actions{display:flex;gap:6px;align-items:center}
.actions form{margin:0}

/* Style secondary text */
.muted{color:#667085}
</style>
</head>

<body>
<main>

<!-- Main page heading and description -->
<h1>Certificate Request System</h1>
<p class="muted">Manage document types and review request statistics.</p>

<!-- Display error or success messages when available -->
<?php if ($error): ?><div class="msg error"><?= e($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="msg success"><?= e($success) ?></div><?php endif; ?>

<!-- FORM: Add a new document type or edit an existing one -->
<section>
<h2><?= $editRecord ? 'Edit Document Type' : 'Add New Document Type' ?></h2>

<form method="post" action="dashboard.php">

<!-- Hidden fields identify the requested action and record ID -->
<input type="hidden" name="action" value="save">
<input type="hidden" name="id" value="<?= e($editRecord['id'] ?? '') ?>">

<div class="grid">

<!-- Input field for document type code -->
<div><label>Type Code *</label><input name="type_code" maxlength="20" required value="<?= e($editRecord['type_code'] ?? '') ?>"></div>

<!-- Input field for document name -->
<div><label>Document Name *</label><input name="name" maxlength="100" required value="<?= e($editRecord['name'] ?? '') ?>"></div>

<!-- Input field for estimated processing days -->
<div><label>Estimated Days *</label><input type="number" name="estimated_days" min="1" required value="<?= e($editRecord['estimated_days'] ?? '') ?>"></div>

<!-- Dropdown list for document type status -->
<div><label>Status</label><select name="is_active">
<option value="active" <?= (($editRecord['is_active'] ?? 'active') === 'active') ? 'selected' : '' ?>>Active</option>
<option value="inactive" <?= (($editRecord['is_active'] ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive</option>
</select></div>

<!-- Input field for the template file URL -->
<div><label>Template File URL</label><input name="template_file_path" maxlength="255" value="<?= e($editRecord['template_file_path'] ?? '') ?>"></div>

</div>

<!-- Submit the form or cancel the editing operation -->
<p><button type="submit"><?= $editRecord ? 'Update' : 'Add' ?> Document Type</button>
<?php if ($editRecord): ?><a class="btn cancel" href="dashboard.php">Cancel</a><?php endif; ?></p>
</form>
</section>

<!-- CRUD TABLE: Display all document types with Edit and Delete actions -->
<section>
<h2>Document Types (CRUD)</h2>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>ID</th><th>Type Code</th><th>Name</th><th>Estimated Days</th><th>Status</th><th>Template URL</th><th>Actions</th>
</tr>
</thead>
<tbody>

<!-- Loop through all document types and display each record -->
<?php foreach ($documentTypes as $row): ?>
<tr>
<td><?= e($row['id']) ?></td>
<td><?= e($row['type_code']) ?></td>
<td><?= e($row['name']) ?></td>
<td><?= e($row['estimated_days']) ?></td>
<td><?= e($row['is_active']) ?></td>
<td><?= e($row['template_file_path']) ?></td>

<td>
<div class="actions">

<!-- Edit link sends the selected record ID through the URL -->
<a class="btn" href="dashboard.php?edit=<?= e($row['id']) ?>">Edit</a>

<!-- Delete form sends the selected record ID using POST -->
<form method="post" onsubmit="return confirm('Are you sure you want to delete this document type?')">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" value="<?= e($row['id']) ?>">
<button class="delete" type="submit">Delete</button>
</form>

</div>
</td>
</tr>
<?php endforeach; ?>

<!-- Display a message if there are no document types -->
<?php if (!$documentTypes): ?><tr><td colspan="7">No records found.</td></tr><?php endif; ?>

</tbody>
</table>
</div>
</section>

<!-- STATISTICS 1: Display request details and corresponding document names -->
<section>
<h2>Statistics 1: Requests and Document Types (INNER JOIN)</h2>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Request Code</th><th>Purpose</th><th>Copies</th><th>Status</th><th>Type Code</th><th>Document Name</th>
</tr>
</thead>
<tbody>

<!-- Loop through the results returned by Query 1 -->
<?php foreach ($query1 as $r): ?>
<tr>
<td><?= e($r['request_code']) ?></td>
<td><?= e($r['purpose']) ?></td>
<td><?= e($r['copies_count']) ?></td>
<td><?= e($r['status']) ?></td>
<td><?= e($r['type_code']) ?></td>
<td><?= e($r['document_name']) ?></td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</section>

<!-- STATISTICS 2: Display the number of requests for each document type -->
<section>
<h2>Statistics 2: Requests per Document Type (LEFT JOIN)</h2>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Type Code</th><th>Document Name</th><th>Total Requests</th>
</tr>
</thead>
<tbody>

<!-- Loop through the results returned by Query 2 -->
<?php foreach ($query2 as $r): ?>
<tr>
<td><?= e($r['type_code']) ?></td>
<td><?= e($r['document_name']) ?></td>
<td><?= e($r['total_requests']) ?></td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</section>

<!-- STATISTICS 3: Display request totals grouped by status -->
<section>
<h2>Statistics 3: Request Summary by Status (GROUP BY and HAVING)</h2>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Status</th><th>Total Requests</th><th>Total Copies</th>
</tr>
</thead>
<tbody>

<!-- Loop through the results returned by Query 3 -->
<?php foreach ($query3 as $r): ?>
<tr>
<td><?= e($r['status']) ?></td>
<td><?= e($r['total_requests']) ?></td>
<td><?= e($r['total_copies']) ?></td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</section>

</main>
</body>
</html>