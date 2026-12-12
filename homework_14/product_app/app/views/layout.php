<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Product Management</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/confirm-delete.js" defer></script>
</head>
<body>
<header class="topbar">
    <div class="shell masthead">
        <a class="brand" href="<?= e(url('/products')) ?>">Product Management</a>
        <nav aria-label="Main navigation">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= e(url('/products')) ?>">Products</a>
                <a href="<?= e(url('/categories')) ?>">Categories</a>
                <a href="<?= e(url('/profile')) ?>">Profile</a>
                <form method="post" action="<?= e(url('/logout')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <button class="secondary" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('/login')) ?>">Log in</a>
                <a href="<?= e(url('/register')) ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="shell content">
    <?php if ($notice !== null): ?>
        <p role="status" class="notice <?= e($notice['type']) ?>"><?= e($notice['message']) ?></p>
    <?php endif; ?>
    <?php require __DIR__ . '/' . $template . '.php'; ?>
</main>
</body>
</html>
