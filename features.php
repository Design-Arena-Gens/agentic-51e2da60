<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$catalog = load_feature_catalog();

require_once __DIR__ . '/includes/header.php';
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs uppercase tracking-wide text-white/60">Capability atlas</p>
            <h1 class="text-3xl font-semibold text-white">LiquidGlass Feature Universe</h1>
            <p class="mt-3 max-w-2xl text-sm text-white/70">Explore 400+ capabilities spanning modern commerce, neural intelligence, futuristic imagination, and LiquidGlass-only innovations.</p>
        </div>
        <div class="flex gap-3">
            <?php foreach (array_keys($catalog) as $index => $category): ?>
                <button
                    data-feature-filter="<?= htmlspecialchars($category) ?>"
                    class="rounded-full border border-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wide <?= $index === 0 ? 'bg-white/20 text-white' : 'text-white/70 hover:text-white hover:border-nexus-400' ?>"
                >
                    <?= htmlspecialchars($category) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="mt-12">
    <ul class="grid gap-4 md:grid-cols-3" data-feature-viewer>
        <?php foreach (array_slice($catalog['modern'], 0, 9) as $feature): ?>
            <li class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <span class="text-sm text-white/80"><?= htmlspecialchars($feature) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
