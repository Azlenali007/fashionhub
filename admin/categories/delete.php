<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
$id = intval($_GET['id'] ?? 0);
if ($id) { $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]); }
header("Location: index.php");
exit;
?>
