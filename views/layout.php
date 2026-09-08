<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'AIUB Makeup-Class Management') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="page-shell">
        <header class="topbar">
            <div class="brand-block">
                <span class="brand-mark">AIUB</span>
                <span class="brand-sub">Makeup-Class Management</span>
            </div>
            <div class="header-actions">
                <a class="back-link" href="index.php">Role Selection</a>
            </div>
        </header>

        <main class="page-content">
            <?php if (!empty($error)): ?>
                <div class="notice-box error-box"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php require $viewFile; ?>
        </main>
    </div>
</body>
</html>
