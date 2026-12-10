<?php
/**
 * Shop / All Products Page
 */
$page_title = "Shop All Products - FashionHub";
require_once 'config/database.php';
require_once 'includes/functions.php';

$categories = $pdo->query("SELECT * FROM categories WHERE status = 1")->fetchAll();
$products = $pdo->query("
    SELECT p.*, (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) as primary_image 
    FROM products p WHERE p.status = 1 ORDER BY p.id DESC
")->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">All Products</h1>
        <p class="text-gray-500 text-sm mt-1">Home &gt; Shop</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Categories -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit space-y-6">
            <h3 class="font-bold text-gray-900 mb-4">Categories</h3>
            <div class="space-y-2">
                <a href="shop.php" class="block px-3 py-2 rounded-xl font-medium text-sm bg-purple-600 text-white">All Products</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="category.php?slug=<?php echo $cat['slug']; ?>" class="block px-3 py-2 rounded-xl font-medium text-sm text-gray-700 hover:bg-gray-100 transition"><?php echo htmlspecialchars($cat['name']); ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="lg:col-span-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <?php foreach ($products as $prod) { include 'includes/product-card.php'; } ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
