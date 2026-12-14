<h1>Profile</h1>
<form class="panel editor account-editor" method="post" action="<?= e(url('/profile')) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <dl>
        <dt>Username</dt>
        <dd><?= e($username) ?></dd>
        <dt>Registered on</dt>
        <dd><?= e($createdAt) ?></dd>
    </dl>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email) ?>" maxlength="100" autocomplete="email" required>
    <?php if ($error !== null): ?><p class="field-error"><?= e($error) ?></p><?php endif; ?>

    <div class="actions form-actions">
        <button type="submit">Save email</button>
        <a class="button secondary" href="<?= e(url('/change-password')) ?>">Change password</a>
    </div>
</form>
