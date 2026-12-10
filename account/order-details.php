<?php
/**
 * Customer Order Details
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
check_customer_auth();

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND customer_id = ?");
$stmt->execute([$id, $_SESSION['customer_id']]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: my-orders.php");
    exit;
}

$items_stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items_stmt->execute([$id]);
$items = $items_stmt->fetchAll();

$page_title = "Order Details - " . $order['order_number'];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="max-w-3xl mx-auto px-4 py-12">
    <a href="my-orders.php" class="text-sm text-gray-600 hover:text-purple-600 mb-4 inline-block">← Back to Orders</a>
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
        <div class="flex justify-between items-center pb-4 border-b">
            <div>
                <h1 class="text-2xl font-bold text-purple-700"><?php echo htmlspecialchars($order['order_number']); ?></h1>
                <p class="text-xs text-gray-500 mt-1">Placed on <?php echo $order['created_at']; ?></p>
            </div>
            <span class="bg-purple-100 text-purple-800 text-sm font-bold px-4 py-1.5 rounded-full"><?php echo htmlspecialchars($order['order_status']); ?></span>
        </div>

        <div>
            <h3 class="font-bold text-md mb-3">Order Items</h3>
            <div class="space-y-3">
                <?php foreach ($items as $item): ?>
                    <div class="flex justify-between items-center bg-gray-50 p-4 rounded-xl">
                        <div>
                            <h4 class="font-semibold text-gray-800"><?php echo htmlspecialchars($item['product_name']); ?></h4>
                            <p class="text-xs text-gray-500">Qty: <?php echo $item['quantity']; ?></p>
                        </div>
                        <span class="font-bold text-purple-700"><?php echo format_price($item['price'] * $item['quantity']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="pt-4 border-t flex justify-between font-bold text-lg">
            <span>Total Amount:</span>
            <span class="text-purple-700"><?php echo format_price($order['total_amount']); ?></span>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
