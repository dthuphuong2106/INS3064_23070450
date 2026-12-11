<header class="page-heading">
    <div>
        <h1>Categories</h1>
        <p class="muted"><?= e(count($categories)) ?> categories</p>
    </div>
    <a class="button" href="<?= e(url('/categories/create')) ?>">Add category</a>
</header>

<?php if ($categories === []): ?>
    <p class="panel">No categories yet.</p>
<?php else: ?>
    <div class="panel table-panel">
        <table aria-label="Category list">
            <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Description</th>
                <th scope="col">Created</th>
                <th scope="col">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <th scope="row"><?= e($category['name']) ?></th>
                    <td><?= e($category['description'] ?: '—') ?></td>
                    <td><?= e($category['created_at']) ?></td>
                    <td>
                        <div class="actions">
                            <a class="button secondary" href="<?= e(url('/categories/edit', ['id' => $category['id']])) ?>">Edit</a>
                            <form method="post" action="<?= e(url('/categories/delete')) ?>"
                                  onsubmit="return confirm('Delete this category? Its products will become uncategorized.');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= e($category['id']) ?>">
                                <button class="danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
