<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getPDO();
    $pdo->query('SELECT 1');

    jsonResponse([
        'success' => true,
        'message' => 'API is working.',
        'database' => 'connected',
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'API is working, but database connection failed.',
        'error' => $e->getMessage(),
    ], 500);
}
