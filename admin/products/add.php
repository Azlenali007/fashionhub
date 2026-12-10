<?php
$page_title = "Add Product - FashionHub";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    $sku = sanitize($_POST['sku'] ?? 'FH-' . mt_rand(1000, 9999));
    $category_id = intval($_POST['category_id'] ?? 1);
    $short_desc = sanitize($_POST['short_desc'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $buying_price = floatval($_POST['buying_price'] ?? 0);
    $selling_price = floatval($_POST['selling_price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 20);
    $image_url = sanitize($_POST['image_url'] ?? 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=80');

    $stmt = $pdo->prepare("INSERT INTO products (name, slug, sku, category_id, short_desc, description, buying_price, selling_price, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $slug, $sku, $category_id, $short_desc, $description, $buying_price, $selling_price, $stock]);
    $product_id = $pdo->lastInsertId();

    $img_stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, 1)");
    $img_stmt->execute([$product_id, $image_url]);

    header("Location: index.php");
    exit;
}
?>
<div class="flex-grow flex flex-col">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="p-8 max-w-2xl">
        <h1 class="text-3xl font-bold mb-6">Add New Product</h1>
        <form method="POST" class="bg-gray-900 p-8 rounded-3xl border border-gray-800 space-y-4">
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1">Product Name</label>
                <input type="text" name="name" required class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1">Category</label>
                <select name="category_id" class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1">Buying Price (Meesho Cost)</label>
                    <input type="number" step="0.01" name="buying_price" required class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1">Selling Price</label>
                    <input type="number" step="0.01" name="selling_price" required class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1">Image URL</label>
                <input type="text" name="image_url" required class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none"></textarea>
            </div>
            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-500 font-bold py-3.5 rounded-xl">Save Product</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
