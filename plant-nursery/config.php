<?php
$session_dir = __DIR__ . '/sessions';
if (!is_dir($session_dir)) {
    mkdir($session_dir, 0777, true);
}
session_save_path($session_dir);
session_start();

$db_file = __DIR__ . '/database.sqlite';

try {
    // Connect to SQLite database file
    $pdo = new PDO("sqlite:" . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Initial setup: create tables if they don't exist
    // Check if a specific table exists to determine if we need to run schema
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='admins'");
    if (!$stmt->fetch()) {
        $sql = file_get_contents(__DIR__ . '/database.sqlite.sql');
        if($sql) {
            $pdo->exec($sql);
        }
    }

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

define('BASE_URL', 'http://localhost:8000');
define('ADMIN_URL', BASE_URL . '/admin');
?>
