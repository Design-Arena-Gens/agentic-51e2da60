<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$term = $_GET['q'] ?? '';
$results = search_products((string) $term);

require_once __DIR__ . '/includes/header.php';
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-flux">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs uppercase tracking-wide text-white/60">Search</p>
            <h1 class="text-3xl font-semibold text-white">Results for “<?= htmlspecialchars((string) $term) ?>”</h1>
        </div>
        <p class="text-sm text-white/60"><?= count($results) ?> adaptive products surfaced.</p>
    </div>
</section>

<section class="mt-12">
    <?php if (!$results): ?>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-10 text-center">
            <h2 class="text-2xl font-semibold text-white">No matches detected</h2>
            <p class="mt-3 text-sm text-white/70">Lyra could not map this request to our catalog. Try alternative keywords or explore featured constellations.</p>
            <a href="/index.php#catalog" class="mt-6 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white hover:bg-nexus-500/70">
                Browse catalog
                <i class='bx bx-right-arrow-alt text-base'></i>
            </a>
        </div>
    <?php else: ?>
        <div class="grid gap-6 md:grid-cols-3">
            <?php foreach ($results as $product): ?>
                <article class="glass-tile rounded-3xl p-5">
                    <a href="/product.php?slug=<?= urlencode($product['slug']) ?>" class="group">
                        <div class="overflow-hidden rounded-2xl border border-white/10">
                            <img src="<?= htmlspecialchars($product['thumbnail']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="h-56 w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-xs text-white/60">
                            <span><?= htmlspecialchars($product['category']) ?></span>
                            <span>•</span>
                            <span><?= htmlspecialchars($product['subcategory'] ?? 'Signature') ?></span>
                        </div>
                        <h3 class="mt-2 text-lg font-semibold text-white"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="mt-3 text-sm text-white/70 line-clamp-3"><?= htmlspecialchars($product['description']) ?></p>
                    </a>
                    <div class="mt-5 flex items-center justify-between">
                        <span class="text-lg font-semibold text-white">$<?= number_format((float)$product['price'], 2) ?></span>
                        <button
                            class="rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white hover:bg-nexus-500/80"
                            data-add-to-cart
                            data-slug="<?= htmlspecialchars($product['slug']) ?>"
                        >
                            Add to cart
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
