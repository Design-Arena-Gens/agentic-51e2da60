<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

start_session_if_needed();

$cartSummary = summarise_cart();
$cartCount = array_sum(array_map(
    static fn(array $item): int => $item['quantity'],
    $cartSummary['items']
));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= SITE_NAME ?> · Liquid Glass Commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { nexus: ['"Poppins"', 'ui-sans-serif', 'system-ui'] },
                    colors: {
                        nexus: {
                            50: '#f5f9ff',
                            100: '#e7f0ff',
                            200: '#c5dbff',
                            300: '#9cc0ff',
                            400: '#709aff',
                            500: '#4a6dff',
                            600: '#3146db',
                            700: '#2633ad',
                            800: '#1c2575',
                            900: '#131945'
                        },
                        glass: {
                            50: 'rgba(255,255,255,0.12)',
                            100: 'rgba(255,255,255,0.18)',
                            200: 'rgba(255,255,255,0.24)',
                        }
                    },
                    backdropBlur: { glass: '24px' },
                    boxShadow: {
                        aurora: '0 20px 45px rgba(80, 112, 255, 0.35)',
                        flux: 'inset 0 1px 0 rgba(255,255,255,0.3), 0 20px 60px rgba(79, 117, 255, 0.2)'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/custom.css">
</head>
<body class="bg-slate-950 text-white font-nexus antialiased">
    <div class="fixed inset-0 -z-50 overflow-hidden">
        <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-gradient-to-br from-nexus-500/60 via-indigo-500/40 to-sky-500/30 blur-3xl"></div>
        <div class="absolute top-40 -left-20 h-[28rem] w-[28rem] rounded-full bg-gradient-to-br from-violet-500/40 via-fuchsia-500/30 to-nexus-500/20 blur-3xl"></div>
    </div>
    <header class="sticky top-0 z-40 backdrop-blur-glass bg-slate-900/60 border-b border-white/10">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-nexus-500 via-indigo-500 to-cyan-500 text-2xl font-bold shadow-aurora">
                    LG
                </span>
                <span class="flex flex-col leading-none">
                    <span class="text-xl font-semibold tracking-wide"><?= SITE_NAME ?></span>
                    <span class="text-sm font-light text-white/70">Commerce in Liquid Glass Motion</span>
                </span>
            </a>
            <nav class="hidden items-center gap-6 text-sm font-medium text-white/80 md:flex">
                <a href="/index.php#experience" class="hover:text-white transition">Experience</a>
                <a href="/index.php#catalog" class="hover:text-white transition">Catalog</a>
                <a href="/ai-lab.php" class="hover:text-white transition">AI Lab</a>
                <a href="/future-timeline.php" class="hover:text-white transition">Future Timeline</a>
                <a href="/features.php" class="hover:text-white transition">Capabilities</a>
            </nav>
            <div class="flex items-center gap-4">
                <form action="/search.php" method="get" class="hidden md:flex">
                    <label class="relative flex items-center">
                        <span class="absolute left-3 text-white/50">
                            <i class='bx bx-search text-xl'></i>
                        </span>
                        <input
                            type="search"
                            name="q"
                            placeholder="Search the Nexus"
                            class="w-64 rounded-full border border-white/10 bg-white/5 px-10 py-2 text-sm text-white placeholder-white/40 shadow-inner focus:border-nexus-400 focus:outline-none focus:ring-2 focus:ring-nexus-500/50"
                        >
                    </label>
                </form>
                <a href="/cart.php" class="relative flex items-center justify-center rounded-full bg-white/10 p-3 hover:bg-white/20 transition">
                    <i class='bx bx-cart text-2xl'></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-nexus-500 text-[10px] font-semibold text-white">
                            <?= $cartCount ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="/account.php" class="hidden rounded-full border border-white/20 px-4 py-2 text-sm font-medium text-white/90 backdrop-blur hover:bg-white/10 md:block">
                    Sign In
                </a>
                <button
                    type="button"
                    data-mobile-nav-toggle
                    class="rounded-full border border-white/20 p-2 text-white/80 md:hidden"
                >
                    <i class='bx bx-menu text-2xl'></i>
                </button>
            </div>
        </div>
        <div class="mobile-nav hidden border-t border-white/10 bg-slate-900/80 px-6 py-4 md:hidden" data-mobile-nav>
            <nav class="flex flex-col gap-3 text-sm text-white/80">
                <a href="/index.php#experience" class="hover:text-white transition">Experience</a>
                <a href="/index.php#catalog" class="hover:text-white transition">Catalog</a>
                <a href="/ai-lab.php" class="hover:text-white transition">AI Lab</a>
                <a href="/future-timeline.php" class="hover:text-white transition">Future Timeline</a>
                <a href="/features.php" class="hover:text-white transition">Capabilities</a>
                <a href="/account.php" class="hover:text-white transition">Account</a>
            </nav>
        </div>
    </header>
    <main class="relative mx-auto w-full max-w-7xl px-6 py-12">
