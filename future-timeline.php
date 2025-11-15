<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$timeline = [
    [
        'year' => '2024',
        'title' => 'LiquidGlass Nexus Launch',
        'detail' => 'Global rollout of LiquidGlass UI, neuro concierge Lyra, and holo commerce arenas.',
    ],
    [
        'year' => '2025',
        'title' => 'Chrono Commerce Logistics',
        'detail' => 'Time-shifted delivery lockers and Flux drones powering 2-hour orbit arrivals.',
    ],
    [
        'year' => '2026',
        'title' => 'Metaverse Atlas Bridge',
        'detail' => 'Seamless teleportation between physical showrooms and metaverse dwellings.',
    ],
    [
        'year' => '2027',
        'title' => 'Bio-Sync Product Fabrication',
        'detail' => 'Products attune to your biometrics with adaptive materials and self-healing surfaces.',
    ],
    [
        'year' => '2028',
        'title' => 'Quantum Checkout Mesh',
        'detail' => 'Quantum encrypted payments across the StellarPay network with zero-latency trust.',
    ],
];
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <h1 class="text-3xl font-semibold text-white">Future Timeline</h1>
    <p class="mt-3 text-sm text-white/70 max-w-2xl">Witness the LiquidGlass roadmap as we push commerce into new realities. Each milestone blends human creativity with neuro intelligence and planet-positive design.</p>
</section>

<section class="mt-12 space-y-6">
    <?php foreach ($timeline as $entry): ?>
        <article class="glass-tile rounded-3xl p-6">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <span class="rounded-full border border-white/20 px-4 py-1 text-xs font-semibold uppercase tracking-wide text-nexus-200"><?= htmlspecialchars($entry['year']) ?></span>
                <h2 class="text-2xl font-semibold text-white"><?= htmlspecialchars($entry['title']) ?></h2>
            </div>
            <p class="mt-4 text-sm text-white/70"><?= htmlspecialchars($entry['detail']) ?></p>
        </article>
    <?php endforeach; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
