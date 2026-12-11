<section class="product-manager">
    <div class="product-hero-card">
        <span>Product Dashboard</span>
        <h2>Product Management</h2>
        <p>Create products, manage inventory, and organize your online store professionally.</p>
    </div>

    <section class="product-form-card">
        <div class="product-form-head">
            <div>
                <h3>Add New Product</h3>
                <p>Complete the information below.</p>
            </div>
            <span>Active</span>
        </div>

        <form method="POST" enctype="multipart/form-data" class="product-form">
            <input type="hidden" name="action" value="add_product">

            <div class="image-picker-field" data-image-picker-folder="products">
                <input type="hidden" name="product_image_selected" data-image-picker-value>
                <input type="file" name="product_image" accept="image/*" data-image-picker-file>
                <button class="image-picker-launch" type="button" data-image-picker-open>
                    <span class="image-picker-preview" data-image-picker-preview>
                        <span class="product-upload-icon">^</span>
                    </span>
                    <span class="image-picker-copy">
                        <strong>Choose Product Image</strong>
                        <em>Select stored image or upload new</em>
                        <b>PNG - JPG - WEBP</b>
                    </span>
                </button>
            </div>

            <div class="product-field product-field-full">
                <label for="product_title">Product Name</label>
                <div class="product-input-shell">
                    <span>Ia</span>
                    <input id="product_title" name="title" required placeholder="Wireless Bluetooth Headphones">
                </div>
            </div>

            <div class="product-field-row">
                <div class="product-field">
                    <label for="product_qty">Stock Quantity</label>
                    <div class="product-input-shell">
                        <span>#</span>
                        <input id="product_qty" type="number" name="qty" min="0" value="0">
                    </div>
                </div>
                <div class="product-field">
                    <label for="product_price">Product Price</label>
                    <div class="product-input-shell">
                        <span>$</span>
                        <input id="product_price" type="number" name="price" min="0" step="0.01" value="0.00">
                    </div>
                </div>
            </div>

            <div class="product-field product-field-full">
                <label for="product_category">Product Category</label>
                <select id="product_category" name="category_id">
                    <option value="">Select category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category["id"] ?>"><?= e($category["name"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="product-field product-field-full">
                <label for="product_description">Product Description</label>
                <textarea id="product_description" name="description" placeholder="Describe your product..."></textarea>
            </div>

            <div class="product-form-actions">
                <a class="product-cancel-button" href="/dashboard.php?section=view-product">Cancel</a>
                <button type="submit" class="product-submit-button">Add Product</button>
            </div>
        </form>
    </section>
</section>
