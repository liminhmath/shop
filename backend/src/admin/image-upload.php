<?php
session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["admin_id"])) {
    http_response_code(401);
    echo json_encode(["ok" => false, "error" => "Please log in again."]);
    exit;
}

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/helpers.php";

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new RuntimeException("Invalid request.");
    }

    $folder = $_POST["folder"] ?? "products";
    $allowedFolders = ["products", "categories", "banners", "logos"];

    if (!in_array($folder, $allowedFolders, true)) {
        throw new RuntimeException("Invalid image folder.");
    }

    $uploadRoot = dirname(__DIR__) . "/uploads";
    $uploadUrl = "/uploads";
    $imageUrl = uploadImage("library_image", $folder, $uploadRoot, $uploadUrl);

    if (!$imageUrl) {
        throw new RuntimeException("Please choose an image.");
    }

    $path = str_starts_with($imageUrl, "/") ? dirname(__DIR__) . $imageUrl : "";
    $name = basename(parse_url($imageUrl, PHP_URL_PATH) ?: $imageUrl);
    $size = $path !== "" && is_file($path) ? filesize($path) : 0;
    echo json_encode([
        "ok" => true,
        "image" => [
            "name" => $name,
            "url" => $imageUrl,
            "size" => $size,
            "size_label" => $size > 0 ? formatBytes($size) : "Cloudinary",
            "mtime" => $path !== "" && is_file($path) ? filemtime($path) : time(),
        ],
    ]);
} catch (Throwable $throwable) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => $throwable->getMessage()]);
}
