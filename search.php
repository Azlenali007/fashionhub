<?php
/**
 * Search Results Page
 */
require_once 'config/database.php';
require_once 'includes/functions.php';

$query = sanitize($_GET['q'] ?? '');
$stmt = $pdo->prepare("
    SELECT p.*, (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) as primary_image 
    FROM products p WHERE (p.name LIKE ? OR p.short_desc LIKE ?) AND p.status = 1
");
$stmt->execute(["%{$query}%", "%{$query}%"]);
$products = $stmt->fetchAll();

$page_title = "Search: " . $query . " - FashionHub";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Search Results for "<?php echo htmlspecialchars($query); ?>"</h1>
        <p class="text-gray-500 text-sm mt-1">Found <?php echo count($products); ?> products</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($products as $prod) { include 'includes/product-card.php'; } ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
