<?php
$page_title = "Manage Orders - FashionHub";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
?>
<div class="flex-grow flex flex-col">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="p-8">
        <h1 class="text-3xl font-bold mb-6">Orders</h1>
        <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-gray-400">
                        <th class="pb-3">Order #</th>
                        <th class="pb-3">Customer</th>
                        <th class="pb-3">Amount</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php foreach ($orders as $ord): ?>
                        <tr>
                            <td class="py-3 font-bold text-purple-400"><?php echo htmlspecialchars($ord['order_number']); ?></td>
                            <td class="py-3"><?php echo htmlspecialchars($ord['customer_name']); ?></td>
                            <td class="py-3 font-semibold"><?php echo format_price($ord['total_amount']); ?></td>
                            <td class="py-3"><span class="bg-purple-950 text-purple-300 px-2.5 py-1 rounded-full text-xs font-bold"><?php echo htmlspecialchars($ord['order_status']); ?></span></td>
                            <td class="py-3"><a href="details.php?id=<?php echo $ord['id']; ?>" class="text-purple-400 hover:underline text-xs font-semibold">View Details</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
