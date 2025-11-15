<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$summary = summarise_cart();
$methods = payment_methods();

require_once __DIR__ . '/includes/header.php';
?>
<section class="grid gap-10 md:grid-cols-[1.1fr_0.9fr]">
    <div class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-flux">
        <h1 class="text-3xl font-semibold text-white">Checkout · Neuro Tunnel</h1>
        <p class="mt-3 text-sm text-white/70">Secure quantum checkout orchestrated by Lyra with carbon-positive assurance.</p>
        <form class="mt-8 space-y-6">
            <fieldset class="space-y-3">
                <legend class="text-sm font-semibold uppercase tracking-wide text-white/60">Identity credentials</legend>
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="flex flex-col text-sm text-white/70">
                        Full name
                        <input type="text" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 focus:border-nexus-400 focus:outline-none" placeholder="Nova Andromeda">
                    </label>
                    <label class="flex flex-col text-sm text-white/70">
                        Email
                        <input type="email" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 focus:border-nexus-400 focus:outline-none" placeholder="nova@liquidglass.space">
                    </label>
                </div>
            </fieldset>
            <fieldset class="space-y-3">
                <legend class="text-sm font-semibold uppercase tracking-wide text-white/60">Delivery coordinates</legend>
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="flex flex-col text-sm text-white/70">
                        Address
                        <input type="text" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 focus:border-nexus-400 focus:outline-none" placeholder="Orbital Tower 11, Suite 88">
                    </label>
                    <label class="flex flex-col text-sm text-white/70">
                        City
                        <input type="text" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 focus:border-nexus-400 focus:outline-none" placeholder="Neo Metropolis">
                    </label>
                    <label class="flex flex-col text-sm text-white/70">
                        Region
                        <input type="text" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 focus:border-nexus-400 focus:outline-none" placeholder="Aurora Belt">
                    </label>
                    <label class="flex flex-col text-sm text-white/70">
                        Postal code
                        <input type="text" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white placeholder:text-white/40 focus:border-nexus-400 focus:outline-none" placeholder="IX-5201">
                    </label>
                </div>
            </fieldset>
            <fieldset class="space-y-3">
                <legend class="text-sm font-semibold uppercase tracking-wide text-white/60">Payment flux</legend>
                <div class="space-y-3">
                    <?php foreach ($methods as $index => $method): ?>
                        <label class="flex cursor-pointer items-start gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 hover:border-nexus-400">
                            <input type="radio" name="payment_method" value="<?= htmlspecialchars($method['code']) ?>" <?= $index === 0 ? 'checked' : '' ?> class="mt-1 accent-nexus-400">
                            <div>
                                <span class="text-sm font-semibold text-white"><?= htmlspecialchars($method['name']) ?></span>
                                <p class="text-xs text-white/60"><?= htmlspecialchars($method['description']) ?></p>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <fieldset class="space-y-3">
                <legend class="text-sm font-semibold uppercase tracking-wide text-white/60">Chronicle note</legend>
                <textarea class="w-full rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-white/40 focus:border-nexus-400 focus:outline-none" rows="3" placeholder="Leave a note for Lyra or request a holo unboxing ritual."></textarea>
            </fieldset>
            <button type="submit" class="w-full rounded-full bg-gradient-to-r from-nexus-500 via-indigo-500 to-sky-500 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:shadow-aurora">
                Confirm neuro checkout
            </button>
        </form>
    </div>
    <aside class="space-y-6">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold text-white">Order snapshot</h2>
            <dl class="mt-4 space-y-3 text-sm text-white/70">
                <div class="flex justify-between"><dt>Subtotal</dt><dd>$<?= number_format((float)$summary['subtotal'], 2) ?></dd></div>
                <div class="flex justify-between"><dt>Shipping</dt><dd><?= $summary['shipping'] > 0 ? '$' . number_format((float)$summary['shipping'], 2) : 'Complimentary' ?></dd></div>
                <div class="flex justify-between"><dt>Loyalty boost</dt><dd>- $<?= number_format((float)$summary['ai_discount'], 2) ?></dd></div>
                <div class="flex justify-between text-white font-semibold"><dt>Total due</dt><dd>$<?= number_format((float)$summary['total'], 2) ?></dd></div>
            </dl>
            <p class="mt-4 text-xs text-white/60">Tier <?= $summary['loyalty_tier']['name'] ?> · <?= $summary['loyalty_tier']['perk'] ?></p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-sm text-white/70">
            <h3 class="text-lg font-semibold text-white">Security</h3>
            <p class="mt-2">Quantum encrypted &bull; Biometrics optional &bull; Carbon positive credit escrow.</p>
        </div>
    </aside>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
