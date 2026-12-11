<section>
    <div class="category-list-panel">
        <div class="category-toolbar">
            <h2>Frontend users</h2>
            <span><?= count($users) ?> items</span>
        </div>

        <div class="table-wrap">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Telephone</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Address</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td data-label="Username"><strong><?= e($user["username"]) ?></strong></td>
                        <td data-label="Telephone"><?= e($user["telephone"] ?: "-") ?></td>
                        <td data-label="Email"><?= e($user["email"]) ?></td>
                        <td data-label="Role"><?= e($user["role"]) ?></td>
                        <td data-label="Address"><?= e($user["address"] ?: "-") ?></td>
                        <td data-label="Created"><?= e($user["created_at"]) ?></td>
                        <td data-label="Action" class="actions">
                            <form method="POST">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="user_id" value="<?= (int)$user["user_id"] ?>">
                                <button class="danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
