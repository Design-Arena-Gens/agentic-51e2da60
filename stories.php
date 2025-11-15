<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$stories = [
    [
        'title' => 'Inside the LiquidGlass Design Language',
        'excerpt' => 'How glassmorphism evolved into sensorial commerce with holo gradients and living textures.',
        'tag' => 'Design',
    ],
    [
        'title' => 'Lyra’s Ethical AI Framework',
        'excerpt' => 'Balancing predictive power with human oversight and carbon positive guardrails.',
        'tag' => 'AI',
    ],
    [
        'title' => 'Futureproof Logistics Through Flux',
        'excerpt' => 'Meet the drone fleets, mag-lev pickups, and time lockers shaping sustainable delivery.',
        'tag' => 'Logistics',
    ],
];
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <h1 class="text-3xl font-semibold text-white">Stories</h1>
    <p class="mt-3 text-sm text-white/70">Journey behind the scenes of LiquidGlass Nexus with design, intelligence, and future-forward spotlights.</p>
</section>

<section class="mt-12 grid gap-6 md:grid-cols-3">
    <?php foreach ($stories as $story): ?>
        <article class="glass-tile rounded-3xl p-6">
            <span class="rounded-full bg-white/10 px-3 py-1 text-xs uppercase tracking-wide text-white/60"><?= htmlspecialchars($story['tag']) ?></span>
            <h2 class="mt-4 text-xl font-semibold text-white"><?= htmlspecialchars($story['title']) ?></h2>
            <p class="mt-3 text-sm text-white/70"><?= htmlspecialchars($story['excerpt']) ?></p>
            <a href="#" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-nexus-200 hover:text-white">
                Continue reading
                <i class='bx bx-right-arrow-alt text-base'></i>
            </a>
        </article>
    <?php endforeach; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
