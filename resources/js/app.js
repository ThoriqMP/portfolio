import { initSmoothScroll, destroySmoothScroll, getLenis } from './animations/smooth-scroll.js';
import { initHero3D, disposeHero3D } from './animations/hero-3d.js';
import {
    initScrollAnimations,
    destroyScrollAnimations,
    playHeroEntrance,
    refreshScrollTriggers,
} from './animations/scroll-animations.js';
import { initCursor, destroyCursorTargets } from './animations/cursor.js';
import { initPageTransitions, getSwup } from './animations/transitions.js';
import { getAmbientAudio, bindAudioToggleButton } from './ambient-audio.js';

/**
 * Initialize all interactive client-side modules for the currently mounted public page.
 */
function initPage() {
    initSmoothScroll();
    initHero3D('[data-hero-3d]');
    initScrollAnimations();
    initCursor();
}

/**
 * Tear down all active animations, Three.js WebGL context, magnetic bindings,
 * and smooth scroll before Swup replaces the DOM container.
 */
function destroyPage() {
    destroyCursorTargets();
    destroyScrollAnimations();
    disposeHero3D();
    destroySmoothScroll();
}

/**
 * Bootstrap public frontend experience once DOM is ready.
 */
function bootstrap() {
    initPage();

    const ambientAudio = getAmbientAudio();
    bindAudioToggleButton(document.getElementById('editorial-audio-toggle'), {
        labelOn: 'SOUND ON',
        labelOff: 'SOUND OFF',
        labelWaiting: 'TAP FOR SOUND',
    });

    // Trigger ambient audio synchronously inside the ENTER MONOGRAPH click/Enter gesture
    window.addEventListener(
        'editorial:enter',
        () => {
            ambientAudio.playWithFade({ unlockOnGesture: false, fadeMs: 1400 });
        },
        { once: true }
    );

    const onPreloaderDone = () => {
        playHeroEntrance();
        // Recalculate ScrollTrigger pin spacers cleanly once preloader dismisses
        requestAnimationFrame(() => refreshScrollTriggers());
        // Fallback if preloader was skipped via prefers-reduced-motion
        if (!ambientAudio.getState().isPlaying) {
            ambientAudio.playWithFade({ unlockOnGesture: true, fadeMs: 1400 });
        }
    };

    if (document.body.classList.contains('page-loaded')) {
        ambientAudio.playWithFade({ unlockOnGesture: true, fadeMs: 1400 });
    } else {
        // Trigger Hero kinetic typography right as Preloader curtain wipes upward
        window.addEventListener('portfolio:preloader:done', onPreloaderDone, { once: true });
    }

    initPageTransitions({
        onBeforeReplace: destroyPage,
        onAfterReplace: initPage,
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootstrap, { once: true });
} else {
    bootstrap();
}

// Expose controlled lifecycle API for Blade partials (e.g. Preloader -> Hero trigger)
window.PortfolioApp = {
    initPage,
    destroyPage,
    playHeroEntrance,
    refreshScrollTriggers,
    getLenis,
    getSwup,
};
