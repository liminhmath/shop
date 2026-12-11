<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function jsonResponse(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function getJsonInput(): array
{
    $rawInput = file_get_contents('php://input');
    $jsonData = json_decode($rawInput, true);

    if (is_array($jsonData)) {
        return $jsonData;
    }

    return $_POST;
}

function requireMethod(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== strtoupper($method)) {
        jsonResponse([
            'success' => false,
            'message' => 'Method not allowed. Use ' . strtoupper($method) . '.',
        ], 405);
    }
}

function baseUrl(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';

    return $scheme . '://' . $host;
}

function assetUrl(?string $path): ?string
{
    if (!$path) {
        return null;
    }

    if (preg_match('/^https?:\/\//', $path)) {
        return $path;
    }

    return rtrim(baseUrl(), '/') . '/' . ltrim($path, '/');
}

function publicSettings(PDO $pdo): array
{
    $settings = [];
    $stmt = $pdo->query('SELECT setting_key, setting_value FROM site_settings');

    foreach ($stmt->fetchAll() as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }

    return [
        'header' => [
            'background_color' => $settings['header_color'] ?? '#0f172a',
            'text_color' => $settings['header_text_color'] ?? '#ffffff',
            'logo' => $settings['header_logo'] ?? null,
            'logo_url' => assetUrl($settings['header_logo'] ?? null),
        ],
        'footer' => [
            'logo' => $settings['footer_logo'] ?? null,
            'logo_url' => assetUrl($settings['footer_logo'] ?? null),
            'rows' => [
                $settings['footer_row_1'] ?? '',
                $settings['footer_row_2'] ?? '',
                $settings['footer_row_3'] ?? '',
                $settings['footer_row_4'] ?? '',
            ],
        ],
    ];
}

function publicCategory(array $category): array
{
    return [
        'id' => (int) $category['id'],
        'name' => $category['name'],
        'slug' => $category['slug'] ?: strtolower(preg_replace('/[^a-z0-9]+/', '-', $category['name'])),
        'parent_id' => isset($category['parent_id']) ? ($category['parent_id'] !== null ? (int) $category['parent_id'] : null) : null,
        'description' => $category['description'] ?? '',
        'image' => $category['image'] ?? null,
        'image_url' => assetUrl($category['image'] ?? null),
        'product_count' => isset($category['product_count']) ? (int) $category['product_count'] : 0,
        'created_at' => $category['created_at'] ?? null,
    ];
}

function publicProduct(array $product): array
{
    return [
        'id' => (int) $product['id'],
        'category_id' => $product['category_id'] !== null ? (int) $product['category_id'] : null,
        'category_name' => $product['category_name'] ?? null,
        'title' => $product['title'],
        'description' => $product['description'] ?? '',
        'qty' => (int) $product['qty'],
        'price' => (float) $product['price'],
        'image' => $product['image'] ?? null,
        'image_url' => assetUrl($product['image'] ?? null),
        'created_at' => $product['created_at'] ?? null,
    ];
}
