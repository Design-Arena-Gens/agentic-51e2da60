<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$catalog = load_feature_catalog();
$category = $_GET['category'] ?? 'modern';

if (!isset($catalog[$category])) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Category not found.']);
    exit;
}

echo json_encode([
    'status' => 'ok',
    'category' => $category,
    'count' => count($catalog[$category]),
    'features' => $catalog[$category],
]);
