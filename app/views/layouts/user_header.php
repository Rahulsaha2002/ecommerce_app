<?php
$pageTitle = $pageTitle ?? 'Rahul Shop';
$pageCss = $pageCss ?? [];
$pageJs = $pageJs ?? [];
$defaultCss = [
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
    '/ecommerce_app/public/css/variables.css',
    '/ecommerce_app/public/css/theme.css',
    '/ecommerce_app/public/css/common.css',
    '/ecommerce_app/public/css/design-system.css',
    '/ecommerce_app/public/css/components.css',
    '/ecommerce_app/public/css/navbar.css',
    '/ecommerce_app/public/css/footer.css'
];
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DayNight Shop e-commerce user experience">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <?php foreach (array_merge($defaultCss, $pageCss) as $cssFile): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($cssFile, ENT_QUOTES, 'UTF-8') ?>">
    <?php endforeach; ?>
</head>
<body class="user-layout d-flex flex-column min-vh-100 light-mode bg-light text-dark" data-theme-scope>
<?php require ROOT_PATH . '/app/views/layouts/components/user_navbar.php'; ?>
<main class="user-site-main">