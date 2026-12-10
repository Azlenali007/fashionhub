<?php
/**
 * Shop / All Products Page
 */
$page_title = "Shop All Products - FashionHub";
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$categories = [];
$products = [];
$db_connected = ($pdo instanceof PDO);

if ($db_connected) {
    try {
        $categories = $pdo->query("SELECT * FROM categories WHERE status = 1")->fetchAll();
        $products = $pdo->query("
            SELECT p.*, (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) as primary_image 
            FROM products p WHERE p.status = 1 ORDER BY p.id DESC
        ")->fetchAll();
    } catch (Exception $e) {
        error_log("[" . date('Y-m-d H:i:s') . "] Shop Page Error in " . __FILE__ . " on line " . __LINE__ . ": " . $e->getMessage(), 3, __DIR__ . '/storage/logs/php-error.log');
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">All Products</h1>
        <p class="text-gray-500 text-sm mt-1">Home &gt; Shop</p>
    </div>

    <?php if (!$db_connected): ?>
        <div class="mb-6 bg-amber-50 border border-amber-200 text-amber-800 p-6 rounded-2xl text-center text-sm">
            <strong>Database Notice:</strong> MySQL server connection is pending or not running in this environment. On cPanel hosting with MySQL running, the catalog will load automatically.
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Categories -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit space-y-6">
            <h3 class="font-bold text-gray-900 mb-4">Categories</h3>
            <div class="space-y-2">
                <a href="shop.php" class="block px-3 py-2 rounded-xl font-medium text-sm bg-purple-600 text-white">All Products</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="category.php?slug=<?php echo htmlspecialchars($cat['slug']); ?>" class="block px-3 py-2 rounded-xl font-medium text-sm text-gray-700 hover:bg-gray-100 transition"><?php echo htmlspecialchars($cat['name']); ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="lg:col-span-3">
            <?php if (empty($products)): ?>
                <div class="bg-white p-12 rounded-3xl text-center shadow-sm border border-gray-100">
                    <div class="text-4xl mb-3">🛍️</div>
                    <h3 class="text-lg font-bold text-gray-800">No products found</h3>
                    <p class="text-gray-500 text-xs mt-1">Please ensure database is connected and populated.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <?php foreach ($products as $prod) { include __DIR__ . '/includes/product-card.php'; } ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
