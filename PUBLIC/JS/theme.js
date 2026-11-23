/**
 * SISVOX - Global Theme Switcher (Modo Claro / Modo Oscuro)
 * Persists user preference across all views and accounts.
 */

(function () {
    const STORAGE_KEY = 'sisvo_theme';

    // 1. Obtener tema inicial
    function getPreferredTheme() {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved === 'light' || saved === 'dark') {
            return saved;
        }
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
            return 'light';
        }
        return 'dark'; // Predeterminado oscuro
    }

    // 2. Aplicar tema en el DOM
    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        if (document.body) {
            if (theme === 'light') {
                document.body.classList.add('light-theme');
                document.body.classList.remove('dark-theme');
            } else {
                document.body.classList.add('dark-theme');
                document.body.classList.remove('light-theme');
            }
        }

        // Actualizar todos los botones de cambio de tema en la pantalla
        const buttons = document.querySelectorAll('.theme-toggle-btn');
        buttons.forEach(btn => {
            const icon = btn.querySelector('.theme-icon');
            const label = btn.querySelector('.theme-label');

            if (theme === 'light') {
                if (icon) icon.textContent = '☀️';
                if (label) label.textContent = 'Claro';
                btn.setAttribute('title', 'Cambiar a Modo Oscuro');
            } else {
                if (icon) icon.textContent = '🌙';
                if (label) label.textContent = 'Oscuro';
                btn.setAttribute('title', 'Cambiar a Modo Claro');
            }
        });
    }

    // Aplicar inmediatamente para evitar parpadeos
    const currentTheme = getPreferredTheme();
    document.documentElement.setAttribute('data-theme', currentTheme);

    // Cuando el DOM esté listo, sincronizar botones
    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(getPreferredTheme());
    });

    // Función global accesible desde cualquier botón onclick="toggleTheme()"
    window.toggleTheme = function () {
        const active = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
        const nextTheme = active === 'light' ? 'dark' : 'light';
        localStorage.setItem(STORAGE_KEY, nextTheme);
        applyTheme(nextTheme);
    };
})();
