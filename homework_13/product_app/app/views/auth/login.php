<h1>Log in</h1>
<form class="panel editor account-editor" method="post" action="<?= e(url('/login')) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <?php if ($error !== null): ?><p role="alert" class="field-error"><?= e($error) ?></p><?php endif; ?>

    <label for="identifier">Username or email</label>
    <input id="identifier" name="identifier" type="text" value="<?= e($identifier) ?>" maxlength="100"
           autocomplete="username" required>

    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>

    <label class="checkline">
        <input type="checkbox" name="remember_me" value="1" <?= $remember ? 'checked' : '' ?>>
        Remember me for 30 days
    </label>

    <div class="actions form-actions">
        <button type="submit">Log in</button>
        <a class="button secondary" href="<?= e(url('/register')) ?>">Create an account</a>
    </div>
</form>
