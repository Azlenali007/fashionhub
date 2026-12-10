<?php
$page_title = "Website Settings - FashionHub";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="flex-grow flex flex-col">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <div class="p-8 max-w-xl">
        <h1 class="text-3xl font-bold mb-6">General Settings</h1>
        <div class="bg-gray-900 p-8 rounded-3xl border border-gray-800 space-y-4">
            <input type="text" value="FashionHub" class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white">
            <input type="email" value="support@fashionhub.com" class="w-full bg-gray-950 border border-gray-800 px-4 py-3 rounded-xl text-white">
            <button onclick="Swal.fire('Saved', 'Settings saved successfully', 'success')" class="bg-purple-600 px-6 py-3 rounded-xl font-bold">Save Settings</button>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
