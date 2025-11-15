<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$payload = [];

if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    if ($raw) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $payload = $decoded;
        }
    }
    if (!$payload && $_POST) {
        $payload = $_POST;
    }
} elseif ($method === 'DELETE') {
    $payload = json_decode(file_get_contents('php://input') ?: '[]', true) ?: [];
}

$action = $payload['action'] ?? 'add';
$slug = $payload['slug'] ?? '';
$quantity = isset($payload['quantity']) ? (int) $payload['quantity'] : 1;

if (!is_string($slug) || $slug === '') {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Invalid product reference.']);
    exit;
}

$product = find_product_by_slug($slug);
if (!$product) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Product not found.']);
    exit;
}

switch ($action) {
    case 'remove':
        remove_from_cart($slug);
        $message = 'Removed';
        break;
    case 'add':
    default:
        add_to_cart($slug, max($quantity, 1));
        $message = 'Added';
        break;
}

$summary = summarise_cart();

echo json_encode([
    'status' => 'ok',
    'message' => $message,
    'cartCount' => array_sum(array_map(static fn(array $item): int => $item['quantity'], $summary['items'])),
    'total' => $summary['total'],
]);
