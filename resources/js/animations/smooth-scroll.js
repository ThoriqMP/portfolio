import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let lenisInstance = null;
let tickerCallback = null;
let anchorListeners = [];

/**
 * Check if the user prefers reduced motion.
 */
export function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

/**
 * Initialize Lenis smooth scrolling synchronized with GSAP ticker & ScrollTrigger.
 */
export function initSmoothScroll() {
    destroySmoothScroll();

    if (prefersReducedMotion()) {
        return null;
    }

    lenisInstance = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        orientation: 'vertical',
        gestureOrientation: 'vertical',
        smoothWheel: true,
        wheelMultiplier: 1,
        touchMultiplier: 1.5,
        infinite: false,
    });

    // Keep GSAP ScrollTrigger in sync with Lenis scroll position
    lenisInstance.on('scroll', ScrollTrigger.update);

    tickerCallback = (time) => {
        if (lenisInstance) {
            lenisInstance.raf(time * 1000);
        }
    };

    gsap.ticker.add(tickerCallback);
    gsap.ticker.lagSmoothing(0);

    // Smooth scroll for same-page hash anchor links
    bindAnchorLinks();

    return lenisInstance;
}

function bindAnchorLinks() {
    const links = document.querySelectorAll('a[href^="#"], a[href*="/#"]');
    links.forEach((link) => {
        const handler = (e) => {
            const href = link.getAttribute('href');
            if (!href) return;

            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;

            const targetPath = href.slice(0, hashIndex);
            const hash = href.slice(hashIndex);

            // Only intercept if navigating within the current pathname
            if (targetPath && targetPath !== '/' && targetPath !== window.location.pathname) {
                return;
            }
            if (targetPath === '/' && window.location.pathname !== '/') {
                return;
            }

            const targetEl = document.querySelector(hash);
            if (targetEl && lenisInstance) {
                e.preventDefault();
                lenisInstance.scrollTo(targetEl, {
                    offset: -88,
                    duration: 1.2,
                });
            }
        };

        link.addEventListener('click', handler);
        anchorListeners.push({ link, handler });
    });
}

/**
 * Get the active Lenis instance.
 */
export function getLenis() {
    return lenisInstance;
}

/**
 * Scroll immediately to top (used during page transitions).
 */
export function scrollToTopImmediate() {
    if (lenisInstance) {
        lenisInstance.scrollTo(0, { immediate: true });
    } else {
        window.scrollTo(0, 0);
    }
}

/**
 * Cleanly destroy Lenis and detach ticker & event listeners.
 */
export function destroySmoothScroll() {
    anchorListeners.forEach(({ link, handler }) => {
        link.removeEventListener('click', handler);
    });
    anchorListeners = [];

    if (tickerCallback) {
        gsap.ticker.remove(tickerCallback);
        tickerCallback = null;
    }

    if (lenisInstance) {
        lenisInstance.destroy();
        lenisInstance = null;
    }
}
