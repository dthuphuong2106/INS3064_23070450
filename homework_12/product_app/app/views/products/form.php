<h1><?= e($title) ?></h1>
<form class="panel editor" method="post" enctype="multipart/form-data"
      action="<?= e(url($id === null ? '/products/create' : '/products/edit')) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <?php if ($id !== null): ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
    <?php endif; ?>

    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= e($product['name']) ?>" maxlength="200" required>
    <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" maxlength="2000"><?= e($product['description']) ?></textarea>
    <?php if (isset($errors['description'])): ?><p class="field-error"><?= e($errors['description']) ?></p><?php endif; ?>

    <div class="form-grid">
        <div>
            <label for="price">Price</label>
            <input type="number" id="price" name="price" min="0" max="99999999.99" step="0.01"
                   value="<?= e($product['price']) ?>" required>
            <?php if (isset($errors['price'])): ?><p class="field-error"><?= e($errors['price']) ?></p><?php endif; ?>
        </div>
        <div>
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">Uncategorized</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['id']) ?>"
                        <?= (string) $category['id'] === (string) $product['category_id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category_id'])): ?><p class="field-error"><?= e($errors['category_id']) ?></p><?php endif; ?>
        </div>
    </div>

    <label for="image"><?= $id === null ? 'Product image' : 'Replace product image' ?></label>
    <?php if ($product['image'] !== null): ?>
        <img class="thumbnail" src="uploads/<?= e(rawurlencode($product['image'])) ?>" alt="Current product image">
    <?php endif; ?>
    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif" aria-describedby="image-hint">
    <p class="muted hint" id="image-hint">Optional. JPEG, PNG, or GIF, up to 2 MB.</p>
    <?php if (isset($errors['image'])): ?><p class="field-error"><?= e($errors['image']) ?></p><?php endif; ?>

    <div class="actions form-actions">
        <button type="submit"><?= $id === null ? 'Create product' : 'Save changes' ?></button>
        <a class="button secondary" href="<?= e(url('/products')) ?>">Cancel</a>
    </div>
</form>
