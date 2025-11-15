<?php
declare(strict_types=1);

$events = load_launch_events();
$paymentMethods = payment_methods();
$featureCatalog = load_feature_catalog();
?>
    </main>
    <section class="mx-auto max-w-7xl px-6 pb-16">
        <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-flux">
            <div class="grid gap-12 p-10 md:grid-cols-3">
                <div>
                    <h2 class="text-2xl font-semibold text-white">Launch Timeline</h2>
                    <p class="mt-3 text-sm text-white/70">Here is what is unfolding across the LiquidGlass Nexus.</p>
                    <div class="mt-6 flex flex-col gap-4">
                        <?php foreach ($events as $event): ?>
                            <article class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-nexus-300">
                                    <span class="rounded-full bg-nexus-500/20 px-2 py-1 text-nexus-100"><?= $event['badge'] ?></span>
                                </div>
                                <h3 class="mt-3 text-lg font-semibold text-white"><?= $event['title'] ?></h3>
                                <p class="mt-2 text-sm text-white/70"><?= $event['description'] ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div>
                    <h2 class="text-2xl font-semibold text-white">Payment constellations</h2>
                    <p class="mt-3 text-sm text-white/70">Choose from frictionless, future-forward checkout experiences.</p>
                    <ul class="mt-6 space-y-4">
                        <?php foreach ($paymentMethods as $method): ?>
                            <li class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-lg font-semibold text-white"><?= $method['name'] ?></span>
                                    <span class="text-xs font-semibold uppercase tracking-wide text-nexus-300">Fee <?= number_format($method['fee'] * 100, 1) ?>%</span>
                                </div>
                                <p class="mt-2 text-sm text-white/70"><?= $method['description'] ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h2 class="text-2xl font-semibold text-white">Capability atlas</h2>
                    <p class="mt-3 text-sm text-white/70">Dive into our pillars across modern, AI, futuristic, and unique realms.</p>
                    <div class="mt-5 grid grid-cols-2 gap-3 text-xs text-white/70">
                        <?php foreach ($featureCatalog as $category => $features): ?>
                            <a
                                href="/features.php#<?= $category ?>"
                                class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 hover:border-nexus-400 hover:bg-nexus-500/10 transition"
                            >
                                <span class="block text-sm font-semibold capitalize text-white"><?= $category ?></span>
                                <span><?= count($features) ?> visions</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer class="border-t border-white/10 bg-slate-950/90 py-12">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6 md:flex-row md:justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-nexus-500 via-indigo-500 to-cyan-500 text-2xl font-bold shadow-aurora">
                        LG
                    </span>
                    <div>
                        <p class="text-lg font-semibold text-white"><?= SITE_NAME ?></p>
                        <p class="text-sm text-white/60">Liquid commerce, glass clarity.</p>
                    </div>
                </div>
                <p class="mt-4 max-w-md text-sm text-white/60">Fuelled by neuro-personalisation, designed for conscious futures, anchored in LiquidGlass design language.</p>
            </div>
            <div class="grid grid-cols-2 gap-8 text-sm text-white/70 md:grid-cols-4">
                <div>
                    <p class="text-sm font-semibold text-white">Explore</p>
                    <ul class="mt-3 space-y-2">
                        <li><a href="/index.php#catalog" class="hover:text-white">Catalog</a></li>
                        <li><a href="/collections.php" class="hover:text-white">Collections</a></li>
                        <li><a href="/stories.php" class="hover:text-white">Stories</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">Intelligence</p>
                    <ul class="mt-3 space-y-2">
                        <li><a href="/ai-lab.php" class="hover:text-white">AI Lab</a></li>
                        <li><a href="/future-timeline.php" class="hover:text-white">Timeline</a></li>
                        <li><a href="/signals.php" class="hover:text-white">Signals</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">Support</p>
                    <ul class="mt-3 space-y-2">
                        <li><a href="/support.php" class="hover:text-white">Help Center</a></li>
                        <li><a href="/returns.php" class="hover:text-white">Returns</a></li>
                        <li><a href="/contact.php" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">Connect</p>
                    <ul class="mt-3 space-y-2">
                        <li><a href="#" class="hover:text-white">NeuroCast</a></li>
                        <li><a href="#" class="hover:text-white">Creator Hub</a></li>
                        <li><a href="#" class="hover:text-white">Investor Brief</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="mx-auto mt-8 flex max-w-7xl flex-col items-center justify-between gap-4 px-6 text-xs text-white/60 md:flex-row">
            <p>© <?= date('Y') ?> <?= SITE_NAME ?>. Crafted in LiquidGlass Labs.</p>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-white">Privacy</a>
                <a href="#" class="hover:text-white">Terms</a>
                <a href="#" class="hover:text-white">Accessibility</a>
            </div>
        </div>
    </footer>
    <script src="/assets/js/app.js" type="module"></script>
</body>
</html>
