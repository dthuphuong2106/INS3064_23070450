<h1><?= e($title) ?></h1>
<form class="panel editor" method="post"
      action="<?= e(url($id === null ? '/categories/create' : '/categories/edit')) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <?php if ($id !== null): ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
    <?php endif; ?>

    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= e($category['name']) ?>" maxlength="100" required>
    <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" maxlength="2000"><?= e($category['description']) ?></textarea>
    <?php if (isset($errors['description'])): ?><p class="field-error"><?= e($errors['description']) ?></p><?php endif; ?>

    <div class="actions form-actions">
        <button type="submit"><?= $id === null ? 'Create category' : 'Save changes' ?></button>
        <a class="button secondary" href="<?= e(url('/categories')) ?>">Cancel</a>
    </div>
</form>
