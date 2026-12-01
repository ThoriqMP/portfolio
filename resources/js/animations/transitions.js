import Swup from 'swup';
import SwupHeadPlugin from '@swup/head-plugin';
import SwupScriptsPlugin from '@swup/scripts-plugin';
import gsap from 'gsap';
import { prefersReducedMotion, scrollToTopImmediate } from './smooth-scroll.js';

let swupInstance = null;

/**
 * Initialize Swup.js page transitions between public routes (Home <-> Project Detail)
 * while keeping CMS routes, downloads, and external links as standard navigation.
 *
 * @param {{ onBeforeReplace?: Function, onAfterReplace?: Function }} callbacks
 */
export function initPageTransitions({ onBeforeReplace, onAfterReplace } = {}) {
    if (swupInstance) {
        return swupInstance;
    }

    const container = document.querySelector('#swup');
    if (!container) {
        return null;
    }

    const curtain = document.getElementById('page-transition-curtain');

    swupInstance = new Swup({
        containers: ['#swup'],
        animateHistoryBrowsing: true,
        ignoreVisit: (url, { el } = {}) => {
            if (!url) return true;
            if (el?.hasAttribute('data-no-swup') || el?.hasAttribute('download')) return true;
            if (url.startsWith('/cms') || url.includes('/cms/')) return true;
            if (url.endsWith('.xml') || url.endsWith('.pdf')) return true;
            return false;
        },
        plugins: [
            new SwupHeadPlugin({
                persistAssets: true,
            }),
            new SwupScriptsPlugin({
                head: false,
                body: true,
                optin: true,
            }),
        ],
    });

    // Curtain wipe IN on visit start
    swupInstance.hooks.on('visit:start', () => {
        if (curtain && !prefersReducedMotion()) {
            gsap.killTweensOf(curtain);
            gsap.set(curtain, { transformOrigin: 'bottom center' });
            gsap.to(curtain, {
                scaleY: 1,
                duration: 0.42,
                ease: 'power4.inOut',
            });
        }
    });

    // Clean up GSAP contexts, Three.js scene, and Lenis BEFORE replacing DOM
    swupInstance.hooks.before('content:replace', () => {
        if (typeof onBeforeReplace === 'function') {
            onBeforeReplace();
        }
    });

    // Re-initialize modules & wipe curtain OUT after new view is mounted
    swupInstance.hooks.on('page:view', () => {
        scrollToTopImmediate();

        if (typeof onAfterReplace === 'function') {
            onAfterReplace();
        }

        if (curtain && !prefersReducedMotion()) {
            gsap.set(curtain, { transformOrigin: 'top center' });
            gsap.to(curtain, {
                scaleY: 0,
                duration: 0.48,
                delay: 0.06,
                ease: 'power4.inOut',
            });
        }
    });

    return swupInstance;
}

export function getSwup() {
    return swupInstance;
}
