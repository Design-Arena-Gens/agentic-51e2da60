<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$product = find_product_by_slug((string) $slug);

if (!$product) {
    header('Location: /index.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';

$related = array_filter(load_products(), static fn(array $item): bool => $item['category'] === $product['category'] && $item['slug'] !== $product['slug']);
$related = array_slice($related, 0, 4);
?>
<section class="grid gap-10 md:grid-cols-[1.2fr_1fr]">
    <div class="space-y-4">
        <div class="overflow-hidden rounded-3xl border border-white/10">
            <img src="<?= htmlspecialchars($product['thumbnail']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full object-cover">
        </div>
        <?php if (!empty($product['gallery'])): ?>
            <div class="flex gap-4 overflow-x-auto rounded-2xl border border-white/10 bg-white/5 p-4 scrollbar-thin">
                <?php foreach ($product['gallery'] as $image): ?>
                    <img src="<?= htmlspecialchars($image) ?>" alt="" class="h-24 w-36 rounded-xl object-cover">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-flux">
        <div class="flex items-center gap-3 text-xs uppercase tracking-wide text-white/60">
            <span class="rounded-full bg-white/10 px-3 py-1"><?= htmlspecialchars($product['category']) ?></span>
            <span><?= htmlspecialchars($product['subcategory'] ?? 'Signature') ?></span>
        </div>
        <h1 class="mt-4 text-3xl font-semibold text-white"><?= htmlspecialchars($product['name']) ?></h1>
        <div class="mt-4 flex items-center gap-4 text-sm text-white/70">
            <span class="flex items-center gap-1"><i class='bx bxs-star text-lg text-amber-400'></i><?= number_format((float)$product['rating'], 1) ?></span>
            <span><?= number_format((int)$product['reviews']) ?> reviews</span>
            <span><?= (int)$product['inventory'] ?> in nebula stock</span>
        </div>
        <p class="mt-6 text-sm text-white/70 leading-relaxed"><?= htmlspecialchars($product['description']) ?></p>
        <?php if (!empty($product['tags'])): ?>
            <div class="mt-6 flex flex-wrap gap-2">
                <?php foreach ($product['tags'] as $tag): ?>
                    <span class="rounded-full border border-white/10 bg-white/10 px-3 py-1 text-xs uppercase tracking-wide text-white/60"><?= htmlspecialchars($tag) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="mt-8 flex items-center justify-between">
            <div>
                <p class="text-sm text-white/60">Chrono price</p>
                <p class="text-3xl font-semibold text-white">$<?= number_format((float)$product['price'], 2) ?></p>
            </div>
            <div class="flex items-center gap-2">
                <button
                    class="rounded-full bg-gradient-to-r from-nexus-500 via-indigo-500 to-sky-500 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:shadow-aurora"
                    data-add-to-cart
                    data-slug="<?= htmlspecialchars($product['slug']) ?>"
                    data-quantity="1"
                >
                    Add to cart
                </button>
                <button class="rounded-full border border-white/20 px-4 py-2 text-xs text-white/80 hover:border-nexus-400">Wishlist</button>
            </div>
        </div>
        <div class="mt-8 space-y-4 rounded-2xl border border-white/10 bg-white/5 p-5 text-sm text-white/70">
            <div class="flex items-center gap-3">
                <i class='bx bx-chip text-xl text-nexus-200'></i>
                <p>Includes neuro concierge setup and reflective onboarding ritual.</p>
            </div>
            <div class="flex items-center gap-3">
                <i class='bx bx-cycling text-xl text-nexus-200'></i>
                <p>Flux drone delivery available in 90+ megacities within 2 hours.</p>
            </div>
            <div class="flex items-center gap-3">
                <i class='bx bx-recycle text-xl text-nexus-200'></i>
                <p>Infinite loop recycling pledge with carbon-negative footprint.</p>
            </div>
        </div>
    </div>
</section>

<?php if ($related): ?>
    <section class="mt-16">
        <h2 class="text-2xl font-semibold text-white">Related in <?= htmlspecialchars($product['category']) ?></h2>
        <div class="mt-6 grid gap-6 md:grid-cols-4">
            <?php foreach ($related as $item): ?>
                <a href="/product.php?slug=<?= urlencode($item['slug']) ?>" class="glass-tile rounded-3xl p-4">
                    <div class="overflow-hidden rounded-2xl border border-white/10">
                        <img src="<?= htmlspecialchars($item['thumbnail']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="h-40 w-full object-cover transition duration-500 hover:scale-105">
                    </div>
                    <p class="mt-3 text-xs uppercase tracking-wide text-white/60"><?= htmlspecialchars($item['subcategory'] ?? 'Signature') ?></p>
                    <p class="text-sm font-semibold text-white"><?= htmlspecialchars($item['name']) ?></p>
                    <p class="mt-1 text-sm text-white/70">$<?= number_format((float)$item['price'], 2) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';
