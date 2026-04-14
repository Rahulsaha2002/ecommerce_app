<?php if (\Auth::check() && \Auth::isAdmin()): ?>
</div><!-- /.content-wrapper -->
<?php endif; ?>

<footer class="app-footer">
    <p>&copy; <?= date('Y') ?> DayNight Admin &mdash; All rights reserved.</p>
</footer>

<script src="/ecommerce_app/public/assets/js/templatemo-daynight-script.js"></script>
<?php if (!empty($extraJs) && is_array($extraJs)): ?>
<?php foreach ($extraJs as $jsPath): ?>
<?php $normalizedJsPath = preg_match('/\.js$/', (string)$jsPath) ? (string)$jsPath : (string)$jsPath . '.js'; ?>
<script src="<?= htmlspecialchars($normalizedJsPath, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
<?php endif; ?>

<script>
// Sidebar toggle (mobile)
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('active');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('active');
}

// Theme switcher
function setTheme(theme) {
    if (theme === 'carbon') {
        document.documentElement.classList.add('carbon');
        document.body.classList.add('carbon');
    } else {
        document.documentElement.classList.remove('carbon');
        document.body.classList.remove('carbon');
    }
    localStorage.setItem('daynight-theme', theme);
    updateThemeBtns(theme);
}

function updateThemeBtns(theme) {
    document.querySelectorAll('#btn-snow').forEach(b => b.classList.toggle('active', theme !== 'carbon'));
    document.querySelectorAll('#btn-carbon').forEach(b => b.classList.toggle('active', theme === 'carbon'));
}

// Init on load
(function() {
    var t = localStorage.getItem('daynight-theme') || 'snow';
    updateThemeBtns(t);
})();
</script>

</body>
</html>