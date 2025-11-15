<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$summary = summarise_cart();
$items = $summary['items'];

require_once __DIR__ . '/includes/header.php';
?>
<section class="grid gap-10 md:grid-cols-[1.3fr_0.7fr]">
    <div class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-flux">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-white/60">Your cart</p>
                <h1 class="text-3xl font-semibold text-white">Neuro Cart Overview</h1>
            </div>
            <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-white/70"><?= count($items) ?> items</span>
        </div>
        <div class="mt-8 space-y-4">
            <?php if (!$items): ?>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-8 text-center">
                    <h2 class="text-xl font-semibold text-white">Your cart is lucid clean</h2>
                    <p class="mt-3 text-sm text-white/70">Browse the catalog to summon items into your neuro cart.</p>
                    <a href="/index.php#catalog" class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white hover:bg-nexus-500/80">
                        Discover items
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($items as $line): ?>
                    <div class="flex gap-4 rounded-2xl border border-white/10 bg-white/5 p-4">
                        <img src="<?= htmlspecialchars($line['product']['thumbnail']) ?>" alt="" class="h-28 w-28 rounded-2xl object-cover">
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-sm uppercase tracking-wide text-white/60"><?= htmlspecialchars($line['product']['category']) ?></p>
                                    <h3 class="text-lg font-semibold text-white"><?= htmlspecialchars($line['product']['name']) ?></h3>
                                </div>
                                <form action="/api/cart.php" method="post" class="text-xs text-white/60">
                                    <input type="hidden" name="slug" value="<?= htmlspecialchars($line['product']['slug']) ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <button class="rounded-full border border-white/20 px-3 py-1 hover:border-red-400 hover:text-red-200">Remove</button>
                                </form>
                            </div>
                            <p class="mt-3 text-sm text-white/70"><?= htmlspecialchars($line['product']['description']) ?></p>
                            <div class="mt-4 flex items-center justify-between text-sm text-white/70">
                                <span><?= (int)$line['quantity'] ?> × $<?= number_format((float)$line['product']['price'], 2) ?></span>
                                <span>$<?= number_format((float)$line['line_price'], 2) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <aside class="space-y-6">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">Cart summary</h2>
            <dl class="mt-4 space-y-3 text-sm text-white/70">
                <div class="flex justify-between">
                    <dt>Subtotal</dt>
                    <dd>$<?= number_format((float)$summary['subtotal'], 2) ?></dd>
                </div>
                <div class="flex justify-between">
                    <dt>Shipping</dt>
                    <dd><?= $summary['shipping'] > 0 ? '$' . number_format((float)$summary['shipping'], 2) : 'Complimentary' ?></dd>
                </div>
                <div class="flex justify-between">
                    <dt>AI loyalty boost</dt>
                    <dd>- $<?= number_format((float)$summary['ai_discount'], 2) ?></dd>
                </div>
                <div class="flex justify-between text-white font-semibold">
                    <dt>Total</dt>
                    <dd>$<?= number_format((float)$summary['total'], 2) ?></dd>
                </div>
            </dl>
            <p class="mt-4 text-xs text-white/60">Tier: <?= $summary['loyalty_tier']['name'] ?> · <?= $summary['loyalty_tier']['perk'] ?></p>
            <a href="/checkout.php" class="mt-6 flex items-center justify-center rounded-full bg-gradient-to-r from-nexus-500 via-indigo-500 to-sky-500 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:shadow-aurora">
                Proceed to checkout
            </a>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-sm text-white/70">
            <h3 class="text-lg font-semibold text-white">Personalisation insight</h3>
            <p class="mt-2"><?= build_personalisation_pitch((float)$summary['subtotal']) ?></p>
        </div>
    </aside>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
