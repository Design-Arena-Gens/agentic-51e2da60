<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <h1 class="text-3xl font-semibold text-white">Support Hub</h1>
    <p class="mt-3 text-sm text-white/70">Lyra and our human concierge team are here to guide you through every LiquidGlass experience.</p>
</section>

<section class="mt-12 grid gap-6 md:grid-cols-3">
    <div class="glass-tile rounded-3xl p-6">
        <h2 class="text-xl font-semibold text-white">Instant Answers</h2>
        <p class="mt-3 text-sm text-white/70">Browse our knowledge base covering holo commerce, AI experiences, and deliveries.</p>
        <a href="#" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-nexus-200 hover:text-white">
            Launch help center
            <i class='bx bx-right-arrow-alt text-base'></i>
        </a>
    </div>
    <div class="glass-tile rounded-3xl p-6">
        <h2 class="text-xl font-semibold text-white">Lyra Live Chat</h2>
        <p class="mt-3 text-sm text-white/70">Start a neuro session with Lyra for personalised assistance, available 24/7.</p>
        <a href="#" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-nexus-200 hover:text-white">
            Connect now
            <i class='bx bx-right-arrow-alt text-base'></i>
        </a>
    </div>
    <div class="glass-tile rounded-3xl p-6">
        <h2 class="text-xl font-semibold text-white">Concierge Call</h2>
        <p class="mt-3 text-sm text-white/70">Schedule a holo call with our support concierges to resolve anything complex.</p>
        <a href="#" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-nexus-200 hover:text-white">
            Book a session
            <i class='bx bx-right-arrow-alt text-base'></i>
        </a>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
