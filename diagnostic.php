<?php
/**
 * FashionHub Diagnostic Tool
 * Checks PHP environment, extensions, database connection, and permissions.
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

$results = [];

// 1. PHP Version
$results['PHP Version'] = [
    'status' => version_compare(PHP_VERSION, '8.2.0', '>='),
    'detail' => PHP_VERSION
];

// 2. PDO & Extensions
$results['PDO Extension'] = ['status' => extension_loaded('pdo'), 'detail' => extension_loaded('pdo') ? 'Loaded' : 'Missing'];
$results['PDO MySQL Extension'] = ['status' => extension_loaded('pdo_mysql'), 'detail' => extension_loaded('pdo_mysql') ? 'Loaded' : 'Missing'];
$results['JSON Extension'] = ['status' => extension_loaded('json'), 'detail' => extension_loaded('json') ? 'Loaded' : 'Missing'];
$results['Fileinfo Extension'] = ['status' => extension_loaded('fileinfo'), 'detail' => extension_loaded('fileinfo') ? 'Loaded' : 'Missing'];

// 3. Sessions
$results['Session Functionality'] = [
    'status' => @session_start() !== false,
    'detail' => session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Failed'
];

// 4. Config & Database Connection
$config_file = __DIR__ . '/config/database.php';
$results['Config File Exists'] = ['status' => file_exists($config_file), 'detail' => file_exists($config_file) ? 'Found' : 'Missing (Run /install/)'];

$db_status = false;
$db_error = '';
if (file_exists($config_file)) {
    try {
        require_once $config_file;
        if (isset($pdo) && $pdo instanceof PDO) {
            $db_status = true;
            $db_error = 'Connected successfully via PDO';
        }
    } catch (Exception $e) {
        $db_error = $e->getMessage();
    }
} else {
    $db_error = 'Config not found';
}

// 5. Database Connection Result
$results['Database Connection'] = ['status' => $db_status, 'detail' => $db_error];

// 6. Directory Permissions
$results['Storage Directory Writable'] = [
    'status' => is_writable(__DIR__ . '/storage'),
    'detail' => is_writable(__DIR__ . '/storage') ? 'Writable' : 'Not Writable'
];
$results['Uploads Directory Writable'] = [
    'status' => is_writable(__DIR__ . '/uploads'),
    'detail' => is_writable(__DIR__ . '/uploads') ? 'Writable' : 'Not Writable'
];
$results['Config Directory Writable'] = [
    'status' => is_writable(__DIR__ . '/config'),
    'detail' => is_writable(__DIR__ . '/config') ? 'Writable' : 'Not Writable'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FashionHub Diagnostics</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 font-sans p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-lg p-8 border border-gray-100">
        <h1 class="text-2xl font-bold text-purple-700 mb-2">FashionHub Diagnostic Report</h1>
        <p class="text-gray-500 text-sm mb-6">Server environment and configuration checks.</p>

        <div class="space-y-3">
            <?php foreach ($results as $label => $res): ?>
                <div class="flex justify-between items-center p-4 rounded-xl border <?php echo $res['status'] ? 'bg-green-50 border-green-100 text-green-900' : 'bg-red-50 border-red-100 text-red-900'; ?>">
                    <span class="font-medium text-sm"><?php echo htmlspecialchars($label); ?></span>
                    <span class="font-bold text-sm"><?php echo htmlspecialchars($res['detail']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="index.php" class="bg-purple-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold">Visit Homepage</a>
            <a href="install/index.php" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-semibold">Run Installer</a>
        </div>
    </div>
</body>
</html>
