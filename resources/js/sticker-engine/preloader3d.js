import * as THREE from 'three';
import gsap from 'gsap';

/**
 * Interactive 3D Extruded Logo Preloader with Smooth Pop-Up,
 * Mouse-Interactive 3D Tilt, Tactile [ENTER] Button, and Radiant Light Flash Finale.
 */
export function run3DLogoPreloader(onComplete) {
    const overlay = document.getElementById('preloader-3d');
    const mount = document.getElementById('preloader-3d-canvas');
    const counterEl = document.getElementById('preloader-3d-counter');
    const barEl = document.getElementById('preloader-3d-bar');
    const progressWrap = document.getElementById('preloader-progress-wrap');
    const enterBtn = document.getElementById('preloader-enter-btn');
    const statusLabel = document.getElementById('preloader-status-label');
    const flashEl = document.getElementById('preloader-light-flash');
    const sweepEl = document.getElementById('preloader-light-sweep');

    if (!overlay || !mount) {
        if (typeof onComplete === 'function') onComplete();
        return;
    }

    const reducedMotion =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) {
        overlay.remove();
        if (typeof onComplete === 'function') onComplete();
        return;
    }

    let finished = false;
    let isReadyToEnter = false;
    let isExiting = false;
    let rafId = null;

    // 1. High-Precision Three.js Scene
    const w = mount.clientWidth || 320;
    const h = mount.clientHeight || 320;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, w / h, 0.1, 50);
    camera.position.set(0, 0, 6.4);

    const renderer = new THREE.WebGLRenderer({
        alpha: true,
        antialias: true,
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(w, h);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.22;
    mount.appendChild(renderer.domElement);

    // Studio Lighting
    const ambient = new THREE.AmbientLight(0xebebd8, 1.05);
    scene.add(ambient);

    const keyLight = new THREE.DirectionalLight(0xffffff, 1.35);
    keyLight.position.set(3.5, 4.5, 5);
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0x9ba685, 1.2);
    rimLight.position.set(-4.5, -3, 3);
    scene.add(rimLight);

    const sweepLight = new THREE.PointLight(0xffffff, 26, 20);
    sweepLight.position.set(-6, 2.5, 3.6);
    scene.add(sweepLight);

    // 2. High-Detail Extruded 3D Geometric "T" Emblem
    const logoGroup = new THREE.Group();
    scene.add(logoGroup);

    const shape = new THREE.Shape();
    shape.moveTo(-1.15, 0.95);
    shape.lineTo(1.15, 0.95);
    shape.lineTo(1.02, 0.42);
    shape.lineTo(0.32, 0.42);
    shape.lineTo(0.32, -1.05);
    shape.lineTo(-0.32, -1.05);
    shape.lineTo(-0.32, 0.42);
    shape.lineTo(-1.02, 0.42);
    shape.closePath();

    const extrudeGeo = new THREE.ExtrudeGeometry(shape, {
        depth: 0.38,
        bevelEnabled: true,
        bevelSegments: 8,
        curveSegments: 24,
        steps: 1,
        bevelSize: 0.065,
        bevelThickness: 0.065,
    });
    extrudeGeo.center();

    const logoMat = new THREE.MeshPhysicalMaterial({
        color: 0xebebd8,
        emissive: 0x637544,
        emissiveIntensity: 0.16,
        metalness: 0.58,
        roughness: 0.16,
        clearcoat: 1.0,
        clearcoatRoughness: 0.07,
    });
    const logoMesh = new THREE.Mesh(extrudeGeo, logoMat);
    logoGroup.add(logoMesh);

    // Smooth Outer Torus Ring
    const ringGeo = new THREE.TorusGeometry(1.78, 0.052, 28, 96);
    const ringMat = new THREE.MeshPhysicalMaterial({
        color: 0x9ba685,
        metalness: 0.72,
        roughness: 0.18,
        clearcoat: 0.95,
    });
    const ringMesh = new THREE.Mesh(ringGeo, ringMat);
    logoGroup.add(ringMesh);

    // Subtle Orbiting Light Dust
    const sparkCount = 56;
    const sparkPos = new Float32Array(sparkCount * 3);
    for (let i = 0; i < sparkCount; i++) {
        const angle = (i / sparkCount) * Math.PI * 2;
        const rad = 1.95 + Math.random() * 1.15;
        sparkPos[i * 3] = Math.cos(angle) * rad;
        sparkPos[i * 3 + 1] = Math.sin(angle) * rad;
        sparkPos[i * 3 + 2] = (Math.random() - 0.5) * 1.6;
    }
    const sparkGeo = new THREE.BufferGeometry();
    sparkGeo.setAttribute('position', new THREE.BufferAttribute(sparkPos, 3));
    const sparkMat = new THREE.PointsMaterial({
        color: 0xebebd8,
        size: 0.07,
        transparent: true,
        opacity: 0.8,
    });
    const sparks = new THREE.Points(sparkGeo, sparkMat);
    logoGroup.add(sparks);

    // Initial silky entrance pose
    logoGroup.scale.set(0.01, 0.01, 0.01);
    logoGroup.position.set(0, -0.35, -3.8);
    logoGroup.rotation.set(0.28, -Math.PI * 1.15, -0.08);

    // Interactive mouse tilt while waiting for ENTER
    const pointer = { targetX: 0, targetY: 0, x: 0, y: 0 };
    const onPointerMove = (e) => {
        pointer.targetX = (e.clientX / window.innerWidth) * 2 - 1;
        pointer.targetY = -(e.clientY / window.innerHeight) * 2 + 1;
    };
    window.addEventListener('pointermove', onPointerMove, { passive: true });

    const cleanup = () => {
        if (rafId !== null) cancelAnimationFrame(rafId);
        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('keydown', onKeyDown);
        extrudeGeo.dispose();
        logoMat.dispose();
        ringGeo.dispose();
        ringMat.dispose();
        sparkGeo.dispose();
        sparkMat.dispose();
        renderer.dispose();
        if (overlay.parentNode) overlay.remove();
    };

    const completeNow = () => {
        if (finished) return;
        finished = true;
        cleanup();
        if (typeof onComplete === 'function') onComplete();
    };

    // Grand Finale: Triggered when user clicks [ENTER] or presses Enter/Space
    const triggerEnterFinale = () => {
        if (isExiting || finished) return;
        isExiting = true;

        // Fire synchronously inside user click/Enter gesture so ambient audio plays immediately
        window.dispatchEvent(new CustomEvent('sticker:enter'));

        if (enterBtn) {
            enterBtn.disabled = true;
            gsap.to(enterBtn, { y: 10, opacity: 0, duration: 0.25, ease: 'power2.in' });
        }

        const exitTl = gsap.timeline({
            onComplete: completeNow,
        });

        // 1. Heroic metallic spin + specular sweep across logo
        exitTl
            .to(
                logoGroup.rotation,
                { y: logoGroup.rotation.y + Math.PI * 2, x: 0, duration: 0.85, ease: 'power3.inOut' },
                0
            )
            .to(
                sweepLight.position,
                { x: 6.5, y: -2, duration: 0.65, ease: 'power2.inOut' },
                0.08
            )
            .to(
                logoMat,
                { emissiveIntensity: 1.1, duration: 0.45, ease: 'power2.in' },
                0.2
            );

        // 2. Diagonal Lens-Flare Shimmer + Radiant Light Burst Flash!
        if (sweepEl) {
            exitTl.fromTo(
                sweepEl,
                { xPercent: -130, opacity: 0 },
                { xPercent: 140, opacity: 0.95, duration: 0.6, ease: 'power2.inOut' },
                0.18
            );
        }

        if (flashEl) {
            exitTl.to(
                flashEl,
                { opacity: 1, scale: 1.4, duration: 0.42, ease: 'power3.in' },
                0.45
            );
        }

        // 3. Logo bursts forward into light -> fade out revealing 3D Sticker Board
        exitTl
            .to(
                logoGroup.scale,
                { x: 1.55, y: 1.55, z: 1.55, duration: 0.42, ease: 'power2.in' },
                0.45
            )
            .to(
                overlay,
                { opacity: 0, duration: 0.55, ease: 'power2.out' },
                0.85
            );
    };

    if (enterBtn) {
        enterBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            triggerEnterFinale();
        });
    }

    const onKeyDown = (e) => {
        if (e.key === 'Escape') {
            completeNow();
        } else if ((e.key === 'Enter' || e.key === ' ') && isReadyToEnter) {
            e.preventDefault();
            triggerEnterFinale();
        }
    };
    window.addEventListener('keydown', onKeyDown);

    // Silky 60fps Render Loop
    const clock = new THREE.Clock();
    const renderLoop = () => {
        if (finished) return;
        rafId = requestAnimationFrame(renderLoop);
        const t = clock.getElapsedTime();

        pointer.x += (pointer.targetX - pointer.x) * 0.06;
        pointer.y += (pointer.targetY - pointer.y) * 0.06;

        ringMesh.rotation.z = t * 0.45;
        sparks.rotation.z = -t * 0.3;

        if (isReadyToEnter && !isExiting) {
            // Smooth idle float + interactive mouse 3D inspection
            logoMesh.position.y = Math.sin(t * 1.4) * 0.07;
            logoGroup.rotation.y += (pointer.x * 0.42 - logoGroup.rotation.y) * 0.06;
            logoGroup.rotation.x += (-pointer.y * 0.28 - logoGroup.rotation.x) * 0.06;
            sweepLight.position.x = pointer.x * 5.5;
            sweepLight.position.y = pointer.y * 3.5;
        }

        renderer.render(scene, camera);
    };
    renderLoop();

    // 3. Silky Unhurried Entrance Timeline (~2.4s) -> Reveals Interactive [ENTER] Button
    const progressObj = { val: 0 };
    const introTl = gsap.timeline({
        onComplete: () => {
            isReadyToEnter = true;
            if (statusLabel) statusLabel.textContent = 'READY TO EXPLORE';

            if (progressWrap) {
                gsap.to(progressWrap, {
                    opacity: 0,
                    y: -8,
                    duration: 0.3,
                    onComplete: () => {
                        progressWrap.classList.add('hidden');
                        if (enterBtn) {
                            enterBtn.classList.remove('hidden');
                            gsap.fromTo(
                                enterBtn,
                                { y: 14, opacity: 0, scale: 0.92 },
                                { y: 0, opacity: 1, scale: 1, duration: 0.55, ease: 'back.out(1.6)' }
                            );
                        }
                    },
                });
            }
        },
    });

    introTl
        .to(
            logoGroup.scale,
            { x: 1, y: 1, z: 1, duration: 1.65, ease: 'power4.out' },
            0.1
        )
        .to(
            logoGroup.position,
            { y: 0, z: 0, duration: 1.8, ease: 'power4.out' },
            0.1
        )
        .to(
            logoGroup.rotation,
            { x: 0, y: 0, z: 0, duration: 2.1, ease: 'power4.out' },
            0.1
        )
        .to(
            sweepLight.position,
            { x: 4.5, y: 1.5, duration: 1.9, ease: 'power2.inOut' },
            0.35
        )
        .to(
            progressObj,
            {
                val: 100,
                duration: 2.25,
                ease: 'power2.inOut',
                onUpdate: () => {
                    const pct = Math.round(progressObj.val);
                    if (counterEl) counterEl.textContent = `${pct}%`;
                    if (barEl) barEl.style.width = `${pct}%`;
                },
            },
            0.1
        );
}
