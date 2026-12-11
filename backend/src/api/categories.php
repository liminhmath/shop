<?php
require_once __DIR__ . '/bootstrap.php';

requireMethod('GET');

try {
    $pdo = apiPDO();

    $id = $_GET['id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("
            SELECT c.*, COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            WHERE c.id = :id
            GROUP BY c.id
            LIMIT 1
        ");
        $stmt->execute([':id' => (int) $id]);
        $category = $stmt->fetch();

        if (!$category) {
            jsonResponse([
                'success' => false,
                'message' => 'Category not found.',
            ], 404);
        }

        jsonResponse([
            'success' => true,
            'data' => publicCategory($category),
        ]);
    }

    $stmt = $pdo->query("
        SELECT c.*, COUNT(p.id) AS product_count
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id
        GROUP BY c.id
        ORDER BY COALESCE(c.parent_id, c.id), c.parent_id IS NOT NULL, c.name ASC
    ");

    $categories = array_map('publicCategory', $stmt->fetchAll());

    jsonResponse([
        'success' => true,
        'data' => $categories,
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Could not load categories.',
        'error' => $e->getMessage(),
    ], 500);
}
