const storageKey = 'theme';
const root = document.documentElement;
const systemPrefersDark = matchMedia('(prefers-color-scheme: dark)');
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');

const savedTheme = () => {
    try {
        return localStorage.getItem(storageKey);
    } catch {
        return null;
    }
};

/**
 * The toggle switches between light and dark and remembers the choice.
 * Until the visitor picks one, the page follows the system theme.
 */
export function setUpThemeToggle() {
    const toggles = document.querySelectorAll('[data-theme-toggle]');

    const apply = (theme) => {
        root.dataset.theme = theme;

        toggles.forEach((toggle) => {
            toggle.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
        });
    };

    apply(root.dataset.theme);

    toggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';

            try {
                localStorage.setItem(storageKey, theme);
            } catch {
                // Private browsing can block storage; the theme still changes for this visit.
            }

            if (document.startViewTransition && !reducedMotion.matches) {
                document.startViewTransition(() => apply(theme));
            } else {
                apply(theme);
            }
        });
    });

    systemPrefersDark.addEventListener('change', (event) => {
        if (!savedTheme()) {
            apply(event.matches ? 'dark' : 'light');
        }
    });
}
