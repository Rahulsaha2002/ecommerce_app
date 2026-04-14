</main>
<?php require ROOT_PATH . '/app/views/layouts/components/user_footer.php'; ?>
<?php
$defaultJs = [
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
    '/ecommerce_app/public/js/theme-toggle.js',
    '/ecommerce_app/public/js/navbar.js',
    '/ecommerce_app/public/js/common.js'
];
foreach (array_merge($defaultJs, $pageJs ?? []) as $jsFile): ?>
<script src="<?= htmlspecialchars($jsFile, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
</body>
</html>