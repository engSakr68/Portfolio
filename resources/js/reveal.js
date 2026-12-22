/**
 * Sections fade and rise into place as they scroll into view.
 */
export function setUpReveals() {
    const items = document.querySelectorAll('[data-reveal]');

    if (!('IntersectionObserver' in window)) {
        items.forEach((item) => (item.dataset.revealed = ''));

        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries
                .filter((entry) => entry.isIntersecting)
                .forEach((entry) => {
                    entry.target.dataset.revealed = '';
                    observer.unobserve(entry.target);
                });
        },
        { rootMargin: '0px 0px -8% 0px' },
    );

    items.forEach((item) => observer.observe(item));
}
