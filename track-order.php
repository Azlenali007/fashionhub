<?php
/**
 * Track Order Page
 */
$page_title = "Track Order - FashionHub";
require_once 'config/database.php';
require_once 'includes/functions.php';

$order_number = sanitize($_GET['order_number'] ?? '');
$order = null;
if (!empty($order_number)) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$order_number]);
    $order = $stmt->fetch();
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="max-w-xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6 text-center">Track Your Order</h1>
    <form action="" method="GET" class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex gap-4 mb-8">
        <input type="text" name="order_number" value="<?php echo htmlspecialchars($order_number); ?>" placeholder="Enter Order Number (e.g. FH-123456)" required class="flex-grow px-4 py-3 border rounded-xl outline-none">
        <button type="submit" class="bg-purple-600 text-white font-semibold px-6 py-3 rounded-xl">Track</button>
    </form>

    <?php if ($order): ?>
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-4">
            <div class="flex justify-between items-center pb-4 border-b">
                <span class="font-bold text-lg text-purple-700"><?php echo htmlspecialchars($order['order_number']); ?></span>
                <span class="bg-purple-100 text-purple-800 text-xs font-bold px-3 py-1 rounded-full"><?php echo htmlspecialchars($order['order_status']); ?></span>
            </div>
            <div class="text-sm text-gray-600 space-y-2">
                <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['address'] . ', ' . $order['city'] . ' - ' . $order['pincode']); ?></p>
                <p><strong>Total Amount:</strong> <?php echo format_price($order['total_amount']); ?></p>
            </div>
        </div>
    <?php elseif (!empty($order_number)): ?>
        <div class="p-4 bg-red-50 text-red-700 rounded-xl text-center text-sm">Order not found. Please check your order number.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
