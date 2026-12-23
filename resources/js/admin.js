import { setUpThemeToggle } from './theme';

setUpThemeToggle();
setUpDialogs();
setUpBusyButtons();
setUpResendCountdown();
setUpImagePreviews();
setUpEndDate();

// After a failed save, go straight to the first field that needs attention.
document.querySelector('[aria-invalid="true"]')?.focus();

/** Buttons with data-open-dialog open the confirmation dialog with that id. */
function setUpDialogs() {
    document.querySelectorAll('[data-open-dialog]').forEach((button) => {
        button.addEventListener('click', () => document.getElementById(button.dataset.openDialog).showModal());
    });

    document.querySelectorAll('dialog').forEach((dialog) => {
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog || event.target.closest('[data-close-dialog]')) {
                dialog.close();
            }
        });
    });
}

/** While a form is being sent, its button says so and can't be pressed twice. */
function setUpBusyButtons() {
    document.querySelectorAll('form').forEach((form) => {
        const button = form.querySelector('[data-busy-label]');

        if (!button) {
            return;
        }

        const label = button.textContent;

        form.addEventListener('submit', () => {
            button.disabled = true;
            button.textContent = button.dataset.busyLabel;
        });

        // The browser's Back button can bring the page back exactly as it was left.
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                button.disabled = false;
                button.textContent = label;
            }
        });
    });
}

/** Counts down until another login code may be requested. The server enforces the wait. */
function setUpResendCountdown() {
    const button = document.querySelector('[data-resend-in]');
    let seconds = Number(button?.dataset.resendIn ?? 0);

    if (!button || seconds <= 0) {
        return;
    }

    const label = button.textContent;

    const tick = () => {
        button.disabled = seconds > 0;
        button.textContent = seconds > 0 ? `${label} in ${seconds}s` : label;

        if (seconds > 0) {
            seconds -= 1;
            setTimeout(tick, 1000);
        }
    };

    tick();
}

/** Shows the chosen images before they are uploaded. */
function setUpImagePreviews() {
    document.querySelectorAll('[data-image-preview]').forEach((input) => {
        const list = document.createElement('div');
        list.className = 'flex flex-wrap gap-3 empty:hidden';
        input.after(list);

        input.addEventListener('change', () => {
            list.querySelectorAll('img').forEach((image) => URL.revokeObjectURL(image.src));

            list.replaceChildren(
                ...[...input.files].map((file) => {
                    const image = new Image();
                    image.src = URL.createObjectURL(file);
                    image.alt = `Preview of ${file.name}`;
                    image.className = 'h-28 rounded-xl ring-1 ring-line';

                    return image;
                }),
            );
        });
    });
}

/** A current job has no end date. */
function setUpEndDate() {
    const current = document.querySelector('[data-current-job]');
    const endDate = document.querySelector('[data-end-date]');

    if (!current || !endDate) {
        return;
    }

    const update = () => {
        endDate.hidden = current.checked;
    };

    current.addEventListener('change', update);
    update();
}
