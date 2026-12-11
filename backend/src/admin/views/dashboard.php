<?php
$totalStock = array_sum(array_map(fn($product) => (int)$product["qty"], $products));
$inventoryValue = array_sum(array_map(fn($product) => ((float)$product["price"]) * ((int)$product["qty"]), $products));
$currentMonth = date("F");
$currentYear = date("Y");
$dashboardCards = [
    ["label" => "Products", "value" => count($products), "icon" => "P"],
    ["label" => "Categories", "value" => count($categories), "icon" => "C"],
    ["label" => "Users", "value" => count($users), "icon" => "U"],
    ["label" => "Banners", "value" => count($banners), "icon" => "B"],
    ["label" => "Stock", "value" => $totalStock, "icon" => "S"],
    ["label" => "Inventory", "value" => "$" . number_format($inventoryValue, 2), "icon" => "$"],
    ["label" => "Menus", "value" => count($menus), "icon" => "M"],
    ["label" => "Orders", "value" => 0, "icon" => "O"],
];
$chartPoints = [62, 58, 54, 64, 58, 57, 50, 50, 18, 58, 58, 30, 42, 62, 62, 48, 54, 66, 20, 42, 40, 34, 55, 58, 24, 24, 58, 64, 24, 38, 50];
?>

<section class="dashboard-modern">
    <div class="dashboard-title-card">
        <span>Ecommerce Admin</span>
        <h2>Dashboard Overview</h2>
        <p>Monitor your products, inventory, categories, banners, users, and store performance.</p>
    </div>

    <div class="dashboard-card-grid">
        <?php foreach ($dashboardCards as $card): ?>
            <article class="dashboard-metric-card">
                <div class="dashboard-metric-icon"><?= e($card["icon"]) ?></div>
                <div>
                    <span><?= e($card["label"]) ?></span>
                    <strong><?= e($card["value"]) ?></strong>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <section class="dashboard-chart-card">
        <div class="dashboard-chart-head">
            <div>
                <h3>Sales Analytics</h3>
                <p><?= e($currentMonth) ?> <?= e($currentYear) ?></p>
            </div>
            <div class="dashboard-chart-filters">
                <select aria-label="Year">
                    <option><?= e($currentYear) ?></option>
                    <option><?= e((string)((int)$currentYear - 1)) ?></option>
                </select>
                <select aria-label="Month">
                    <option><?= e($currentMonth) ?></option>
                    <option>January</option>
                    <option>February</option>
                    <option>March</option>
                    <option>April</option>
                    <option>May</option>
                    <option>June</option>
                    <option>July</option>
                    <option>August</option>
                    <option>September</option>
                    <option>October</option>
                    <option>November</option>
                    <option>December</option>
                </select>
            </div>
        </div>
        <div class="dashboard-chart">
            <div class="dashboard-chart-grid">
                <div class="dashboard-chart-line"></div>
                <?php for ($i = 1; $i <= 31; $i++): ?>
                    <span class="dashboard-chart-dot" style="left: <?= (($i - 1) / 30) * 100 ?>%; top: <?= $chartPoints[$i - 1] ?>%;"></span>
                <?php endfor; ?>
            </div>
            <div class="dashboard-chart-days">
                <?php for ($i = 1; $i <= 31; $i++): ?>
                    <span><?= $i ?></span>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <div class="dashboard-summary-grid">
        <section class="dashboard-summary-card">
            <span class="dashboard-summary-icon">+</span>
            <h3>Quick Summary</h3>
            <p>Easily manage products, categories, banners, menus, and users from the admin panel.</p>
        </section>
        <section class="dashboard-summary-card">
            <span class="dashboard-summary-icon">@</span>
            <h3>Frontend API</h3>
            <p>Use <code>/api/site.php</code> to fetch products, categories, banners, and settings.</p>
        </section>
    </div>
</section>
