<?php
require_once __DIR__ . '/../config/app.php';
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
header("Location: login.php");
exit;
?>
