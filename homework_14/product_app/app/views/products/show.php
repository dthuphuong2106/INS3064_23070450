<header class="page-heading">
    <h1><?= e($product['name']) ?></h1>
    <a class="button" href="<?= e(url('/products/edit', ['id' => $product['id']])) ?>">Edit product</a>
</header>
<article class="panel detail">
    <?php if ($product['image'] !== null): ?>
        <img class="detail-image" src="<?= e(url('/products/image', ['id' => $product['id']])) ?>"
             alt="<?= e($product['name']) ?>">
    <?php endif; ?>
    <div>
        <dl>
            <dt>Price</dt>
            <dd><?= e(number_format((float) $product['price'], 2)) ?></dd>
            <dt>Category</dt>
            <dd><?= e($product['category_name'] ?? 'Uncategorized') ?></dd>
            <dt>Description</dt>
            <dd class="description"><?= e($product['description'] ?: 'No description.') ?></dd>
            <dt>Created</dt>
            <dd><?= e($product['created_at']) ?></dd>
            <dt>Last updated</dt>
            <dd><?= e($product['updated_at']) ?></dd>
        </dl>
        <a class="button secondary" href="<?= e(url('/products')) ?>">Back to products</a>
    </div>
</article>
