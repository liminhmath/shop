<?php
require_once __DIR__ . '/bootstrap.php';

requireMethod('GET');

try {
    $pdo = apiPDO();

    $id = $_GET['id'] ?? null;
    $categoryId = $_GET['category_id'] ?? null;
    $search = trim($_GET['search'] ?? '');
    $limit = isset($_GET['limit']) ? max(1, min(100, (int) $_GET['limit'])) : 100;

    if ($id) {
        $stmt = $pdo->prepare("
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => (int) $id]);
        $product = $stmt->fetch();

        if (!$product) {
            jsonResponse([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        jsonResponse([
            'success' => true,
            'data' => publicProduct($product),
        ]);
    }

    $where = [];
    $params = [];

    if ($categoryId) {
        $where[] = 'p.category_id = :category_id';
        $params[':category_id'] = (int) $categoryId;
    }

    if ($search !== '') {
        $where[] = '(p.title LIKE :search OR p.description LIKE :search)';
        $params[':search'] = '%' . $search . '%';
    }

    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $sql = "
        SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        {$whereSql}
        ORDER BY p.id DESC
        LIMIT {$limit}
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = array_map('publicProduct', $stmt->fetchAll());

    jsonResponse([
        'success' => true,
        'data' => $products,
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Could not load products.',
        'error' => $e->getMessage(),
    ], 500);
}
