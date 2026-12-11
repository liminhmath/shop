<section class="banner-manager">
    <div class="banner-management-card">
        <div class="banner-card-head">
            <div>
                <h2>Banner Management</h2>
                <p>Upload and manage homepage banners professionally.</p>
            </div>
            <span><?= count($banners) ?> Banners</span>
        </div>

        <form method="POST" enctype="multipart/form-data" class="banner-upload-form">
            <input type="hidden" name="action" value="add_banner">

            <div class="image-picker-field" data-image-picker-folder="banners">
                <input type="hidden" name="banner_image_selected" data-image-picker-value>
                <input type="file" name="banner_image" accept="image/*" data-image-picker-file>
                <button class="image-picker-launch" type="button" data-image-picker-open>
                    <span class="image-picker-preview" data-image-picker-preview>
                        <span class="banner-upload-icon">^</span>
                    </span>
                    <span class="image-picker-copy">
                        <strong>Choose Banner Image</strong>
                        <em>Select stored image or upload new</em>
                        <b>PNG - JPG - WEBP</b>
                    </span>
                </button>
            </div>

            <div class="banner-form-actions">
                <button type="submit" class="banner-submit-button">Add Banner</button>
            </div>
        </form>

        <?php if ($banners): ?>
            <div class="banner-list-grid">
                <?php foreach ($banners as $index => $banner): ?>
                    <article class="banner-list-card">
                        <div class="banner-list-head">
                            <strong>Banner <?= $index + 1 ?></strong>
                            <form method="POST">
                                <input type="hidden" name="action" value="delete_banner">
                                <input type="hidden" name="banner_id" value="<?= (int)$banner["id"] ?>">
                                <button class="banner-delete-button" type="submit">Delete</button>
                            </form>
                        </div>
                        <img src="<?= e($banner["image"]) ?>" alt="Banner">
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
