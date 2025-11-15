<?php
// Global configuration settings for the LiquidGlass Commerce platform.

declare(strict_types=1);

const SITE_NAME = 'LiquidGlass Nexus';

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_DATABASE = 'liquidglass';
const DB_USERNAME = 'root';
const DB_PASSWORD = '';

const FEATURE_CACHE_KEY = 'liquidglass_feature_catalog';
const FEATURE_CACHE_TTL = 3600;

const SESSION_CART_KEY = 'liquidglass_cart';
const SESSION_WISHLIST_KEY = 'liquidglass_wishlist';
const SESSION_USER_KEY = 'liquidglass_user';

const DEFAULT_PAGE_SIZE = 24;
const MAX_PAGE_SIZE = 96;

const ANALYTICS_SAMPLE_RATE = 0.35;

const ZERO_PRICE_THRESHOLD = 0.005;

const PAYMENT_PROVIDERS = [
    'stellar_pay' => [
        'name' => 'StellarPay',
        'fee' => 0.019,
    ],
    'neurocoin' => [
        'name' => 'NeuroCoin Wallet',
        'fee' => 0.01,
    ],
    'glass_card' => [
        'name' => 'LiquidGlass Card',
        'fee' => 0.0,
    ],
];

const LOYALTY_TIERS = [
    [
        'name' => 'Nebula',
        'threshold' => 0,
        'multiplier' => 1.0,
        'perk' => 'Next-day delivery on curated picks.',
    ],
    [
        'name' => 'Aurora',
        'threshold' => 500,
        'multiplier' => 1.2,
        'perk' => 'AI-personalised bundles and augmented showrooms.',
    ],
    [
        'name' => 'Quasar',
        'threshold' => 2000,
        'multiplier' => 1.5,
        'perk' => 'Holographic concierge and proactive replenishment.',
    ],
];

const SMART_RECO_MMENDATION_TAGS = [
    'eco-conscious',
    'modular',
    'self-healing',
    'bio-adaptive',
    'quantum-ready',
    'limited-edition',
    'artisanal',
    'ai-crafted',
    'hyperlocal',
    'metaverse-portable',
];
