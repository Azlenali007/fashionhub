<?php
/**
 * FashionHub Web Installer - Step 4: Create Admin Account
 */
session_start();
if (!isset($_SESSION['db_config']) || file_exists(__DIR__ . '/../storage/installed.lock')) {
    header("Location: database.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['admin_name'] ?? '');
    $email = trim($_POST['admin_email'] ?? '');
    $username = trim($_POST['admin_username'] ?? '');
    $password = $_POST['admin_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (empty($username) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {
        $_SESSION['admin_config'] = [
            'name' => $name,
            'email' => $email,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];
        header("Location: process.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin Account - FashionHub Installer</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 font-['Poppins',sans-serif] text-gray-800">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-xl w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Create Admin Account</h1>
                <p class="text-gray-500 text-sm mt-1">Configure your secure administrator login</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl text-xs border border-red-200"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Admin Full Name</label>
                    <input type="text" name="admin_name" required value="Administrator" class="w-full px-4 py-3 border rounded-xl outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Admin Email</label>
                    <input type="email" name="admin_email" required value="admin@fashionhub.com" class="w-full px-4 py-3 border rounded-xl outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Admin Username</label>
                    <input type="text" name="admin_username" required value="admin" class="w-full px-4 py-3 border rounded-xl outline-none text-sm">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="admin_password" required class="w-full px-4 py-3 border rounded-xl outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" name="confirm_password" required class="w-full px-4 py-3 border rounded-xl outline-none text-sm">
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4">
                    <a href="database.php" class="text-gray-600 font-medium text-sm">← Back</a>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-8 py-3.5 rounded-xl shadow-md transition">
                        Complete Installation ➔
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
