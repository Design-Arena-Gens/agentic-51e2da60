<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$products = load_products();
$featured = featured_products();
$recommended = recommended_products();
$grouped = group_products_by_category();
?>
<section class="relative overflow-hidden rounded-3xl border border-white/10 bg-white/5 p-12 shadow-flux">
    <div class="absolute inset-0 -z-10" data-hero-bg>
        <div class="floating-glow left-10 top-10 h-56 w-56 bg-nexus-500/30"></div>
        <div class="floating-glow bottom-10 right-16 h-72 w-72 bg-sky-500/20"></div>
    </div>
    <div class="grid gap-12 md:grid-cols-[1.6fr_1fr] md:items-center">
        <div>
            <p class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-4 py-1 text-xs uppercase tracking-wide text-white/70">
                <i class='bx bx-planet text-base text-nexus-200'></i>
                Welcome to <?= SITE_NAME ?>
            </p>
            <h1 class="mt-6 text-4xl font-semibold leading-snug text-white md:text-5xl">
                Liquid glass storefronts for every timeline you roam.
            </h1>
            <p class="mt-6 max-w-xl text-lg text-white/70">
                Discover adaptive goods, holo-browsing, and AI concierge choreography inside a commerce universe engineered for the modern, the neural, and the future-bound.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="#catalog" class="rounded-full bg-gradient-to-r from-nexus-500 via-indigo-500 to-sky-500 px-6 py-3 text-sm font-semibold text-white shadow-aurora hover:shadow-lg">
                    Explore Catalog
                </a>
                <a href="/ai-lab.php" class="rounded-full border border-white/20 px-6 py-3 text-sm font-semibold text-white/80 backdrop-blur hover:border-nexus-400 hover:text-white">
                    Meet Lyra AI
                </a>
            </div>
            <div class="mt-8 flex items-center gap-6 text-xs text-white/60">
                <div class="flex items-center gap-2">
                    <i class='bx bx-bot text-lg text-nexus-200'></i>
                    <span>Neuro concierge online</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class='bx bx-shield-quarter text-lg text-nexus-200'></i>
                    <span>Quantum encrypted checkout</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class='bx bx-leaf text-lg text-nexus-200'></i>
                    <span>Planet-positive logistics</span>
                </div>
            </div>
        </div>
        <div class="relative">
            <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 backdrop-blur-lg">
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-sm text-white/70">
                        <span>Mood vector</span>
                        <span data-mood-ticker>Hyperdrive Momentum</span>
                    </div>
                    <div class="h-3 w-full overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-gradient-to-r from-nexus-500 via-indigo-500 to-fuchsia-500" style="width: 72%"></div>
                    </div>
                    <div class="flex items-center justify-between text-sm text-white/70">
                        <span>Persona</span>
                        <span>Lyra · Neuro Cartographer</span>
                    </div>
                </div>
                <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-4" data-ai-recommender>
                    <!-- Populated by JS -->
                </div>
                <p class="mt-4 text-xs text-white/60" data-ai-whisper>Calibrating neuro-cart... aligning stardust preferences.</p>
            </div>
        </div>
    </div>
</section>

<section class="mt-16" id="experience">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="glass-tile rounded-3xl p-6" data-animate-in>
            <h3 class="text-xl font-semibold text-white">Modern Commerce</h3>
            <p class="mt-3 text-sm text-white/70">Connected journeys across mobile, holo, and in-person storefronts with real-time orchestration.</p>
            <ul class="mt-4 space-y-2 text-sm text-white/60">
                <li>• Adaptive product drops with neural analytics</li>
                <li>• Flash fulfillment lanes via Flux drones</li>
                <li>• Loyalty experiences that shimmer in liquid glass</li>
            </ul>
        </div>
        <div class="glass-tile rounded-3xl p-6" data-animate-in>
            <h3 class="text-xl font-semibold text-white">AI Intelligence</h3>
            <p class="mt-3 text-sm text-white/70">Meet Lyra, your neuro concierge fusing predictive insights with creator-crafted storytelling.</p>
            <ul class="mt-4 space-y-2 text-sm text-white/60">
                <li>• Generative bundles curated on the fly</li>
                <li>• Mood-synced support available 24/7</li>
                <li>• Carbon-positive recommendations and alerts</li>
            </ul>
        </div>
        <div class="glass-tile rounded-3xl p-6" data-animate-in>
            <h3 class="text-xl font-semibold text-white">Future Forward</h3>
            <p class="mt-3 text-sm text-white/70">Teleport into future showrooms with holo-commerce and time-shifted deliveries.</p>
            <ul class="mt-4 space-y-2 text-sm text-white/60">
                <li>• Metaverse-ready avatars for each purchase</li>
                <li>• Bio-synced wellness calibrations</li>
                <li>• Chrono vaults keeping goods in stasis</li>
            </ul>
        </div>
    </div>
</section>

<section class="mt-16" id="catalog">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-semibold text-white">Featured constellations</h2>
            <p class="mt-2 text-sm text-white/60">Dive into the curated glass cases trending inside <?= SITE_NAME ?>.</p>
        </div>
        <a href="/collections.php" class="text-sm text-nexus-200 hover:text-white">View all collections →</a>
    </div>
    <div class="mt-10 grid gap-6 md:grid-cols-3">
        <?php foreach ($featured as $item): ?>
            <article class="glass-tile rounded-3xl p-5">
                <div class="relative overflow-hidden rounded-2xl border border-white/10">
                    <img src="<?= htmlspecialchars($item['thumbnail']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="h-56 w-full object-cover transition duration-500 hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <p class="text-xs uppercase tracking-wide text-white/70"><?= htmlspecialchars($item['category']) ?></p>
                        <h3 class="text-lg font-semibold text-white"><?= htmlspecialchars($item['name']) ?></h3>
                    </div>
                </div>
                <p class="mt-4 text-sm text-white/70 line-clamp-3"><?= htmlspecialchars($item['description']) ?></p>
                <div class="mt-5 flex items-center justify-between">
                    <span class="text-lg font-semibold text-white">$<?= number_format((float)$item['price'], 2) ?></span>
                    <button
                        class="rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white hover:bg-nexus-500/80"
                        data-add-to-cart
                        data-slug="<?= htmlspecialchars($item['slug']) ?>"
                    >
                        Add to cart
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="mt-16">
    <div class="rounded-3xl border border-white/10 bg-gradient-to-r from-nexus-600/40 via-indigo-600/30 to-sky-500/20 p-10">
        <div class="grid gap-8 md:grid-cols-[1.2fr_1fr] md:items-center">
            <div>
                <h2 class="text-3xl font-semibold text-white">Neuro-curated for you</h2>
                <p class="mt-3 text-sm text-white/70">Lyra analysed your browsing constellations and surfaced these stories.</p>
                <div class="mt-6 grid gap-4">
                    <?php foreach (array_slice($recommended, 0, 3) as $item): ?>
                        <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/10 p-3">
                            <img src="<?= htmlspecialchars($item['thumbnail']) ?>" class="h-16 w-16 rounded-xl object-cover" alt="">
                            <div>
                                <p class="text-sm font-semibold text-white"><?= htmlspecialchars($item['name']) ?></p>
                                <p class="text-xs text-white/60"><?= htmlspecialchars($item['category']) ?> • $<?= number_format((float)$item['price'], 2) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/10 p-6">
                <h3 class="text-lg font-semibold text-white">Loyalty accelerant</h3>
                <p class="mt-2 text-sm text-white/70">You are 74 points from unlocking Aurora tier. Complete curated quests to accelerate.</p>
                <div class="mt-5 space-y-4 text-sm text-white/70">
                    <p>• Share a holo unboxing to earn 20 points.</p>
                    <p>• Invite a friend to the Creator Collective for 35 points.</p>
                    <p>• Activate carbon syncing for a bonus 19 points.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mt-16">
    <h2 class="text-3xl font-semibold text-white">Discover by realm</h2>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
        <?php foreach ($grouped as $category => $items): ?>
            <div class="glass-tile rounded-3xl p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-white"><?= htmlspecialchars($category) ?></h3>
                    <span class="rounded-full bg-white/10 px-3 py-1 text-xs uppercase tracking-wide text-white/70"><?= count($items) ?> items</span>
                </div>
                <ul class="mt-4 space-y-3 text-sm text-white/70">
                    <?php foreach (array_slice($items, 0, 4) as $item): ?>
                        <li class="flex items-center justify-between">
                            <a href="/product.php?slug=<?= urlencode($item['slug']) ?>" class="text-white/80 hover:text-white"><?= htmlspecialchars($item['name']) ?></a>
                            <span class="text-xs text-white/50">$<?= number_format((float)$item['price'], 0) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="/category.php?name=<?= urlencode($category) ?>" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-nexus-200 hover:text-white">
                    Explore realm
                    <i class='bx bx-right-arrow-alt text-base'></i>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
