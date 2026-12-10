<?php
/**
 * Shopping Cart Page
 */
$page_title = "Shopping Cart - FashionHub";
require_once 'config/database.php';
require_once 'includes/functions.php';

$session_id = session_id();
$customer_id = $_SESSION['customer_id'] ?? null;

// Fetch cart items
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
        SELECT ci.*, p.name, p.selling_price, 
        (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) as primary_image 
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

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">Shopping Cart</h1>

    <?php if (empty($cart_items)): ?>
        <div class="bg-white p-12 rounded-3xl text-center shadow-sm border border-gray-100">
            <div class="text-5xl mb-4">🛒</div>
            <h3 class="text-xl font-bold text-gray-800">Your cart is empty</h3>
            <p class="text-gray-500 text-sm mt-2 mb-6">Explore our latest trendy fashion items.</p>
            <a href="shop.php" class="inline-block bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 space-y-4">
                <?php foreach ($cart_items as $item): ?>
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                        <img src="<?php echo htmlspecialchars($item['primary_image'] ?? ''); ?>" alt="" class="w-20 h-20 rounded-xl object-cover" />
                        <div class="flex-grow">
                            <h4 class="font-bold text-gray-800"><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p class="text-purple-600 font-bold mt-1"><?php echo format_price($item['selling_price']); ?></p>
                            <span class="text-xs text-gray-500">Qty: <?php echo $item['quantity']; ?></span>
                        </div>
                        <form action="actions/remove-cart.php" method="POST">
                            <input type="hidden" name="cart_item_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-xl">🗑️</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm h-fit space-y-4">
                <h3 class="font-bold text-lg text-gray-900">Order Summary</h3>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-semibold"><?php echo format_price($subtotal); ?></span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Shipping</span>
                    <span class="text-green-600 font-semibold">FREE</span>
                </div>
                <hr class="border-gray-100">
                <div class="flex justify-between font-bold text-lg text-gray-900">
                    <span>Total</span>
                    <span class="text-purple-700"><?php echo format_price($subtotal); ?></span>
                </div>
                <a href="checkout.php" class="block text-center w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3.5 rounded-xl transition shadow-md">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
