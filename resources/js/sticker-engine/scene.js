import * as THREE from 'three';
import gsap from 'gsap';
import { createStickerTexture, disposeStickerTextures } from './textures.js';
import { createBackgroundProps } from './props3d.js';

/**
 * Interactive Three.js 3D Sticker Board Engine
 * - Renders Profile, Projects, Experiences, Badges, Testimonials as 3D meshes
 * - Ambient floating + depth parallax + cursor-following specular spotlight
 * - Raycasting for hover lift and click/tap selection
 * - Touch drag/pan on mobile + responsive camera FOV
 */
export function createStickerScene(container, items = []) {
    const prefersReducedMotion =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const width = container.clientWidth || window.innerWidth;
    const height = container.clientHeight || window.innerHeight;
    const isMobile = width < 768;

    // 1. Scene & Camera
    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(isMobile ? 54 : 42, width / height, 0.1, 100);
    camera.position.set(0, 0, isMobile ? 16.5 : 13.5);

    // 2. Renderer
    const renderer = new THREE.WebGLRenderer({
        alpha: true,
        antialias: true,
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(width, height);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;

    container.appendChild(renderer.domElement);

    // 3. Lighting (Studio soft ambient + cursor-following glossy spotlight)
    const ambientLight = new THREE.AmbientLight(0xffffff, 1.35);
    scene.add(ambientLight);

    const dirLight = new THREE.DirectionalLight(0xffffff, 0.65);
    dirLight.position.set(5, 8, 12);
    scene.add(dirLight);

    const cursorLight = new THREE.PointLight(0xebebd8, 10, 18);
    cursorLight.position.set(0, 0, 5.5);
    scene.add(cursorLight);

    // 3b. Procedural 3D Background Desk Props (MacBook, Smartphone, Game Controller)
    const bgProps = createBackgroundProps(scene, isMobile);

    // 4. Sticker Group & Mesh Creation
    const boardGroup = new THREE.Group();
    scene.add(boardGroup);

    const maxAniso = Math.min(renderer.capabilities.getMaxAnisotropy(), 8);
    const stickers = [];
    const hitTargets = [];

    const total = items.length;

    // Compute full visible camera frustum dimensions at z = 0 so stickers fill the ENTIRE canvas
    const getVisibleBounds = () => {
        const vFov = THREE.MathUtils.degToRad(camera.fov);
        const h = 2 * Math.tan(vFov / 2) * camera.position.z;
        const w = h * camera.aspect;
        return { w, h };
    };

    const initialBounds = getVisibleBounds();
    const collagePoses = generateFullCanvasScatter(items, initialBounds.w, initialBounds.h, isMobile);

    items.forEach((item, index) => {
        const texture = createStickerTexture(item, maxAniso);
        const group = new THREE.Group();

        let mainMesh;
        if (item.preset === 'coin-badge') {
            // Extruded 3D Poker Chip / Coin: Cylinder rim + upright horizontal CircleGeometry faces
            const coinRadius = items.length > 16 ? 0.84 : 1.02;
            const coinGroup = new THREE.Group();
            const rimGeo = new THREE.CylinderGeometry(coinRadius, coinRadius, 0.12, 48, 1, true);
            rimGeo.rotateX(Math.PI / 2);
            const sideMat = new THREE.MeshStandardMaterial({
                color: new THREE.Color(item.accent || '#455230'),
                roughness: 0.35,
                metalness: 0.25,
            });
            const rimMesh = new THREE.Mesh(rimGeo, sideMat);
            coinGroup.add(rimMesh);

            const faceGeo = new THREE.CircleGeometry(coinRadius, 48);
            const faceMat = new THREE.MeshPhysicalMaterial({
                map: texture,
                roughness: 0.22,
                metalness: 0.15,
                clearcoat: 0.9,
                clearcoatRoughness: 0.15,
            });
            const frontFace = new THREE.Mesh(faceGeo, faceMat);
            frontFace.position.z = 0.062;
            frontFace.userData.stickerIndex = index;
            coinGroup.add(frontFace);

            const backFace = new THREE.Mesh(faceGeo, faceMat);
            backFace.rotation.y = Math.PI;
            backFace.position.z = -0.062;
            backFace.userData.stickerIndex = index;
            coinGroup.add(backFace);

            mainMesh = frontFace;
            group.add(coinGroup);
        } else {
            const dims = getStickerDimensions(item.preset);
            const geo = new THREE.PlaneGeometry(dims.w, dims.h);
            const mat = new THREE.MeshPhysicalMaterial({
                map: texture,
                transparent: true,
                alphaTest: 0.08,
                roughness: item.preset === 'die-cut' ? 0.18 : 0.62,
                metalness: 0.05,
                clearcoat: item.preset === 'die-cut' ? 0.85 : 0.15,
                clearcoatRoughness: 0.2,
                side: THREE.DoubleSide,
            });
            mainMesh = new THREE.Mesh(geo, mat);
            mainMesh.userData.stickerIndex = index;
            group.add(mainMesh);
        }

        // Full-canvas stratified random collage placement (zero center clumping, zero Z-clipping)
        const collagePos = collagePoses[index];
        group.position.set(collagePos.x, collagePos.y, collagePos.z);
        group.rotation.set(0, 0, collagePos.rotZ);

        // Entrance pop-in animation
        group.scale.set(0.01, 0.01, 0.01);
        gsap.to(group.scale, {
            x: 1,
            y: 1,
            z: 1,
            duration: prefersReducedMotion ? 0.01 : 0.85,
            delay: prefersReducedMotion ? 0 : 0.06 + index * 0.045,
            ease: 'back.out(1.4)',
        });

        boardGroup.add(group);
        hitTargets.push(mainMesh);

        stickers.push({
            index,
            item,
            group,
            mainMesh,
            collagePose: collagePos,
            baseZ: collagePos.z,
            floatPhase: Math.random() * Math.PI * 2,
            floatSpeed: 0.7 + Math.random() * 0.55,
            floatAmp: 0.06 + Math.random() * 0.05,
            isDimmed: false,
        });
    });

    // 5. Raycasting, Universal Drag & Drop (Stickers + 3D Props), Parallax & Pan
    const raycaster = new THREE.Raycaster();
    const pointerNDC = new THREE.Vector2(-10, -10);
    const smoothPointer = { x: 0, y: 0 };
    const panOffset = { x: 0, y: 0, targetX: 0, targetY: 0 };
    const dragPlane = new THREE.Plane(new THREE.Vector3(0, 0, 1), 0);
    const dragIntersect = new THREE.Vector3();
    const dragOffset = new THREE.Vector3();

    let hoveredSticker = null;
    let isPointerDown = false;
    let pointerDownPos = { x: 0, y: 0 };
    let didDrag = false;
    let draggedTarget = null; // { kind: 'sticker' | 'prop', ref, startZ }
    let activeFocusId = null;
    let topZCounter = -1.2 + items.length * 0.14 + 0.25;

    const updatePointerNDC = (clientX, clientY) => {
        const rect = renderer.domElement.getBoundingClientRect();
        pointerNDC.x = ((clientX - rect.left) / rect.width) * 2 - 1;
        pointerNDC.y = -((clientY - rect.top) / rect.height) * 2 + 1;
    };

    const onPointerDown = (e) => {
        isPointerDown = true;
        didDrag = false;
        draggedTarget = null;
        pointerDownPos = { x: e.clientX, y: e.clientY };
        updatePointerNDC(e.clientX, e.clientY);

        if (activeFocusId) return;

        raycaster.setFromCamera(pointerNDC, camera);

        // Priority 1: Check Stickers
        const stickerHits = raycaster.intersectObjects(hitTargets, false);
        if (stickerHits.length > 0) {
            const idx = stickerHits[0].object.userData.stickerIndex;
            const s = stickers[idx];
            if (s && s.group.visible) {
                draggedTarget = { kind: 'sticker', ref: s, startZ: s.group.position.z };
                dragPlane.set(new THREE.Vector3(0, 0, 1), -s.group.position.z);
                if (raycaster.ray.intersectPlane(dragPlane, dragIntersect)) {
                    dragOffset.copy(s.group.position).sub(dragIntersect);
                }
                renderer.domElement.style.cursor = 'grabbing';
                return;
            }
        }

        // Priority 2: Check 3D Background Props (MacBook, Smartphone, Game Controller)
        const propHits = raycaster.intersectObjects(bgProps.propHitTargets, false);
        if (propHits.length > 0) {
            const pIdx = propHits[0].object.userData.propIndex;
            const p = bgProps.propList[pIdx];
            if (p) {
                draggedTarget = { kind: 'prop', ref: p, startZ: p.mesh.position.z };
                p.isDragging = true;
                dragPlane.set(new THREE.Vector3(0, 0, 1), -p.mesh.position.z);
                if (raycaster.ray.intersectPlane(dragPlane, dragIntersect)) {
                    dragOffset.copy(p.mesh.position).sub(dragIntersect);
                }
                renderer.domElement.style.cursor = 'grabbing';
            }
        }
    };

    const onPointerMove = (e) => {
        updatePointerNDC(e.clientX, e.clientY);

        if (!isPointerDown || activeFocusId) return;

        const dx = e.clientX - pointerDownPos.x;
        const dy = e.clientY - pointerDownPos.y;
        if (!didDrag && Math.hypot(dx, dy) > 6) {
            didDrag = true;
            if (draggedTarget?.kind === 'sticker') {
                topZCounter = Math.min(topZCounter + 0.06, 2.8);
                gsap.to(draggedTarget.ref.group.position, {
                    z: topZCounter + 0.45,
                    duration: 0.2,
                    ease: 'power2.out',
                });
                gsap.to(draggedTarget.ref.group.scale, {
                    x: 1.09,
                    y: 1.09,
                    z: 1.09,
                    duration: 0.2,
                    ease: 'power2.out',
                });
            } else if (draggedTarget?.kind === 'prop') {
                gsap.to(draggedTarget.ref.mesh.position, {
                    z: draggedTarget.startZ + 0.7,
                    duration: 0.2,
                    ease: 'power2.out',
                });
            }
        }

        if (!didDrag) return;

        if (draggedTarget) {
            raycaster.setFromCamera(pointerNDC, camera);
            if (raycaster.ray.intersectPlane(dragPlane, dragIntersect)) {
                const nextX = THREE.MathUtils.clamp(dragIntersect.x + dragOffset.x, -9.5, 9.5);
                const nextY = THREE.MathUtils.clamp(dragIntersect.y + dragOffset.y, -6.0, 6.0);

                if (draggedTarget.kind === 'sticker') {
                    const s = draggedTarget.ref;
                    s.group.position.x = nextX;
                    s.group.position.y = nextY;
                    s.collagePose.x = nextX;
                    s.collagePose.y = nextY;
                } else {
                    const p = draggedTarget.ref;
                    p.mesh.position.x = nextX;
                    p.mesh.position.y = nextY;
                    p.baseY = nextY;
                }
            }
        } else {
            // Dragging empty straw mat pans the board smoothly
            panOffset.targetX = THREE.MathUtils.clamp(panOffset.targetX - dx * 0.014, -5.5, 5.5);
            panOffset.targetY = THREE.MathUtils.clamp(panOffset.targetY + dy * 0.014, -4.0, 4.0);
            pointerDownPos = { x: e.clientX, y: e.clientY };
        }
    };

    const onPointerUp = (e) => {
        // Never intercept clicks/taps inside the Pop-Up Modal (links, buttons, gallery arrows)
        if (e.target && e.target.closest && e.target.closest('#sticker-modal-root')) {
            isPointerDown = false;
            draggedTarget = null;
            return;
        }

        const releasedTarget = draggedTarget;
        const wasDragging = didDrag;

        isPointerDown = false;
        draggedTarget = null;
        renderer.domElement.style.cursor = hoveredSticker ? 'pointer' : 'grab';

        if (releasedTarget) {
            if (releasedTarget.kind === 'sticker') {
                const s = releasedTarget.ref;
                if (wasDragging) {
                    s.collagePose.z = topZCounter;
                    gsap.to(s.group.position, { z: topZCounter, duration: 0.28, ease: 'power2.out' });
                    gsap.to(s.group.scale, { x: 1, y: 1, z: 1, duration: 0.3, ease: 'back.out(1.6)' });
                    return;
                }
                // Quick tap/click -> open pop-up modal & Focus Mode
                window.dispatchEvent(
                    new CustomEvent('sticker:select', {
                        detail: { item: s.item, index: s.index },
                    })
                );
                return;
            }

            if (releasedTarget.kind === 'prop') {
                const p = releasedTarget.ref;
                p.isDragging = false;
                if (wasDragging) {
                    gsap.to(p.mesh.position, { z: p.baseZ, duration: 0.3, ease: 'power2.out' });
                } else {
                    // Fun playful spin when tapping MacBook / Smartphone / Controller
                    gsap.to(p.mesh.rotation, {
                        y: p.mesh.rotation.y + Math.PI * 2,
                        duration: 0.85,
                        ease: 'back.out(1.2)',
                    });
                }
                return;
            }
        }

        if (!wasDragging && activeFocusId) {
            updatePointerNDC(e.clientX, e.clientY);
            raycaster.setFromCamera(pointerNDC, camera);
            const hits = raycaster.intersectObjects(hitTargets, false);
            if (hits.length === 0) {
                window.dispatchEvent(new CustomEvent('sticker:reset'));
            }
        }
    };

    renderer.domElement.addEventListener('pointermove', onPointerMove, { passive: true });
    renderer.domElement.addEventListener('pointerdown', onPointerDown, { passive: true });
    window.addEventListener('pointerup', onPointerUp, { passive: true });

    // 6. Responsive Resize
    const resizeObserver = new ResizeObserver((entries) => {
        for (const entry of entries) {
            const w = entry.contentRect.width;
            const h = entry.contentRect.height;
            if (w > 0 && h > 0) {
                const mobileNow = w < 768;
                camera.fov = mobileNow ? 54 : 42;
                camera.aspect = w / h;
                camera.position.z = mobileNow ? 16.5 : 13.5;
                camera.updateProjectionMatrix();
                renderer.setSize(w, h);
            }
        }
    });
    resizeObserver.observe(container);

    // 7. 60fps Render Loop (Ambient floating, depth parallax, hover raycast)
    const clock = new THREE.Clock();
    let rafId = null;

    const animate = () => {
        rafId = requestAnimationFrame(animate);
        const elapsed = clock.getElapsedTime();

        smoothPointer.x += (pointerNDC.x - smoothPointer.x) * 0.08;
        smoothPointer.y += (pointerNDC.y - smoothPointer.y) * 0.08;

        panOffset.x += (panOffset.targetX - panOffset.x) * 0.1;
        panOffset.y += (panOffset.targetY - panOffset.y) * 0.1;

        // Subtle camera depth parallax + pan
        if (!prefersReducedMotion) {
            camera.position.x = panOffset.x + smoothPointer.x * 0.55;
            camera.position.y = panOffset.y + smoothPointer.y * 0.38;
            camera.lookAt(panOffset.x * 0.4, panOffset.y * 0.4, 0);
        }

        // Move specular spotlight with cursor
        cursorLight.position.x = smoothPointer.x * 7;
        cursorLight.position.y = smoothPointer.y * 4.5;

        // Hover raycast (skip while dragging)
        if (!isPointerDown && !activeFocusId) {
            raycaster.setFromCamera(pointerNDC, camera);
            const hits = raycaster.intersectObjects(hitTargets, false);
            const nextHover = hits.length > 0 ? stickers[hits[0].object.userData.stickerIndex] : null;

            if (nextHover !== hoveredSticker) {
                if (hoveredSticker) {
                    gsap.to(hoveredSticker.group.scale, { x: 1, y: 1, z: 1, duration: 0.3, ease: 'power2.out' });
                    gsap.to(hoveredSticker.group.rotation, { x: 0, y: 0, duration: 0.35, ease: 'power2.out' });
                }
                hoveredSticker = nextHover;
                renderer.domElement.style.cursor = hoveredSticker ? 'pointer' : 'grab';

                if (hoveredSticker) {
                    gsap.to(hoveredSticker.group.scale, { x: 1.07, y: 1.07, z: 1.07, duration: 0.28, ease: 'back.out(2)' });
                }
            }

            if (hoveredSticker && !prefersReducedMotion) {
                hoveredSticker.group.rotation.y = smoothPointer.x * 0.16;
                hoveredSticker.group.rotation.x = -smoothPointer.y * 0.14;
            }
        }

        // Idle sine-wave floating & gentle coin tilt (always upright & horizontal)
        if (!prefersReducedMotion) {
            bgProps.update(elapsed, smoothPointer);
            stickers.forEach((s) => {
                if (s.item.id === activeFocusId) return;
                const floatY = Math.sin(elapsed * s.floatSpeed + s.floatPhase) * s.floatAmp;
                if (s.item.preset === 'coin-badge') {
                    s.group.children[0].position.y = floatY;
                    s.group.children[0].rotation.y = Math.sin(elapsed * 0.85 + s.floatPhase) * 0.18;
                } else {
                    s.mainMesh.position.y = floatY;
                }
            });
        }

        renderer.render(scene, camera);
    };

    animate();

    // Public Engine API (used by Fase 3 GSAP choreography)
    return {
        scene,
        camera,
        renderer,
        stickers,
        getVisibleBounds,
        reshufflePoses() {
            const b = getVisibleBounds();
            const poses = generateFullCanvasScatter(
                stickers.map((s) => s.item),
                b.w,
                b.h,
                window.innerWidth < 768
            );
            stickers.forEach((s, i) => {
                s.collagePose = poses[i];
            });
        },
        setFocusId(id) {
            activeFocusId = id;
            if (id) {
                panOffset.targetX = 0;
                panOffset.targetY = 0;
            }
        },
        resetPan() {
            panOffset.targetX = 0;
            panOffset.targetY = 0;
        },
        dispose() {
            if (rafId !== null) cancelAnimationFrame(rafId);
            resizeObserver.disconnect();
            renderer.domElement.removeEventListener('pointermove', onPointerMove);
            renderer.domElement.removeEventListener('pointerdown', onPointerDown);
            window.removeEventListener('pointerup', onPointerUp);
            bgProps.dispose();
            disposeStickerTextures();
            renderer.dispose();
            if (renderer.domElement.parentNode) {
                renderer.domElement.parentNode.removeChild(renderer.domElement);
            }
        },
    };
}

function getStickerDimensions(preset) {
    switch (preset) {
        case 'die-cut':
            return { w: 2.65, h: 3.25 };
        case 'postage-stamp':
            return { w: 3.15, h: 2.55 };
        case 'typo-stamp':
            return { w: 2.85, h: 1.78 };
        case 'note-stamp':
            return { w: 2.65, h: 2.15 };
        default:
            return { w: 2.8, h: 2.2 };
    }
}

/**
 * Full-canvas stratified random scatter:
 * Distributes ALL stickers evenly & randomly across the entire visible canvas
 * (no center clumping!) with strictly unique Z-layers so coins/stamps never clip through each other.
 */
function generateFullCanvasScatter(items, visibleW, visibleH, isMobile) {
    const count = Math.max(items.length, 1);
    const padX = isMobile ? 1.15 : 1.75;
    const padY = isMobile ? 1.25 : 1.35;
    const usableW = Math.max(visibleW - padX * 2, 4);
    const usableH = Math.max(visibleH - padY * 2, 4);

    // Build stratified cells across the entire board, then Fisher-Yates shuffle cell order
    const aspect = usableW / usableH;
    const cols = Math.max(2, Math.round(Math.sqrt(count * aspect)));
    const rows = Math.max(2, Math.ceil(count / cols));
    const cellW = usableW / cols;
    const cellH = usableH / rows;

    const cells = [];
    for (let r = 0; r < rows; r++) {
        for (let c = 0; c < cols; c++) {
            cells.push({ r, c });
        }
    }

    // Fisher-Yates shuffle for true organic randomness across all edges & corners
    for (let i = cells.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [cells[i], cells[j]] = [cells[j], cells[i]];
    }

    // Assign strictly unique Z-layers (separated by 0.14 so extruded 3D coins never clip!)
    const zOrder = items.map((_, i) => i);
    for (let i = zOrder.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [zOrder[i], zOrder[j]] = [zOrder[j], zOrder[i]];
    }

    return items.map((_, idx) => {
        const cell = cells[idx % cells.length];
        const baseX = -usableW / 2 + (cell.c + 0.5) * cellW;
        const baseY = usableH / 2 - (cell.r + 0.5) * cellH;

        const jitterX = (Math.random() - 0.5) * cellW * 0.72;
        const jitterY = (Math.random() - 0.5) * cellH * 0.72;

        const x = THREE.MathUtils.clamp(baseX + jitterX, -usableW / 2, usableW / 2);
        const y = THREE.MathUtils.clamp(baseY + jitterY, -usableH / 2, usableH / 2);
        const z = -1.2 + zOrder[idx] * 0.14;
        const rotZ = (Math.random() - 0.5) * 0.52; // roughly -15deg to +15deg

        return { x, y, z, rotZ };
    });
}
