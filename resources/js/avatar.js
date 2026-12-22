/**
 * Brings the illustrated character to life.
 *
 * - "wave" pose: waves when it first comes into view, when hovered, and now
 *   and then while the visitor stays nearby.
 * - "point" pose: raises its arm towards the contact links when it comes
 *   into view.
 * - Both: the eyes follow the mouse. Without a mouse, or when it has been
 *   still for a while, they look at the element named in data-look-at.
 *
 * Visitors who ask for reduced motion get a still character.
 */
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
const waveDuration = 3000;
const idleWaveDelay = 15_000;
const maxIdleWaves = 2;

export function setUpAvatars() {
    const avatars = [...document.querySelectorAll('[data-avatar]')];

    if (avatars.length === 0) {
        return;
    }

    if (reducedMotion.matches) {
        avatars.forEach((avatar) => showBubble(avatar));

        return;
    }

    avatars.forEach((avatar) => {
        avatar.addEventListener('pointerenter', () => (avatar.dataset.mood = 'happy'));
        avatar.addEventListener('pointerleave', () => delete avatar.dataset.mood);

        if (avatar.dataset.pose === 'point') {
            setUpPointing(avatar);
        } else {
            setUpWaving(avatar);
        }
    });

    followThePointer(avatars);
}

function showBubble(avatar) {
    avatar.querySelector('[data-avatar-bubble]')?.setAttribute('data-visible', '');
}

function wave(avatar) {
    if (avatar.dataset.action === 'wave') {
        return;
    }

    avatar.dataset.action = 'wave';
    avatar.dataset.lastWave = String(Date.now());
    setTimeout(() => delete avatar.dataset.action, waveDuration);
}

function setUpWaving(avatar) {
    let idleWaves = 0;
    let idleTimer = null;

    const waveNowAndThen = () => {
        clearTimeout(idleTimer);

        if (idleWaves >= maxIdleWaves) {
            return;
        }

        idleTimer = setTimeout(() => {
            if (!document.hidden && Date.now() - Number(avatar.dataset.lastWave ?? 0) > idleWaveDelay - 1000) {
                idleWaves++;
                wave(avatar);
            }

            waveNowAndThen();
        }, idleWaveDelay);
    };

    let greeted = false;

    new IntersectionObserver(
        ([entry]) => {
            if (!entry.isIntersecting) {
                clearTimeout(idleTimer);

                return;
            }

            if (!greeted) {
                greeted = true;
                setTimeout(() => {
                    wave(avatar);
                    showBubble(avatar);
                }, 500);
            }

            waveNowAndThen();
        },
        { threshold: 0.5 },
    ).observe(avatar);

    avatar.addEventListener('pointerenter', () => wave(avatar));
}

function setUpPointing(avatar) {
    const observer = new IntersectionObserver(
        ([entry]) => {
            if (!entry.isIntersecting) {
                return;
            }

            avatar.dataset.action = 'point';
            setTimeout(() => showBubble(avatar), 600);
            observer.disconnect();
        },
        { threshold: 0.45 },
    );

    observer.observe(avatar);
}

function followThePointer(avatars) {
    const visible = new Set();
    let pointer = null;
    let stillTimer = null;
    let frame = 0;

    const lookAt = (avatar, x, y) => {
        const svg = avatar.querySelector('svg');
        const box = svg.getBoundingClientRect();
        const viewBox = svg.viewBox.baseVal;

        // The point between the eyes, in the drawing's coordinates.
        const eyesX = box.left + (box.width * 180) / viewBox.width;
        const eyesY = box.top + (box.height * 186) / viewBox.height;

        const dx = x - eyesX;
        const dy = y - eyesY;
        const distance = Math.hypot(dx, dy) || 1;
        const strength = Math.min(1, distance / 240);

        avatar.style.setProperty('--look-x', ((dx / distance) * strength).toFixed(3));
        avatar.style.setProperty('--look-y', ((dy / distance) * strength).toFixed(3));
    };

    const lookAtTarget = (avatar) => {
        const target = avatar.dataset.lookAt && document.querySelector(avatar.dataset.lookAt);

        if (!target) {
            avatar.style.setProperty('--look-x', '0');
            avatar.style.setProperty('--look-y', '0');

            return;
        }

        const box = target.getBoundingClientRect();
        lookAt(avatar, box.left + box.width / 2, box.top + box.height / 2);
    };

    const update = () => {
        frame = 0;
        visible.forEach((avatar) => (pointer ? lookAt(avatar, pointer.x, pointer.y) : lookAtTarget(avatar)));
    };

    const scheduleUpdate = () => {
        frame ||= requestAnimationFrame(update);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => (entry.isIntersecting ? visible.add(entry.target) : visible.delete(entry.target)));
        scheduleUpdate();
    });

    avatars.forEach((avatar) => observer.observe(avatar));

    window.addEventListener(
        'pointermove',
        (event) => {
            if (event.pointerType !== 'mouse') {
                return;
            }

            pointer = { x: event.clientX, y: event.clientY };
            clearTimeout(stillTimer);
            stillTimer = setTimeout(() => {
                pointer = null;
                scheduleUpdate();
            }, 4000);
            scheduleUpdate();
        },
        { passive: true },
    );

    document.documentElement.addEventListener('pointerleave', () => {
        pointer = null;
        scheduleUpdate();
    });

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate, { passive: true });
}
