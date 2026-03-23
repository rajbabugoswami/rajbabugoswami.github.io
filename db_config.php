<?php
// db_config.php
// Database configuration file for MySQL connection

$dotenv = __DIR__ . '/.env';
if (file_exists($dotenv)) {
    $data = file($dotenv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($data as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        [$key, $value] = array_map('trim', explode('=', $line, 2) + ['', '']);
        if ($key !== '' && !defined($key)) {
            define($key, $value);
        }
    }
}

if (!defined('DB_HOST')) define('DB_HOST', 'sql208.infinityfree.com');
if (!defined('DB_NAME')) define('DB_NAME', 'if0_41446471_portfoliodb');
if (!defined('DB_USER')) define('DB_USER', 'if0_41446471');
if (!defined('DB_PASS')) define('DB_PASS', 'QAHpmeZMM53e');

function getDatabaseConnection() {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection error: ' . $e->getMessage()]);
        exit;
    }
}
?>