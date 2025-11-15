<?php
// Domain logic helpers for LiquidGlass Nexus.

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../data/feature_data.php';

/**
 * Load product catalogue from database or fallback seed.
 *
 * @return array<int, array<string, mixed>>
 */
function load_products(): array
{
    if (db_available()) {
        $rows = db_select('SELECT * FROM products ORDER BY created_at DESC LIMIT 512');
        if ($rows) {
            return array_map(static function (array $row): array {
                $row['gallery'] = $row['gallery'] ? json_decode($row['gallery'], true, 512, JSON_THROW_ON_ERROR) : [];
                $row['tags'] = $row['tags'] ? json_decode($row['tags'], true, 512, JSON_THROW_ON_ERROR) : [];
                return $row;
            }, $rows);
        }
    }

    /** @var array<int, array<string, mixed>> $sample */
    $sample = require __DIR__ . '/../data/sample_products.php';
    return $sample;
}

/**
 * Retrieve a single product by slug.
 */
function find_product_by_slug(string $slug): ?array
{
    if (db_available()) {
        $rows = db_select('SELECT * FROM products WHERE slug = ? LIMIT 1', [['s', $slug]]);
        if ($rows) {
            $product = $rows[0];
            $product['gallery'] = $product['gallery'] ? json_decode($product['gallery'], true, 512, JSON_THROW_ON_ERROR) : [];
            $product['tags'] = $product['tags'] ? json_decode($product['tags'], true, 512, JSON_THROW_ON_ERROR) : [];
            return $product;
        }
    }

    foreach (load_products() as $product) {
        if ($product['slug'] === $slug) {
            return $product;
        }
    }

    return null;
}

/**
 * Search catalogue by keyword across name, category, tags.
 *
 * @return list<array<string, mixed>>
 */
function search_products(string $term): array
{
    $term = trim($term);
    if ($term === '') {
        return load_products();
    }

    $needle = mb_strtolower($term);
    $results = [];

    foreach (load_products() as $product) {
        $haystack = mb_strtolower(
            implode(' ', [
                $product['name'],
                $product['category'],
                $product['subcategory'] ?? '',
                implode(' ', $product['tags'] ?? []),
            ])
        );

        if (str_contains($haystack, $needle)) {
            $results[] = $product;
        }
    }

    return $results;
}

/**
 * Group products by category for navigation ribbons.
 *
 * @return array<string, list<array<string, mixed>>>
 */
function group_products_by_category(): array
{
    $grouped = [];

    foreach (load_products() as $product) {
        $category = $product['category'] ?? 'Uncategorised';
        $grouped[$category] ??= [];
        $grouped[$category][] = $product;
    }

    ksort($grouped);

    return $grouped;
}

/**
 * Return slice of featured items for hero section.
 */
function featured_products(): array
{
    return array_slice(load_products(), 0, 6);
}

/**
 * Provide curated AI recommendations.
 */
function recommended_products(): array
{
    $products = load_products();
    shuffle($products);

    return array_slice($products, 0, 8);
}

/**
 * Retrieve feature catalogue (cached in filesystem via APCu if enabled).
 *
 * @return array<string, list<string>>
 */
function load_feature_catalog(): array
{
    if (function_exists('apcu_fetch')) {
        $cached = apcu_fetch(FEATURE_CACHE_KEY);
        if (is_array($cached)) {
            return $cached;
        }
    }

    $catalog = build_feature_catalog();

    if (function_exists('apcu_store')) {
        apcu_store(FEATURE_CACHE_KEY, $catalog, FEATURE_CACHE_TTL);
    }

    return $catalog;
}

/**
 * Ensure the session is bootstrapped.
 */
function start_session_if_needed(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_secure' => isset($_SERVER['HTTPS']),
            'cookie_samesite' => 'Lax',
        ]);
    }
}

/**
 * Retrieve cart items from session.
 */
function get_cart(): array
{
    start_session_if_needed();
    if (!isset($_SESSION[SESSION_CART_KEY]) || !is_array($_SESSION[SESSION_CART_KEY])) {
        $_SESSION[SESSION_CART_KEY] = [];
    }

    return $_SESSION[SESSION_CART_KEY];
}

/**
 * Update cart items in session.
 */
function set_cart(array $items): void
{
    start_session_if_needed();
    $_SESSION[SESSION_CART_KEY] = $items;
}

/**
 * Add item to cart.
 */
function add_to_cart(string $slug, int $quantity = 1): void
{
    $cart = get_cart();
    $cart[$slug] = ($cart[$slug] ?? 0) + max($quantity, 1);
    set_cart($cart);
}

/**
 * Remove item from cart.
 */
function remove_from_cart(string $slug): void
{
    $cart = get_cart();
    unset($cart[$slug]);
    set_cart($cart);
}

/**
 * Calculate cart totals and details.
 */
function summarise_cart(): array
{
    $cart = get_cart();
    $products = load_products();
    $catalog = [];

    foreach ($products as $product) {
        $catalog[$product['slug']] = $product;
    }

    $items = [];
    $subtotal = 0.0;

    foreach ($cart as $slug => $quantity) {
        if (!isset($catalog[$slug])) {
            continue;
        }
        $product = $catalog[$slug];
        $linePrice = (float) $product['price'] * $quantity;
        $subtotal += $linePrice;
        $items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'line_price' => $linePrice,
        ];
    }

    $loyaltyTier = determine_loyalty_tier($subtotal);
    $shipping = $subtotal > 300 ? 0 : 12.95;
    $aiDiscount = $loyaltyTier['multiplier'] > 1.2 ? round($subtotal * 0.05, 2) : 0.0;
    $total = $subtotal + $shipping - $aiDiscount;

    return [
        'items' => $items,
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'ai_discount' => $aiDiscount,
        'total' => $total,
        'loyalty_tier' => $loyaltyTier,
    ];
}

/**
 * Determine loyalty tier based on spend.
 */
function determine_loyalty_tier(float $spend): array
{
    $selected = LOYALTY_TIERS[0];
    foreach (LOYALTY_TIERS as $tier) {
        if ($spend >= $tier['threshold']) {
            $selected = $tier;
        }
    }

    return $selected;
}

/**
 * Provide event timeline entries for landing page.
 *
 * @return list<array<string, string>>
 */
function load_launch_events(): array
{
    return [
        [
            'title' => 'LiquidGlass Nexus Prime Launch',
            'badge' => 'Now Live',
            'description' => 'Experience the next era of conscious commerce with holo-fueled shopping lanes.',
        ],
        [
            'title' => 'Aurora Creator Collective',
            'badge' => 'Creators',
            'description' => 'Co-create future goods with artisans, AI mentors, and community guilds.',
        ],
        [
            'title' => 'NeuroCart Concierge Pilot',
            'badge' => 'Invite-only',
            'description' => 'Let our neural concierge choreograph purchases based on your daily rhythm.',
        ],
    ];
}

/**
 * Return payment methods enriched with eligibility.
 */
function payment_methods(): array
{
    $methods = [];
    foreach (PAYMENT_PROVIDERS as $code => $provider) {
        $methods[] = [
            'code' => $code,
            'name' => $provider['name'],
            'fee' => $provider['fee'],
            'description' => describe_payment_method($code),
        ];
    }

    return $methods;
}

/**
 * Provide marketing copy for payment providers.
 */
function describe_payment_method(string $code): string
{
    return match ($code) {
        'stellar_pay' => 'Lightning-fast settlements with purchase protection on every orbit.',
        'neurocoin' => 'Cognitive wallet that rewards mindful purchases and carbon offsets.',
        'glass_card' => 'Zero-fee, zero-friction card with real-time loyalty boosts.',
        default => 'Secure checkout partner integrated with LiquidGlass guardrails.',
    };
}

/**
 * Compute personalization narrative.
 */
function build_personalisation_pitch(float $cartTotal): string
{
    if ($cartTotal < 100) {
        return 'Level up to Aurora tier for sensory shipping and immersive showrooms.';
    }
    if ($cartTotal < 500) {
        return 'Unlock Quasar tier and receive proactive replenishment plus bio-synced previews.';
    }

    return 'You are shaping the future of commerce. Enjoy invitation-only drops and chrono perks.';
}
