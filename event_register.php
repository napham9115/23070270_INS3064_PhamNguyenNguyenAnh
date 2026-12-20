<?php
$events = [
    'WEB101' => ['title' => 'Web Lab', 'capacity' => 2, 'registered' => ['SV001']],
    'MEDIA' => ['title' => 'Media Lab', 'capacity' => 1, 'registered' => ['SV003']],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$eventCode = '';
$studentCode = '';
$status = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedEvent = $_POST['event_code'] ?? '';
    $submittedStudent = $_POST['student_code'] ?? '';

    $eventCode = is_string($submittedEvent)
        ? strtoupper(trim($submittedEvent))
        : '';
    $studentCode = is_string($submittedStudent)
        ? strtoupper(trim($submittedStudent))
        : '';

    if (
        !array_key_exists($eventCode, $events)
        || preg_match('/^SV[0-9]{3}$/D', $studentCode) !== 1
    ) {
        $status = 'INVALID';
    } elseif (in_array($studentCode, $events[$eventCode]['registered'], true)) {
        $status = 'DUPLICATE';
    } elseif (
        count($events[$eventCode]['registered']) >= $events[$eventCode]['capacity']
    ) {
        $status = 'FULL';
    } else {
        $events[$eventCode]['registered'][] = $studentCode;
        $status = 'ACCEPTED';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration</title>
</head>
<body>
    <h1>Event Registration</h1>

    <form method="post">
        <p>
            <label for="event_code">Event code</label>
            <input id="event_code" name="event_code" type="text"
                   value="<?= e($eventCode) ?>" required>
        </p>
        <p>
            <label for="student_code">Student code</label>
            <input id="student_code" name="student_code" type="text"
                   value="<?= e($studentCode) ?>" required>
        </p>
        <button type="submit">Register</button>
    </form>

    <?php if ($status !== null): ?>
        <p>
            <strong><?= e($status) ?></strong>
            <?php if (array_key_exists($eventCode, $events)): ?>
                &middot;
                <?= count($events[$eventCode]['registered']) ?>/<?= $events[$eventCode]['capacity'] ?>
            <?php endif; ?>
        </p>
    <?php endif; ?>
</body>
</html>
