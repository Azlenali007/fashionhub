<?php
/**
 * FashionHub Web Installer - Step 3: Database Configuration
 */
session_start();
if (file_exists(__DIR__ . '/../storage/installed.lock')) {
    header("Location: ../index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = trim($_POST['db_host'] ?? 'localhost');
    $db_user = trim($_POST['db_user'] ?? '');
    $db_pass = $_POST['db_pass'] ?? '';
    $db_name = trim($_POST['db_name'] ?? '');

    try {
        $dsn = "mysql:host={$db_host};charset=utf8mb4";
        $pdo = new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        
        // Create database if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

        $_SESSION['db_config'] = [
            'host' => $db_host,
            'user' => $db_user,
            'pass' => $db_pass,
            'name' => $db_name
        ];

        header("Location: create-admin.php");
        exit;
    } catch (PDOException $e) {
        $error = "Database Connection Failed: Please verify your credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Configuration - FashionHub Installer</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 font-['Poppins',sans-serif] text-gray-800">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-xl w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Database Configuration</h1>
                <p class="text-gray-500 text-sm mt-1">Enter your cPanel MySQL database details</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl text-xs border border-red-200"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Database Host</label>
                    <input type="text" name="db_host" value="localhost" required class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-purple-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Database Name</label>
                    <input type="text" name="db_name" required class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-purple-500 text-sm" placeholder="e.g. fashionhub_db">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Database Username</label>
                    <input type="text" name="db_user" required class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-purple-500 text-sm" placeholder="e.g. fashionhub_user">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Database Password</label>
                    <input type="password" name="db_pass" class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-purple-500 text-sm" placeholder="Database password">
                </div>

                <div class="flex justify-between items-center pt-4">
                    <a href="requirements.php" class="text-gray-600 font-medium text-sm">← Back</a>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-8 py-3.5 rounded-xl shadow-md transition">
                        Test & Continue ➔
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
