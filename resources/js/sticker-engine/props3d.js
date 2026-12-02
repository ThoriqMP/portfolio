import * as THREE from 'three';

/**
 * Procedural 3D Desk Props (MacBook, Smartphone, Game Controller)
 * Lightweight, zero external GLB downloads, crisp 60fps, styled to match
 * the Artisanal Woven Straw & Botanical Earth palette (#455230, #637544, #9BA685, #455230, #EBEBD8, #637544).
 */

function createMacBookScreenTexture() {
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 320;
    const ctx = c.getContext('2d');

    // Deep midnight editor screen
    ctx.fillStyle = '#455230';
    ctx.fillRect(0, 0, 512, 320);

    // Top window dots
    ['#637544', '#9BA685', '#637544'].forEach((col, i) => {
        ctx.beginPath();
        ctx.arc(24 + i * 18, 22, 5, 0, Math.PI * 2);
        ctx.fillStyle = col;
        ctx.fill();
    });

    // Stylized code syntax bars
    const rows = [
        [80, 140, '#637544'],
        [110, 90, '#9BA685'],
        [160, 110, '#EBEBD8'],
        [60, 180, '#9BA685'],
        [130, 120, '#637544'],
        [95, 160, '#EBEBD8'],
        [140, 80, '#637544'],
        [110, 190, '#9BA685'],
    ];
    rows.forEach(([w1, w2, col], idx) => {
        const y = 58 + idx * 28;
        ctx.fillStyle = col;
        ctx.fillRect(30, y, w1, 10);
        ctx.fillStyle = 'rgba(255,241,228,0.28)';
        ctx.fillRect(38 + w1, y, w2, 10);
    });

    const tex = new THREE.CanvasTexture(c);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

function createPhoneScreenTexture() {
    const c = document.createElement('canvas');
    c.width = 256;
    c.height = 512;
    const ctx = c.getContext('2d');

    // Warm parchment mobile UI
    ctx.fillStyle = '#455230';
    ctx.fillRect(0, 0, 256, 512);

    // Dynamic island pill
    ctx.fillStyle = '#070A10';
    ctx.fillRect(88, 18, 80, 18);

    // App hero card
    ctx.fillStyle = '#637544';
    ctx.fillRect(22, 60, 212, 130);
    ctx.fillStyle = '#EBEBD8';
    ctx.fillRect(36, 82, 110, 16);
    ctx.fillStyle = '#EBEBD8';
    ctx.fillRect(36, 110, 150, 10);
    ctx.fillRect(36, 130, 120, 10);

    // Two grid cards
    ctx.fillStyle = '#455230';
    ctx.fillRect(22, 210, 98, 120);
    ctx.fillStyle = '#637544';
    ctx.fillRect(136, 210, 98, 120);

    // Bottom widget
    ctx.fillStyle = '#9BA685';
    ctx.fillRect(22, 350, 212, 120);

    const tex = new THREE.CanvasTexture(c);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

/**
 * 1. Stylized 3D MacBook Pro
 */
function buildMacBook() {
    const group = new THREE.Group();

    const bodyMat = new THREE.MeshPhysicalMaterial({
        color: 0xd9d5c5,
        metalness: 0.72,
        roughness: 0.25,
        clearcoat: 0.4,
    });
    const darkMat = new THREE.MeshStandardMaterial({
        color: 0x455230,
        roughness: 0.5,
        metalness: 0.2,
    });
    const screenMat = new THREE.MeshBasicMaterial({
        map: createMacBookScreenTexture(),
    });

    // Base chassis
    const base = new THREE.Mesh(new THREE.BoxGeometry(2.5, 0.1, 1.7), bodyMat);
    group.add(base);

    // Recessed keyboard deck
    const keyboard = new THREE.Mesh(new THREE.BoxGeometry(2.15, 0.02, 0.85), darkMat);
    keyboard.position.set(0, 0.055, -0.15);
    group.add(keyboard);

    // Trackpad
    const trackpad = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.015, 0.48), new THREE.MeshStandardMaterial({ color: 0xc2beae, metalness: 0.5, roughness: 0.3 }));
    trackpad.position.set(0, 0.052, 0.52);
    group.add(trackpad);

    // Hinged Display Lid
    const lidPivot = new THREE.Group();
    lidPivot.position.set(0, 0.05, -0.82);
    lidPivot.rotation.x = -0.32;

    const lidBack = new THREE.Mesh(new THREE.BoxGeometry(2.5, 1.62, 0.07), bodyMat);
    lidBack.position.set(0, 0.81, 0);
    lidPivot.add(lidBack);

    const bezel = new THREE.Mesh(new THREE.PlaneGeometry(2.38, 1.5), darkMat);
    bezel.position.set(0, 0.81, 0.038);
    lidPivot.add(bezel);

    const screen = new THREE.Mesh(new THREE.PlaneGeometry(2.24, 1.36), screenMat);
    screen.position.set(0, 0.82, 0.042);
    lidPivot.add(screen);

    group.add(lidPivot);
    return group;
}

/**
 * 2. Stylized 3D Smartphone
 */
function buildSmartphone() {
    const group = new THREE.Group();

    const frameMat = new THREE.MeshPhysicalMaterial({
        color: 0x637544,
        metalness: 0.78,
        roughness: 0.22,
        clearcoat: 0.8,
    });
    const backMat = new THREE.MeshPhysicalMaterial({
        color: 0x455230,
        roughness: 0.3,
        metalness: 0.2,
        clearcoat: 0.6,
    });
    const screenMat = new THREE.MeshBasicMaterial({
        map: createPhoneScreenTexture(),
    });

    // Main body
    const body = new THREE.Mesh(new THREE.BoxGeometry(0.95, 1.92, 0.11), frameMat);
    group.add(body);

    // Front screen
    const screen = new THREE.Mesh(new THREE.PlaneGeometry(0.86, 1.82), screenMat);
    screen.position.z = 0.058;
    group.add(screen);

    // Back plate + triple camera island
    const back = new THREE.Mesh(new THREE.PlaneGeometry(0.88, 1.84), backMat);
    back.rotation.y = Math.PI;
    back.position.z = -0.058;
    group.add(back);

    const camBump = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.36, 0.04), frameMat);
    camBump.position.set(0.2, 0.62, -0.075);
    group.add(camBump);

    return group;
}

/**
 * 3. Stylized 3D Game Controller
 */
function buildGameController() {
    const group = new THREE.Group();

    const shellMat = new THREE.MeshPhysicalMaterial({
        color: 0x455230,
        roughness: 0.38,
        metalness: 0.12,
        clearcoat: 0.45,
    });
    const accentMat = new THREE.MeshStandardMaterial({
        color: 0x637544,
        roughness: 0.45,
    });
    const brassMat = new THREE.MeshStandardMaterial({
        color: 0x637544,
        metalness: 0.65,
        roughness: 0.28,
    });
    const ivoryMat = new THREE.MeshStandardMaterial({
        color: 0xebebd8,
        roughness: 0.3,
    });

    // Center console body
    const center = new THREE.Mesh(new THREE.BoxGeometry(1.55, 0.85, 0.36), shellMat);
    group.add(center);

    // Left & Right Ergonomic Grips (angled capsules/cylinders)
    const gripGeo = new THREE.CylinderGeometry(0.32, 0.24, 1.15, 20);
    const leftGrip = new THREE.Mesh(gripGeo, shellMat);
    leftGrip.position.set(-0.78, -0.35, 0);
    leftGrip.rotation.z = -0.34;
    group.add(leftGrip);

    const rightGrip = new THREE.Mesh(gripGeo, shellMat);
    rightGrip.position.set(0.78, -0.35, 0);
    rightGrip.rotation.z = 0.34;
    group.add(rightGrip);

    // Shoulder bumpers
    const bumperGeo = new THREE.BoxGeometry(0.46, 0.14, 0.28);
    const lb = new THREE.Mesh(bumperGeo, accentMat);
    lb.position.set(-0.52, 0.46, 0);
    const rb = new THREE.Mesh(bumperGeo, accentMat);
    rb.position.set(0.52, 0.46, 0);
    group.add(lb, rb);

    // D-Pad (Left)
    const dpadH = new THREE.Mesh(new THREE.BoxGeometry(0.34, 0.11, 0.08), ivoryMat);
    dpadH.position.set(-0.48, 0.1, 0.2);
    const dpadV = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.34, 0.08), ivoryMat);
    dpadV.position.set(-0.48, 0.1, 0.2);
    group.add(dpadH, dpadV);

    // Twin Analog Sticks
    const stickGeo = new THREE.CylinderGeometry(0.14, 0.12, 0.14, 20);
    const stickL = new THREE.Mesh(stickGeo, brassMat);
    stickL.rotation.x = Math.PI / 2;
    stickL.position.set(-0.24, -0.18, 0.22);
    const stickR = new THREE.Mesh(stickGeo, brassMat);
    stickR.rotation.x = Math.PI / 2;
    stickR.position.set(0.24, -0.18, 0.22);
    group.add(stickL, stickR);

    // ABXY Face Buttons (Right)
    const btnGeo = new THREE.CylinderGeometry(0.065, 0.065, 0.07, 16);
    const btnOffsets = [
        [0.48, 0.24, brassMat],
        [0.48, -0.02, ivoryMat],
        [0.35, 0.11, new THREE.MeshStandardMaterial({ color: 0x9ba685 })],
        [0.61, 0.11, accentMat],
    ];
    btnOffsets.forEach(([bx, by, mat]) => {
        const b = new THREE.Mesh(btnGeo, mat);
        b.rotation.x = Math.PI / 2;
        b.position.set(bx, by, 0.21);
        group.add(b);
    });

    return group;
}

/**
 * Mount all 3 background 3D desk props into the Three.js scene.
 */
export function createBackgroundProps(scene, isMobile) {
    const propsGroup = new THREE.Group();
    scene.add(propsGroup);

    const macbook = buildMacBook();
    macbook.position.set(isMobile ? -2.2 : -5.6, isMobile ? 3.5 : 2.1, -2.6);
    macbook.rotation.set(0.32, 0.45, -0.12);
    macbook.scale.setScalar(isMobile ? 0.72 : 1.05);
    propsGroup.add(macbook);

    const smartphone = buildSmartphone();
    smartphone.position.set(isMobile ? 2.4 : 5.7, isMobile ? -3.1 : -1.9, -2.2);
    smartphone.rotation.set(-0.18, -0.42, 0.22);
    smartphone.scale.setScalar(isMobile ? 0.8 : 1.05);
    propsGroup.add(smartphone);

    const controller = buildGameController();
    controller.position.set(isMobile ? -2.1 : -5.3, isMobile ? -3.4 : -2.3, -2.3);
    controller.rotation.set(0.24, 0.36, 0.18);
    controller.scale.setScalar(isMobile ? 0.75 : 1.02);
    propsGroup.add(controller);

    const propList = [
        { id: 'prop-macbook', mesh: macbook, baseY: macbook.position.y, baseZ: macbook.position.z, baseRotY: macbook.rotation.y, phase: 0.4, speed: 0.65, isDragging: false },
        { id: 'prop-smartphone', mesh: smartphone, baseY: smartphone.position.y, baseZ: smartphone.position.z, baseRotY: smartphone.rotation.y, phase: 2.1, speed: 0.8, isDragging: false },
        { id: 'prop-controller', mesh: controller, baseY: controller.position.y, baseZ: controller.position.z, baseRotY: controller.rotation.y, phase: 4.2, speed: 0.72, isDragging: false },
    ];

    // Tag all child meshes of each 3D prop so raycaster can pick & drag them
    const propHitTargets = [];
    propList.forEach((p, idx) => {
        p.mesh.traverse((child) => {
            if (child.isMesh) {
                child.userData.propIndex = idx;
                propHitTargets.push(child);
            }
        });
    });

    return {
        propsGroup,
        propList,
        propHitTargets,
        update(elapsed, smoothPointer) {
            propList.forEach((p) => {
                if (p.isDragging) return;
                p.mesh.position.y = p.baseY + Math.sin(elapsed * p.speed + p.phase) * 0.14;
                p.mesh.rotation.y = p.baseRotY + Math.sin(elapsed * 0.4 + p.phase) * 0.12 + smoothPointer.x * 0.18;
            });
        },
        dispose() {
            propsGroup.traverse((obj) => {
                if (obj.geometry) obj.geometry.dispose();
                if (obj.material) {
                    const mats = Array.isArray(obj.material) ? obj.material : [obj.material];
                    mats.forEach((m) => {
                        if (m.map) m.map.dispose();
                        m.dispose();
                    });
                }
            });
            scene.remove(propsGroup);
        },
    };
}
