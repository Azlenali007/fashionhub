<?php
/**
 * Database Configuration for FashionHub
 * cPanel MySQL PDO Connection
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'fashionhub_db');
define('DB_CHARSET', 'utf8mb4');

$pdo = null;

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
    $error_msg = "[" . date('Y-m-d H:i:s') . "] Database Connection Error in " . __FILE__ . " on line " . __LINE__ . ": " . $e->getMessage() . "\n";
    $log_dir = __DIR__ . '/../storage/logs';
    if (!is_dir($log_dir)) {
        @mkdir($log_dir, 0755, true);
    }
    error_log($error_msg, 3, $log_dir . '/php-error.log');
}
?>
