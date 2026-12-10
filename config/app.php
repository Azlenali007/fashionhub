<?php
/**
 * Application Configuration, Session Initialization & Error Logging
 */
if (session_status() === PHP_SESSION_START_NONE) {
    session_start();
}

// Enable secure error logging into storage/logs/php-error.log
$log_dir = __DIR__ . '/../storage/logs';
if (!is_dir($log_dir)) {
    @mkdir($log_dir, 0755, true);
}

ini_set('log_errors', 1);
ini_set('error_log', $log_dir . '/php-error.log');
ini_set('display_errors', 0); // Prevent displaying raw errors to visitors

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', $protocol . "://" . $host);

date_default_timezone_set('Asia/Kolkata');
?>
