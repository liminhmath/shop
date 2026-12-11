<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../admin/helpers.php';
require_once __DIR__ . '/../admin/schema.php';

function apiPDO(): PDO
{
    $pdo = getPDO();
    ensureSchema($pdo);

    return $pdo;
}
