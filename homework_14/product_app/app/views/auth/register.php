<h1>Create an account</h1>
<form class="panel editor account-editor" method="post" action="<?= e(url('/register')) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <?php if (isset($errors['account'])): ?><p role="alert" class="field-error"><?= e($errors['account']) ?></p><?php endif; ?>

    <label for="username">Username</label>
    <input id="username" name="username" value="<?= e($username) ?>" maxlength="50" autocomplete="username" required>
    <?php if (isset($errors['username'])): ?><p class="field-error"><?= e($errors['username']) ?></p><?php endif; ?>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email) ?>" maxlength="100" autocomplete="email" required>
    <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>

    <label for="password">Password</label>
    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
    <?php if (isset($errors['password'])): ?><p class="field-error"><?= e($errors['password']) ?></p><?php endif; ?>

    <label for="confirm_password">Confirm password</label>
    <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>
    <?php if (isset($errors['confirm_password'])): ?><p class="field-error"><?= e($errors['confirm_password']) ?></p><?php endif; ?>

    <div class="actions form-actions">
        <button type="submit">Register</button>
        <a class="button secondary" href="<?= e(url('/login')) ?>">Back to login</a>
    </div>
</form>
