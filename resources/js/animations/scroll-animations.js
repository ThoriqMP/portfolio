import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import { prefersReducedMotion } from './smooth-scroll.js';

gsap.registerPlugin(ScrollTrigger, SplitText);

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

    gsapContext = gsap.context(() => {
        initKineticTypography();
        initScrollReveals();
        initProjectCardHover();
        initProjectDetailAnimations();
        initTimelineSvg();
        initDualMarquee();
        initTiltCards();
    });

    // Responsive scroll animations (e.g., pinned horizontal gallery on desktop only)
    gsapMatchMedia = gsap.matchMedia();
    gsapMatchMedia.add('(min-width: 1024px)', () => {
        initHorizontalGallery();
    });

    // If preloader is NOT active (e.g. after Swup navigation or skipped), play Hero immediately
    if (!document.body.classList.contains('preloader-active')) {
        playHeroEntrance();
    }

    ScrollTrigger.refresh();
}

/**
 * Kinetic typography reveal using GSAP SplitText.
 */
function initKineticTypography() {
    const targets = document.querySelectorAll('[data-animate="kinetic"]');
    targets.forEach((el) => {
        const split = new SplitText(el, {
            type: 'lines,words',
            linesClass: 'split-line-mask',
        });
        splitInstances.push(split);

        gsap.from(split.words, {
            yPercent: 115,
            opacity: 0,
            duration: 0.85,
            stagger: 0.04,
            ease: 'power4.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                once: true,
            },
        });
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
