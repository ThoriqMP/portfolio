/**
 * Shared Ambient Audio Controller (Rich & Luxurious Acoustic Ambient)
 * - Smooth fade-in / fade-out volume ramping
 * - Singleton on window.__AMBIENT_AUDIO__ so music persists smoothly across Swup transitions
 * - Graceful Chrome/Safari autoplay unlock on first user gesture (without double-toggling sound buttons)
 */

const AUDIO_SRC = '/audio/ambient-acoustic.mp3';
const TARGET_VOLUME = 0.38;

function createController() {
    if (window.__AMBIENT_AUDIO__) {
        return window.__AMBIENT_AUDIO__;
    }

    const audio = new Audio(AUDIO_SRC);
    audio.loop = true;
    audio.preload = 'auto';
    audio.volume = 0;

    let isPlaying = false;
    let isMutedByUser = false;
    let fadeRaf = null;
    let waitingForGesture = false;
    const listeners = new Set();

    const notify = () => {
        const snapshot = { isPlaying, isMutedByUser, waitingForGesture };
        listeners.forEach((fn) => {
            try {
                fn(snapshot);
            } catch (_) {
                // ignore
            }
        });
    };

    const rampVolume = (to, durationMs = 1200, onDone = null) => {
        if (fadeRaf) cancelAnimationFrame(fadeRaf);
        const from = audio.volume;
        const start = performance.now();

        const step = (now) => {
            const t = Math.min((now - start) / durationMs, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            audio.volume = Math.max(0, Math.min(1, from + (to - from) * eased));

            if (t < 1) {
                fadeRaf = requestAnimationFrame(step);
            } else {
                fadeRaf = null;
                if (typeof onDone === 'function') onDone();
            }
        };

        fadeRaf = requestAnimationFrame(step);
    };

    const detachGestureUnlock = () => {
        window.removeEventListener('click', onGestureUnlock, true);
        window.removeEventListener('keydown', onGestureUnlock, true);
        window.removeEventListener('touchstart', onGestureUnlock, true);
        waitingForGesture = false;
    };

    const onGestureUnlock = (e) => {
        // Ignore clicks on the toggle button itself so it doesn't double-toggle
        if (e && e.target && typeof e.target.closest === 'function') {
            if (e.target.closest('[data-ambient-toggle]')) {
                return;
            }
        }

        detachGestureUnlock();
        if (!isMutedByUser && !isPlaying) {
            playWithFade({ unlockOnGesture: false, fadeMs: 1100 });
        } else {
            notify();
        }
    };

    const attachGestureUnlock = () => {
        if (waitingForGesture) return;
        waitingForGesture = true;
        notify();

        window.addEventListener('click', onGestureUnlock, true);
        window.addEventListener('keydown', onGestureUnlock, true);
        window.addEventListener('touchstart', onGestureUnlock, true);
    };

    const playWithFade = ({ unlockOnGesture = true, fadeMs = 1400 } = {}) => {
        if (isMutedByUser) return;

        const playPromise = audio.play();
        if (playPromise && typeof playPromise.then === 'function') {
            playPromise
                .then(() => {
                    detachGestureUnlock();
                    isPlaying = true;
                    rampVolume(TARGET_VOLUME, fadeMs);
                    notify();
                })
                .catch(() => {
                    isPlaying = false;
                    if (unlockOnGesture) {
                        attachGestureUnlock();
                    } else {
                        notify();
                    }
                });
        } else {
            detachGestureUnlock();
            isPlaying = true;
            rampVolume(TARGET_VOLUME, fadeMs);
            notify();
        }
    };

    const pauseWithFade = (fadeMs = 450) => {
        detachGestureUnlock();
        isMutedByUser = true;
        isPlaying = false;
        notify();

        rampVolume(0, fadeMs, () => {
            audio.pause();
        });
    };

    const toggle = () => {
        detachGestureUnlock();
        if (isPlaying) {
            pauseWithFade(400);
        } else {
            isMutedByUser = false;
            playWithFade({ unlockOnGesture: false, fadeMs: 700 });
        }
    };

    const subscribe = (fn) => {
        listeners.add(fn);
        fn({ isPlaying, isMutedByUser, waitingForGesture });
        return () => listeners.delete(fn);
    };

    const api = {
        audio,
        playWithFade,
        pauseWithFade,
        toggle,
        subscribe,
        getState: () => ({ isPlaying, isMutedByUser, waitingForGesture }),
    };

    window.__AMBIENT_AUDIO__ = api;
    return api;
}

export function getAmbientAudio() {
    return createController();
}

/**
 * Mount a clean Sound ON/OFF toggle button into an existing DOM element.
 */
export function bindAudioToggleButton(
    btn,
    { labelOn = 'SOUND ON', labelOff = 'SOUND OFF', labelWaiting = 'TAP FOR SOUND' } = {}
) {
    if (!btn) return;
    btn.setAttribute('data-ambient-toggle', '1');
    const ctrl = getAmbientAudio();

    const render = ({ isPlaying, waitingForGesture }) => {
        btn.setAttribute('aria-pressed', isPlaying ? 'true' : 'false');
        btn.classList.toggle('is-playing', isPlaying);
        btn.classList.toggle('animate-pulse', !isPlaying && waitingForGesture);

        const labelEl = btn.querySelector('[data-audio-label]');
        if (labelEl) {
            labelEl.textContent = isPlaying
                ? labelOn
                : waitingForGesture
                    ? labelWaiting
                    : labelOff;
        }

        const iconOn = btn.querySelector('[data-audio-icon="on"]');
        const iconOff = btn.querySelector('[data-audio-icon="off"]');
        if (iconOn) iconOn.classList.toggle('hidden', !isPlaying);
        if (iconOff) iconOff.classList.toggle('hidden', isPlaying);
    };

    ctrl.subscribe(render);

    if (!btn.dataset.audioBound) {
        btn.dataset.audioBound = '1';
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            ctrl.toggle();
        });
    }
}
