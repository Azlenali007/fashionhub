<?php
/**
 * FashionHub - Home Page
 */
$page_title = "FashionHub - Premium Reselling E-Commerce";
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$categories = [];
$products = [];
$db_connected = ($pdo instanceof PDO);

if ($db_connected) {
    try {
        $cat_stmt = $pdo->query("SELECT * FROM categories WHERE status = 1");
        $categories = $cat_stmt->fetchAll();

        $prod_stmt = $pdo->query("
            SELECT p.*, (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) as primary_image 
            FROM products p 
            WHERE p.status = 1 
            ORDER BY p.id DESC 
            LIMIT 8
        ");
        $products = $prod_stmt->fetchAll();
    } catch (Exception $e) {
        error_log("[" . date('Y-m-d H:i:s') . "] Homepage Query Error in " . __FILE__ . " on line " . __LINE__ . ": " . $e->getMessage(), 3, __DIR__ . '/storage/logs/php-error.log');
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Hero Banner -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-gradient-to-r from-purple-900 via-purple-800 to-indigo-900 rounded-3xl overflow-hidden text-white relative shadow-2xl flex flex-col md:flex-row items-center">
        <div class="p-8 md:p-16 z-10 max-w-xl">
            <span class="bg-purple-600/60 text-purple-200 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">New Reselling Collection</span>
            <h1 class="text-4xl md:text-6xl font-extrabold mt-4 tracking-tight leading-tight">Trendy Fashion <br /><span class="text-purple-300">Better Price</span></h1>
            <p class="mt-4 text-purple-100 text-lg">Shop Smart • Look Stylish with our hand-picked trending styles from top suppliers.</p>
            <div class="mt-8">
                <a href="shop.php" class="inline-flex items-center gap-2 bg-white text-purple-900 font-bold px-8 py-3.5 rounded-full shadow-lg hover:bg-purple-50 transition">
                    Shop Now ➔
                </a>
            </div>
        </div>
        <div class="w-full md:w-1/2 h-80 md:h-[450px] relative">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1000&q=80" alt="Hero Banner" class="w-full h-full object-cover object-top opacity-90" />
        </div>
    </div>
</div>

<?php if (!$db_connected): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-amber-50 border border-amber-200 text-amber-800 p-6 rounded-2xl text-center text-sm">
            <strong>Database Notice:</strong> MySQL server connection is pending or not running in this environment. On cPanel hosting with MySQL running, the store will connect automatically. You can also run <a href="diagnostic.php" class="underline font-bold">diagnostic.php</a> to check server status.
        </div>
    </div>
<?php endif; ?>

<!-- Features Row -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">🚚</div>
            <div>
                <h4 class="font-semibold text-sm">Fast Delivery</h4>
                <p class="text-xs text-gray-500">Across India</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">🛡️</div>
            <div>
                <h4 class="font-semibold text-sm">Secure Shopping</h4>
                <p class="text-xs text-gray-500">100% COD Guarantee</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">🎧</div>
            <div>
                <h4 class="font-semibold text-sm">24/7 Support</h4>
                <p class="text-xs text-gray-500">Always Here</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">🔄</div>
            <div>
                <h4 class="font-semibold text-sm">Easy Returns</h4>
                <p class="text-xs text-gray-500">No Hassle Policy</p>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-950">— Our Categories —</h2>
    </div>
    <?php if (empty($categories)): ?>
        <div class="bg-white p-8 rounded-2xl text-center text-gray-500 text-sm border">No categories available yet.</div>
    <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ($categories as $cat): ?>
                <a href="category.php?slug=<?php echo htmlspecialchars($cat['slug']); ?>" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition border border-gray-100 p-4 text-center block">
                    <div class="w-full h-44 rounded-xl overflow-hidden mb-3 bg-gray-100">
                        <img src="<?php echo htmlspecialchars($cat['image'] ?? ''); ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
                    </div>
                    <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($cat['name']); ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Latest Products Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-950">— Latest Products —</h2>
        <a href="shop.php" class="text-purple-600 font-semibold hover:underline flex items-center gap-1 text-sm">View All ➔</a>
    </div>
    <?php if (empty($products)): ?>
        <div class="bg-white p-12 rounded-3xl text-center shadow-sm border border-gray-100">
            <div class="text-4xl mb-3">🛍️</div>
            <h3 class="text-lg font-bold text-gray-800">No products found</h3>
            <p class="text-gray-500 text-xs mt-1">Please ensure database is connected and populated.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ($products as $prod) { include __DIR__ . '/includes/product-card.php'; } ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
