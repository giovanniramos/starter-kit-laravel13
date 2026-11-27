const THEME_STORAGE_KEY = 'pi_app_theme';
const AVAILABLE_THEMES = ['nordic-frost', 'midnight-cyber', 'arctic-mint'];

export function initThemeEngine() {
    const savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
    const initialTheme = AVAILABLE_THEMES.includes(savedTheme) ? savedTheme : 'nordic-frost';
    applyTheme(initialTheme);

    document.addEventListener('DOMContentLoaded', () => {
        syncThemeSwitcherUI(initialTheme);

        document.querySelectorAll('[data-set-theme]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetTheme = btn.getAttribute('data-set-theme');
                if (AVAILABLE_THEMES.includes(targetTheme)) {
                    applyTheme(targetTheme);
                }
            });
        });
    });
}

export function applyTheme(themeId) {
    document.documentElement.setAttribute('data-theme', themeId);
    localStorage.setItem(THEME_STORAGE_KEY, themeId);
    syncThemeSwitcherUI(themeId);
}

function syncThemeSwitcherUI(activeTheme) {
    document.querySelectorAll('[data-set-theme]').forEach((btn) => {
        const isCurrent = btn.getAttribute('data-set-theme') === activeTheme;
        btn.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
    });
}

window.setAppTheme = applyTheme;
initThemeEngine();
