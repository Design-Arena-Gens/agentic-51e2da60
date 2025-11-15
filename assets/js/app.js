const qs = (selector, scope = document) => scope.querySelector(selector);
const qsa = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

const state = {
    aiPersona: {
        name: 'Lyra',
        mood: 'euphoric',
        focus: 'discovery',
        lastUpdate: Date.now()
    }
};

function toggleMobileNav() {
    const toggle = qs('[data-mobile-nav-toggle]');
    const target = qs('[data-mobile-nav]');
    if (!toggle || !target) return;
    toggle.addEventListener('click', () => {
        target.classList.toggle('hidden');
    });
}

function initParallax() {
    const hero = qs('[data-hero-bg]');
    if (!hero) return;

    window.addEventListener('mousemove', (event) => {
        const x = (event.clientX / window.innerWidth - 0.5) * 20;
        const y = (event.clientY / window.innerHeight - 0.5) * 20;
        hero.style.transform = `translate3d(${x}px, ${y}px, 0)`;
    });
}

function initScrollHint() {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('opacity-100', 'translate-y-0');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.2 }
    );

    qsa('[data-animate-in]').forEach((element) => {
        element.classList.add('opacity-0', 'translate-y-6', 'transition-all', 'duration-700');
        observer.observe(element);
    });
}

function initAIWhisper() {
    const container = qs('[data-ai-whisper]');
    if (!container) return;

    const whispers = [
        'Calibrating neuro-cart... aligning stardust preferences.',
        'Generating holographic preview tailored to your chronotype.',
        'Scanning future you — syncing wishlists across timelines.',
        'Deploying predictive concierge: mind, mood, motion.',
    ];

    let index = 0;
    setInterval(() => {
        index = (index + 1) % whispers.length;
        container.textContent = whispers[index];
    }, 5000);
}

function initCartActions() {
    qsa('[data-add-to-cart]').forEach((button) => {
        button.addEventListener('click', async () => {
            const slug = button.dataset.slug;
            const quantity = Number(button.dataset.quantity || '1');
            try {
                const response = await fetch('/api/cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'add', slug, quantity })
                });
                if (!response.ok) throw new Error('Request failed');
                const result = await response.json();
                button.innerHTML = `<span class="flex items-center gap-2"><i class='bx bx-check'></i>${result.message}</span>`;
                button.classList.add('bg-nexus-500', 'hover:bg-nexus-500/90');
                const cartBadge = document.querySelector('a[href="/cart.php"] span');
                if (cartBadge) {
                    cartBadge.textContent = result.cartCount;
                    cartBadge.classList.remove('hidden');
                }
            } catch (error) {
                console.error(error);
                button.innerHTML = `<span class="flex items-center gap-2"><i class='bx bx-error-circle'></i>Error</span>`;
            }
        });
    });
}

function initAIRecommender() {
    const panel = qs('[data-ai-recommender]');
    if (!panel) return;

    const generateInsight = () => {
        const signals = [
            'Sonic rituals trending in your constellation.',
            'Quasar tier unlocking carbon-negative perks.',
            'NeuroCart predicts a craving for adaptive apparel.',
            'Flux drones offering express orbit delivery tonight.',
            'Creator collabs boosting the artisan index by 17%.',
        ];
        const randomSignal = signals[Math.floor(Math.random() * signals.length)];
        const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        panel.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-nexus-500 via-indigo-500 to-cyan-500 flex items-center justify-center">
                    <i class='bx bx-bot text-xl'></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">Lyra — Neuro Concierge</p>
                    <p class="text-xs text-white/60">${timestamp}</p>
                </div>
            </div>
            <p class="mt-4 text-sm text-white/80 leading-relaxed">${randomSignal}</p>
        `;
    };

    generateInsight();
    setInterval(generateInsight, 9000);
}

function initFeatureFilters() {
    const filterButtons = qsa('[data-feature-filter]');
    const viewer = qs('[data-feature-viewer]');
    if (!filterButtons.length || !viewer) return;

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            filterButtons.forEach((btn) => btn.classList.remove('bg-white/20', 'text-white'));
            button.classList.add('bg-white/20', 'text-white');
            const category = button.dataset.featureFilter || 'modern';
            loadFeatureList(category, viewer);
        });
    });
}

async function loadFeatureList(category, viewer) {
    try {
        const response = await fetch(`/api/features.php?category=${encodeURIComponent(category)}`);
        const data = await response.json();
        viewer.innerHTML = data.features.map((feature) => `
            <li class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <span class="text-sm text-white/80">${feature}</span>
            </li>
        `).join('');
    } catch (error) {
        viewer.innerHTML = `
            <li class="rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-sm text-red-200">
                Unable to load features right now. Try again in a moment.
            </li>
        `;
    }
}

function initMoodTicker() {
    const ticker = qs('[data-mood-ticker]');
    if (!ticker) return;

    const moods = [
        'Euphoric Discovery',
        'Serene Curiosity',
        'Hyperdrive Momentum',
        'Nebula Focus',
        'Aurora Delight',
    ];
    let index = 0;

    setInterval(() => {
        index = (index + 1) % moods.length;
        ticker.textContent = moods[index];
    }, 4000);
}

document.addEventListener('DOMContentLoaded', () => {
    toggleMobileNav();
    initParallax();
    initScrollHint();
    initAIWhisper();
    initCartActions();
    initAIRecommender();
    initFeatureFilters();
    initMoodTicker();

    const viewer = qs('[data-feature-viewer]');
    if (viewer) {
        loadFeatureList('modern', viewer);
    }
});
