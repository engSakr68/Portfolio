/**
 * The phone in the apps section: tapping an app opens its screen, growing
 * out of the icon. "All apps" or Escape closes it again.
 */
export function setUpPhone() {
    const phone = document.querySelector('[data-phone]');

    if (!phone) {
        return;
    }

    const home = phone.querySelector('[data-phone-home]');
    let openScreen = null;
    let openedFrom = null;

    const open = (button) => {
        const screen = phone.querySelector(`[data-app-screen="${button.dataset.openApp}"]`);
        const frame = screen.parentElement.getBoundingClientRect();
        const icon = button.getBoundingClientRect();

        screen.style.setProperty('--origin-x', `${icon.left + icon.width / 2 - frame.left}px`);
        screen.style.setProperty('--origin-y', `${icon.top + icon.height / 2 - frame.top}px`);

        screen.hidden = false;
        home.inert = true;
        openScreen = screen;
        openedFrom = button;
        screen.querySelector('[data-close-app]').focus({ preventScroll: true });
    };

    const close = () => {
        if (!openScreen) {
            return;
        }

        openScreen.hidden = true;
        home.inert = false;
        openedFrom.focus({ preventScroll: true });
        openScreen = null;
        openedFrom = null;
    };

    phone.addEventListener('click', (event) => {
        const opener = event.target.closest('[data-open-app]');

        if (opener) {
            open(opener);
        } else if (event.target.closest('[data-close-app]')) {
            close();
        }
    });

    phone.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            close();
        }
    });
}
