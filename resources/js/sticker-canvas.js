import { createStickerScene } from './sticker-engine/scene.js';
import { animateToCollage, animateToFocus, animateToGrid } from './sticker-engine/choreography.js';
import { openStickerModal, closeStickerModal } from './sticker-engine/modal.js';
import { run3DLogoPreloader } from './sticker-engine/preloader3d.js';
import { getAmbientAudio, bindAudioToggleButton } from './ambient-audio.js';

/**
 * One-Page Interactive 3D Sticker Canvas — Main Controller (Fase 1–3)
 * Orchestrates live WIB clock, modular brutalist top bar, Three.js 3D board,
 * GSAP Focus/Scatter/Shuffle/Grid choreography, and Neo-Brutalist Pop-Up Modals.
 */

const state = {
    items: Array.isArray(window.__CANVAS_ITEMS__) ? window.__CANVAS_ITEMS__ : [],
    meta: window.__PORTFOLIO_META__ || {},
    activeCategory: 'all',
    layoutMode: 'collage', // 'collage' | 'grid' | 'focus'
    previousMode: 'collage',
    activeStickerId: null,
    engine: null,
};

function initLiveClock() {
    const clockEl = document.getElementById('live-wib-clock');
    if (!clockEl) return;

    const formatter = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    });

    const update = () => {
        clockEl.textContent = `${formatter.format(new Date())} GMT+7`;
    };

    update();
    setInterval(update, 1000 * 15);
}

function getVisibleItems() {
    if (state.activeCategory === 'all') return state.items;
    return state.items.filter((i) => i.category === state.activeCategory);
}

function focusItem(item) {
    if (!item || !state.engine) return;
    if (state.layoutMode !== 'focus') {
        state.previousMode = state.layoutMode;
    }
    state.layoutMode = 'focus';
    state.activeStickerId = item.id;
    updateHudStatus();

    animateToFocus(state.engine, item);

    openStickerModal(item, {
        onClose: () => resetFocus(),
        onNext: (currentItem) => {
            const list = getVisibleItems();
            if (!list.length) return;
            const curIdx = list.findIndex((i) => i.id === currentItem.id);
            const nextItem = list[(curIdx + 1) % list.length];
            if (nextItem) focusItem(nextItem);
        },
    });
}

function resetFocus() {
    if (state.layoutMode !== 'focus' && !state.activeStickerId) return;
    closeStickerModal();
    state.activeStickerId = null;
    state.layoutMode = state.previousMode || 'collage';
    updateHudStatus();

    if (state.layoutMode === 'grid') {
        animateToGrid(state.engine, state.activeCategory);
    } else {
        animateToCollage(state.engine, state.activeCategory, false);
    }
}

function initFilters() {
    const filterButtons = document.querySelectorAll('[data-sticker-filter]');
    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.getAttribute('data-sticker-filter') || 'all';
            state.activeCategory = category;

            filterButtons.forEach((b) => b.classList.toggle('is-active', b === btn));
            closeStickerModal();
            state.activeStickerId = null;

            // Filtering organizes matching stickers cleanly into 3D Grid (or returns to collage for 'all')
            const toggleBtn = document.getElementById('btn-layout-toggle');
            if (category === 'all') {
                state.layoutMode = 'collage';
                toggleBtn?.classList.remove('is-grid');
                animateToCollage(state.engine, 'all', false);
            } else {
                state.layoutMode = 'grid';
                toggleBtn?.classList.add('is-grid');
                animateToGrid(state.engine, category);
            }
            updateHudStatus();
        });
    });
}

function initTopTabs() {
    const tabs = document.querySelectorAll('[data-board-tab]');
    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const action = tab.getAttribute('data-board-tab');
            tabs.forEach((t) => t.classList.toggle('is-active', t === tab));

            if (action === 'gallery') {
                resetFocus();
                state.activeCategory = 'all';
                document.querySelectorAll('[data-sticker-filter]').forEach((b) => {
                    b.classList.toggle('is-active', b.getAttribute('data-sticker-filter') === 'all');
                });
                state.layoutMode = 'collage';
                document.getElementById('btn-layout-toggle')?.classList.remove('is-grid');
                animateToCollage(state.engine, 'all', true);
                updateHudStatus();
            } else if (action === 'about') {
                const profileItem = state.items.find((i) => i.type === 'profile');
                if (profileItem) focusItem(profileItem);
            } else if (action === 'contact') {
                const profileItem = state.items.find((i) => i.type === 'profile');
                const contactPayload = {
                    id: 'contact-modal',
                    type: 'contact',
                    year: 'ONLINE',
                    title: 'Contact',
                    meta: {
                        email: state.meta.email || profileItem?.meta?.email || 'thoriqpasya860@gmail.com',
                        cv_url: state.meta.cv_url || profileItem?.meta?.cv_url,
                        socials: profileItem?.meta?.socials || [],
                    },
                };
                openStickerModal(contactPayload, {
                    onClose: () => {},
                });
            }
        });
    });
}

function initLayoutToggle() {
    const toggleBtn = document.getElementById('btn-layout-toggle');
    if (!toggleBtn) return;

    toggleBtn.addEventListener('click', () => {
        closeStickerModal();
        state.activeStickerId = null;

        if (state.layoutMode === 'grid') {
            state.layoutMode = 'collage';
            toggleBtn.classList.remove('is-grid');
            toggleBtn.setAttribute('title', 'Organize 3D Grid');
            animateToCollage(state.engine, state.activeCategory, true);
        } else {
            state.layoutMode = 'grid';
            toggleBtn.classList.add('is-grid');
            toggleBtn.setAttribute('title', 'Shuffle Free Collage');
            animateToGrid(state.engine, state.activeCategory);
        }

        updateHudStatus();
    });
}

function updateHudStatus() {
    const modeEl = document.getElementById('hud-mode-label');
    const countEl = document.getElementById('hud-sticker-count');

    if (modeEl) modeEl.textContent = state.layoutMode.toUpperCase();
    if (countEl) countEl.textContent = `${getVisibleItems().length} STICKERS`;
}

function bootstrap() {
    initLiveClock();
    initFilters();
    initTopTabs();
    initLayoutToggle();
    updateHudStatus();

    const stageEl = document.getElementById('sticker-canvas-stage');
    const loadingHud = document.getElementById('canvas-loading-hud');
    if (loadingHud) loadingHud.remove();

    const mountBoard = () => {
        if (stageEl && state.items.length > 0 && !state.engine) {
            state.engine = createStickerScene(stageEl, state.items);
        }
    };

    // Initialize ambient acoustic audio: plays when user clicks ENTER on 3D preloader
    const ambientAudio = getAmbientAudio();
    bindAudioToggleButton(document.getElementById('hud-audio-toggle'), {
        labelOn: 'SOUND ON',
        labelOff: 'SOUND OFF',
    });
    window.addEventListener('sticker:enter', () => {
        ambientAudio.playWithFade({ unlockOnGesture: true, fadeMs: 1400 });
    });

    // Run 3D Logo Pop-Up & Light Flash preloader, then pop in the 3D Sticker Board!
    run3DLogoPreloader(mountBoard);

    // Listen to 3D raycast selection & ESC / empty-space reset
    window.addEventListener('sticker:select', (e) => {
        if (e.detail?.item) focusItem(e.detail.item);
    });

    window.addEventListener('sticker:reset', () => {
        resetFocus();
    });

    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') resetFocus();
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootstrap, { once: true });
} else {
    bootstrap();
}

window.StickerBoard = {
    state,
    focusItem,
    resetFocus,
    updateHudStatus,
};
