<section class="category-manager category-modern">
    <div class="category-form-panel category-form-card">
        <div class="category-card-head">
            <div>
                <h2><?= $editCategory ? "Edit Category" : "Add New Category" ?></h2>
                <p>Manage your product categories professionally.</p>
            </div>
            <span><?= $editCategory ? "Edit" : "New" ?></span>
        </div>

        <form method="POST" enctype="multipart/form-data" class="category-form-modern">
            <input type="hidden" name="action" value="<?= $editCategory ? "update_category" : "add_category" ?>">
            <?php if ($editCategory): ?>
                <input type="hidden" name="category_id" value="<?= (int)$editCategory["id"] ?>">
            <?php endif; ?>

            <div class="category-field">
                <label for="category_name">Category Name</label>
                <div class="category-input-shell">
                    <span>#</span>
                    <input id="category_name" name="category_name" value="<?= e($editCategory["name"] ?? "") ?>" required placeholder="Enter category name">
                </div>
                <p>The category name shown on your website.</p>
            </div>

            <?php if (!$editCategory): ?>
                <div class="category-field">
                    <label for="category_slug">Category Slug</label>
                    <div class="category-input-shell">
                        <span>@</span>
                        <input id="category_slug" name="category_slug" placeholder="example-category">
                    </div>
                    <p>URL-friendly version of the category.</p>
                </div>

                <div class="category-field">
                    <label for="parent_id">Parent Category</label>
                    <select id="parent_id" name="parent_id">
                        <option value="">None</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int)$category["id"] ?>"><?= e($category["name"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p>Create category hierarchy structure.</p>
                </div>

                <div class="category-field">
                    <label for="category_description">Description</label>
                    <textarea id="category_description" name="category_description" placeholder="Write category description..."></textarea>
                    <p>Some themes display this description publicly.</p>
                </div>
            <?php endif; ?>

            <div class="category-field">
                <label>Category Thumbnail</label>
                <div class="image-picker-field" data-image-picker-folder="categories">
                    <input type="hidden" name="category_image_selected" data-image-picker-value>
                    <input type="file" name="category_image" accept="image/*" data-image-picker-file>
                    <button class="image-picker-launch compact" type="button" data-image-picker-open>
                        <span class="image-picker-preview" data-image-picker-preview>
                            <?php if (!empty($editCategory["image"])): ?>
                                <img src="<?= e($editCategory["image"]) ?>" alt="<?= e($editCategory["name"]) ?>">
                            <?php else: ?>
                                <span class="category-upload-icon">^</span>
                            <?php endif; ?>
                        </span>
                        <span class="image-picker-copy">
                            <strong>Choose Thumbnail</strong>
                            <em>Select stored image or upload new</em>
                        </span>
                    </button>
                </div>
            </div>

            <div class="category-form-actions">
                <?php if ($editCategory): ?>
                    <a class="category-cancel-button" href="?section=category">Cancel</a>
                <?php endif; ?>
                <button type="submit" class="category-submit-button"><?= $editCategory ? "Save Category" : "Add Category" ?></button>
            </div>
        </form>
    </div>

    <div class="category-list-panel category-list-card">
        <div class="category-card-head">
            <div>
                <h2>View Categories</h2>
                <p>Organize and manage all product categories.</p>
            </div>
            <span><?= count($categories) ?> Items</span>
        </div>

        <div class="category-table-wrap">
            <table class="category-table category-modern-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $index => $category): ?>
                    <tr>
                        <td data-label="No"><?= $index + 1 ?></td>
                        <td data-label="Image">
                            <?php if (!empty($category["image"])): ?>
                                <img class="category-list-image" src="<?= e($category["image"]) ?>" alt="<?= e($category["name"]) ?>">
                            <?php else: ?>
                                <span class="category-list-placeholder">Image</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Name">
                            <strong class="category-list-name">
                                <?= !empty($category["parent_id"]) ? "-- " : "" ?><?= e($category["name"]) ?>
                            </strong>
                            <?php if ($category["description"]): ?>
                                <small><?= e($category["description"]) ?></small>
                            <?php endif; ?>
                        </td>
                        <td data-label="Slug"><span class="category-slug-pill"><?= e($category["slug"] ?: slugify($category["name"])) ?></span></td>
                        <td data-label="Products"><span class="category-count-pill"><?= (int)$category["product_count"] ?></span></td>
                        <td data-label="Action" class="category-list-actions">
                            <a class="category-edit-button" href="?section=category&edit_category=<?= (int)$category["id"] ?>">Edit</a>
                            <form method="POST">
                                <input type="hidden" name="action" value="delete_category">
                                <input type="hidden" name="category_id" value="<?= (int)$category["id"] ?>">
                                <button class="category-delete-button" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$categories): ?>
                    <tr>
                        <td colspan="6" class="category-empty">No categories yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
