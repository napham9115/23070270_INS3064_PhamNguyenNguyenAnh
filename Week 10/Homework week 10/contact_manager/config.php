<?php
/**
 * Contact Manager - Homework 10 (INS3064)
 * config.php : PDO connection (singleton), session bootstrap,
 *              flash-message helper and shared form validation.
 */

// ---------------------------------------------------------------
// 1. Database connection parameters
// ---------------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'contact_manager');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Returns one shared PDO instance for the whole request.
 * The connection is opened on first use only.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
    }

    return $pdo;
}

// ---------------------------------------------------------------
// 2. Application constants
// ---------------------------------------------------------------
/** Allowed values for the group_name column. */
const GROUP_OPTIONS = ['Family', 'Friends', 'Work', 'Other', 'General'];

/** Columns that may be used for sorting the list page. */
const SORTABLE_COLUMNS = ['name', 'email', 'phone', 'group_name', 'created_at'];

// ---------------------------------------------------------------
// 3. Session + flash messages
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Store a one-time message in the session.
 *
 * @param string $type success | error | warning
 */
function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type'    => in_array($type, ['success', 'error', 'warning'], true) ? $type : 'warning',
    ];
}

/**
 * Read the pending message and clear it so it is shown only once.
 */
function take_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

// ---------------------------------------------------------------
// 4. Output + input helpers
// ---------------------------------------------------------------
/** Escape a value for safe use inside HTML (prevents XSS). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Build a URL for the current page while replacing/adding query parameters. */
function url_with(array $params): string
{
    $query = array_merge($_GET, $params);
    return basename($_SERVER['SCRIPT_NAME']) . '?' . http_build_query($query);
}

/** Read and trim one POST field. */
function post_string(string $field): string
{
    $value = filter_input(INPUT_POST, $field, FILTER_UNSAFE_RAW) ?? '';

    return trim((string) $value);
}

/**
 * Collect the contact fields from the POST body into a clean array.
 */
function collect_contact_input(): array
{
    return [
        'name'       => post_string('name'),
        'email'      => post_string('email'),
        'phone'      => post_string('phone'),
        'group_name' => post_string('group_name'),
        'notes'      => post_string('notes'),
    ];
}

/**
 * Validate contact input server-side.
 *
 * @param array      $values    Normalised input from collect_contact_input().
 * @param int|string $ignoreId  Contact id allowed to keep the email (edit), '' for add.
 * @return array Errors indexed by field name. Empty array means the input is valid.
 */
function validate_contact(array $values, $ignoreId = ''): array
{
    $errors = [];

    // Name: required, max 100 characters.
    if ($values['name'] === '') {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($values['name']) > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    // Email: required + valid format + unique in the database.
    if ($values['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (mb_strlen($values['email']) > 150) {
        $errors['email'] = 'Email must be 150 characters or fewer.';
    } elseif (email_exists($values['email'], $ignoreId)) {
        $errors['email'] = 'This email is already used by another contact.';
    }

    // Phone: optional, but only phone characters are accepted.
    if ($values['phone'] !== '') {
        if (strlen($values['phone']) > 20) {
            $errors['phone'] = 'Phone must be 20 characters or fewer.';
        } elseif (preg_match('/^[0-9+()\-.\s]+$/', $values['phone']) === 0) {
            $errors['phone'] = 'Phone may only contain digits, spaces and + ( ) - .';
        }
    }

    // Group: must be one of the fixed options.
    if (!in_array($values['group_name'], GROUP_OPTIONS, true)) {
        $errors['group_name'] = 'Please choose a valid group.';
    }

    if (mb_strlen($values['notes']) > 5000) {
        $errors['notes'] = 'Notes must be 5000 characters or fewer.';
    }

    return $errors;
}

/**
 * Check the unique-email rule with a prepared statement.
 */
function email_exists(string $email, $ignoreId = ''): bool
{
    $sql = 'SELECT COUNT(*) FROM contacts WHERE email = :email';
    $params = ['email' => $email];

    if ($ignoreId !== '' && $ignoreId !== null) {
        $sql .= ' AND id <> :ignore_id';
        $params['ignore_id'] = (int) $ignoreId;
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return (int) $stmt->fetchColumn() > 0;
}

/**
 * Fetch one contact by id, or null when the id does not exist.
 */
function find_contact($id): ?array
{
    $stmt = db()->prepare('SELECT id, name, email, phone, group_name, notes, created_at, updated_at
                           FROM contacts WHERE id = :id');
    $stmt->execute(['id' => (int) $id]);
    $contact = $stmt->fetch();

    return $contact === false ? null : $contact;
}
