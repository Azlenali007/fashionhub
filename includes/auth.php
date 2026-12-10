<?php
/**
 * Authentication Helper Functions
 */
require_once __DIR__ . '/../config/app.php';

function check_customer_auth() {
    if (!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
        header("Location: " . BASE_URL . "/account/login.php");
        exit;
    }
}

function check_admin_auth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: " . BASE_URL . "/admin/login.php");
        exit;
    }
}
?>
