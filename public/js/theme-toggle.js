(function () {
    var storageKey = 'daynight-theme';

    function getSystemPreference() {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function getStoredTheme() {
        return localStorage.getItem(storageKey) || getSystemPreference();
    }

    function updateToggleButtons(theme) {
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            var icon = button.querySelector('.theme-icon');
            var label = button.querySelector('.theme-toggle-label');
            if (icon) {
                icon.textContent = theme === 'dark' ? '☀' : '☾';
            }
            if (label) {
                label.textContent = theme === 'dark' ? 'Light mode' : 'Dark mode';
            }
            button.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        });
    }

    function updateBootstrapThemeClasses(theme) {
        document.querySelectorAll('[data-theme-scope]').forEach(function (element) {
            element.classList.toggle('bg-dark', theme === 'dark');
            element.classList.toggle('text-light', theme === 'dark');
            element.classList.toggle('bg-light', theme !== 'dark');
            element.classList.toggle('text-dark', theme !== 'dark');
        });
    }

    function applyTheme(theme) {
        var normalizedTheme = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', normalizedTheme);
        document.body.classList.toggle('dark-mode', normalizedTheme === 'dark');
        document.body.classList.toggle('light-mode', normalizedTheme !== 'dark');
        updateBootstrapThemeClasses(normalizedTheme);
        localStorage.setItem(storageKey, normalizedTheme);
        updateToggleButtons(normalizedTheme);
    }

    function toggleTheme() {
        var currentTheme = document.documentElement.getAttribute('data-theme') || getStoredTheme();
        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    }

    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(getStoredTheme());

        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.addEventListener('click', toggleTheme);
        });
    });

    window.DayNightTheme = {
        applyTheme: applyTheme,
        toggleTheme: toggleTheme
    };
})();