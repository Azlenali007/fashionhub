<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
check_customer_auth();

$page_title = "Saved Addresses - FashionHub";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-6">Saved Addresses</h1>
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <p class="text-sm text-gray-600">No saved addresses yet.</p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
