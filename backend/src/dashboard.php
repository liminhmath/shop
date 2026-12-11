<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: /Dashboard/Login.php");
    exit;
}

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/admin/config.php";
require_once __DIR__ . "/admin/helpers.php";
require_once __DIR__ . "/admin/schema.php";
require_once __DIR__ . "/admin/actions.php";

$pdo = getPDO();
$uploadRoot = __DIR__ . "/uploads";
$uploadUrl = "/uploads";
$message = "";
$error = "";
$active = $_GET["section"] ?? "dashboard";
$active = array_key_exists($active, $sections) ? $active : "dashboard";

ensureDir($uploadRoot);
ensureSchema($pdo);
handleAdminActions($pdo, $uploadRoot, $uploadUrl, $active, $message, $error);
require __DIR__ . "/admin/data.php";

require __DIR__ . "/admin/layout/header.php";

$viewFile = __DIR__ . "/admin/views/" . $active . ".php";
if (is_file($viewFile)) {
    require $viewFile;
}

require __DIR__ . "/admin/layout/footer.php";
