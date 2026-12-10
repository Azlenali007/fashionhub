<?php
/**
 * Customer Orders List
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
check_customer_auth();

$stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['customer_id']]);
$orders = $stmt->fetchAll();

$page_title = "My Orders - FashionHub";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">My Orders</h1>
    <?php if (empty($orders)): ?>
        <div class="bg-white p-8 rounded-3xl text-center shadow-sm border border-gray-100">
            <p class="text-gray-500">You have no orders yet.</p>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($orders as $ord): ?>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <span class="font-bold text-purple-700"><?php echo htmlspecialchars($ord['order_number']); ?></span>
                        <p class="text-xs text-gray-500 mt-1"><?php echo $ord['created_at']; ?> • <?php echo format_price($ord['total_amount']); ?></p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full"><?php echo htmlspecialchars($ord['order_status']); ?></span>
                        <a href="order-details.php?id=<?php echo $ord['id']; ?>" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-xl text-xs font-semibold">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
