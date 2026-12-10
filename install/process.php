<?php
/**
 * FashionHub Web Installer - Process & Installation Completion
 */
session_start();
if (!isset($_SESSION['db_config']) || !isset($_SESSION['admin_config']) || file_exists(__DIR__ . '/../storage/installed.lock')) {
    header("Location: index.php");
    exit;
}

$db = $_SESSION['db_config'];
$admin = $_SESSION['admin_config'];

$error = '';
try {
    // Connect to database
    $dsn = "mysql:host={$db['host']};dbname={$db['name']};charset=utf8mb4";
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // Read and execute schema.sql
    $sql_file = __DIR__ . '/../database/database.sql';
    if (file_exists($sql_file)) {
        $sql = file_get_contents($sql_file);
        // Execute queries
        $pdo->exec($sql);
    }

    // Insert custom admin from installer
    $stmt = $pdo->prepare("UPDATE admins SET username = ?, password = ?, email = ? WHERE id = 1");
    $stmt->execute([$admin['username'], $admin['password'], $admin['email']]);

    // Generate config/database.php
    $config_content = "<?php\n/**\n * Database Configuration for FashionHub\n * Generated automatically by installer\n */\n\ndefine('DB_HOST', '" . addslashes($db['host']) . "');\ndefine('DB_USER', '" . addslashes($db['user']) . "');\ndefine('DB_PASS', '" . addslashes($db['pass']) . "');\ndefine('DB_NAME', '" . addslashes($db['name']) . "');\ndefine('DB_CHARSET', 'utf8mb4');\n\ntry {\n    \$dsn = \"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME . \";charset=\" . DB_CHARSET;\n    \$options = [\n        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,\n        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,\n        PDO::ATTR_EMULATE_PREPARES   => false,\n    ];\n    \$pdo = new PDO(\$dsn, DB_USER, DB_PASS, \$options);\n} catch (\\PDOException \$e) {\n    error_log(\"Database Connection Error: \" . \$e->getMessage());\n    die(\"Database connection failed. Please check configuration.\");\n}\n?>";
    
    file_put_contents(__DIR__ . '/../config/database.php', $config_content);

    // Create installed.lock
    file_put_contents(__DIR__ . '/../storage/installed.lock', date('Y-m-d H:i:s'));

    // Clear session data
    unset($_SESSION['db_config']);
    unset($_SESSION['admin_config']);

    $success = true;
} catch (Exception $e) {
    $error = "Installation Error: " . $e->getMessage();
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Complete - FashionHub</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 font-['Poppins',sans-serif] text-gray-800">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-xl w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100 text-center">
            <?php if ($success): ?>
                <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">✓</div>
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Installation Successful!</h1>
                <p class="text-gray-600 text-sm mb-6">FashionHub has been successfully installed and configured on your server.</p>
                
                <div class="bg-gray-50 p-6 rounded-2xl text-left text-sm space-y-2 mb-8 border">
                    <p><strong>Admin Username:</strong> admin</p>
                    <p class="text-xs text-gray-500">For security reasons, your admin password is hidden.</p>
                </div>

                <div class="flex gap-4 justify-center">
                    <a href="../index.php" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-3.5 rounded-xl shadow-md transition">Visit Website</a>
                    <a href="../admin/login.php" class="bg-gray-900 hover:bg-black text-white font-semibold px-6 py-3.5 rounded-xl shadow-md transition">Admin Login</a>
                </div>
            <?php else: ?>
                <div class="w-20 h-20 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">✕</div>
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Installation Failed</h1>
                <p class="text-red-600 text-sm mb-6"><?php echo htmlspecialchars($error); ?></p>
                <a href="database.php" class="bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold">Try Again</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
