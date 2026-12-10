<?php
/**
 * Admin Login
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - FashionHub</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-950 font-sans text-white flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-gray-900 border border-gray-800 p-8 rounded-3xl shadow-2xl">
        <div class="text-center mb-8">
            <div class="w-12 h-12 bg-purple-600 rounded-2xl mx-auto flex items-center justify-center text-xl font-bold mb-3">🛡️</div>
            <h1 class="text-2xl font-bold">Admin Portal</h1>
            <p class="text-xs text-purple-400 mt-1">FashionHub Management & Reselling</p>
        </div>
        <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-950 text-red-300 border border-red-800 rounded-xl text-xs"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1">Username</label>
                <input type="text" name="username" required class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none text-sm">
            </div>
            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-500 text-white font-bold py-3.5 rounded-xl transition text-sm shadow-lg">Login to Admin</button>
        </form>
    </div>
</body>
</html>
