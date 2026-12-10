<?php
require_once __DIR__ . '/../config/app.php';
unset($_SESSION['customer_logged_in']);
unset($_SESSION['customer_id']);
unset($_SESSION['customer_name']);
header("Location: login.php");
exit;
?>
