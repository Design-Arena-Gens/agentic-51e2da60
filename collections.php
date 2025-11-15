<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$grouped = group_products_by_category();

require_once __DIR__ . '/includes/header.php';
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <h1 class="text-3xl font-semibold text-white">Collections</h1>
    <p class="mt-3 text-sm text-white/70">Dive into curated realms of LiquidGlass commerce, each with adaptive stories and sensory experiences.</p>
</section>

<section class="mt-12 grid gap-6 md:grid-cols-3">
    <?php foreach ($grouped as $category => $items): ?>
        <article class="glass-tile rounded-3xl p-6">
            <h2 class="text-xl font-semibold text-white"><?= htmlspecialchars($category) ?></h2>
            <p class="mt-2 text-sm text-white/70"><?= count($items) ?> pieces shimmering in this constellation.</p>
            <ul class="mt-4 space-y-2 text-sm text-white/70">
                <?php foreach (array_slice($items, 0, 5) as $item): ?>
                    <li>
                        <a href="/product.php?slug=<?= urlencode($item['slug']) ?>" class="text-white/80 hover:text-white"><?= htmlspecialchars($item['name']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="/category.php?name=<?= urlencode($category) ?>" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-nexus-200 hover:text-white">
                Explore collection
                <i class='bx bx-right-arrow-alt text-base'></i>
            </a>
        </article>
    <?php endforeach; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
