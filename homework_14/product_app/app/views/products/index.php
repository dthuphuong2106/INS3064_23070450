<header class="page-heading">
    <div>
        <h1>Products</h1>
        <p class="muted"><?= e($results['total']) ?> matching products</p>
    </div>
    <a class="button" href="<?= e(url('/products/create')) ?>">Add product</a>
</header>
<form class="panel filters" method="post" action="<?= e(url('/products')) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <label for="search">Search by name
        <input type="search" id="search" name="q" value="<?= e($search) ?>">
    </label>
    <label for="category">Category
        <select id="category" name="category_id">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category['id']) ?>" <?= (int) $category['id'] === $categoryId ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Apply filters</button>
    <a class="button secondary" href="<?= e(url('/products')) ?>">Reset</a>
</form>

<?php if ($results['items'] === []): ?>
    <p class="panel">No products match your filters.</p>
<?php else: ?>
    <div class="panel table-panel">
        <table aria-label="Product list">
            <thead>
            <tr>
                <th scope="col">Product</th>
                <th scope="col">Category</th>
                <th scope="col">Price</th>
                <th scope="col">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($results['items'] as $product): ?>
                <tr>
                    <td>
                        <div class="product-cell">
                            <?php if ($product['image'] !== null): ?>
                                <img class="thumbnail" src="<?= e(url('/products/image', ['id' => $product['id']])) ?>"
                                     alt="" width="54" height="54">
                            <?php else: ?>
                                <span class="thumbnail placeholder" aria-hidden="true">—</span>
                            <?php endif; ?>
                            <a href="<?= e(url('/products/show', ['id' => $product['id']])) ?>">
                                <?= e($product['name']) ?>
                            </a>
                        </div>
                    </td>
                    <td><?= e($product['category_name'] ?? 'Uncategorized') ?></td>
                    <td><?= e(number_format((float) $product['price'], 2)) ?></td>
                    <td>
                        <div class="actions">
                            <a class="button secondary" href="<?= e(url('/products/edit', ['id' => $product['id']])) ?>">Edit</a>
                            <form method="post" action="<?= e(url('/products/delete')) ?>"
                                  data-confirm="Delete this product?">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= e($product['id']) ?>">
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

<?php if ($results['pages'] > 1): ?>
    <?php
    $current = $results['page'];
    $last = $results['pages'];
    $filters = ['q' => $search, 'category_id' => $categoryId ?? ''];
    $pageUrl = static fn (int $page): string => url('/products', $filters + ['page' => $page]);
    $visiblePages = array_unique([1, ...range(max(1, $current - 2), min($last, $current + 2)), $last]);
    $previousPage = 0;
    ?>
    <nav class="pagination" aria-label="Product pages">
        <?php if ($current > 1): ?>
            <a href="<?= e($pageUrl($current - 1)) ?>">Previous</a>
        <?php else: ?>
            <span aria-disabled="true">Previous</span>
        <?php endif; ?>

        <?php foreach ($visiblePages as $page): ?>
            <?php if ($page - $previousPage > 1): ?>
                <span aria-hidden="true">…</span>
            <?php endif; ?>
            <?php if ($page === $current): ?>
                <span aria-current="page"><?= e($page) ?></span>
            <?php else: ?>
                <a href="<?= e($pageUrl($page)) ?>"><?= e($page) ?></a>
            <?php endif; ?>
            <?php $previousPage = $page; ?>
        <?php endforeach; ?>

        <?php if ($current < $last): ?>
            <a href="<?= e($pageUrl($current + 1)) ?>">Next</a>
        <?php else: ?>
            <span aria-disabled="true">Next</span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
