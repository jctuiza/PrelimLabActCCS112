<?php
// Start session once so success/error messages work on both pages.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// MySQL settings.
$host = "127.0.0.1";
$port = "3306";
$dbname = "task_event_manager";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die(
        "<h2>Database connection failed</h2>" .
        "<p>Check the MySQL username/password in <code>db.php</code>, " .
        "make sure MySQL is running, and import <code>database/project.sql</code>.</p>"
    );
}

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>
