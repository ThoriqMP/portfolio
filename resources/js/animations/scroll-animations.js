import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import { prefersReducedMotion } from './smooth-scroll.js';

gsap.registerPlugin(ScrollTrigger, SplitText);
ScrollTrigger.config({ ignoreMobileResize: true });

let gsapContext = null;
let gsapMatchMedia = null;
let splitInstances = [];
let heroSplitInstances = [];
let tiltCleanups = [];
let heroPlayed = false;

/**
 * Play Hero Section kinetic typography & staggered entrance.
 * Triggered immediately when Preloader finishes or on Swup page:view.
 */
export function playHeroEntrance() {
    if (heroPlayed) return;
    const heroSection = document.querySelector('#hero');
    if (!heroSection) return;
    heroPlayed = true;

    const kineticEls = heroSection.querySelectorAll('[data-hero-kinetic]');
    const staggerEls = heroSection.querySelectorAll('[data-hero-stagger]');

    if (prefersReducedMotion()) {
        kineticEls.forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        staggerEls.forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        return;
    }

    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

    kineticEls.forEach((el, idx) => {
        const split = new SplitText(el, {
            type: 'lines,words',
            linesClass: 'split-line-mask',
        });
        heroSplitInstances.push(split);

        gsap.set(el, { opacity: 1 });
        tl.from(
            split.words,
            {
                yPercent: 120,
                opacity: 0,
                duration: 0.9,
                stagger: 0.045,
            },
            idx === 0 ? 0.05 : '-=0.65'
        );
    });

    if (staggerEls.length > 0) {
        tl.fromTo(
            staggerEls,
            { y: 28, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.75,
                stagger: 0.07,
                ease: 'power3.out',
                clearProps: 'transform',
            },
            '-=0.55'
        );
    }
}

/**
 * Initialize all GSAP ScrollTrigger & SplitText animations within a clean context.
 */
export function initScrollAnimations() {
    destroyScrollAnimations();
    heroPlayed = false;

    const reducedMotion = prefersReducedMotion();
    if (reducedMotion) {
        revealAllImmediately();
        playHeroEntrance();
        return;
    }

    // Register top-of-page pinned choreography FIRST so pin-spacer heights cascade cleanly top-to-bottom
    gsapMatchMedia = gsap.matchMedia();
    gsapMatchMedia.add('(min-width: 1024px)', () => {
        initPostcardHero();
        initCobaltPosterPin();
    });

    gsapMatchMedia.add('(max-width: 1023px)', () => {
        initPostcardHeroMobile();
        initCobaltPosterMobile();
    });

    gsapContext = gsap.context(() => {
        initEditorialHeader();
        initKineticTypography();
        initPhotoUnmasks();
        initScrollReveals();
        initHorizontalGallery();
        initProjectCardHover();
        initProjectDetailAnimations();
        initTimelineSvg();
        initOdometerTimeline();
        initDualMarquee();
        initTiltCards();
    });

    // If preloader is NOT active (e.g. after Swup navigation or skipped), play Hero immediately
    if (!document.body.classList.contains('preloader-active')) {
        playHeroEntrance();
    }

    ScrollTrigger.sort();
    ScrollTrigger.refresh(true);
}

/**
 * Kinetic typography reveal using GSAP SplitText (snappy char-by-char masked reveal).
 */
function initKineticTypography() {
    const targets = document.querySelectorAll('[data-animate="kinetic"]');
    targets.forEach((el) => {
        const split = new SplitText(el, {
            type: 'lines,chars',
            linesClass: 'split-line-mask',
        });
        splitInstances.push(split);

        gsap.from(split.chars, {
            yPercent: 118,
            duration: 0.85,
            stagger: 0.018,
            ease: 'expo.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 86%',
                once: true,
            },
        });
    });
}

/**
 * Editorial photo clip-path curtain unmask + subtle internal zoom-out ([data-photo-unmask]).
 */
function initPhotoUnmasks() {
    const frames = document.querySelectorAll('[data-photo-unmask]');
    frames.forEach((frame) => {
        const img = frame.querySelector('img');
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: frame,
                start: 'top 84%',
                once: true,
            },
        });

        tl.fromTo(
            frame,
            { clipPath: 'inset(100% 0% 0% 0%)' },
            {
                clipPath: 'inset(0% 0% 0% 0%)',
                duration: 1.05,
                ease: 'expo.out',
                clearProps: 'clipPath',
            }
        );

        if (img) {
            tl.fromTo(
                img,
                { scale: 1.18 },
                { scale: 1, duration: 1.2, ease: 'expo.out', clearProps: 'transform' },
                0
            );
        }
    });
}

/**
 * Standard GPU-friendly reveal elements ([data-animate="reveal"]).
 */
function initScrollReveals() {
    const items = document.querySelectorAll('[data-animate="reveal"]');
    items.forEach((el) => {
        const delay = parseFloat(el.dataset.delay || '0');
        gsap.from(el, {
            y: 36,
            opacity: 0,
            duration: 0.75,
            delay,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 86%',
                once: true,
            },
        });
    });
}

/**
 * Pinned horizontal scroll gallery on desktop for [data-horizontal-gallery].
 * Includes live progress bar and internal horizontal image parallax.
 */
function initHorizontalGallery() {
    const galleries = document.querySelectorAll('[data-horizontal-gallery]');
    galleries.forEach((section) => {
        const viewport = section.querySelector('[data-horizontal-viewport]') || section;
        const track = section.querySelector('[data-horizontal-track]');
        const progressBar = section.querySelector('[data-horizontal-progress]');
        if (!track) return;

        const getScrollAmount = () => Math.max(track.scrollWidth - viewport.clientWidth, 0);
        if (getScrollAmount() <= 0) return;

        const horizontalTween = gsap.to(track, {
            x: () => -getScrollAmount(),
            ease: 'none',
            scrollTrigger: {
                trigger: section,
                start: 'top top',
                end: () => `+=${getScrollAmount()}`,
                pin: true,
                scrub: 1,
                anticipatePin: 1,
                invalidateOnRefresh: true,
                refreshPriority: 10,
                onUpdate: (self) => {
                    if (progressBar) {
                        progressBar.style.transform = `scaleX(${self.progress})`;
                    }
                },
            },
        });

        // Subtle internal parallax shift on project card images during horizontal travel
        const cardImages = track.querySelectorAll('[data-parallax-img]');
        cardImages.forEach((img) => {
            gsap.fromTo(
                img,
                { xPercent: -6, scale: 1.12 },
                {
                    xPercent: 6,
                    scale: 1.12,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: img.closest('[data-project-card]') || img,
                        containerAnimation: horizontalTween,
                        start: 'left right',
                        end: 'right left',
                        scrub: true,
                    },
                }
            );
        });
    });
}

/**
 * Interactive image hover scale & micro-parallax on project cards ([data-project-card]).
 */
function initProjectCardHover() {
    if (window.matchMedia('(pointer: coarse)').matches) return;

    const cards = document.querySelectorAll('[data-project-card]');
    cards.forEach((card) => {
        const img = card.querySelector('[data-parallax-img]');
        if (!img) return;

        const onMove = (e) => {
            const rect = card.getBoundingClientRect();
            const relX = (e.clientX - rect.left) / rect.width - 0.5;
            const relY = (e.clientY - rect.top) / rect.height - 0.5;

            gsap.to(img, {
                y: relY * -14,
                duration: 0.45,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        };

        const onLeave = () => {
            gsap.to(img, {
                y: 0,
                duration: 0.6,
                ease: 'power3.out',
                overwrite: 'auto',
            });
        };

        card.addEventListener('pointermove', onMove);
        card.addEventListener('pointerleave', onLeave);

        tiltCleanups.push(() => {
            card.removeEventListener('pointermove', onMove);
            card.removeEventListener('pointerleave', onLeave);
        });
    });
}

/**
 * Project Detail page choreography:
 * - Hero image expansion (clip-path + scale)
 * - Staggered metadata reveal
 * - Scroll parallax on gallery & Quill.js inline article images
 */
function initProjectDetailAnimations() {
    const heroFrame = document.querySelector('[data-project-hero-frame]');
    const metaItems = document.querySelectorAll('[data-project-meta-stagger]');

    if (metaItems.length > 0) {
        gsap.fromTo(
            metaItems,
            { y: 26, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.75,
                stagger: 0.08,
                ease: 'power3.out',
                clearProps: 'transform',
            }
        );
    }

    if (heroFrame) {
        gsap.fromTo(
            heroFrame,
            {
                clipPath: 'inset(6% 4% 6% 4% round 24px)',
                scale: 0.97,
                opacity: 0.4,
            },
            {
                clipPath: 'inset(0% 0% 0% 0% round 18px)',
                scale: 1,
                opacity: 1,
                duration: 0.95,
                delay: 0.12,
                ease: 'power4.out',
                clearProps: 'clipPath,transform',
            }
        );
    }

    // Scroll parallax on Quill.js article images
    const articleImages = document.querySelectorAll('.article-content img');
    articleImages.forEach((img) => {
        gsap.fromTo(
            img,
            { y: 24, opacity: 0.85 },
            {
                y: -16,
                opacity: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: img,
                    start: 'top 92%',
                    end: 'bottom 15%',
                    scrub: 0.8,
                },
            }
        );
    });
}

/**
 * Scroll-driven SVG timeline line draw ([data-timeline-svg])
 * + Staggered timeline card reveals ([data-timeline-card]).
 */
function initTimelineSvg() {
    const paths = document.querySelectorAll('[data-timeline-svg] path, [data-timeline-svg] line');
    paths.forEach((path) => {
        const length = path.getTotalLength ? path.getTotalLength() : 0;
        if (!length) return;

        gsap.set(path, {
            strokeDasharray: length,
            strokeDashoffset: length,
        });

        gsap.to(path, {
            strokeDashoffset: 0,
            ease: 'none',
            scrollTrigger: {
                trigger: path.closest('[data-timeline-container]') || path,
                start: 'top 78%',
                end: 'bottom 68%',
                scrub: 0.75,
            },
        });
    });

    const timelineCards = document.querySelectorAll('[data-timeline-card]');
    timelineCards.forEach((card, index) => {
        gsap.from(card, {
            y: 40,
            opacity: 0,
            duration: 0.7,
            delay: (index % 3) * 0.06,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: card,
                start: 'top 88%',
                once: true,
            },
        });
    });
}

/**
 * Dual-direction infinite marquee ([data-marquee-track]).
 */
function initDualMarquee() {
    const tracks = document.querySelectorAll('[data-marquee-track]');
    tracks.forEach((track) => {
        const direction = track.dataset.marqueeDirection === 'right' ? 1 : -1;
        const speed = parseFloat(track.dataset.marqueeSpeed || '28');

        const tween = gsap.fromTo(
            track,
            { xPercent: direction === -1 ? 0 : -50 },
            {
                xPercent: direction === -1 ? -50 : 0,
                duration: speed,
                ease: 'none',
                repeat: -1,
            }
        );

        const onEnter = () => gsap.to(tween, { timeScale: 0.25, duration: 0.4 });
        const onLeave = () => gsap.to(tween, { timeScale: 1, duration: 0.4 });

        track.addEventListener('pointerenter', onEnter);
        track.addEventListener('pointerleave', onLeave);

        tiltCleanups.push(() => {
            track.removeEventListener('pointerenter', onEnter);
            track.removeEventListener('pointerleave', onLeave);
        });
    });
}

/**
 * Lightweight 3D perspective tilt cards ([data-tilt-card]) with cursor-following specular glare.
 */
function initTiltCards() {
    if (window.matchMedia('(pointer: coarse)').matches) return;

    const cards = document.querySelectorAll('[data-tilt-card]');
    cards.forEach((card) => {
        const glare = card.querySelector('.tilt-glare');

        const onMove = (e) => {
            const rect = card.getBoundingClientRect();
            const px = (e.clientX - rect.left) / rect.width;
            const py = (e.clientY - rect.top) / rect.height;
            const x = px - 0.5;
            const y = py - 0.5;

            gsap.to(card, {
                rotateY: x * 9,
                rotateX: -y * 9,
                transformPerspective: 1000,
                duration: 0.35,
                ease: 'power2.out',
                overwrite: 'auto',
            });

            if (glare) {
                glare.style.setProperty('--glare-x', `${(px * 100).toFixed(1)}%`);
                glare.style.setProperty('--glare-y', `${(py * 100).toFixed(1)}%`);
                glare.style.opacity = '1';
            }
        };

        const onLeave = () => {
            gsap.to(card, {
                rotateX: 0,
                rotateY: 0,
                duration: 0.55,
                ease: 'power3.out',
                overwrite: 'auto',
            });

            if (glare) {
                glare.style.opacity = '0';
            }
        };

        card.addEventListener('pointermove', onMove);
        card.addEventListener('pointerleave', onLeave);

        tiltCleanups.push(() => {
            card.removeEventListener('pointermove', onMove);
            card.removeEventListener('pointerleave', onLeave);
        });
    });
}

/**
 * Adaptive 5-slot transparent header contrast + Full-Screen Vermilion Menu Overlay.
 */
function initEditorialHeader() {
    const header = document.getElementById('main-header');
    const toggleBtn = document.getElementById('editorial-menu-toggle');
    const toggleLabel = document.getElementById('editorial-menu-label');
    const overlay = document.getElementById('editorial-menu-overlay');
    if (!header) return;

    let savedContrast = header.dataset.contrast || 'light';

    // Adaptive contrast based on current section [data-nav-theme]
    const themedSections = document.querySelectorAll('[data-nav-theme]');
    themedSections.forEach((sec) => {
        const theme = sec.getAttribute('data-nav-theme') || 'dark';
        ScrollTrigger.create({
            trigger: sec,
            start: 'top 64px',
            end: 'bottom 64px',
            onEnter: () => {
                savedContrast = theme;
                if (!overlay?.classList.contains('is-open')) {
                    header.dataset.contrast = theme;
                }
            },
            onEnterBack: () => {
                savedContrast = theme;
                if (!overlay?.classList.contains('is-open')) {
                    header.dataset.contrast = theme;
                }
            },
        });
    });

    // Menu overlay open/close
    if (toggleBtn && overlay && !toggleBtn.dataset.bound) {
        toggleBtn.dataset.bound = 'true';

        const setMenuOpen = (open) => {
            overlay.classList.toggle('is-open', open);
            overlay.setAttribute('aria-hidden', open ? 'false' : 'true');
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (toggleLabel) toggleLabel.textContent = open ? 'CLOSE' : 'MENU';
            header.dataset.contrast = open ? 'light' : savedContrast;

            const lenis = window.PortfolioApp?.getLenis?.();
            if (open) {
                lenis?.stop?.();
                document.body.style.overflow = 'hidden';
            } else {
                lenis?.start?.();
                document.body.style.overflow = '';
            }
        };

        toggleBtn.addEventListener('click', () => {
            setMenuOpen(!overlay.classList.contains('is-open'));
        });

        overlay.querySelectorAll('.editorial-menu-link').forEach((link) => {
            link.addEventListener('click', () => setMenuOpen(false));
        });

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                setMenuOpen(false);
            }
        });
    }
}

/**
 * Signature Pinned Hero-to-Postcard transition:
 * Holds/pins the full-bleed hero in place while it scales down to 0.68 into a bordered postcard
 * on Archival Cream, revealing the giant green flanking typography (THO / 26) behind it
 * before smoothly releasing into Chapter 1 (#about).
 */
function initPostcardHero() {
    const heroWrapper = document.querySelector('[data-hero-postcard-wrap]');
    const heroCard = document.querySelector('[data-hero-postcard]');
    const flankLeft = document.querySelector('[data-flank-left]');
    const flankRight = document.querySelector('[data-flank-right]');
    if (!heroWrapper || !heroCard) return;

    const tl = gsap.timeline({
        scrollTrigger: {
            trigger: heroWrapper,
            start: 'top top',
            end: '+=100%',
            pin: true,
            scrub: 0.75,
            anticipatePin: 1,
            invalidateOnRefresh: true,
            refreshPriority: 30,
        },
    });

    tl.to(
        heroCard,
        {
            scale: 0.68,
            boxShadow: '0 0 0 4px #607938, 0 32px 70px rgba(19, 27, 43, 0.22)',
            ease: 'power2.inOut',
        },
        0
    );

    if (flankLeft) {
        tl.to(flankLeft, { xPercent: 0, opacity: 1, ease: 'power2.out' }, 0.12);
    }
    if (flankRight) {
        tl.to(flankRight, { xPercent: 0, opacity: 1, ease: 'power2.out' }, 0.12);
    }
}

/**
 * Pinned 3-Column Cobalt Poster:
 * 1. Starts pure clean dark blue with crisp "20 | BUILD WITH CRAFT | 26" typography.
 * 2. As user scrolls down (section stays pinned), crisp framed project posters enter ON TOP
 *    and glide slowly DOWNWARD (opposite direction of scroll), while the background typography
 *    progressively blurs & dims following the scroll!
 */
function initCobaltPosterPin() {
    const section = document.querySelector('[data-poster-pin]');
    if (!section) return;

    const backdrop = section.querySelector('[data-poster-backdrop]');
    const colLeft = section.querySelector('[data-poster-col="left"]');
    const colCenter = section.querySelector('[data-poster-col="center"]');
    const colRight = section.querySelector('[data-poster-col="right"]');
    const reels = section.querySelectorAll('[data-poster-reel]');

    const tl = gsap.timeline({
        scrollTrigger: {
            trigger: section,
            start: 'top top',
            end: '+=190%',
            pin: true,
            scrub: 1.0,
            anticipatePin: 1,
            invalidateOnRefresh: true,
            refreshPriority: 20,
        },
    });

    // 1. Progressive blur & subtle dim on the dark blue typography backdrop as posters arrive
    if (backdrop) {
        tl.fromTo(
            backdrop,
            { filter: 'blur(0px)', opacity: 1, scale: 1 },
            { filter: 'blur(10px)', opacity: 0.42, scale: 0.94, ease: 'power1.inOut', duration: 0.45 },
            0.12
        );
    }

    // 2. Crisp project posters glide ON TOP of the section, moving DOWNWARD (opposite of downward scroll)
    const reelConfigs = [
        { fromY: -115, toY: 110, start: 0.08 },
        { fromY: -125, toY: 95, start: 0.14 },
        { fromY: -110, toY: 115, start: 0.1 },
    ];
    reels.forEach((reel, idx) => {
        const cfg = reelConfigs[idx % reelConfigs.length];
        tl.fromTo(
            reel,
            { yPercent: cfg.fromY, opacity: 1 },
            { yPercent: cfg.toY, opacity: 1, ease: 'none', duration: 0.92 },
            cfg.start
        );
    });

    if (colLeft) {
        tl.fromTo(colLeft, { yPercent: -18 }, { yPercent: 18, ease: 'none', duration: 1 }, 0);
    }
    if (colCenter) {
        tl.fromTo(colCenter, { scale: 0.94 }, { scale: 1.04, ease: 'none', duration: 1 }, 0);
    }
    if (colRight) {
        tl.fromTo(colRight, { yPercent: 18 }, { yPercent: -18, ease: 'none', duration: 1 }, 0);
    }
}

/**
 * Mobile (< 1024px) Hero-to-Postcard scrubbed scale & border reveal.
 */
function initPostcardHeroMobile() {
    const heroWrapper = document.querySelector('[data-hero-postcard-wrap]');
    const heroCard = document.querySelector('[data-hero-postcard]');
    if (!heroWrapper || !heroCard) return;

    gsap.to(heroCard, {
        scale: 0.88,
        boxShadow: '0 0 0 3px #607938, 0 22px 44px rgba(19, 27, 43, 0.2)',
        ease: 'none',
        scrollTrigger: {
            trigger: heroWrapper,
            start: 'top top',
            end: 'bottom 25%',
            scrub: 0.6,
        },
    });
}

/**
 * Mobile (< 1024px) Cobalt Poster scrubbed counter-motion.
 */
function initCobaltPosterMobile() {
    const section = document.querySelector('[data-poster-pin]');
    if (!section) return;

    const backdrop = section.querySelector('[data-poster-backdrop]');
    const colLeft = section.querySelector('[data-poster-col="left"]');
    const colCenter = section.querySelector('[data-poster-col="center"]');
    const colRight = section.querySelector('[data-poster-col="right"]');
    const reels = section.querySelectorAll('[data-poster-reel]');

    const tl = gsap.timeline({
        scrollTrigger: {
            trigger: section,
            start: 'top 65%',
            end: 'bottom 15%',
            scrub: 0.9,
        },
    });

    if (backdrop) {
        tl.fromTo(
            backdrop,
            { filter: 'blur(0px)', opacity: 1 },
            { filter: 'blur(8px)', opacity: 0.45, ease: 'none', duration: 0.5 },
            0.15
        );
    }

    reels.forEach((reel, idx) => {
        tl.fromTo(
            reel,
            { yPercent: idx % 2 === 0 ? -110 : -125, opacity: 1 },
            { yPercent: idx % 2 === 0 ? 95 : 85, opacity: 1, ease: 'none', duration: 0.9 },
            0.08
        );
    });

    if (colLeft) {
        tl.fromTo(colLeft, { xPercent: -18 }, { xPercent: 14, ease: 'none' }, 0);
    }
    if (colCenter) {
        tl.fromTo(colCenter, { scale: 0.9 }, { scale: 1.06, ease: 'none' }, 0);
    }
    if (colRight) {
        tl.fromTo(colRight, { xPercent: 18 }, { xPercent: -14, ease: 'none' }, 0);
    }
}

/**
 * Mobile (< 1024px) Project Cards vertical reveal + internal scroll parallax.
 */
function initMobileProjectCards() {
    const cards = document.querySelectorAll('[data-project-card]');
    cards.forEach((card) => {
        gsap.from(card, {
            y: 44,
            opacity: 0,
            scale: 0.96,
            duration: 0.75,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: card,
                start: 'top 88%',
                once: true,
            },
        });

        const img = card.querySelector('[data-parallax-img]');
        if (img) {
            gsap.fromTo(
                img,
                { yPercent: -6, scale: 1.12 },
                {
                    yPercent: 6,
                    scale: 1.12,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: card,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.6,
                    },
                }
            );
        }
    });
}

/**
 * GSAP-Pinned Split-Screen Mechanical 3D Odometer Year & Month Roller for #experience.
 * - Uses ScrollTrigger pin (pinSpacing: false) on desktop so the giant Year + Month ALWAYS follows
 *   all the way down to the last experience card (immune to CSS sticky quirks).
 * - Deep 3D drum-roll (rotateX + vertical travel + blur/scale depth) on year & month transitions.
 */
function initOdometerTimeline() {
    const yearDisplays = document.querySelectorAll('[data-odometer-year]');
    const milestoneItems = document.querySelectorAll('[data-milestone-year]');
    if (!yearDisplays.length || !milestoneItems.length) return;

    // Pin each visible odometer column smoothly on Desktop (>= 1024px)
    if (window.innerWidth >= 1024) {
        ['exp', 'edu'].forEach((group) => {
            const pinEl = document.querySelector(`[data-odometer-pin="${group}"]`);
            const listEl = document.querySelector(`[data-odometer-list="${group}"]`);
            const container = pinEl ? pinEl.closest('[data-timeline-container]') : null;
            if (!pinEl || !listEl || !container) return;

            ScrollTrigger.create({
                trigger: container,
                pin: pinEl,
                pinSpacing: false,
                start: 'top 116px',
                end: () => {
                    const travel = Math.max(listEl.offsetHeight - pinEl.offsetHeight - 24, 0);
                    return `+=${travel}`;
                },
                invalidateOnRefresh: true,
                refreshPriority: 25,
            });
        });
    }

    milestoneItems.forEach((item) => {
        const targetYear = item.getAttribute('data-milestone-year');
        const targetMonth = item.getAttribute('data-milestone-month');
        const group = item.getAttribute('data-milestone-group') || 'exp';
        const display = document.querySelector(`[data-odometer-year="${group}"]`);
        const monthDisplay = document.querySelector(`[data-odometer-month="${group}"]`);
        if (!targetYear || !display) return;

        ScrollTrigger.create({
            trigger: item,
            start: 'top 56%',
            end: 'bottom 44%',
            onEnter: () => {
                rollYear(display, targetYear, 1);
                if (monthDisplay && targetMonth) rollYear(monthDisplay, targetMonth, 1, 0.06);
            },
            onEnterBack: () => {
                rollYear(display, targetYear, -1);
                if (monthDisplay && targetMonth) rollYear(monthDisplay, targetMonth, -1, 0.06);
            },
        });
    });
}

function rollYear(el, nextValue, direction = 1, delay = 0) {
    if (el.textContent.trim() === nextValue) return;

    gsap.killTweensOf(el);
    const outY = direction >= 0 ? -115 : 115;
    const inY = direction >= 0 ? 115 : -115;
    const outRot = direction >= 0 ? 68 : -68;
    const inRot = direction >= 0 ? -68 : 68;

    gsap.to(el, {
        yPercent: outY,
        rotateX: outRot,
        scale: 0.88,
        opacity: 0.15,
        filter: 'blur(4px)',
        transformOrigin: '50% 50% -24px',
        duration: 0.3,
        delay,
        ease: 'power3.in',
        onComplete: () => {
            el.textContent = nextValue;
            gsap.fromTo(
                el,
                {
                    yPercent: inY,
                    rotateX: inRot,
                    scale: 0.86,
                    opacity: 0.15,
                    filter: 'blur(5px)',
                },
                {
                    yPercent: 0,
                    rotateX: 0,
                    scale: 1,
                    opacity: 1,
                    filter: 'blur(0px)',
                    duration: 0.62,
                    ease: 'expo.out',
                    clearProps: 'filter',
                }
            );
        },
    });
}

/**
 * Refresh ScrollTrigger measurements (e.g. after tab switch).
 */
export function refreshScrollTriggers() {
    ScrollTrigger.refresh();
}

function revealAllImmediately() {
    document.querySelectorAll('[data-animate]').forEach((el) => {
        el.style.opacity = '1';
        el.style.transform = 'none';
    });
}

/**
 * Cleanly revert all GSAP contexts, SplitText instances, and ScrollTriggers.
 */
export function destroyScrollAnimations() {
    tiltCleanups.forEach((cleanup) => cleanup());
    tiltCleanups = [];

    splitInstances.forEach((split) => {
        if (split && typeof split.revert === 'function') {
            split.revert();
        }
    });
    splitInstances = [];

    heroSplitInstances.forEach((split) => {
        if (split && typeof split.revert === 'function') {
            split.revert();
        }
    });
    heroSplitInstances = [];
    heroPlayed = false;

    if (gsapMatchMedia) {
        gsapMatchMedia.revert();
        gsapMatchMedia = null;
    }

    if (gsapContext) {
        gsapContext.revert();
        gsapContext = null;
    }

    ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
}
