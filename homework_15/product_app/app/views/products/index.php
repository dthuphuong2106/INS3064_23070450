<section id="product-dashboard" data-csrf="<?= e(csrfToken()) ?>">
<header class="page-heading">
    <div>
        <h1>Products</h1>
        <p class="muted" id="product-count"><?= e($results['total']) ?> matching products</p>
    </div>
    <a class="button" id="add-product" href="<?= e(url('/products/create')) ?>">Add product</a>
</header>
<form class="panel filters" id="product-filters" method="post" action="<?= e(url('/products')) ?>">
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
    <a class="button secondary" id="reset-filters" href="<?= e(url('/products')) ?>">Reset</a>
</form>

<div id="product-notice" class="notice" role="status" aria-live="polite" hidden></div>
<p id="products-empty" class="panel" <?= $results['items'] === [] ? '' : 'hidden' ?>>
    No products match your filters.
</p>
<div id="products-table" class="panel table-panel" <?= $results['items'] === [] ? 'hidden' : '' ?>>
        <table aria-label="Product list">
            <thead>
            <tr>
                <th scope="col">Product</th>
                <th scope="col">Category</th>
                <th scope="col">Price</th>
                <th scope="col">Actions</th>
            </tr>
            </thead>
            <tbody id="product-rows">
            <?php foreach ($results['items'] as $product): ?>
                <?php require __DIR__ . '/_product_row.php'; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
</div>

<div id="product-pages">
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
</div>

<dialog id="product-dialog" aria-labelledby="product-dialog-title">
    <div class="detail-heading">
        <h2 id="product-dialog-title">Add product</h2>
        <button class="secondary" type="button" id="close-product-dialog">Close</button>
    </div>
    <form id="ajax-product-form" method="post" action="<?= e(url('/products/create')) ?>"
          enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <p id="product-form-message" class="field-error" role="alert" hidden></p>
        <label for="ajax-name">Name</label>
        <input id="ajax-name" name="name" maxlength="200" required aria-describedby="error-name">
        <p id="error-name" data-error="name" class="field-error" hidden></p>
        <label for="ajax-description">Description</label>
        <textarea id="ajax-description" name="description" maxlength="2000" rows="3"
                  aria-describedby="error-description"></textarea>
        <p id="error-description" data-error="description" class="field-error" hidden></p>
        <div class="form-grid">
            <div>
                <label for="ajax-price">Price</label>
                <input id="ajax-price" name="price" type="number" min="0" max="99999999.99"
                       step="0.01" required aria-describedby="error-price">
                <p id="error-price" data-error="price" class="field-error" hidden></p>
            </div>
            <div>
                <label for="ajax-category">Category</label>
                <select id="ajax-category" name="category_id" aria-describedby="error-category">
                    <option value="">Uncategorized</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e($category['id']) ?>"><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <p id="error-category" data-error="category_id" class="field-error" hidden></p>
            </div>
        </div>
        <label for="ajax-image">Product image</label>
        <input id="ajax-image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif"
               aria-describedby="ajax-image-hint error-image">
        <p class="muted hint" id="ajax-image-hint">Optional. JPEG, PNG, or GIF, up to 2 MB.</p>
        <p id="error-image" data-error="image" class="field-error" hidden></p>
        <div class="actions form-actions">
            <button type="submit" id="save-product">Save product</button>
        </div>
    </form>
</dialog>
</section>
