<?php
/**
 * Product Details Page
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$id = intval($_GET['id'] ?? 0);
$product = null;
$images = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 1");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {
        $images_stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
        $images_stmt->execute([$id]);
        $images = $images_stmt->fetchAll();
    }
} catch (Exception $e) {
    error_log("[" . date('Y-m-d H:i:s') . "] Product Details Error: " . $e->getMessage());
}

if (!$product) {
    header("Location: shop.php");
    exit;
}

$page_title = $product['name'] . " - FashionHub";
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="shop.php" class="mb-6 inline-flex items-center gap-2 text-gray-600 hover:text-purple-600 font-medium text-sm">← Back to Shop</a>

    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Image Gallery -->
        <div class="flex gap-4">
            <div class="flex flex-col gap-3">
                <?php foreach ($images as $img): ?>
                    <div class="w-20 h-24 rounded-xl border-2 border-purple-200 overflow-hidden cursor-pointer hover:border-purple-600">
                        <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="thumb" class="w-full h-full object-cover" />
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="flex-grow h-[450px] bg-gray-100 rounded-2xl overflow-hidden">
                <img src="<?php echo htmlspecialchars($images[0]['image_path'] ?? 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=80'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-full object-cover" />
            </div>
        </div>

        <!-- Details -->
        <div class="flex flex-col justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900"><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="mt-4 flex items-center gap-3">
                    <span class="text-3xl font-extrabold text-purple-700"><?php echo format_price($product['selling_price']); ?></span>
                    <?php if (!empty($product['discount_price'])): ?>
                        <span class="text-lg text-gray-400 line-through"><?php echo format_price($product['discount_price']); ?></span>
                        <span class="bg-purple-100 text-purple-700 font-bold text-xs px-2.5 py-1 rounded-full">Sale</span>
                    <?php endif; ?>
                </div>
                <p class="mt-4 text-gray-600 text-sm leading-relaxed"><?php echo htmlspecialchars($product['description'] ?? $product['short_desc']); ?></p>
            </div>

            <form action="actions/add-to-cart.php" method="POST" class="mt-8 space-y-6">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div class="flex items-center gap-4">
                    <span class="font-semibold text-sm text-gray-700">Quantity:</span>
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="w-20 px-3 py-2 border rounded-xl text-center font-bold">
                </div>
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3.5 rounded-xl transition flex items-center justify-center gap-2 shadow-md">
                        🛒 Add to Cart
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
