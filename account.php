<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
<section class="rounded-3xl border border-white/10 bg-white/5 p-10 shadow-flux">
    <h1 class="text-3xl font-semibold text-white">Account Portal</h1>
    <p class="mt-3 text-sm text-white/70">Sign in to access your orders, loyalty points, and Lyra’s personalised quests.</p>
</section>

<section class="mt-12 grid gap-8 md:grid-cols-2">
    <form class="glass-tile rounded-3xl p-8 space-y-4">
        <h2 class="text-xl font-semibold text-white">Sign In</h2>
        <label class="flex flex-col text-sm text-white/70">Email
            <input type="email" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none" placeholder="you@nexus.space">
        </label>
        <label class="flex flex-col text-sm text-white/70">Password
            <input type="password" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none">
        </label>
        <button class="w-full rounded-full bg-gradient-to-r from-nexus-500 via-indigo-500 to-sky-500 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:shadow-aurora">Enter Nexus</button>
        <a href="#" class="block text-center text-xs text-white/60 hover:text-white">Forgot password?</a>
    </form>
    <form class="glass-tile rounded-3xl p-8 space-y-4">
        <h2 class="text-xl font-semibold text-white">Create Account</h2>
        <label class="flex flex-col text-sm text-white/70">Full name
            <input type="text" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none">
        </label>
        <label class="flex flex-col text-sm text-white/70">Email
            <input type="email" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none">
        </label>
        <label class="flex flex-col text-sm text-white/70">Password
            <input type="password" class="mt-2 rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white focus:border-nexus-400 focus:outline-none">
        </label>
        <button class="w-full rounded-full border border-white/20 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white/80 hover:border-nexus-400 hover:text-white">Join the Nexus</button>
    </form>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
