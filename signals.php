<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$signals = [
    ['label' => 'Demand Pulse', 'value' => '+18%', 'description' => 'Adaptive apparel spiking in Neo Metropolis corridors.'],
    ['label' => 'Sustainability Index', 'value' => '92/100', 'description' => 'Carbon-positive deliveries outpacing last quarter by 24%.'],
    ['label' => 'Community Vibes', 'value' => 'Glow', 'description' => 'Creator collective launching 32 holo pop-ups this week.'],
];
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <h1 class="text-3xl font-semibold text-white">Signals Dashboard</h1>
    <p class="mt-3 text-sm text-white/70">Real-time telemetry from the LiquidGlass Nexus spanning demand, sustainability, community, and innovation.</p>
</section>

<section class="mt-12 grid gap-6 md:grid-cols-3">
    <?php foreach ($signals as $signal): ?>
        <div class="glass-tile rounded-3xl p-6">
            <p class="text-xs uppercase tracking-wide text-white/60"><?= htmlspecialchars($signal['label']) ?></p>
            <p class="mt-4 text-3xl font-semibold text-white"><?= htmlspecialchars($signal['value']) ?></p>
            <p class="mt-3 text-sm text-white/70"><?= htmlspecialchars($signal['description']) ?></p>
        </div>
    <?php endforeach; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
