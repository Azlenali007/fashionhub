<?php
/**
 * Customer Login
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    $customer = $stmt->fetch();

    if ($customer && password_verify($password, $customer['password'])) {
        $_SESSION['customer_logged_in'] = true;
        $_SESSION['customer_id'] = $customer['id'];
        $_SESSION['customer_name'] = $customer['name'];
        header("Location: profile.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}

$page_title = "Customer Login - FashionHub";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">Customer Login</h1>
        <?php if ($error): ?>
            <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-xl text-xs"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 border rounded-xl outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 border rounded-xl outline-none">
            </div>
            <button type="submit" class="w-full bg-purple-600 text-white font-semibold py-3 rounded-xl">Login</button>
        </form>
        <p class="text-center text-xs text-gray-500 mt-4">Don't have an account? <a href="register.php" class="text-purple-600 font-semibold">Register</a></p>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
