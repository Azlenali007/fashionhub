<?php
/**
 * Application Configuration & Session Initialization
 */
require_once __DIR__ . '/../includes/error-handler.php';

if (session_status() === PHP_SESSION_START_NONE) {
    session_start();
}

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', $protocol . "://" . $host);

date_default_timezone_set('Asia/Kolkata');
?>
