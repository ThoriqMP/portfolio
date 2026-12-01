import * as THREE from 'three';
import gsap from 'gsap';

/**
 * 3D Extruded Logo Pop-Up Preloader with Specular Light Sweep & Flash Burst.
 * Matches the Botanical Matcha-Sage palette (#455230, #637544, #9BA685, #EBEBD8).
 */
export function run3DLogoPreloader(onComplete) {
    const overlay = document.getElementById('preloader-3d');
    const mount = document.getElementById('preloader-3d-canvas');
    const counterEl = document.getElementById('preloader-3d-counter');
    const barEl = document.getElementById('preloader-3d-bar');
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
    let rafId = null;

    // 1. Lightweight Three.js Scene for Extruded 3D Monogram "T"
    const w = mount.clientWidth || 320;
    const h = mount.clientHeight || 320;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(40, w / h, 0.1, 50);
    camera.position.set(0, 0, 6.2);

    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(w, h);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.2;
    mount.appendChild(renderer.domElement);

    // Lighting
    const ambient = new THREE.AmbientLight(0xebebd8, 1.0);
    scene.add(ambient);

    const rimLight = new THREE.DirectionalLight(0x9ba685, 1.4);
    rimLight.position.set(-4, 4, 4);
    scene.add(rimLight);

    // Sweeping specular flash light
    const sweepLight = new THREE.PointLight(0xffffff, 28, 18);
    sweepLight.position.set(-5, 2, 3.2);
    scene.add(sweepLight);

    // 2. Extruded 3D Geometric "T" Logo Shape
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
        depth: 0.36,
        bevelEnabled: true,
        bevelSegments: 5,
        steps: 1,
        bevelSize: 0.06,
        bevelThickness: 0.06,
    });
    extrudeGeo.center();

    const logoMat = new THREE.MeshPhysicalMaterial({
        color: 0xebebd8,
        emissive: 0x637544,
        emissiveIntensity: 0.18,
        metalness: 0.62,
        roughness: 0.18,
        clearcoat: 1.0,
        clearcoatRoughness: 0.08,
    });
    const logoMesh = new THREE.Mesh(extrudeGeo, logoMat);
    logoGroup.add(logoMesh);

    // Outer beveled architectural frame ring around the 3D "T"
    const ringGeo = new THREE.TorusGeometry(1.75, 0.055, 20, 64);
    const ringMat = new THREE.MeshPhysicalMaterial({
        color: 0x9ba685,
        metalness: 0.75,
        roughness: 0.2,
        clearcoat: 0.9,
    });
    const ringMesh = new THREE.Mesh(ringGeo, ringMat);
    logoGroup.add(ringMesh);

    // Tiny sunlit sparkle dust particles
    const sparkCount = 48;
    const sparkPos = new Float32Array(sparkCount * 3);
    for (let i = 0; i < sparkCount; i++) {
        const angle = (i / sparkCount) * Math.PI * 2;
        const rad = 1.9 + Math.random() * 1.1;
        sparkPos[i * 3] = Math.cos(angle) * rad;
        sparkPos[i * 3 + 1] = Math.sin(angle) * rad;
        sparkPos[i * 3 + 2] = (Math.random() - 0.5) * 1.5;
    }
    const sparkGeo = new THREE.BufferGeometry();
    sparkGeo.setAttribute('position', new THREE.BufferAttribute(sparkPos, 3));
    const sparkMat = new THREE.PointsMaterial({
        color: 0xebebd8,
        size: 0.075,
        transparent: true,
        opacity: 0.85,
    });
    const sparks = new THREE.Points(sparkGeo, sparkMat);
    logoGroup.add(sparks);

    // Initial hidden pop-up pose
    logoGroup.scale.set(0.01, 0.01, 0.01);
    logoGroup.position.z = -3.2;
    logoGroup.rotation.set(0.35, -Math.PI * 1.35, -0.15);

    const cleanup = () => {
        if (rafId !== null) cancelAnimationFrame(rafId);
        extrudeGeo.dispose();
        logoMat.dispose();
        ringGeo.dispose();
        ringMat.dispose();
        sparkGeo.dispose();
        sparkMat.dispose();
        renderer.dispose();
        if (overlay.parentNode) overlay.remove();
    };

    const finishPreloader = () => {
        if (finished) return;
        finished = true;
        cleanup();
        if (typeof onComplete === 'function') onComplete();
    };

    // Allow instant skip on click or ESC
    overlay.addEventListener('click', finishPreloader, { once: true });
    const onKey = (e) => {
        if (e.key === 'Escape') {
            window.removeEventListener('keydown', onKey);
            finishPreloader();
        }
    };
    window.addEventListener('keydown', onKey);

    // Render loop
    const clock = new THREE.Clock();
    const renderLoop = () => {
        if (finished) return;
        rafId = requestAnimationFrame(renderLoop);
        const t = clock.getElapsedTime();
        ringMesh.rotation.z = t * 0.7;
        sparks.rotation.z = -t * 0.45;
        renderer.render(scene, camera);
    };
    renderLoop();

    // 3. Master GSAP Choreography: Pop-Up -> Counter 0..100 -> Specular Sweep -> Radiant Light Flash!
    const progressObj = { val: 0 };
    const tl = gsap.timeline({
        onComplete: () => {
            window.removeEventListener('keydown', onKey);
            finishPreloader();
        },
    });

    // Step A: 3D Logo elastic Pop-Up & spin into view
    tl.to(
        logoGroup.scale,
        { x: 1, y: 1, z: 1, duration: 0.85, ease: 'back.out(1.75)' },
        0
    )
        .to(
            logoGroup.position,
            { z: 0, duration: 0.85, ease: 'expo.out' },
            0
        )
        .to(
            logoGroup.rotation,
            { x: 0.06, y: 0, z: 0, duration: 1.05, ease: 'expo.out' },
            0
        )
        .to(
            progressObj,
            {
                val: 100,
                duration: 1.25,
                ease: 'power2.out',
                onUpdate: () => {
                    const pct = Math.round(progressObj.val);
                    if (counterEl) counterEl.textContent = `${pct}%`;
                    if (barEl) barEl.style.width = `${pct}%`;
                },
            },
            0.05
        );

    // Step B: Specular Light Sweep across the 3D beveled "T" face
    tl.to(
        sweepLight.position,
        { x: 5.5, y: -1.5, duration: 0.5, ease: 'power2.inOut' },
        1.0
    ).to(
        logoMat,
        { emissiveIntensity: 0.95, duration: 0.3, ease: 'power2.in' },
        1.15
    );

    // Step C: Diagonal light glint + Radiant Light Burst Flash!
    if (sweepEl) {
        tl.fromTo(
            sweepEl,
            { xPercent: -130, opacity: 0 },
            { xPercent: 140, opacity: 0.95, duration: 0.55, ease: 'power2.inOut' },
            1.1
        );
    }

    if (flashEl) {
        tl.to(
            flashEl,
            {
                opacity: 1,
                scale: 1.35,
                duration: 0.34,
                ease: 'power3.in',
            },
            1.35
        );
    }

    // Step D: Logo bursts forward + Light Flash fades away revealing the 3D Sticker Board
    tl.to(
        logoGroup.scale,
        { x: 1.45, y: 1.45, z: 1.45, duration: 0.35, ease: 'power2.in' },
        1.35
    ).to(
        overlay,
        {
            opacity: 0,
            duration: 0.45,
            ease: 'power2.out',
        },
        1.65
    );
}
