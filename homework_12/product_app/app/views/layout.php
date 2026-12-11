<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Product Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <div class="shell masthead">
        <a class="brand" href="<?= e(url('/products')) ?>">Product Management</a>
        <nav aria-label="Main navigation">
            <a href="<?= e(url('/products')) ?>">Products</a>
            <a href="<?= e(url('/categories')) ?>">Categories</a>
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
