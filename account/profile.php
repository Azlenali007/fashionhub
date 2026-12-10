<?php
/**
 * Customer Profile
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
check_customer_auth();

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$_SESSION['customer_id']]);
$customer = $stmt->fetch();

$page_title = "My Profile - FashionHub";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">My Account Dashboard</h1>
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
        <div class="flex justify-between items-center pb-6 border-b">
            <div>
                <h3 class="font-bold text-lg"><?php echo htmlspecialchars($customer['name']); ?></h3>
                <p class="text-gray-500 text-sm"><?php echo htmlspecialchars($customer['email']); ?> • <?php echo htmlspecialchars($customer['phone']); ?></p>
            </div>
            <a href="logout.php" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-sm font-semibold">Logout</a>
        </div>
        <div class="flex gap-4">
            <a href="my-orders.php" class="bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold text-sm">View My Orders</a>
            <a href="edit-profile.php" class="bg-gray-100 text-gray-800 px-6 py-3 rounded-xl font-semibold text-sm">Edit Profile</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
