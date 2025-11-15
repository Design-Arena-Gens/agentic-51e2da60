<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$name = $_GET['name'] ?? '';
$products = array_filter(load_products(), static fn(array $item): bool => strcasecmp((string) $item['category'], (string) $name) === 0);

require_once __DIR__ . '/includes/header.php';
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <p class="text-xs uppercase tracking-wide text-white/60">Category</p>
    <h1 class="text-3xl font-semibold text-white"><?= htmlspecialchars((string) $name) ?></h1>
    <p class="mt-3 text-sm text-white/70"><?= count($products) ?> items shimmering in this realm.</p>
</section>

<section class="mt-12">
    <?php if (!$products): ?>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-10 text-center">
            <h2 class="text-xl font-semibold text-white">No items yet</h2>
            <p class="mt-3 text-sm text-white/70">Lyra is crafting new items for this realm. Explore other constellations meanwhile.</p>
        </div>
    <?php else: ?>
        <div class="grid gap-6 md:grid-cols-3">
            <?php foreach ($products as $product): ?>
                <article class="glass-tile rounded-3xl p-4">
                    <a href="/product.php?slug=<?= urlencode($product['slug']) ?>" class="group block">
                        <div class="overflow-hidden rounded-2xl border border-white/10">
                            <img src="<?= htmlspecialchars($product['thumbnail']) ?>" alt="" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-white"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="mt-2 text-sm text-white/70 line-clamp-3"><?= htmlspecialchars($product['description']) ?></p>
                        <p class="mt-4 text-sm text-white/60">$<?= number_format((float)$product['price'], 2) ?></p>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
