(function applyThemeEarly() {
    if (localStorage.getItem('theme') === 'light') {
        document.documentElement.setAttribute('data-theme', 'light');
    }
})();

document.addEventListener('DOMContentLoaded', () => {
    const themeToggle = document.getElementById('theme-toggle');
    const rootElement = document.documentElement;

    updateIcon(getTheme());

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', toggleTheme);
    });

    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }

    function getTheme() {
        return rootElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
    }

    function toggleTheme() {
        const next = getTheme() === 'dark' ? 'light' : 'dark';

        if (next === 'light') {
            rootElement.setAttribute('data-theme', 'light');
        } else {
            rootElement.removeAttribute('data-theme');
        }

        localStorage.setItem('theme', next);
        updateIcon(next);
    }

    function updateIcon(theme) {
        const icon = theme === 'dark'
            ? '<i class="fas fa-sun"></i>'
            : '<i class="fas fa-moon"></i>';
        const label = theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme';

        document.querySelectorAll('#theme-toggle, [data-theme-toggle]').forEach((btn) => {
            btn.innerHTML = icon;
            btn.setAttribute('aria-label', label);
            btn.setAttribute('title', label);
        });
    }
});
