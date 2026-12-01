import gsap from 'gsap';
import { prefersReducedMotion } from './smooth-scroll.js';

let cursorRoot = null;
let ringEl = null;
let dotEl = null;
let labelEl = null;
let rafId = null;
let isInitialized = false;

let moveHandler = null;
let downHandler = null;
let upHandler = null;
let leaveWindowHandler = null;
let enterWindowHandler = null;
let interactiveCleanups = [];

const mouse = { x: -100, y: -100 };
const ringPos = { x: -100, y: -100 };
const dotPos = { x: -100, y: -100 };

function isFinePointerDevice() {
    return window.matchMedia && window.matchMedia('(pointer: fine)').matches;
}

/**
 * Create the persistent fixed custom cursor DOM once.
 */
function ensureCursorDOM() {
    if (cursorRoot && document.body.contains(cursorRoot)) return;

    cursorRoot = document.getElementById('custom-cursor');
    if (!cursorRoot) {
        cursorRoot = document.createElement('div');
        cursorRoot.id = 'custom-cursor';
        cursorRoot.setAttribute('aria-hidden', 'true');
        cursorRoot.innerHTML = `
            <div class="custom-cursor-ring">
                <span class="custom-cursor-label"></span>
            </div>
            <div class="custom-cursor-dot"></div>
        `;
        document.body.appendChild(cursorRoot);
    }

    ringEl = cursorRoot.querySelector('.custom-cursor-ring');
    dotEl = cursorRoot.querySelector('.custom-cursor-dot');
    labelEl = cursorRoot.querySelector('.custom-cursor-label');
}

/**
 * Initialize custom magnetic cursor and bind interactive / magnetic elements
 * on the current page. Safe to call after every Swup page:view.
 */
export function initCursor() {
    if (prefersReducedMotion() || !isFinePointerDevice()) {
        return;
    }

    ensureCursorDOM();
    unbindInteractiveTargets();

    if (!isInitialized) {
        isInitialized = true;
        document.documentElement.classList.add('has-custom-cursor');

        moveHandler = (e) => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
            if (cursorRoot && !cursorRoot.classList.contains('is-visible')) {
                ringPos.x = mouse.x;
                ringPos.y = mouse.y;
                dotPos.x = mouse.x;
                dotPos.y = mouse.y;
                cursorRoot.classList.add('is-visible');
            }
        };

        downHandler = () => cursorRoot?.classList.add('is-pressed');
        upHandler = () => cursorRoot?.classList.remove('is-pressed');
        leaveWindowHandler = () => cursorRoot?.classList.remove('is-visible');
        enterWindowHandler = () => cursorRoot?.classList.add('is-visible');

        window.addEventListener('pointermove', moveHandler, { passive: true });
        window.addEventListener('pointerdown', downHandler, { passive: true });
        window.addEventListener('pointerup', upHandler, { passive: true });
        document.addEventListener('mouseleave', leaveWindowHandler);
        document.addEventListener('mouseenter', enterWindowHandler);

        const render = () => {
            rafId = requestAnimationFrame(render);
            if (!ringEl || !dotEl) return;

            // Smooth lerp for outer ring, crisp follow for inner dot
            ringPos.x += (mouse.x - ringPos.x) * 0.16;
            ringPos.y += (mouse.y - ringPos.y) * 0.16;

            dotPos.x += (mouse.x - dotPos.x) * 0.55;
            dotPos.y += (mouse.y - dotPos.y) * 0.55;

            ringEl.style.transform = `translate3d(${ringPos.x}px, ${ringPos.y}px, 0) translate(-50%, -50%)`;
            dotEl.style.transform = `translate3d(${dotPos.x}px, ${dotPos.y}px, 0) translate(-50%, -50%)`;
        };
        render();
    }

    // Reset cursor hover state on new page
    resetCursorState();

    // 1. Contextual label targets (e.g. project cards with data-cursor-label="VIEW")
    document.querySelectorAll('[data-cursor-label]').forEach((el) => {
        const label = el.getAttribute('data-cursor-label') || 'VIEW';
        const onEnter = () => {
            if (!cursorRoot || !labelEl) return;
            labelEl.textContent = label;
            cursorRoot.classList.add('is-label-active');
            cursorRoot.classList.remove('is-hovering');
        };
        const onLeave = () => {
            if (!cursorRoot || !labelEl) return;
            labelEl.textContent = '';
            cursorRoot.classList.remove('is-label-active');
        };

        el.addEventListener('pointerenter', onEnter);
        el.addEventListener('pointerleave', onLeave);
        interactiveCleanups.push(() => {
            el.removeEventListener('pointerenter', onEnter);
            el.removeEventListener('pointerleave', onLeave);
        });
    });

    // 2. Standard interactive targets (links, buttons)
    document.querySelectorAll('a, button, [role="button"]').forEach((el) => {
        if (el.hasAttribute('data-cursor-label')) return;

        const onEnter = () => {
            if (!cursorRoot || cursorRoot.classList.contains('is-label-active')) return;
            cursorRoot.classList.add('is-hovering');
        };
        const onLeave = () => {
            cursorRoot?.classList.remove('is-hovering');
        };

        el.addEventListener('pointerenter', onEnter);
        el.addEventListener('pointerleave', onLeave);
        interactiveCleanups.push(() => {
            el.removeEventListener('pointerenter', onEnter);
            el.removeEventListener('pointerleave', onLeave);
        });
    });

    // 3. Magnetic pull effect on primary CTAs ([data-magnetic])
    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        const strength = parseFloat(el.getAttribute('data-magnetic-strength') || '0.32');

        const onMove = (e) => {
            const rect = el.getBoundingClientRect();
            const relX = e.clientX - (rect.left + rect.width / 2);
            const relY = e.clientY - (rect.top + rect.height / 2);

            gsap.to(el, {
                x: relX * strength,
                y: relY * strength,
                duration: 0.35,
                ease: 'power3.out',
                overwrite: 'auto',
            });
        };

        const onLeave = () => {
            gsap.to(el, {
                x: 0,
                y: 0,
                duration: 0.65,
                ease: 'elastic.out(1, 0.45)',
                overwrite: 'auto',
            });
        };

        el.addEventListener('pointermove', onMove);
        el.addEventListener('pointerleave', onLeave);
        interactiveCleanups.push(() => {
            el.removeEventListener('pointermove', onMove);
            el.removeEventListener('pointerleave', onLeave);
            gsap.set(el, { x: 0, y: 0 });
        });
    });
}

function resetCursorState() {
    if (!cursorRoot) return;
    cursorRoot.classList.remove('is-hovering', 'is-label-active', 'is-pressed');
    if (labelEl) labelEl.textContent = '';
}

function unbindInteractiveTargets() {
    interactiveCleanups.forEach((fn) => fn());
    interactiveCleanups = [];
}

/**
 * Unbind page-specific interactive/magnetic listeners before Swup replaces DOM.
 */
export function destroyCursorTargets() {
    unbindInteractiveTargets();
    resetCursorState();
}

/**
 * Full teardown (if ever needed).
 */
export function destroyCursor() {
    destroyCursorTargets();
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
    }
    if (moveHandler) window.removeEventListener('pointermove', moveHandler);
    if (downHandler) window.removeEventListener('pointerdown', downHandler);
    if (upHandler) window.removeEventListener('pointerup', upHandler);
    if (leaveWindowHandler) document.removeEventListener('mouseleave', leaveWindowHandler);
    if (enterWindowHandler) document.removeEventListener('mouseenter', enterWindowHandler);
    isInitialized = false;
    document.documentElement.classList.remove('has-custom-cursor');
}
