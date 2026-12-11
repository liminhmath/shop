<?php

function ensureSchema($pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS site_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            setting_value TEXT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            slug VARCHAR(180) NULL,
            parent_id INT NULL,
            description TEXT NULL,
            display_type VARCHAR(50) NOT NULL DEFAULT 'default',
            image VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT NULL,
            title VARCHAR(200) NOT NULL,
            description TEXT NULL,
            qty INT NOT NULL DEFAULT 0,
            price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            image VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS banners (
            id INT AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS nav_menus (
            id INT AUTO_INCREMENT PRIMARY KEY,
            label VARCHAR(150) NOT NULL,
            url VARCHAR(255) NOT NULL,
            sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS users (
            user_id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL,
            telephone VARCHAR(30) NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            address TEXT NULL,
            role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    ensureColumn($pdo, "categories", "slug", "VARCHAR(180) NULL");
    ensureColumn($pdo, "categories", "parent_id", "INT NULL");
    ensureColumn($pdo, "categories", "description", "TEXT NULL");
    ensureColumn($pdo, "categories", "display_type", "VARCHAR(50) NOT NULL DEFAULT 'default'");
    ensureColumn($pdo, "categories", "image", "VARCHAR(255) NULL");

    $defaults = [
        "header_color" => "#0f172a",
        "header_text_color" => "#ffffff",
        "header_logo" => "",
        "footer_logo" => "",
        "footer_row_1" => "About our shop",
        "footer_row_2" => "Customer service",
        "footer_row_3" => "Contact information",
        "footer_row_4" => "Follow us",
    ];

    foreach ($defaults as $key => $value) {
        saveSetting($pdo, $key, setting($pdo, $key, $value));
    }
}

function ensureColumn($pdo, $table, $column, $definition) {
    $stmt = $pdo->prepare("SHOW COLUMNS FROM {$table} LIKE :column_name");
    $stmt->execute([":column_name" => $column]);

    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$column} {$definition}");
    }
}
