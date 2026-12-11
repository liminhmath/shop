<?php if ($editProduct): ?>
    <section class="product-form-card view-product-edit-card">
        <div class="product-form-head">
            <div>
                <h3>Edit Product</h3>
                <p>Update product details and inventory.</p>
            </div>
            <span>Editing</span>
        </div>
        <form method="POST" enctype="multipart/form-data" class="product-form">
            <input type="hidden" name="action" value="update_product">
            <input type="hidden" name="product_id" value="<?= (int)$editProduct["id"] ?>">

            <div class="image-picker-field" data-image-picker-folder="products">
                <input type="hidden" name="product_image_selected" data-image-picker-value>
                <input type="file" name="product_image" accept="image/*" data-image-picker-file>
                <button class="image-picker-launch compact" type="button" data-image-picker-open>
                    <span class="image-picker-preview" data-image-picker-preview>
                        <?php if (!empty($editProduct["image"])): ?>
                            <img src="<?= e($editProduct["image"]) ?>" alt="Current product image">
                        <?php else: ?>
                            <span class="product-upload-icon">^</span>
                        <?php endif; ?>
                    </span>
                    <span class="image-picker-copy">
                        <strong>Choose Product Image</strong>
                        <em>Select stored image or upload new</em>
                    </span>
                </button>
            </div>

            <div class="product-field product-field-full">
                <label for="edit_product_title">Product Name</label>
                <div class="product-input-shell">
                    <span>Ia</span>
                    <input id="edit_product_title" name="title" value="<?= e($editProduct["title"]) ?>" required>
                </div>
            </div>

            <div class="product-field-row">
                <div class="product-field">
                    <label for="edit_product_qty">Stock Quantity</label>
                    <div class="product-input-shell">
                        <span>#</span>
                        <input id="edit_product_qty" type="number" name="qty" min="0" value="<?= (int)$editProduct["qty"] ?>">
                    </div>
                </div>
                <div class="product-field">
                    <label for="edit_product_price">Product Price</label>
                    <div class="product-input-shell">
                        <span>$</span>
                        <input id="edit_product_price" type="number" name="price" min="0" step="0.01" value="<?= e($editProduct["price"]) ?>">
                    </div>
                </div>
            </div>

            <div class="product-field product-field-full">
                <label for="edit_product_category">Product Category</label>
                <select id="edit_product_category" name="category_id">
                    <option value="">No category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category["id"] ?>" <?= (int)$editProduct["category_id"] === (int)$category["id"] ? "selected" : "" ?>><?= e($category["name"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="product-field product-field-full">
                <label for="edit_product_description">Product Description</label>
                <textarea id="edit_product_description" name="description"><?= e($editProduct["description"]) ?></textarea>
            </div>
            <div class="product-form-actions">
                <a class="product-cancel-button" href="?section=view-product">Cancel</a>
                <button type="submit" class="product-submit-button">Save Product</button>
            </div>
        </form>
    </section>
<?php endif; ?>

<section class="view-products-card">
    <div class="view-products-head">
        <div>
            <h2>View Products</h2>
            <p>Manage and monitor your product inventory.</p>
        </div>
        <span><?= count($products) ?> Products</span>
    </div>

    <div class="view-products-table-wrap">
        <table class="product-table view-products-table">
            <thead>
                <tr><th>Image</th><th>Title</th><th>Category</th><th>Qty</th><th>Price</th><th>Description</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td data-label="Image"><?php if ($product["image"]): ?><img class="thumb product-list-image" src="<?= e($product["image"]) ?>" alt="Product"><?php else: ?><span class="product-list-placeholder">No image</span><?php endif; ?></td>
                    <td data-label="Title" class="product-list-title"><?= e($product["title"]) ?></td>
                    <td data-label="Category"><span class="product-category-pill"><?= e($product["category_name"] ?? "No category") ?></span></td>
                    <td data-label="Qty"><span class="product-qty-pill"><?= (int)$product["qty"] ?></span></td>
                    <td data-label="Price" class="product-list-price">$<?= e(number_format((float)$product["price"], 2)) ?></td>
                    <td data-label="Description" class="product-list-description"><?= e($product["description"]) ?></td>
                    <td data-label="Action" class="product-list-actions">
                        <a class="view-product-edit-button" href="?section=view-product&edit_product=<?= (int)$product["id"] ?>">Edit</a>
                        <form method="POST">
                            <input type="hidden" name="action" value="delete_product">
                            <input type="hidden" name="product_id" value="<?= (int)$product["id"] ?>">
                            <button class="view-product-delete-button" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$products): ?>
                <tr>
                    <td colspan="7" class="view-products-empty">No products yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
