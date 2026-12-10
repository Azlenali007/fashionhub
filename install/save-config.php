<?php
/**
 * Save Config Helper
 */
session_start();
if (!isset($_SESSION['db_config'])) {
    header("Location: database.php");
    exit;
}
header("Location: process.php");
exit;
?>
