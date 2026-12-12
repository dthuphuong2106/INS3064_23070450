<h1>Change password</h1>
<form class="panel editor account-editor" method="post" action="<?= e(url('/change-password')) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

    <label for="current_password">Current password</label>
    <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
    <?php if (isset($errors['current_password'])): ?><p class="field-error"><?= e($errors['current_password']) ?></p><?php endif; ?>

    <label for="new_password">New password</label>
    <input id="new_password" name="new_password" type="password" minlength="8" autocomplete="new-password" required>
    <?php if (isset($errors['new_password'])): ?><p class="field-error"><?= e($errors['new_password']) ?></p><?php endif; ?>

    <label for="confirm_password">Confirm new password</label>
    <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>
    <?php if (isset($errors['confirm_password'])): ?><p class="field-error"><?= e($errors['confirm_password']) ?></p><?php endif; ?>

    <div class="actions form-actions">
        <button type="submit">Change password</button>
        <a class="button secondary" href="<?= e(url('/profile')) ?>">Back to profile</a>
    </div>
</form>
