<?php

function handleAdminActions($pdo, $uploadRoot, $uploadUrl, &$active, &$message, &$error) {
    try {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return;
        }

        $action = $_POST["action"] ?? "";

        if ($action === "save_header") {
            saveSetting($pdo, "header_color", $_POST["header_color"] ?? "#0f172a");
            saveSetting($pdo, "header_text_color", $_POST["header_text_color"] ?? "#ffffff");
            $logo = uploadImage("header_logo", "logos", $uploadRoot, $uploadUrl) ?: storedImageFromPost("header_logo_selected");
            if ($logo) {
                saveSetting($pdo, "header_logo", $logo);
            }
            $message = "Header updated successfully.";
            $active = "header";
        }

        if ($action === "add_product" || $action === "update_product") {
            saveProduct($pdo, $uploadRoot, $uploadUrl, $action, $active, $message);
        }

        if ($action === "delete_product") {
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
            $stmt->execute([":id" => (int)$_POST["product_id"]]);
            $message = "Product deleted.";
            $active = "view-product";
        }

        if ($action === "add_category") {
            saveCategory($pdo, $uploadRoot, $uploadUrl);
            $message = "Category added successfully.";
            $active = "category";
        }

        if ($action === "update_category") {
            updateCategory($pdo, $uploadRoot, $uploadUrl);
            $message = "Category updated successfully.";
            $active = "category";
        }

        if ($action === "delete_category") {
            $stmt = $pdo->prepare("UPDATE categories SET parent_id = NULL WHERE parent_id = :id");
            $stmt->execute([":id" => (int)$_POST["category_id"]]);
            $stmt = $pdo->prepare("UPDATE products SET category_id = NULL WHERE category_id = :id");
            $stmt->execute([":id" => (int)$_POST["category_id"]]);
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
            $stmt->execute([":id" => (int)$_POST["category_id"]]);
            $message = "Category deleted.";
            $active = "category";
        }

        if ($action === "delete_user") {
            $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :id");
            $stmt->execute([":id" => (int)$_POST["user_id"]]);
            $message = "User deleted.";
            $active = "users";
        }

        if ($action === "add_banner") {
            $image = uploadImage("banner_image", "banners", $uploadRoot, $uploadUrl) ?: storedImageFromPost("banner_image_selected");
            if (!$image) {
                throw new RuntimeException("Please choose a banner image.");
            }
            $stmt = $pdo->prepare("INSERT INTO banners (image) VALUES (:image)");
            $stmt->execute([":image" => $image]);
            $message = "Banner added successfully.";
            $active = "banner";
        }

        if ($action === "delete_banner") {
            $stmt = $pdo->prepare("DELETE FROM banners WHERE id = :id");
            $stmt->execute([":id" => (int)$_POST["banner_id"]]);
            $message = "Banner deleted.";
            $active = "banner";
        }

        if ($action === "add_menu" || $action === "update_menu") {
            saveMenu($pdo, $action, $message);
            $active = "menu";
        }

        if ($action === "delete_menu") {
            $stmt = $pdo->prepare("DELETE FROM nav_menus WHERE id = :id");
            $stmt->execute([":id" => (int)$_POST["menu_id"]]);
            $message = "Menu item deleted.";
            $active = "menu";
        }

        if ($action === "save_footer") {
            for ($i = 1; $i <= 4; $i++) {
                saveSetting($pdo, "footer_row_" . $i, trim($_POST["footer_row_" . $i] ?? ""));
            }
            $logo = uploadImage("footer_logo", "logos", $uploadRoot, $uploadUrl);
            if ($logo) {
                saveSetting($pdo, "footer_logo", $logo);
            }
            $message = "Footer updated successfully.";
            $active = "footer";
        }
    } catch (Throwable $throwable) {
        $error = $throwable->getMessage();
    }
}

function saveCategory($pdo, $uploadRoot, $uploadUrl) {
    $name = trim($_POST["category_name"] ?? "");
    if ($name === "") {
        throw new RuntimeException("Category name is required.");
    }

    $slug = trim($_POST["category_slug"] ?? "");
    $image = uploadImage("category_image", "categories", $uploadRoot, $uploadUrl) ?: storedImageFromPost("category_image_selected");
    $stmt = $pdo->prepare("
        INSERT INTO categories (name, slug, parent_id, description, image)
        VALUES (:name, :slug, :parent_id, :description, :image)
    ");
    $stmt->execute([
        ":name" => $name,
        ":slug" => $slug !== "" ? slugify($slug) : slugify($name),
        ":parent_id" => $_POST["parent_id"] !== "" ? (int)$_POST["parent_id"] : null,
        ":description" => trim($_POST["category_description"] ?? ""),
        ":image" => $image,
    ]);
}

function updateCategory($pdo, $uploadRoot, $uploadUrl) {
    $name = trim($_POST["category_name"] ?? "");
    if ($name === "") {
        throw new RuntimeException("Category name is required.");
    }

    $params = [
        ":id" => (int)$_POST["category_id"],
        ":name" => $name,
        ":slug" => slugify($name),
    ];
    $image = uploadImage("category_image", "categories", $uploadRoot, $uploadUrl) ?: storedImageFromPost("category_image_selected");

    if ($image) {
        $stmt = $pdo->prepare("UPDATE categories SET name = :name, slug = :slug, image = :image WHERE id = :id");
        $params[":image"] = $image;
    } else {
        $stmt = $pdo->prepare("UPDATE categories SET name = :name, slug = :slug WHERE id = :id");
    }

    $stmt->execute($params);
}

function saveProduct($pdo, $uploadRoot, $uploadUrl, $action, &$active, &$message) {
    $image = uploadImage("product_image", "products", $uploadRoot, $uploadUrl) ?: cloudinaryImageFromPost("product_image_selected", "products", $uploadRoot, $uploadUrl);
    $params = [
        ":category_id" => $_POST["category_id"] !== "" ? (int)$_POST["category_id"] : null,
        ":title" => trim($_POST["title"] ?? ""),
        ":description" => trim($_POST["description"] ?? ""),
        ":qty" => (int)($_POST["qty"] ?? 0),
        ":price" => (float)($_POST["price"] ?? 0),
    ];

    if ($params[":title"] === "") {
        throw new RuntimeException("Product title is required.");
    }

    if ($action === "add_product") {
        $stmt = $pdo->prepare("INSERT INTO products (category_id, title, description, qty, price, image) VALUES (:category_id, :title, :description, :qty, :price, :image)");
        $params[":image"] = $image;
        $stmt->execute($params);
        $message = "Product added successfully.";
        $active = "view-product";
        return;
    }

    $params[":id"] = (int)$_POST["product_id"];
    if ($image) {
        $stmt = $pdo->prepare("UPDATE products SET category_id = :category_id, title = :title, description = :description, qty = :qty, price = :price, image = :image WHERE id = :id");
        $params[":image"] = $image;
    } else {
        $stmt = $pdo->prepare("UPDATE products SET category_id = :category_id, title = :title, description = :description, qty = :qty, price = :price WHERE id = :id");
    }

    $stmt->execute($params);
    $message = "Product updated successfully.";
    $active = "view-product";
}

function saveMenu($pdo, $action, &$message) {
    $params = [
        ":label" => trim($_POST["label"] ?? ""),
        ":url" => trim($_POST["url"] ?? ""),
        ":sort_order" => (int)($_POST["sort_order"] ?? 0),
    ];

    if ($params[":label"] === "" || $params[":url"] === "") {
        throw new RuntimeException("Menu label and URL are required.");
    }

    if ($action === "add_menu") {
        $stmt = $pdo->prepare("INSERT INTO nav_menus (label, url, sort_order) VALUES (:label, :url, :sort_order)");
        $stmt->execute($params);
        $message = "Menu item added successfully.";
        return;
    }

    $params[":id"] = (int)$_POST["menu_id"];
    $stmt = $pdo->prepare("UPDATE nav_menus SET label = :label, url = :url, sort_order = :sort_order WHERE id = :id");
    $stmt->execute($params);
    $message = "Menu item updated successfully.";
}
