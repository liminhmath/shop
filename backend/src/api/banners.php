<?php
require_once __DIR__ . '/bootstrap.php';

requireMethod('GET');

try {
    $pdo = apiPDO();
    $stmt = $pdo->query('SELECT * FROM banners ORDER BY id DESC');
    $banners = [];

    foreach ($stmt->fetchAll() as $banner) {
        $banners[] = [
            'id' => (int) $banner['id'],
            'image' => $banner['image'],
            'image_url' => assetUrl($banner['image']),
            'created_at' => $banner['created_at'],
        ];
    }

    jsonResponse([
        'success' => true,
        'data' => $banners,
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Could not load banners.',
        'error' => $e->getMessage(),
    ], 500);
}
