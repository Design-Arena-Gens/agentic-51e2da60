<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$recommended = recommended_products();
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <div class="grid gap-8 md:grid-cols-[1.1fr_0.9fr] md:items-center">
        <div>
            <p class="text-xs uppercase tracking-wide text-white/60">Neuro concierge</p>
            <h1 class="text-4xl font-semibold text-white">Meet Lyra inside the AI Lab</h1>
            <p class="mt-4 text-sm text-white/70 max-w-xl">Lyra orchestrates neural insights across product, service, and sustainability constellations. Tap into AI bundles, explainers, and sensory storytelling hand-crafted with LiquidGlass ethics.</p>
            <div class="mt-6 grid gap-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-white">Proactive Insight</p>
                    <p class="mt-2 text-sm text-white/70">Lyra monitors your shopping cadence across devices and surfaces holographic previews before you even search.</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-white">Responsible Intelligence</p>
                    <p class="mt-2 text-sm text-white/70">All recommendations are bias-tested, sustainability aligned, and human-coached for nuance.</p>
                </div>
            </div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-nexus-600/30 via-indigo-500/20 to-sky-500/30 p-8">
            <div class="flex items-center gap-4">
                <div class="h-16 w-16 rounded-full bg-gradient-to-br from-nexus-500 via-indigo-500 to-cyan-500 flex items-center justify-center text-2xl">
                    <i class='bx bx-bot'></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">Lyra · Neuro Cartographer</p>
                    <p class="text-xs text-white/60">Mood: Euphoric Discovery</p>
                </div>
            </div>
            <p class="mt-6 text-sm text-white/80 leading-relaxed">“I analyse millions of micro-moments to map the perfect constellation of goods, experiences, and services. Your purchases become stories, your choices ripple across timelines.”</p>
            <button class="mt-6 w-full rounded-full border border-white/20 px-5 py-3 text-sm font-semibold uppercase tracking-wide text-white/80 backdrop-blur hover:border-nexus-400 hover:text-white">
                Launch live session
            </button>
        </div>
    </div>
</section>

<section class="mt-12">
    <h2 class="text-2xl font-semibold text-white">AI generated bundles</h2>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
        <?php foreach (array_slice($recommended, 0, 3) as $item): ?>
            <article class="glass-tile rounded-3xl p-5">
                <div class="overflow-hidden rounded-2xl border border-white/10">
                    <img src="<?= htmlspecialchars($item['thumbnail']) ?>" alt="" class="h-48 w-full object-cover">
                </div>
                <h3 class="mt-4 text-lg font-semibold text-white"><?= htmlspecialchars($item['name']) ?></h3>
                <p class="mt-2 text-sm text-white/70"><?= htmlspecialchars($item['description']) ?></p>
                <p class="mt-4 text-sm text-white/60"><?= htmlspecialchars($item['category']) ?> • $<?= number_format((float)$item['price'], 2) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
