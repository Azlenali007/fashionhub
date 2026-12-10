<?php
$page_title = "Manage Products - FashionHub";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
?>
<div class="flex-grow flex flex-col">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Products</h1>
            <a href="add.php" class="bg-purple-600 px-4 py-2 rounded-xl text-sm font-semibold">+ Add Product</a>
        </div>
        <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-gray-400">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Category</th>
                        <th class="pb-3">Buying Price</th>
                        <th class="pb-3">Selling Price</th>
                        <th class="pb-3">Gross Margin</th>
                        <th class="pb-3">Stock</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php foreach ($products as $prod): 
                        $margin = calculate_gross_margin($prod['selling_price'], $prod['buying_price']);
                    ?>
                        <tr>
                            <td class="py-3 font-bold"><?php echo htmlspecialchars($prod['name']); ?></td>
                            <td class="py-3 text-gray-400"><?php echo htmlspecialchars($prod['category_name']); ?></td>
                            <td class="py-3 text-gray-400"><?php echo format_price($prod['buying_price']); ?></td>
                            <td class="py-3 text-purple-400 font-semibold"><?php echo format_price($prod['selling_price']); ?></td>
                            <td class="py-3 text-green-400 font-semibold"><?php echo format_price($margin['margin']); ?> (<?php echo $margin['percentage']; ?>%)</td>
                            <td class="py-3"><?php echo $prod['stock']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
