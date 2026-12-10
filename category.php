<?php
/**
 * Category Products Page
 */
require_once 'config/database.php';
require_once 'includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
$cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
$cat_stmt->execute([$slug]);
$category = $cat_stmt->fetch();

if (!$category) {
    header("Location: shop.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*, (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) as primary_image 
    FROM products p WHERE p.category_id = ? AND p.status = 1
");
$stmt->execute([$category['id']]);
$products = $stmt->fetchAll();

$page_title = $category['name'] . " - FashionHub";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900"><?php echo htmlspecialchars($category['name']); ?></h1>
        <p class="text-gray-500 text-sm mt-1">Home &gt; Categories &gt; <?php echo htmlspecialchars($category['name']); ?></p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($products as $prod) { include 'includes/product-card.php'; } ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
