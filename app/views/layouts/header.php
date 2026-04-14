<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? 'Admin Panel' ?></title>

<script>
    // Instant theme load — no flash
    (function() {
        var t = localStorage.getItem('daynight-theme');
        if (t === 'carbon') {
            document.documentElement.classList.add('carbon');
        }
    })();
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="/ecommerce_app/public/assets/css/templatemo-daynight-style.css">
<?php if (!empty($extraCss) && is_array($extraCss)): ?>
<?php foreach ($extraCss as $cssPath): ?>
<?php $normalizedCssPath = preg_match('/\.css$/', (string)$cssPath) ? (string)$cssPath : (string)$cssPath . '.css'; ?>
<link rel="stylesheet" href="<?= htmlspecialchars($normalizedCssPath, ENT_QUOTES, 'UTF-8') ?>">
<?php endforeach; ?>
<?php endif; ?>
</head>

<?php $isAdminShell = \Auth::check() && \Auth::isAdmin(); ?>
<body class="<?= $isAdminShell ? 'has-admin-shell' : 'no-admin-shell' ?>">

<!-- navbar.php is included here via your layout system -->
<!-- It opens .content-wrapper, footer.php closes it -->