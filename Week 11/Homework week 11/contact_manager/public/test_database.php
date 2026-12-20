<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$databaseConfig = require $root . '/config/database.php';

spl_autoload_register(function (string $class) use ($root): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = $root . '/app/' . $relative . '.php';

    if (is_file($file)) {
        require $file;
    }
});

function testDatabase(array $databaseConfig): void
{
    echo "<h2>Database Singleton Test</h2>";

    try {
        $firstInstance = App\Core\Database::getInstance($databaseConfig);
        $secondInstance = App\Core\Database::getInstance();

        if ($firstInstance !== $secondInstance) {
            throw new RuntimeException('Singleton test failed: instances are different.');
        }

        $pdo = $firstInstance->getConnection();

        $serverVersion = $pdo->query('SELECT VERSION()')->fetchColumn();
        $contactCount = $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();

        echo "<p style='color: green;'>PASS: Database connection was successful.</p>";
        echo "<p><strong>Singleton:</strong> Both getInstance() calls returned the same object.</p>";
        echo "<p><strong>PDO class:</strong> " . get_class($pdo) . "</p>";
        echo "<p><strong>MySQL version:</strong> " . htmlspecialchars((string) $serverVersion) . "</p>";
        echo "<p><strong>Contact count:</strong> " . (int) $contactCount . "</p>";
    } catch (Throwable $exception) {
        http_response_code(500);
        echo "<p style='color: red;'>FAIL: " .
            htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') .
            "</p>";
    }
}

echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">';
echo '<title>Database Test</title></head><body>';
testDatabase($databaseConfig);
echo '</body></html>';
