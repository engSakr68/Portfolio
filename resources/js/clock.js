/**
 * Keeps every [data-clock] showing the current time in its time zone.
 */
export function setUpClocks() {
    const clocks = document.querySelectorAll('[data-clock]');

    if (clocks.length === 0) {
        return;
    }

    const tick = () => {
        clocks.forEach((clock) => {
            clock.textContent = new Intl.DateTimeFormat('en-GB', {
                hour: '2-digit',
                minute: '2-digit',
                timeZone: clock.dataset.timezone,
            }).format(new Date());
        });
    };

    tick();
    setInterval(tick, 10_000);
}
