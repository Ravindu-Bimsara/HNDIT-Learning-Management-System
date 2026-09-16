/**
 * Portal Theme — student dashboard only.
 * Uses localStorage key 'portal-theme' (separate from the public site's 'theme' key).
 * Defaults to 'light' if no preference has been saved.
 */
(function applyPortalThemeEarly() {
    // Default to light; only switch to dark if the user explicitly chose dark.
    var saved = localStorage.getItem('portal-theme');
    if (saved === 'dark') {
        document.documentElement.removeAttribute('data-theme');
    } else {
        // 'light' or first-visit (null) → apply light
        document.documentElement.setAttribute('data-theme', 'light');
    }
})();

document.addEventListener('DOMContentLoaded', function () {
    var themeToggle = document.getElementById('theme-toggle');
    var root = document.documentElement;

    updateIcon(getTheme());

    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }

    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
        btn.addEventListener('click', toggleTheme);
    });

    function getTheme() {
        return root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
    }

    function toggleTheme() {
        var next = getTheme() === 'dark' ? 'light' : 'dark';
        if (next === 'light') {
            root.setAttribute('data-theme', 'light');
        } else {
            root.removeAttribute('data-theme');
        }
        localStorage.setItem('portal-theme', next);
        updateIcon(next);
    }

    function updateIcon(theme) {
        var icon  = theme === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        var label = theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme';
        document.querySelectorAll('#theme-toggle, [data-theme-toggle]').forEach(function (btn) {
            btn.innerHTML = icon;
            btn.setAttribute('aria-label', label);
            btn.setAttribute('title', label);
        });
    }
});
