import * as THREE from 'three';

// The homepage's existing 30fps motion loop drives this independent WebGL scene.
// Canvas 2D remains visible until the first successful Three.js render.
const hero = document.querySelector('.pz-hero-reference');
const visual = hero?.querySelector('.pz-hero-reference-visual');

function initThree() {
    if (!hero || !visual) return;
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'low-power' });
    } catch {
        return;
    }
    renderer.domElement.className = 'pz-three-canvas';
    renderer.domElement.setAttribute('aria-hidden', 'true');
    renderer.setClearColor(0x000000, 0);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.25));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.25;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 50);
    camera.position.z = 6.4;
    const sculpture = new THREE.Group();
    scene.add(sculpture);
    scene.add(new THREE.HemisphereLight(0xc5d5ff, 0x27183d, 1.65));
    const blue = new THREE.PointLight(0x65b7ff, 22, 12, 2);
    blue.position.set(-3, 2.3, 3.5);
    scene.add(blue);
    const warm = new THREE.PointLight(0xffa16d, 18, 12, 2);
    warm.position.set(3, -1.2, 2.8);
    scene.add(warm);

    // A genuinely three-dimensional faceted core and connected wireframe.
    const coreGeometry = new THREE.IcosahedronGeometry(1.12, 1);
    const core = new THREE.Mesh(coreGeometry, new THREE.MeshStandardMaterial({
        color: 0x292747, metalness: .45, roughness: .34,
        flatShading: true, transparent: true, opacity: .78,
    }));
    const wireGeometry = new THREE.WireframeGeometry(coreGeometry);
    const positions = wireGeometry.attributes.position;
    const wireColors = [];
    const cool = new THREE.Color(0x65b7ff);
    const gold = new THREE.Color(0xffaa76);
    const lilac = new THREE.Color(0xa99aff);
    const temp = new THREE.Color();
    for (let i = 0; i < positions.count; i++) {
        const f = THREE.MathUtils.clamp((positions.getY(i) + 1.12) / 2.24, 0, 1);
        if (f < .5) temp.copy(cool).lerp(lilac, f * 2);
        else temp.copy(lilac).lerp(gold, (f - .5) * 2);
        wireColors.push(temp.r, temp.g, temp.b);
    }
    wireGeometry.setAttribute('color', new THREE.Float32BufferAttribute(wireColors, 3));
    const wire = new THREE.LineSegments(wireGeometry, new THREE.LineBasicMaterial({
        vertexColors: true, transparent: true, opacity: .88, toneMapped: false,
        blending: THREE.AdditiveBlending, depthWrite: false,
    }));
    wire.scale.setScalar(1.005);
    const body = new THREE.Group();
    body.add(core, wire);
    sculpture.add(body);

    // Three spatially tilted orbital paths; each has a luminous moving satellite.
    const orbits = [
        { radius: 1.43, color: 0x65b7ff, tilt: [.95, .25, -.22], speed: .61 },
        { radius: 1.65, color: 0xa99aff, tilt: [.48, .95, .8], speed: -.43 },
        { radius: 1.81, color: 0xffa16d, tilt: [1.18, -.38, -.55], speed: .35 },
    ].map((config, i) => {
        const group = new THREE.Group();
        group.rotation.set(...config.tilt);
        const ring = new THREE.Mesh(new THREE.TorusGeometry(config.radius, .008, 6, 96),
            new THREE.MeshBasicMaterial({color: config.color, transparent: true, opacity: .66, toneMapped: false}));
        const satellite = new THREE.Mesh(new THREE.SphereGeometry(.048, 12, 8),
            new THREE.MeshBasicMaterial({color: config.color, toneMapped: false}));
        group.add(ring, satellite);
        sculpture.add(group);
        return {group, satellite, ...config, phase: i * 2.1};
    });

    // Soft, depth-attenuated point sprites form a real 3D particle field.
    const texCanvas = document.createElement('canvas');
    texCanvas.width = texCanvas.height = 32;
    const ctx = texCanvas.getContext('2d');
    let pointMap = null;
    if (ctx) {
        const glow = ctx.createRadialGradient(16, 16, 0, 16, 16, 16);
        glow.addColorStop(0, '#fff');
        glow.addColorStop(.23, '#ffffffbb');
        glow.addColorStop(1, '#ffffff00');
        ctx.fillStyle = glow;
        ctx.fillRect(0, 0, 32, 32);
        pointMap = new THREE.CanvasTexture(texCanvas);
    }
    const coords = [], colors = [];
    const palette = [cool, lilac, gold];
    for (let i = 0; i < 160; i++) {
        const a = i * 2.399963;
        const radius = 2.0 + (Math.sin(i * 12.9898) * .5 + .5) * 2.3;
        coords.push(Math.cos(a) * radius, Math.sin(a) * radius * .65, Math.sin(i * 3.13) * 2.2);
        const color = palette[i % 3];
        colors.push(color.r, color.g, color.b);
    }
    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(coords, 3));
    geometry.setAttribute('color', new THREE.Float32BufferAttribute(colors, 3));
    const points = new THREE.Points(geometry, new THREE.PointsMaterial({
        size: .065, map: pointMap, vertexColors: true, transparent: true, opacity: .72,
        depthWrite: false, blending: THREE.AdditiveBlending, toneMapped: false,
    }));
    scene.add(points);

    let ready = false;
    let failed = false;
    let current = { time: 0, x: 0, y: 0 };
    let observer;
    const lose = () => {
        ready = false;
        hero.classList.remove('pz-three-ready');
    };
    function fail() {
        if (failed) return;
        failed = true;
        lose();
        hero.removeEventListener('pz:hero-frame', onFrame);
        observer?.disconnect();
        window.removeEventListener('resize', resize);
        scene.traverse(object => {
            object.geometry?.dispose();
            if (object.material) object.material.dispose();
        });
        pointMap?.dispose();
        renderer.dispose();
        renderer.domElement.remove();
    }
    function render(state = current) {
        if (failed || renderer.getContext().isContextLost()) return;
        current = state;
        try {
            const { time, x, y } = state;
            sculpture.rotation.x = -.12 + y * .2;
            sculpture.rotation.y = x * .28;
            body.rotation.set(time * .19, time * .37, time * .11);
            body.scale.setScalar(1 + Math.sin(time * 1.5) * .035);
            points.rotation.z = time * .023;
            points.rotation.y = time * .035;
            orbits.forEach(orbit => {
                const angle = time * orbit.speed + orbit.phase;
                orbit.satellite.position.set(Math.cos(angle) * orbit.radius, Math.sin(angle) * orbit.radius, 0);
            });
            renderer.render(scene, camera);
            if (!ready) {
                ready = true;
                hero.classList.add('pz-three-ready');
            }
        } catch {
            fail();
        }
    }
    function onFrame(event) { render(event.detail); }
    function resize() {
        if (failed) return;
        const {width, height} = visual.getBoundingClientRect();
        if (!width || !height) return;
        camera.aspect = width / height;
        camera.position.z = Math.max(6.4, 6.4 / camera.aspect);
        camera.updateProjectionMatrix();
        renderer.setSize(width, height, false);
        render();
    }
    renderer.domElement.addEventListener('webglcontextlost', event => {
        event.preventDefault();
        lose();
    });
    renderer.domElement.addEventListener('webglcontextrestored', () => resize());
    visual.appendChild(renderer.domElement);
    hero.addEventListener('pz:hero-frame', onFrame);
    if ('ResizeObserver' in window) {
        observer = new ResizeObserver(resize);
        observer.observe(visual);
    } else {
        window.addEventListener('resize', resize, {passive: true});
    }
    window.addEventListener('pagehide', event => { if (!event.persisted) fail(); });
    resize();
}

initThree();
