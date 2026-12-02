/**
 * Shared Ambient Audio Controller (Rich & Luxurious Acoustic Ambient)
 * - Smooth fade-in / fade-out volume ramping
 * - Singleton on window.__AMBIENT_AUDIO__ so music persists smoothly across Swup transitions
 * - Graceful autoplay fallback (unlocks on first user gesture if browser blocks unmuted autoplay)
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

    const attachGestureUnlock = () => {
        if (waitingForGesture) return;
        waitingForGesture = true;
        notify();

        const unlock = () => {
            window.removeEventListener('pointerdown', unlock, true);
            window.removeEventListener('keydown', unlock, true);
            window.removeEventListener('touchstart', unlock, true);
            waitingForGesture = false;
            if (!isMutedByUser) {
                playWithFade({ unlockOnGesture: false });
            } else {
                notify();
            }
        };

        window.addEventListener('pointerdown', unlock, true);
        window.addEventListener('keydown', unlock, true);
        window.addEventListener('touchstart', unlock, true);
    };

    const playWithFade = ({ unlockOnGesture = true, fadeMs = 1400 } = {}) => {
        if (isMutedByUser) return;

        const playPromise = audio.play();
        if (playPromise && typeof playPromise.then === 'function') {
            playPromise
                .then(() => {
                    isPlaying = true;
                    waitingForGesture = false;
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
            isPlaying = true;
            rampVolume(TARGET_VOLUME, fadeMs);
            notify();
        }
    };

    const pauseWithFade = (fadeMs = 450) => {
        isMutedByUser = true;
        waitingForGesture = false;
        isPlaying = false;
        notify();

        rampVolume(0, fadeMs, () => {
            audio.pause();
        });
    };

    const toggle = () => {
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
 * Mount a clean Sound ON/OFF toggle button into an existing DOM element or floating container.
 */
export function bindAudioToggleButton(btn, { labelOn = 'SOUND ON', labelOff = 'SOUND OFF' } = {}) {
    if (!btn) return;
    const ctrl = getAmbientAudio();

    const render = ({ isPlaying }) => {
        btn.setAttribute('aria-pressed', isPlaying ? 'true' : 'false');
        btn.classList.toggle('is-playing', isPlaying);

        const labelEl = btn.querySelector('[data-audio-label]');
        if (labelEl) {
            labelEl.textContent = isPlaying ? labelOn : labelOff;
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
