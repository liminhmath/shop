<?php
$textColors = ["#ffffff", "#0f172a", "#ef4444", "#f97316", "#facc15", "#22c55e", "#0ea5e9", "#3b82f6", "#8b5cf6", "#ec4899"];
$backgroundColors = ["#0f172a", "#111827", "#1f2937", "#ef4444", "#f97316", "#16a34a", "#0e9cb4", "#2563eb", "#7c3aed", "#db2777"];
?>

<section class="header-customizer">
    <form method="POST" enctype="multipart/form-data" class="header-customizer-form">
        <input type="hidden" name="action" value="save_header">

        <div class="header-customizer-hero">
            <span>Dashboard</span>
            <div class="header-customizer-hero-row">
                <div>
                    <h2>Header Customization</h2>
                    <p>Design a clean and modern dashboard header with logo and colors.</p>
                </div>
                <button type="submit" class="header-save-button">Save Changes</button>
            </div>
        </div>

        <div class="header-customizer-grid">
            <section class="header-customizer-card">
                <h3>Brand Logo</h3>
                <p>Upload your dashboard brand logo</p>

                <div class="image-picker-field" data-image-picker-folder="logos">
                    <input type="hidden" name="header_logo_selected" data-image-picker-value>
                    <input type="file" name="header_logo" accept="image/*" data-image-picker-file>
                    <button class="image-picker-launch compact" type="button" data-image-picker-open>
                        <span class="image-picker-preview" data-image-picker-preview>
                            <?php if ($headerLogo): ?>
                                <img src="<?= e($headerLogo) ?>" alt="Current header logo">
                            <?php else: ?>
                                <span class="logo-upload-plus">+</span>
                            <?php endif; ?>
                        </span>
                        <span class="image-picker-copy">
                            <strong>Choose Logo</strong>
                            <em>Select stored image or upload new</em>
                        </span>
                    </button>
                </div>

                <?php if ($headerLogo): ?>
                    <div class="header-logo-preview">
                        <img class="thumb" src="<?= e($headerLogo) ?>" alt="Header logo">
                    </div>
                <?php endif; ?>
            </section>

            <section class="header-customizer-card">
                <h3>Header Colors</h3>
                <p>Customize text and background colors</p>

                <div class="color-section">
                    <div class="color-section-head">
                        <h4>Text Color</h4>
                        <span id="header_text_color_label"><?= e($headerTextColor) ?></span>
                    </div>
                    <input id="header_text_color" type="hidden" name="header_text_color" value="<?= e($headerTextColor) ?>">
                    <div class="header-swatch-grid" data-color-target="header_text_color">
                        <?php foreach ($textColors as $color): ?>
                            <button type="button" class="header-color-swatch <?= strtolower($color) === strtolower($headerTextColor) ? "selected" : "" ?>" data-color="<?= e($color) ?>" style="background: <?= e($color) ?>" title="<?= e($color) ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="color-section">
                    <div class="color-section-head">
                        <h4>Background</h4>
                        <span id="header_color_label"><?= e($headerColor) ?></span>
                    </div>
                    <input id="header_color" type="hidden" name="header_color" value="<?= e($headerColor) ?>">
                    <div class="header-swatch-grid" data-color-target="header_color">
                        <?php foreach ($backgroundColors as $color): ?>
                            <button type="button" class="header-color-swatch <?= strtolower($color) === strtolower($headerColor) ? "selected" : "" ?>" data-color="<?= e($color) ?>" style="background: <?= e($color) ?>" title="<?= e($color) ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="header-preview-bar" id="header_preview_bar" style="background: <?= e($headerColor) ?>; color: <?= e($headerTextColor) ?>;">
                    <strong>Dashboard Header</strong>
                    <span>Admin</span>
                </div>
            </section>
        </div>
    </form>
</section>

<script>
document.querySelectorAll(".header-swatch-grid").forEach(function (grid) {
    grid.addEventListener("click", function (event) {
        var swatch = event.target.closest(".header-color-swatch");
        if (!swatch) {
            return;
        }

        var targetId = grid.dataset.colorTarget;
        var input = document.getElementById(targetId);
        var label = document.getElementById(targetId + "_label");
        var preview = document.getElementById("header_preview_bar");
        var color = swatch.dataset.color;

        input.value = color;
        label.textContent = color;

        grid.querySelectorAll(".header-color-swatch").forEach(function (button) {
            button.classList.remove("selected");
        });
        swatch.classList.add("selected");

        if (targetId === "header_text_color") {
            preview.style.color = color;
        } else {
            preview.style.background = color;
        }
    });
});
</script>
