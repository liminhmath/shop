<?php
require_once __DIR__ . '/bootstrap.php';

requireMethod('GET');

try {
    $pdo = apiPDO();

    $categoryStmt = $pdo->query("
        SELECT c.*, COUNT(p.id) AS product_count
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id
        GROUP BY c.id
        ORDER BY COALESCE(c.parent_id, c.id), c.parent_id IS NOT NULL, c.name ASC
    ");

    $productStmt = $pdo->query("
        SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        ORDER BY p.id DESC
    ");

    $bannerStmt = $pdo->query('SELECT * FROM banners ORDER BY id DESC');
    $menuStmt = $pdo->query('SELECT * FROM nav_menus ORDER BY sort_order ASC, id ASC');

    $banners = [];
    foreach ($bannerStmt->fetchAll() as $banner) {
        $banners[] = [
            'id' => (int) $banner['id'],
            'image' => $banner['image'],
            'image_url' => assetUrl($banner['image']),
            'created_at' => $banner['created_at'],
        ];
    }

    $menus = [];
    foreach ($menuStmt->fetchAll() as $menu) {
        $menus[] = [
            'id' => (int) $menu['id'],
            'label' => $menu['label'],
            'url' => $menu['url'],
            'sort_order' => (int) $menu['sort_order'],
        ];
    }

    jsonResponse([
        'success' => true,
        'data' => [
            'settings' => publicSettings($pdo),
            'menus' => $menus,
            'banners' => $banners,
            'categories' => array_map('publicCategory', $categoryStmt->fetchAll()),
            'products' => array_map('publicProduct', $productStmt->fetchAll()),
        ],
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Could not load site data.',
        'error' => $e->getMessage(),
    ], 500);
}
