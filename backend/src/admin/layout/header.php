<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Backend Dashboard - Shop Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/admin/style.css?v=20260529-image-picker-all">
    <style>
        .topbar {
            background: <?= e($headerColor) ?>;
            color: <?= e(readableTextColor($headerColor)) ?>;
        }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <p class="brand"><span>Shop</span>Online</p>
        <nav class="nav">
            <?php foreach ($sections as $key => $label): ?>
                <?php if (in_array($key, ["menu", "footer"], true)) { continue; } ?>
                <a class="<?= $active === $key ? "active" : "" ?>" href="/dashboard.php?section=<?= e($key) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="topbar-left">
                <?php if ($headerLogo): ?><img src="<?= e($headerLogo) ?>" alt="Logo"><?php endif; ?>
                <div>
                    <h1><?= e($sections[$active]) ?></h1>
                    <div class="muted">Welcome, <?= e($_SESSION["admin_name"] ?? "Admin") ?></div>
                </div>
            </div>
            <a class="topbar-action" href="/Dashboard/logout.php">Logout</a>
        </header>

        <div class="content">
            <?php if ($message): ?><div class="message success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="message error"><?= e($error) ?></div><?php endif; ?>
