<?php
require_once __DIR__ . '/bootstrap.php';

requireMethod('GET');

try {
    $pdo = apiPDO();

    jsonResponse([
        'success' => true,
        'data' => publicSettings($pdo),
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Could not load settings.',
        'error' => $e->getMessage(),
    ], 500);
}
