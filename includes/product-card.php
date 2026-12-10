<?php
if (!isset($prod)) return;
?>
<div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden flex flex-col">
    <div class="relative h-64 bg-gray-100 overflow-hidden">
        <?php if (!empty($prod['discount_price'])): ?>
            <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                -<?php echo round((($prod['discount_price'] - $prod['selling_price']) / $prod['discount_price']) * 100); ?>%
            </span>
        <?php endif; ?>
        <a href="<?php echo BASE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>">
            <img src="<?php echo htmlspecialchars($prod['primary_image'] ?? 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=80'); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="w-full h-full object-cover hover:scale-105 transition" />
        </a>
    </div>
    <div class="p-4 flex flex-col flex-grow">
        <h3 class="font-semibold text-gray-800 text-base truncate">
            <a href="<?php echo BASE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>" class="hover:text-purple-600"><?php echo htmlspecialchars($prod['name']); ?></a>
        </h3>
        <div class="mt-2 flex items-center gap-2">
            <span class="text-lg font-bold text-purple-700"><?php echo format_price($prod['selling_price']); ?></span>
            <?php if (!empty($prod['discount_price'])): ?>
                <span class="text-sm text-gray-400 line-through"><?php echo format_price($prod['discount_price']); ?></span>
            <?php endif; ?>
        </div>
        <form action="<?php echo BASE_URL; ?>/actions/add-to-cart.php" method="POST" class="mt-4">
            <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2.5 rounded-xl transition flex items-center justify-center gap-2 shadow-sm text-sm">
                🛒 Add to Cart
            </button>
        </form>
    </div>
</div>
