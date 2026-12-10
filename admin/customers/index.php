<?php
$page_title = "Manage Customers - FashionHub";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
$customers = $pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
?>
<div class="flex-grow flex flex-col">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="p-8">
        <h1 class="text-3xl font-bold mb-6">Customers</h1>
        <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-800 text-gray-400">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Phone</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php foreach ($customers as $cust): ?>
                        <tr>
                            <td class="py-3 font-bold"><?php echo htmlspecialchars($cust['name']); ?></td>
                            <td class="py-3 text-gray-400"><?php echo htmlspecialchars($cust['email']); ?></td>
                            <td class="py-3 text-gray-400"><?php echo htmlspecialchars($cust['phone']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
