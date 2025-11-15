<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <h1 class="text-3xl font-semibold text-white">Contact LiquidGlass</h1>
    <p class="mt-3 text-sm text-white/70">Reach our team for partnerships, press, or community collaborations.</p>
</section>

<section class="mt-12 grid gap-10 md:grid-cols-[1.1fr_0.9fr]">
    <form class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-flux space-y-4">
        <div class="grid gap-4 md:grid-cols-2">
            <label class="flex flex-col text-sm text-white/70">Full name
                <input class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none" placeholder="Vega Orion">
            </label>
            <label class="flex flex-col text-sm text-white/70">Email
                <input class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none" placeholder="vega@nexus.space">
            </label>
        </div>
        <label class="flex flex-col text-sm text-white/70">Topic
            <select class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none">
                <option>Partnership</option>
                <option>Press</option>
                <option>Community</option>
                <option>Support</option>
            </select>
        </label>
        <label class="flex flex-col text-sm text-white/70">Message
            <textarea rows="4" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none" placeholder="Share your vision with us."></textarea>
        </label>
        <button class="w-full rounded-full bg-gradient-to-r from-nexus-500 via-indigo-500 to-sky-500 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:shadow-aurora">Send transmission</button>
    </form>
    <div class="space-y-6">
        <div class="glass-tile rounded-3xl p-6">
            <h2 class="text-xl font-semibold text-white">Studio</h2>
            <p class="mt-3 text-sm text-white/70">LiquidGlass Labs<br>Quantum Pier 07<br>Neo Metropolis, Earth</p>
        </div>
        <div class="glass-tile rounded-3xl p-6">
            <h2 class="text-xl font-semibold text-white">Signals</h2>
            <p class="mt-3 text-sm text-white/70">press@liquidglass.space<br>creators@liquidglass.space<br>support@liquidglass.space</p>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
