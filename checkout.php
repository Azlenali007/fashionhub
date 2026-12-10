<?php
/**
 * Checkout Page (Cash on Delivery Only)
 */
$page_title = "Checkout - FashionHub";
require_once 'config/database.php';
require_once 'includes/functions.php';

$session_id = session_id();
$customer_id = $_SESSION['customer_id'] ?? null;

if ($customer_id) {
    $cart_stmt = $pdo->prepare("SELECT id FROM carts WHERE customer_id = ?");
    $cart_stmt->execute([$customer_id]);
} else {
    $cart_stmt = $pdo->prepare("SELECT id FROM carts WHERE session_id = ?");
    $cart_stmt->execute([$session_id]);
}
$cart = $cart_stmt->fetch();

$cart_items = [];
$subtotal = 0;
if ($cart) {
    $items_stmt = $pdo->prepare("
        SELECT ci.*, p.name, p.selling_price, p.buying_price 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        WHERE ci.cart_id = ?
    ");
    $items_stmt->execute([$cart['id']]);
    $cart_items = $items_stmt->fetchAll();
    foreach ($cart_items as $item) {
        $subtotal += $item['selling_price'] * $item['quantity'];
    }
}

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">Checkout (Cash on Delivery)</h1>
    <form action="actions/place-order.php" method="POST" class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                <input type="text" name="customer_name" required class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none" placeholder="Enter full name" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mobile Number *</label>
                <input type="tel" name="phone" required class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none" placeholder="10-digit mobile number" />
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Complete Address *</label>
            <textarea name="address" required rows="3" class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none" placeholder="House No., Building, Area, Street"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                <input type="text" name="city" required class="w-full px-4 py-3 border rounded-xl outline-none" placeholder="City" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                <input type="text" name="state" required class="w-full px-4 py-3 border rounded-xl outline-none" placeholder="State" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">PIN Code *</label>
                <input type="text" name="pincode" required class="w-full px-4 py-3 border rounded-xl outline-none" placeholder="PIN Code" />
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Order Notes (Optional)</label>
            <textarea name="order_notes" rows="2" class="w-full px-4 py-3 border rounded-xl outline-none" placeholder="Any special instructions"></textarea>
        </div>

        <div class="p-4 bg-purple-50 rounded-2xl border border-purple-100 flex items-center justify-between">
            <div>
                <h4 class="font-bold text-purple-900">Payment Method: Cash on Delivery (COD)</h4>
                <p class="text-xs text-purple-600 mt-0.5">Pay cash upon door delivery.</p>
            </div>
            <span class="font-extrabold text-lg text-purple-700"><?php echo format_price($subtotal); ?></span>
        </div>

        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 rounded-xl shadow-lg transition">
            Place Order (COD)
        </button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
