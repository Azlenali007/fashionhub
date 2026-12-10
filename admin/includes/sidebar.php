<div class="w-64 bg-gray-900 border-r border-gray-800 p-6 flex flex-col justify-between">
    <div>
        <div class="flex items-center gap-3 mb-8">
            <div class="w-9 h-9 rounded-xl bg-purple-600 flex items-center justify-center font-bold">🛡️</div>
            <div>
                <h3 class="font-bold text-lg">Admin Panel</h3>
                <p class="text-xs text-purple-400">FashionHub Reselling</p>
            </div>
        </div>

        <nav class="space-y-1.5 text-sm font-medium">
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-800 text-gray-300">📊 Dashboard</a>
            <a href="<?php echo BASE_URL; ?>/admin/products/index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-800 text-gray-300">📦 Products</a>
            <a href="<?php echo BASE_URL; ?>/admin/orders/index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-800 text-gray-300">📑 Orders</a>
            <a href="<?php echo BASE_URL; ?>/admin/customers/index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-800 text-gray-300">👥 Customers</a>
            <a href="<?php echo BASE_URL; ?>/admin/settings/general.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-800 text-gray-300">⚙️ Settings</a>
        </nav>
    </div>

    <a href="<?php echo BASE_URL; ?>/admin/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 text-sm font-medium">🚪 Logout</a>
</div>
