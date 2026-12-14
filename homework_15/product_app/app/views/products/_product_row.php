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
