/**
 * The header gets a background once the page scrolls, and the link for the
 * section in view is marked as current.
 */
export function setUpHeader() {
    const header = document.querySelector('[data-site-header]');

    if (!header) {
        return;
    }

    const markScrolled = () => header.toggleAttribute('data-scrolled', window.scrollY > 8);

    markScrolled();
    window.addEventListener('scroll', markScrolled, { passive: true });

    const links = [...document.querySelectorAll('[data-nav-link]')];
    // The hero has no link of its own, so scrolling back up clears the current one.
    const sections = [...new Set(['#top', ...links.map((link) => link.hash)])]
        .map((hash) => document.querySelector(hash))
        .filter(Boolean);

    const observer = new IntersectionObserver(
        (entries) => {
            entries
                .filter((entry) => entry.isIntersecting)
                .forEach((entry) => {
                    links.forEach((link) => {
                        link.setAttribute('aria-current', String(link.hash === `#${entry.target.id}`));
                    });
                });
        },
        { rootMargin: '-45% 0px -50% 0px' },
    );

    sections.forEach((section) => observer.observe(section));

    const menu = document.getElementById('mobile-menu');

    menu?.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            menu.hidePopover();
        }
    });
}
