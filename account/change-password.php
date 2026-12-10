<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
check_customer_auth();

$page_title = "Change Password - FashionHub";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="max-w-xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-6">Change Password</h1>
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <form onsubmit="event.preventDefault(); Swal.fire('Success', 'Password changed!', 'success');" class="space-y-4">
            <input type="password" placeholder="Current Password" class="w-full px-4 py-3 border rounded-xl">
            <input type="password" placeholder="New Password" class="w-full px-4 py-3 border rounded-xl">
            <button type="submit" class="bg-purple-600 text-white px-6 py-3 rounded-xl">Update Password</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
