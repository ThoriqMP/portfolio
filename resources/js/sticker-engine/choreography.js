import gsap from 'gsap';

const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function setStickerOpacity(sticker, opacity, duration = 0.45) {
    sticker.group.traverse((child) => {
        if (!child.isMesh || !child.material) return;
        const mats = Array.isArray(child.material) ? child.material : [child.material];
        mats.forEach((m) => {
            m.transparent = true;
            gsap.to(m, {
                opacity: child === sticker.mainMesh ? opacity : opacity * 0.42,
                duration: prefersReducedMotion() ? 0.01 : duration,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        });
    });
}

/**
 * Mode 1: Free Collage (or Reshuffled Collage) with elastic spring easing.
 */
export function animateToCollage(engine, activeCategory = 'all', reshuffle = false) {
    if (!engine) return;
    engine.setFocusId(null);
    engine.resetPan();

    const isMobile = window.innerWidth < 768;
    const dur = prefersReducedMotion() ? 0.01 : 0.85;

    engine.stickers.forEach((s, idx) => {
        const matches = activeCategory === 'all' || s.item.category === activeCategory;

        if (reshuffle && s.item.type !== 'profile') {
            const angle = Math.random() * Math.PI * 2;
            const spreadX = isMobile ? 3.2 : 5.8;
            const spreadY = isMobile ? 3.5 : 2.9;
            const radius = 0.45 + Math.random() * 0.6;
            s.collagePose = {
                x: Math.cos(angle) * spreadX * radius,
                y: Math.sin(angle) * spreadY * radius,
                z: -0.6 + ((idx % 5) * 0.24),
                rotZ: (Math.random() - 0.5) * 0.46, // ~ -13deg to +13deg
            };
        }

        if (matches) {
            s.group.visible = true;
            setStickerOpacity(s, 1, 0.4);
            gsap.to(s.group.position, {
                x: s.collagePose.x,
                y: s.collagePose.y,
                z: s.collagePose.z,
                duration: dur,
                ease: 'elastic.out(1, 0.72)',
                overwrite: 'auto',
            });
            gsap.to(s.group.rotation, {
                x: 0,
                y: 0,
                z: s.collagePose.rotZ,
                duration: dur * 0.8,
                ease: 'power3.out',
                overwrite: 'auto',
            });
            gsap.to(s.group.scale, {
                x: 1,
                y: 1,
                z: 1,
                duration: dur * 0.75,
                ease: 'back.out(1.4)',
                overwrite: 'auto',
            });
        } else {
            hideStickerOut(s);
        }
    });
}

/**
 * Mode 2: Focus / Orbit Mode
 * Selected sticker flies forward to camera with 3D pop/straighten;
 * all other stickers scatter outward to viewport edges & dim.
 */
export function animateToFocus(engine, selectedItem) {
    if (!engine || !selectedItem) return;
    engine.setFocusId(selectedItem.id);

    const isMobile = window.innerWidth < 768;
    const dur = prefersReducedMotion() ? 0.01 : 0.75;

    engine.stickers.forEach((s) => {
        if (s.item.id === selectedItem.id) {
            s.group.visible = true;
            setStickerOpacity(s, 1, 0.3);

            gsap.to(s.group.position, {
                x: isMobile ? 0 : -3.35,
                y: isMobile ? 2.1 : 0.1,
                z: isMobile ? 3.2 : 4.2,
                duration: dur,
                ease: 'power4.out',
                overwrite: 'auto',
            });

            // 3D pop & straighten
            gsap.fromTo(
                s.group.rotation,
                { y: s.group.rotation.y - Math.PI * 0.35 },
                {
                    x: 0,
                    y: isMobile ? 0 : 0.16,
                    z: 0,
                    duration: dur,
                    ease: 'back.out(1.5)',
                    overwrite: 'auto',
                }
            );

            gsap.to(s.group.scale, {
                x: isMobile ? 0.92 : 1.18,
                y: isMobile ? 0.92 : 1.18,
                z: isMobile ? 0.92 : 1.18,
                duration: dur,
                ease: 'back.out(1.5)',
                overwrite: 'auto',
            });
        } else if (s.group.visible) {
            // Scatter / Repel outward to the edges & dim
            const dirX = s.collagePose.x >= 0 ? 1 : -1;
            const dirY = s.collagePose.y >= 0 ? 1 : -1;
            const scatterX = s.collagePose.x * 1.7 + dirX * 2.4;
            const scatterY = s.collagePose.y * 1.55 + dirY * 1.6;

            setStickerOpacity(s, 0.2, 0.45);
            gsap.to(s.group.position, {
                x: scatterX,
                y: scatterY,
                z: -3.2,
                duration: dur,
                ease: 'power3.out',
                overwrite: 'auto',
            });
            gsap.to(s.group.scale, {
                x: 0.78,
                y: 0.78,
                z: 0.78,
                duration: dur,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        }
    });
}

/**
 * Mode 3: Organized 3D Grid (optionally filtered by category).
 */
export function animateToGrid(engine, activeCategory = 'all') {
    if (!engine) return;
    engine.setFocusId(null);
    engine.resetPan();

    const isMobile = window.innerWidth < 768;
    const dur = prefersReducedMotion() ? 0.01 : 0.75;

    const visibleStickers = engine.stickers.filter(
        (s) => activeCategory === 'all' || s.item.category === activeCategory
    );
    const hiddenStickers = engine.stickers.filter(
        (s) => activeCategory !== 'all' && s.item.category !== activeCategory
    );

    const count = visibleStickers.length;
    const isDense = count > 8;
    const cols = isMobile
        ? (isDense ? 3 : 2)
        : Math.min(isDense ? 5 : 4, Math.max(2, Math.ceil(Math.sqrt(count * 1.45))));
    const rows = Math.ceil(count / cols);
    const spacingX = isMobile ? (isDense ? 2.45 : 3.1) : (isDense ? 2.85 : 3.55);
    const spacingY = isMobile ? (isDense ? 2.35 : 2.9) : (isDense ? 2.35 : 2.95);
    const itemScale = isMobile ? (isDense ? 0.66 : 0.82) : (isDense ? 0.76 : 0.92);

    visibleStickers.forEach((s, i) => {
        const col = i % cols;
        const row = Math.floor(i / cols);
        const targetX = (col - (cols - 1) / 2) * spacingX;
        const targetY = ((rows - 1) / 2 - row) * spacingY;

        s.group.visible = true;
        setStickerOpacity(s, 1, 0.35);

        gsap.to(s.group.position, {
            x: targetX,
            y: targetY,
            z: 0.35,
            duration: dur,
            delay: prefersReducedMotion() ? 0 : i * 0.02,
            ease: 'power3.out',
            overwrite: 'auto',
        });
        gsap.to(s.group.rotation, {
            x: 0,
            y: 0,
            z: 0,
            duration: dur * 0.85,
            ease: 'power3.out',
            overwrite: 'auto',
        });
        gsap.to(s.group.scale, {
            x: itemScale,
            y: itemScale,
            z: itemScale,
            duration: dur * 0.85,
            ease: 'power3.out',
            overwrite: 'auto',
        });
    });

    hiddenStickers.forEach((s) => hideStickerOut(s));
}

function hideStickerOut(sticker) {
    const dur = prefersReducedMotion() ? 0.01 : 0.45;
    setStickerOpacity(sticker, 0, dur);
    gsap.to(sticker.group.scale, {
        x: 0.01,
        y: 0.01,
        z: 0.01,
        duration: dur,
        ease: 'power2.in',
        overwrite: 'auto',
        onComplete: () => {
            sticker.group.visible = false;
        },
    });
}
