<div class="bg-purple-900 text-white text-xs py-2 px-4 flex justify-between items-center">
    <span class="flex items-center gap-2">
        🚚 Free Shipping Across India • Cash on Delivery Available • Manual Reselling Verified
    </span>
    <div class="flex items-center gap-4">
        <a href="<?php echo BASE_URL; ?>/admin/login.php" class="text-purple-200 hover:text-white transition font-medium">Admin Panel</a>
    </div>
</div>

<header class="sticky top-0 z-50 bg-white border-b border-gray-100 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        <div class="flex items-center gap-8">
            <a href="<?php echo BASE_URL; ?>/index.php" class="flex items-center gap-2 font-bold text-2xl text-purple-700">
                <div class="w-10 h-10 rounded-xl bg-purple-600 flex items-center justify-center text-white shadow-md">🛍️</div>
                FashionHub
            </a>
            <nav class="hidden md:flex items-center gap-6 font-medium text-gray-600 text-sm">
                <a href="<?php echo BASE_URL; ?>/index.php" class="hover:text-purple-600 transition">Home</a>
                <a href="<?php echo BASE_URL; ?>/shop.php" class="hover:text-purple-600 transition">Shop</a>
                <a href="<?php echo BASE_URL; ?>/about.php" class="hover:text-purple-600 transition">About</a>
                <a href="<?php echo BASE_URL; ?>/contact.php" class="hover:text-purple-600 transition">Contact</a>
            </nav>
        </div>

        <div class="flex items-center gap-5">
            <form action="<?php echo BASE_URL; ?>/search.php" method="GET" class="hidden lg:block relative w-72">
                <input 
                    type="text" 
                    name="q"
                    placeholder="Search trendy fashion..." 
                    class="w-full bg-gray-100 border-none rounded-full py-2 pl-4 pr-10 text-sm focus:ring-2 focus:ring-purple-500 outline-none"
                />
                <button type="submit" class="absolute right-3.5 top-2.5 text-gray-400 hover:text-purple-600">🔍</button>
            </form>

            <a href="<?php echo BASE_URL; ?>/account/profile.php" class="p-2 hover:bg-gray-100 rounded-full text-gray-700 transition" title="My Account">👤</a>
            <a href="<?php echo BASE_URL; ?>/account/my-orders.php" class="p-2 hover:bg-gray-100 rounded-full text-gray-700 transition" title="My Orders">📦</a>
            <a href="<?php echo BASE_URL; ?>/cart.php" class="p-2 bg-purple-50 hover:bg-purple-100 text-purple-700 rounded-full transition relative flex items-center gap-1.5 px-3.5">
                🛒 <span class="font-bold text-sm"><?php echo get_cart_count(); ?></span>
            </a>
        </div>
    </div>
</header>
