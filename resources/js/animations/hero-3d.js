import * as THREE from 'three';
import { prefersReducedMotion } from './smooth-scroll.js';

let renderer = null;
let scene = null;
let camera = null;
let meshGroup = null;
let rafId = null;
let resizeObserver = null;
let visibilityObserver = null;
let mouseMoveHandler = null;
let isVisible = true;
let activeContainer = null;

const pointer = {
    targetX: 0,
    targetY: 0,
    currentX: 0,
    currentY: 0,
};

/**
 * Check whether WebGL is supported in the current browser.
 */
function hasWebGLSupport() {
    try {
        const canvas = document.createElement('canvas');
        return !!(
            window.WebGLRenderingContext &&
            (canvas.getContext('webgl2') || canvas.getContext('webgl'))
        );
    } catch {
        return false;
    }
}

/**
 * Initialize lightweight interactive Three.js Hero 3D scene.
 * Automatically mounts inside [data-hero-3d] if present on the page.
 */
export function initHero3D(selector = '[data-hero-3d]') {
    disposeHero3D();

    const container = document.querySelector(selector);
    if (!container) return null;

    if (prefersReducedMotion() || !hasWebGLSupport()) {
        container.dataset.hero3dState = 'disabled';
        return null;
    }

    activeContainer = container;
    const width = container.clientWidth || window.innerWidth;
    const height = container.clientHeight || 520;
    const isMobile = window.innerWidth < 768;

    scene = new THREE.Scene();

    camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
    camera.position.set(0, 0, isMobile ? 6.2 : 5.2);

    renderer = new THREE.WebGLRenderer({
        alpha: true,
        antialias: !isMobile,
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1.5 : 2));
    renderer.setSize(width, height);
    renderer.setClearColor(0x000000, 0);

    container.innerHTML = '';
    container.appendChild(renderer.domElement);
    container.dataset.hero3dState = 'active';

    // Lighting setup (lightweight, high visual depth)
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.75);
    scene.add(ambientLight);

    const keyLight = new THREE.PointLight(0xff4d2d, 18, 25);
    keyLight.position.set(4, 3, 5);
    scene.add(keyLight);

    const rimLight = new THREE.PointLight(0x3b82f6, 14, 25);
    rimLight.position.set(-4, -3, 3);
    scene.add(rimLight);

    // Core 3D geometry group (Abstract Iridescent TorusKnot + Outer Wireframe Icosahedron)
    meshGroup = new THREE.Group();

    const knotGeometry = new THREE.TorusKnotGeometry(
        1.15,
        0.34,
        isMobile ? 96 : 160,
        isMobile ? 16 : 28
    );
    const knotMaterial = new THREE.MeshPhysicalMaterial({
        color: 0x18181b,
        emissive: 0x1e1b4b,
        emissiveIntensity: 0.35,
        metalness: 0.85,
        roughness: 0.18,
        iridescence: 0.9,
        iridescenceIOR: 1.35,
        clearcoat: 1.0,
        clearcoatRoughness: 0.12,
    });
    const knotMesh = new THREE.Mesh(knotGeometry, knotMaterial);
    meshGroup.add(knotMesh);

    const cageGeometry = new THREE.IcosahedronGeometry(2.1, 1);
    const cageMaterial = new THREE.MeshBasicMaterial({
        color: 0xff4d2d,
        wireframe: true,
        transparent: true,
        opacity: 0.14,
    });
    const cageMesh = new THREE.Mesh(cageGeometry, cageMaterial);
    meshGroup.add(cageMesh);

    // Subtle ambient starfield particles around the 3D sculpture
    const particleCount = isMobile ? 60 : 130;
    const particlePositions = new Float32Array(particleCount * 3);
    for (let i = 0; i < particleCount; i++) {
        particlePositions[i * 3] = (Math.random() - 0.5) * 9.5;
        particlePositions[i * 3 + 1] = (Math.random() - 0.5) * 7.5;
        particlePositions[i * 3 + 2] = (Math.random() - 0.5) * 5.0;
    }
    const particleGeometry = new THREE.BufferGeometry();
    particleGeometry.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));
    const particleMaterial = new THREE.PointsMaterial({
        color: 0xff7a5c,
        size: isMobile ? 0.035 : 0.04,
        transparent: true,
        opacity: 0.45,
    });
    const particles = new THREE.Points(particleGeometry, particleMaterial);
    scene.add(particles);

    scene.add(meshGroup);

    // Mouse parallax listener
    mouseMoveHandler = (e) => {
        pointer.targetX = (e.clientX / window.innerWidth) * 2 - 1;
        pointer.targetY = -(e.clientY / window.innerHeight) * 2 + 1;
    };
    window.addEventListener('pointermove', mouseMoveHandler, { passive: true });

    // Responsive resizing
    resizeObserver = new ResizeObserver((entries) => {
        if (!renderer || !camera) return;
        for (const entry of entries) {
            const w = entry.contentRect.width;
            const h = entry.contentRect.height;
            if (w > 0 && h > 0) {
                camera.aspect = w / h;
                camera.updateProjectionMatrix();
                renderer.setSize(w, h);
            }
        }
    });
    resizeObserver.observe(container);

    // Pause rendering when hero canvas is out of viewport (saves GPU/battery)
    isVisible = true;
    if ('IntersectionObserver' in window) {
        visibilityObserver = new IntersectionObserver(
            (entries) => {
                isVisible = entries[0]?.isIntersecting ?? true;
            },
            { threshold: 0.05 }
        );
        visibilityObserver.observe(container);
    }

    const clock = new THREE.Clock();

    const animate = () => {
        rafId = requestAnimationFrame(animate);
        if (!isVisible || !renderer || !scene || !camera || !meshGroup) return;

        const elapsed = clock.getElapsedTime();

        // Smooth lerp toward pointer coordinates
        pointer.currentX += (pointer.targetX - pointer.currentX) * 0.06;
        pointer.currentY += (pointer.targetY - pointer.currentY) * 0.06;

        // Subtle scroll influence
        const scrollRatio = Math.min(window.scrollY / Math.max(window.innerHeight, 1), 1.5);

        knotMesh.rotation.x = elapsed * 0.22 + pointer.currentY * 0.45 + scrollRatio * 0.6;
        knotMesh.rotation.y = elapsed * 0.3 + pointer.currentX * 0.55;

        cageMesh.rotation.x = -elapsed * 0.08 - pointer.currentY * 0.2;
        cageMesh.rotation.y = -elapsed * 0.12 - pointer.currentX * 0.25;

        meshGroup.position.y = Math.sin(elapsed * 0.9) * 0.12 - scrollRatio * 0.35;

        renderer.render(scene, camera);
    };

    animate();

    return { renderer, scene, camera, meshGroup };
}

/**
 * Completely dispose Three.js scene, geometries, materials, and WebGL context.
 * Essential for zero memory leaks across Swup page transitions.
 */
export function disposeHero3D() {
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
    }

    if (mouseMoveHandler) {
        window.removeEventListener('pointermove', mouseMoveHandler);
        mouseMoveHandler = null;
    }

    if (resizeObserver) {
        resizeObserver.disconnect();
        resizeObserver = null;
    }

    if (visibilityObserver) {
        visibilityObserver.disconnect();
        visibilityObserver = null;
    }

    if (scene) {
        scene.traverse((obj) => {
            if (obj.geometry) {
                obj.geometry.dispose();
            }
            if (obj.material) {
                if (Array.isArray(obj.material)) {
                    obj.material.forEach((m) => m.dispose());
                } else {
                    obj.material.dispose();
                }
            }
        });
        scene = null;
    }

    if (renderer) {
        renderer.dispose();
        if (renderer.domElement && renderer.domElement.parentNode) {
            renderer.domElement.parentNode.removeChild(renderer.domElement);
        }
        renderer = null;
    }

    camera = null;
    meshGroup = null;
    activeContainer = null;
}
