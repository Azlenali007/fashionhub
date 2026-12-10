<?php
/**
 * Admin Dashboard
 */
$page_title = "Admin Dashboard - FashionHub";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_sales = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE order_status != 'Cancelled'")->fetchColumn() ?: 0;
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

$margin_stmt = $pdo->query("
    SELECT SUM((oi.price - oi.buying_cost) * oi.quantity) as total_margin 
    FROM order_items oi 
    JOIN orders o ON oi.order_id = o.id 
    WHERE o.order_status != 'Cancelled'
");
$total_margin = $margin_stmt->fetchColumn() ?: 0;

$recent_orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 10")->fetchAll();
?>

<div class="flex-grow flex flex-col">
    <?php include 'includes/navbar.php'; ?>
    <div class="p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Dashboard</h1>
            <a href="products/add.php" class="bg-purple-600 hover:bg-purple-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg transition">+ Add New Product</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">
                <span class="text-gray-400 text-sm">Total Orders</span>
                <h3 class="text-3xl font-extrabold mt-2"><?php echo $total_orders; ?></h3>
            </div>
            <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">
                <span class="text-gray-400 text-sm">Total Sales</span>
                <h3 class="text-3xl font-extrabold mt-2 text-green-400"><?php echo format_price($total_sales); ?></h3>
            </div>
            <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">
                <span class="text-gray-400 text-sm">Total Products</span>
                <h3 class="text-3xl font-extrabold mt-2"><?php echo $total_products; ?></h3>
            </div>
            <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">
                <span class="text-gray-400 text-sm">Gross Margin</span>
                <h3 class="text-3xl font-extrabold mt-2 text-purple-400"><?php echo format_price($total_margin); ?></h3>
            </div>
        </div>

        <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">
            <h3 class="font-bold text-lg mb-4">Recent Orders (Manual Meesho Reselling Workflow)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-800 text-gray-400">
                            <th class="pb-3">Order #</th>
                            <th class="pb-3">Customer</th>
                            <th class="pb-3">Phone</th>
                            <th class="pb-3">Amount</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        <?php foreach ($recent_orders as $ord): ?>
                            <tr>
                                <td class="py-3 font-bold text-purple-400"><?php echo htmlspecialchars($ord['order_number']); ?></td>
                                <td class="py-3"><?php echo htmlspecialchars($ord['customer_name']); ?></td>
                                <td class="py-3"><?php echo htmlspecialchars($ord['phone']); ?></td>
                                <td class="py-3 font-semibold"><?php echo format_price($ord['total_amount']); ?></td>
                                <td class="py-3">
                                    <span class="bg-purple-950 text-purple-300 border border-purple-800 text-xs font-bold px-2.5 py-1 rounded-full"><?php echo htmlspecialchars($ord['order_status']); ?></span>
                                </td>
                                <td class="py-3">
                                    <form action="orders/update-status.php" method="POST" class="flex gap-2">
                                        <input type="hidden" name="order_id" value="<?php echo $ord['id']; ?>">
                                        <select name="status" class="bg-gray-950 border border-gray-700 text-xs rounded-lg px-2 py-1 text-white outline-none">
                                            <option value="Pending" <?php if($ord['order_status']=='Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="Confirmed" <?php if($ord['order_status']=='Confirmed') echo 'selected'; ?>>Confirmed</option>
                                            <option value="Ordered on Meesho" <?php if($ord['order_status']=='Ordered on Meesho') echo 'selected'; ?>>Ordered on Meesho</option>
                                            <option value="Shipped" <?php if($ord['order_status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                                            <option value="Delivered" <?php if($ord['order_status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                                            <option value="Cancelled" <?php if($ord['order_status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="bg-purple-600 text-xs px-3 py-1 rounded-lg">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
