const storageKey = 'install-app';
const delay = 3000;

const wasAnswered = () => {
    try {
        return localStorage.getItem(storageKey) !== null;
    } catch {
        return false;
    }
};

const rememberAnswer = () => {
    try {
        localStorage.setItem(storageKey, 'answered');
    } catch {
        // Private browsing can block storage; the suggestion still closes for this visit.
    }
};

/**
 * Pages opened inside another app, such as LinkedIn, can neither download
 * an APK nor add to the home screen, so they count as unsupported.
 */
const phonePlatform = () => {
    const { userAgent, maxTouchPoints } = navigator;

    if (/Android/.test(userAgent)) {
        return /; wv\)/.test(userAgent) ? 'unsupported' : 'android';
    }

    // iPads introduce themselves as Macs, but no Mac has a touch screen.
    if (/iPhone|iPad|iPod/.test(userAgent) || (/Macintosh/.test(userAgent) && maxTouchPoints > 1)) {
        return /Safari\//.test(userAgent) ? 'ios' : 'unsupported';
    }

    return null;
};

/**
 * Suggest the app once: the Flutter app on Android, the home screen on
 * iPhone and iPad, and the browser's own install on computers.
 */
export function setUpInstallSuggestion() {
    const card = document.querySelector('[data-install-app]');

    if (!card || wasAnswered() || matchMedia('(display-mode: standalone)').matches || navigator.standalone) {
        return;
    }

    const show = (platform) => {
        setTimeout(() => {
            card.dataset.platform = platform;
            card.hidden = wasAnswered();
        }, delay);
    };

    const close = () => {
        rememberAnswer();
        card.hidden = true;
    };

    card.querySelector('[data-install-dismiss]').addEventListener('click', close);
    card.querySelector('[data-install-done]').addEventListener('click', close);

    const platform = phonePlatform();

    if (platform) {
        if (platform !== 'unsupported') {
            show(platform);
        }

        return;
    }

    let installPrompt = null;

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        installPrompt = event;
        show('browser');
    });

    window.addEventListener('appinstalled', close);

    card.querySelector('[data-install-prompt]').addEventListener('click', () => {
        installPrompt?.prompt();
        close();
    });
}
