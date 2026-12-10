<?php
/**
 * Order Success Page
 */
$page_title = "Order Success - FashionHub";
require_once 'config/database.php';
require_once 'includes/functions.php';

$order_number = sanitize($_GET['order_number'] ?? '');
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$order_number]);
$order = $stmt->fetch();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">✓</div>
    <h1 class="text-3xl font-extrabold text-gray-900">Order Placed Successfully!</h1>
    <p class="text-gray-600 mt-2">Thank you for shopping with FashionHub. Your order has been placed via Cash on Delivery.</p>
    <?php if ($order): ?>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 mt-8 text-left space-y-3">
            <div class="flex justify-between">
                <span class="text-gray-500">Order Number:</span>
                <span class="font-bold text-purple-700"><?php echo htmlspecialchars($order['order_number']); ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Total Amount:</span>
                <span class="font-bold text-gray-800"><?php echo format_price($order['total_amount']); ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Payment:</span>
                <span class="font-bold text-gray-800">Cash on Delivery (COD)</span>
            </div>
        </div>
    <?php endif; ?>
    <a href="index.php" class="mt-8 inline-block bg-purple-600 text-white font-semibold px-8 py-3.5 rounded-xl shadow-md">Continue Shopping</a>
</div>

<?php include 'includes/footer.php'; ?>
