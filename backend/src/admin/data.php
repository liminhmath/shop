<?php

$categories = $pdo->query("
    SELECT c.*, COUNT(p.id) AS product_count
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.id
    GROUP BY c.id
    ORDER BY COALESCE(c.parent_id, c.id), c.parent_id IS NOT NULL, c.name ASC
")->fetchAll();
$products = $pdo->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC")->fetchAll();
$banners = $pdo->query("SELECT * FROM banners ORDER BY id DESC")->fetchAll();
$menus = $pdo->query("SELECT * FROM nav_menus ORDER BY sort_order ASC, id ASC")->fetchAll();
$users = $pdo->query("SELECT user_id, username, telephone, email, address, role, created_at FROM users WHERE role = 'customer' ORDER BY user_id DESC")->fetchAll();
$storedImages = getStoredImages($uploadRoot, $uploadUrl);
$editProduct = null;
$editMenu = null;
$editCategory = null;

if (isset($_GET["edit_product"])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([":id" => (int)$_GET["edit_product"]]);
    $editProduct = $stmt->fetch();
    $active = "view-product";
}

if (isset($_GET["edit_menu"])) {
    $stmt = $pdo->prepare("SELECT * FROM nav_menus WHERE id = :id");
    $stmt->execute([":id" => (int)$_GET["edit_menu"]]);
    $editMenu = $stmt->fetch();
    $active = "menu";
}

if (isset($_GET["edit_category"])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute([":id" => (int)$_GET["edit_category"]]);
    $editCategory = $stmt->fetch();
    $active = "category";
}

$headerLogo = setting($pdo, "header_logo");
$headerColor = setting($pdo, "header_color", "#0f172a");
$headerTextColor = setting($pdo, "header_text_color", "#ffffff");
$footerLogo = setting($pdo, "footer_logo");
