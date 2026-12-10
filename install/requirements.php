<?php
/**
 * FashionHub Web Installer - Step 2: Server Requirements
 */
session_start();
if (file_exists(__DIR__ . '/../storage/installed.lock')) {
    header("Location: ../index.php");
    exit;
}

$requirements = [
    'PHP Version (>= 8.2)' => version_compare(PHP_VERSION, '8.2.0', '>='),
    'PDO Extension' => extension_loaded('pdo'),
    'PDO MySQL Extension' => extension_loaded('pdo_mysql'),
    'JSON Extension' => extension_loaded('json'),
    'Fileinfo Extension' => extension_loaded('fileinfo'),
    'Config Directory Writable' => is_writable(__DIR__ . '/../config'),
    'Uploads Directory Writable' => is_writable(__DIR__ . '/../uploads'),
    'Storage Directory Writable' => is_writable(__DIR__ . '/../storage'),
];

$all_passed = !in_array(false, $requirements, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Requirements - FashionHub Installer</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 font-['Poppins',sans-serif] text-gray-800">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-xl w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Server Requirements</h1>
                <p class="text-gray-500 text-sm mt-1">Checking PHP extensions and folder permissions</p>
            </div>

            <div class="space-y-3 mb-8">
                <?php foreach ($requirements as $req => $passed): ?>
                    <div class="flex justify-between items-center p-4 rounded-xl border <?php echo $passed ? 'bg-green-50 border-green-100 text-green-800' : 'bg-red-50 border-red-100 text-red-800'; ?>">
                        <span class="font-medium text-sm"><?php echo $req; ?></span>
                        <span class="font-bold text-sm"><?php echo $passed ? '✓ Passed' : '✕ Failed'; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="flex justify-between items-center">
                <a href="index.php" class="text-gray-600 font-medium text-sm">← Back</a>
                <?php if ($all_passed): ?>
                    <a href="database.php" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-8 py-3.5 rounded-xl shadow-md transition">
                        Next: Database ➔
                    </a>
                <?php else: ?>
                    <button disabled class="bg-gray-300 text-gray-500 font-semibold px-8 py-3.5 rounded-xl cursor-not-allowed">
                        Requirements Not Met
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
