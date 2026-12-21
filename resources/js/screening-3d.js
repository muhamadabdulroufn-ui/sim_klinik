import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/examples/jsm/loaders/DRACOLoader.js';
import { MeshoptDecoder } from 'three/examples/jsm/libs/meshopt_decoder.module.js';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
import { gsap } from 'gsap';

let scene, camera, renderer, controls;
let hospitalGroup = null;
let interiorGroup = null;
let doctorPivot = null;
let mixer = null;
const actions = {};
let activeAction = null;
let ambientNpcsInitialized = false;
const npcMixers = [];
const npcPatrols = [];

// Dedicated Pop-up 3D Document Stage (above backdrop-blur)
let docScene, docCamera, docRenderer, docControls;
let documentGroup = null;
let docSheetMesh = null;

let targetCamPos = new THREE.Vector3(15.5, 11.5, 25.5);
let targetLookAt = new THREE.Vector3(-0.5, 2.2, 0.5);
let isTransitioning = false;
let currentStage = 'GREETING';
let activeDoctorPos = new THREE.Vector3(-5.60, 0.40, 10.38);

// Smooth spline walking state (zero per-frame raycasting)
let walkState = {
    active: false,
    curve: null,
    progress: 0,
    totalLength: 1,
    speed: 2.8,
    camMode: 'INTERIOR',
    nextStage: 'EXAMINATION',
    onArrived: null,
    loop: false,
};

const groundRaycaster = new THREE.Raycaster();
const downDir = new THREE.Vector3(0, -1, 0);

function getSurfaceY(x, z, targetGroup, fallbackY = 0.35, maxStartY = 1.2) {
    if (!targetGroup) return fallbackY;
    groundRaycaster.set(new THREE.Vector3(x, maxStartY, z), downDir);
    const hits = groundRaycaster.intersectObject(targetGroup, true);
    for (const hit of hits) {
        if (hit.point.y >= 0.02 && hit.point.y <= maxStartY - 0.08) {
            return hit.point.y + 0.015;
        }
    }
    return fallbackY;
}

function snapAngleDelta(current, target) {
    let diff = target - current;
    while (diff > Math.PI) diff -= Math.PI * 2;
    while (diff < -Math.PI) diff += Math.PI * 2;
    return diff;
}

const STAGE_CONFIG = {
    OVERVIEW: {
        sceneMode: 'HOSPITAL',
        cam: new THREE.Vector3(18.5, 14.5, 27.5),
        look: new THREE.Vector3(0, 2.2, 0),
        doctorPos: new THREE.Vector3(-5.60, 0.40, 10.38),
        doctorScale: 0.78,
        doctorRotY: 0.35,
        anim: 'idle',
    },
    GREETING: {
        sceneMode: 'HOSPITAL',
        cam: new THREE.Vector3(15.5, 11.5, 25.5),
        look: new THREE.Vector3(-0.5, 2.2, 0.5),
        doctorPos: new THREE.Vector3(-5.60, 0.40, 10.38),
        doctorScale: 0.78,
        doctorRotY: 0.35,
        anim: 'wave',
    },
    REGISTRATION: {
        sceneMode: 'INTERIOR',
        cam: new THREE.Vector3(-5.2, 5.4, 2.6),
        look: new THREE.Vector3(-1.72, 0.5, -2.50),
        doctorPos: new THREE.Vector3(-1.72, 0.25, -2.50),
        doctorScale: 0.62,
        doctorRotY: -0.35,
        anim: 'idle',
    },
    EXAMINATION: {
        sceneMode: 'INTERIOR',
        cam: new THREE.Vector3(8.5, 5.8, 0.8),
        look: new THREE.Vector3(4.92, 0.5, -4.10),
        doctorPos: new THREE.Vector3(4.92, 0.25, -4.10),
        doctorScale: 0.62,
        doctorRotY: 0.35,
        anim: 'idle',
    },
    RESULT_DOCUMENT: {
        sceneMode: 'INTERIOR',
        cam: new THREE.Vector3(7.5, 7.2, 7.5),
        look: new THREE.Vector3(0, 0.5, 0),
        doctorPos: new THREE.Vector3(4.92, 0.25, -4.10),
        doctorScale: 0.62,
        doctorRotY: 0.35,
        anim: 'wave',
    },
};

function emitProgress(percent, label) {
    window.dispatchEvent(new CustomEvent('screening3d:progress', { detail: { percent, label } }));
}

function fadeToAction(name, duration = 0.35) {
    const nextAction = actions[name];
    if (!nextAction || activeAction === nextAction) return;

    if (activeAction) {
        activeAction.fadeOut(duration);
    }
    nextAction
        .reset()
        .setEffectiveTimeScale(1)
        .setEffectiveWeight(1)
        .fadeIn(duration)
        .play();
    activeAction = nextAction;
}

function fixMaterials(root, maxAniso = 8) {
    root.traverse((child) => {
        if (!child.isMesh) return;
        child.castShadow = true;
        child.receiveShadow = true;
        if (child.material) {
            const mats = Array.isArray(child.material) ? child.material : [child.material];
            mats.forEach((mat) => {
                if (mat.metalness !== undefined) mat.metalness = Math.min(mat.metalness, 0.15);
                if (mat.roughness !== undefined) mat.roughness = Math.max(mat.roughness, 0.52);
                ['map', 'normalMap', 'roughnessMap', 'metalnessMap'].forEach((texKey) => {
                    if (mat[texKey]) {
                        mat[texKey].anisotropy = maxAniso;
                        if (texKey === 'map') {
                            mat[texKey].colorSpace = THREE.SRGBColorSpace;
                        }
                        mat[texKey].needsUpdate = true;
                    }
                });
                mat.needsUpdate = true;
            });
        }
    });
}

function normalizeModel(model, targetMaxHoriz = 12, maxAniso = 8) {
    fixMaterials(model, maxAniso);
    const box = new THREE.Box3().setFromObject(model);
    const size = box.getSize(new THREE.Vector3());
    const center = box.getCenter(new THREE.Vector3());
    const maxHoriz = Math.max(size.x, size.z) || 1;
    const scale = targetMaxHoriz / maxHoriz;
    model.scale.setScalar(scale);
    model.position.set(
        -center.x * scale,
        -box.min.y * scale,
        -center.z * scale
    );
    const group = new THREE.Group();
    group.add(model);
    return group;
}

function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
    const words = String(text || '-').split(' ');
    let line = '';
    let curY = y;
    for (let i = 0; i < words.length; i++) {
        const testLine = line + words[i] + ' ';
        if (ctx.measureText(testLine).width > maxWidth && i > 0) {
            ctx.fillText(line.trim(), x, curY);
            line = words[i] + ' ';
            curY += lineHeight;
        } else {
            line = testLine;
        }
    }
    if (line.trim()) {
        ctx.fillText(line.trim(), x, curY);
        curY += lineHeight;
    }
    return curY;
}

function buildDocumentCanvasTexture(payload = {}) {
    const canvas = document.createElement('canvas');
    canvas.width = 1024;
    canvas.height = 1320;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#fcfcf9';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.strokeStyle = '#cbd5e1';
    ctx.lineWidth = 6;
    ctx.strokeRect(24, 24, canvas.width - 48, canvas.height - 48);

    ctx.fillStyle = '#073f3d';
    ctx.fillRect(24, 24, canvas.width - 48, 190);

    ctx.fillStyle = '#99f6e4';
    ctx.font = 'bold 24px Inter, sans-serif';
    ctx.fillText('DOKUMEN REKAM SKRINING AWAL', 68, 86);

    ctx.fillStyle = '#ffffff';
    ctx.font = '900 44px Inter, sans-serif';
    ctx.fillText('KLIK Pratama UNUSA', 68, 148);

    ctx.strokeStyle = '#6ee7b7';
    ctx.lineWidth = 5;
    ctx.strokeRect(690, 68, 265, 62);
    ctx.fillStyle = '#6ee7b7';
    ctx.font = '900 22px Inter, sans-serif';
    ctx.fillText('SKRINING SELESAI', 715, 107);

    ctx.fillStyle = '#cbd5e1';
    ctx.font = '600 20px Inter, sans-serif';
    ctx.fillText(payload.date || new Date().toLocaleDateString('id-ID'), 695, 165);

    ctx.fillStyle = '#f1f5f9';
    ctx.fillRect(64, 250, canvas.width - 128, 175);

    ctx.fillStyle = '#64748b';
    ctx.font = 'bold 20px Inter, sans-serif';
    ctx.fillText('NAMA PASIEN', 92, 295);
    ctx.fillText('USIA / GENDER', 470, 295);
    ctx.fillText('URGENSI', 760, 295);

    ctx.fillStyle = '#0f172a';
    ctx.font = '800 28px Inter, sans-serif';
    ctx.fillText((payload.name || 'Pasien').slice(0, 22), 92, 340);
    ctx.fillText(`${payload.age || '-'} th • ${payload.gender || '-'}`, 470, 340);

    const urg = payload.urgency || 'Sedang';
    ctx.fillStyle = urg === 'Tinggi' ? '#dc2626' : (urg === 'Sedang' ? '#d97706' : '#0f8a7e');
    ctx.fillText(urg, 760, 340);

    ctx.fillStyle = '#475569';
    ctx.font = '600 20px Inter, sans-serif';
    ctx.fillText(`Alergi / Obat: ${payload.allergy || 'Tidak ada'}`, 92, 395);

    ctx.fillStyle = '#0f8a7e';
    ctx.font = '800 24px Inter, sans-serif';
    ctx.fillText('KELUHAN & GEJALA TERCATAT', 64, 485);

    ctx.fillStyle = '#1e293b';
    ctx.font = '600 25px Inter, sans-serif';
    let nextY = wrapText(ctx, `Keluhan Utama: ${payload.complaint || '-'}`, 64, 535, canvas.width - 128, 36);
    nextY += 16;
    nextY = wrapText(ctx, `Durasi: ${payload.duration || '-'}   |   Keparahan: ${payload.severity || '-'}`, 64, nextY, canvas.width - 128, 36);
    nextY += 16;
    const symptomsText = (payload.symptoms && payload.symptoms.length > 0) ? payload.symptoms.join(', ') : 'Tidak ada gejala tambahan';
    nextY = wrapText(ctx, `Gejala Penyerta: ${symptomsText}`, 64, nextY, canvas.width - 128, 36);

    nextY += 34;
    ctx.fillStyle = '#0f8a7e';
    ctx.font = '800 24px Inter, sans-serif';
    ctx.fillText('CATATAN REKOMENDASI AWAL', 64, nextY);
    nextY += 42;
    ctx.fillStyle = '#334155';
    ctx.font = '600 24px Inter, sans-serif';
    wrapText(ctx, payload.recommendation || 'Silakan lanjutkan konsultasi dengan dokter KLIK Pratama UNUSA via WhatsApp.', 64, nextY, canvas.width - 128, 36);

    ctx.fillStyle = '#fef3c7';
    ctx.fillRect(64, 1110, canvas.width - 128, 140);
    ctx.fillStyle = '#92400e';
    ctx.font = 'bold 20px Inter, sans-serif';
    ctx.fillText('DISCLAIMER MEDIS', 90, 1150);
    ctx.font = '500 20px Inter, sans-serif';
    wrapText(ctx, 'Dokumen ini adalah hasil skrining administratif awal, bukan diagnosis medis resmi dokter.', 90, 1188, canvas.width - 180, 30);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 8;
    return tex;
}

function initDocumentPopupScene(loader) {
    const docContainer = document.getElementById('document3dCanvas');
    if (!docContainer) return;

    docContainer.innerHTML = '';
    const w = docContainer.clientWidth || 720;
    const h = docContainer.clientHeight || 520;

    docScene = new THREE.Scene();
    docCamera = new THREE.PerspectiveCamera(34, w / h, 0.1, 50);
    docCamera.position.set(0, 0.65, 3.6);

    docRenderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'high-performance' });
    docRenderer.setSize(w, h);
    docRenderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    docRenderer.outputColorSpace = THREE.SRGBColorSpace;
    docRenderer.toneMapping = THREE.ACESFilmicToneMapping;
    docContainer.appendChild(docRenderer.domElement);

    const pmrem = new THREE.PMREMGenerator(docRenderer);
    docScene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    docScene.environmentIntensity = 0.6;

    docScene.add(new THREE.HemisphereLight(0xffffff, 0xdbe7ea, 1.35));
    const dLight = new THREE.DirectionalLight(0xffffff, 1.1);
    dLight.position.set(4, 8, 6);
    docScene.add(dLight);

    docControls = new OrbitControls(docCamera, docRenderer.domElement);
    docControls.enableDamping = true;
    docControls.dampingFactor = 0.07;
    docControls.enablePan = false;
    docControls.minDistance = 2.2;
    docControls.maxDistance = 6.5;
    docControls.target.set(0, 0.1, 0);

    const maxAniso = docRenderer.capabilities.getMaxAnisotropy();

    loader.load('/models/dokumen_hasil_skrining_unusa.glb', (gltf) => {
        documentGroup = normalizeModel(gltf.scene, 2.35, maxAniso);

        const tex = buildDocumentCanvasTexture({});
        const sheetGeo = new THREE.PlaneGeometry(1.62, 2.08);
        const sheetMat = new THREE.MeshStandardMaterial({
            map: tex,
            roughness: 0.48,
            metalness: 0.02,
            side: THREE.DoubleSide,
        });
        docSheetMesh = new THREE.Mesh(sheetGeo, sheetMat);
        docSheetMesh.rotation.x = -Math.PI / 2;
        docSheetMesh.position.set(0, 0.24, 0);
        documentGroup.add(docSheetMesh);

        documentGroup.rotation.x = 1.05;
        documentGroup.position.set(0, -0.15, 0);
        docScene.add(documentGroup);
    });

    const ro = new ResizeObserver(() => {
        if (!docContainer || !docRenderer || !docCamera) return;
        const cw = docContainer.clientWidth;
        const ch = docContainer.clientHeight;
        if (cw > 0 && ch > 0) {
            docCamera.aspect = cw / ch;
            docCamera.updateProjectionMatrix();
            docRenderer.setSize(cw, ch);
        }
    });
    ro.observe(docContainer);
}

export function initNeoAnimations() {
    const floatBox = document.querySelector('.neo-float-icon');
    const floatBadge = document.querySelector('.neo-float-badge');
    if (floatBox) {
        gsap.to(floatBox, { y: -6, rotation: 2, duration: 2.2, repeat: -1, yoyo: true, ease: 'sine.inOut' });
    }
    if (floatBadge) {
        gsap.to(floatBadge, { y: -4, rotation: 10, duration: 1.8, repeat: -1, yoyo: true, ease: 'sine.inOut', delay: 0.3 });
    }
}

export function animateStageCard(selector) {
    document.querySelectorAll(selector).forEach((el) => {
        if (el.offsetParent === null) return;
        gsap.fromTo(
            el,
            { y: 20, scale: 0.95 },
            { y: 0, scale: 1, duration: 0.4, ease: 'back.out(1.6)', clearProps: 'transform' }
        );
    });
}

export function initScreening3D() {
    const container = document.getElementById('screening3dCanvas');
    if (!container) return;

    container.innerHTML = '';
    const width = container.clientWidth || window.innerWidth;
    const height = container.clientHeight || window.innerHeight;

    scene = new THREE.Scene();
    scene.background = null;

    camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 140);
    camera.position.copy(STAGE_CONFIG.GREETING.cam);

    renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'high-performance' });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.05;
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    container.appendChild(renderer.domElement);

    const maxAniso = renderer.capabilities.getMaxAnisotropy();

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environmentIntensity = 0.65;

    const hemiLight = new THREE.HemisphereLight(0xffffff, 0xdbe7ea, 1.15);
    hemiLight.position.set(0, 14, 0);
    scene.add(hemiLight);

    const keyLight = new THREE.DirectionalLight(0xfffaf0, 1.45);
    keyLight.position.set(10, 16, 10);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.width = 2048;
    keyLight.shadow.mapSize.height = 2048;
    const d = 12;
    keyLight.shadow.camera.left = -d;
    keyLight.shadow.camera.right = d;
    keyLight.shadow.camera.top = d;
    keyLight.shadow.camera.bottom = -d;
    keyLight.shadow.bias = -0.0004;
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0xdff7f4, 0.55);
    rimLight.position.set(-10, 8, -10);
    scene.add(rimLight);

    const ground = new THREE.Mesh(
        new THREE.CircleGeometry(16, 64),
        new THREE.ShadowMaterial({ opacity: 0.13 })
    );
    ground.rotation.x = -Math.PI / 2;
    ground.position.y = -0.02;
    ground.receiveShadow = true;
    scene.add(ground);

    controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.06;
    controls.maxPolarAngle = Math.PI * 0.48;
    controls.minPolarAngle = 0.05;
    controls.minDistance = 2.5;
    controls.maxDistance = 42;
    controls.target.copy(STAGE_CONFIG.GREETING.look);
    controls.addEventListener('start', () => {
        isTransitioning = false;
    });

    const loader = new GLTFLoader();
    initDocumentPopupScene(loader);
    initNeoAnimations();

    const prog = { hospital: 0, interior: 0, doctor: 0 };
    const done = { hospital: false, interior: false, doctor: false };

    const updateProgress = () => {
        const total = Math.round((prog.hospital * 0.30) + (prog.interior * 0.40) + (prog.doctor * 0.30));
        if (done.hospital && done.interior && done.doctor) {
            emitProgress(100, 'Scene 3D Klinik Siap');
            window.dispatchEvent(new CustomEvent('screening3d:ready'));
            setStage(currentStage);
            if (!ambientNpcsInitialized) {
                ambientNpcsInitialized = true;
                setTimeout(() => initAmbientNpcs(maxAniso), 350);
            }
        } else {
            emitProgress(Math.min(99, total), 'Memuat Gedung, Denah Ruangan & Dokter Nusa 3D...');
        }
    };

    // Enlarged hospital building (27.0 units) so canopy & facade tower over the doctor
    loader.load(
        '/models/hospital-floorplan.glb',
        (gltf) => {
            hospitalGroup = normalizeModel(gltf.scene, 27.0, maxAniso);
            scene.add(hospitalGroup);
            done.hospital = true;
            prog.hospital = 100;
            updateProgress();
        },
        (xhr) => {
            if (xhr.total > 0) {
                prog.hospital = Math.round((xhr.loaded / xhr.total) * 100);
                updateProgress();
            }
        },
        () => {
            done.hospital = true;
            prog.hospital = 100;
            updateProgress();
        }
    );

    // Enlarged interior floorplan (20.0 units) for spacious corridor walking
    loader.load(
        '/models/clinic-interior.glb',
        (gltf) => {
            interiorGroup = normalizeModel(gltf.scene, 20.0, maxAniso);
            interiorGroup.visible = false;
            scene.add(interiorGroup);
            done.interior = true;
            prog.interior = 100;
            updateProgress();
        },
        (xhr) => {
            if (xhr.total > 0) {
                prog.interior = Math.round((xhr.loaded / xhr.total) * 100);
                updateProgress();
            }
        },
        () => {
            done.interior = true;
            prog.interior = 100;
            updateProgress();
        }
    );

    loader.load(
        '/models/doctor-unusa.glb',
        (gltf) => {
            const model = gltf.scene;
            fixMaterials(model, maxAniso);

            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());

            const baseHeight = 1.65;
            const scale = baseHeight / (size.y || 1);
            model.scale.setScalar(scale);
            model.position.set(
                -center.x * scale,
                -box.min.y * scale,
                -center.z * scale
            );

            doctorPivot = new THREE.Group();
            doctorPivot.add(model);
            doctorPivot.position.copy(STAGE_CONFIG.GREETING.doctorPos);
            doctorPivot.rotation.y = STAGE_CONFIG.GREETING.doctorRotY;
            scene.add(doctorPivot);

            if (gltf.animations && gltf.animations.length > 0) {
                mixer = new THREE.AnimationMixer(model);
                gltf.animations.forEach((clip) => {
                    actions[clip.name.toLowerCase()] = mixer.clipAction(clip);
                });
                if (actions['wave']) fadeToAction('wave', 0.2);
                else if (actions['idle']) fadeToAction('idle', 0.2);
            }

            done.doctor = true;
            prog.doctor = 100;
            updateProgress();
        },
        (xhr) => {
            if (xhr.total > 0) {
                prog.doctor = Math.round((xhr.loaded / xhr.total) * 100);
                updateProgress();
            }
        },
        () => {
            done.doctor = true;
            prog.doctor = 100;
            updateProgress();
        }
    );

    const ro = new ResizeObserver(() => {
        if (!container || !renderer || !camera) return;
        const w = container.clientWidth;
        const h = container.clientHeight;
        if (w > 0 && h > 0) {
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        }
    });
    ro.observe(container);

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const delta = Math.min(clock.getDelta(), 0.1);
        const elapsed = clock.getElapsedTime();

        if (mixer) mixer.update(delta);
        for (let i = 0; i < npcMixers.length; i++) {
            npcMixers[i].update(delta);
        }

        // Smooth ambient NPC patrols
        for (let i = 0; i < npcPatrols.length; i++) {
            const p = npcPatrols[i];
            if (!p.group.visible) continue;
            p.progress += (p.speed * delta) / p.totalLength;
            if (p.progress > 1) p.progress -= 1;
            const pos = p.curve.getPointAt(p.progress);
            const tan = p.curve.getTangentAt(p.progress);
            p.group.position.copy(pos);
            const ang = Math.atan2(tan.x, tan.z);
            p.group.rotation.y += snapAngleDelta(p.group.rotation.y, ang) * 0.14;
        }

        if (walkState.active && walkState.curve && doctorPivot) {
            walkState.progress += (walkState.speed * delta) / walkState.totalLength;

            if (walkState.progress >= 1) {
                if (walkState.loop) {
                    walkState.progress -= 1;
                } else {
                    const endPos = walkState.curve.getPointAt(1);
                    doctorPivot.position.copy(endPos);
                    walkState.active = false;
                    const nextSt = walkState.nextStage;
                    const cb = walkState.onArrived;
                    walkState.onArrived = null;
                    setStage(nextSt);
                    if (typeof cb === 'function') cb();
                }
            }

            if (walkState.active) {
                const u = Math.min(Math.max(walkState.progress, 0), 1);
                const pos = walkState.curve.getPointAt(u);
                const tan = walkState.curve.getTangentAt(u);
                doctorPivot.position.copy(pos);

                const targetAngle = Math.atan2(tan.x, tan.z);
                doctorPivot.rotation.y += snapAngleDelta(doctorPivot.rotation.y, targetAngle) * 0.16;

                if (!walkState.loop) {
                    if (walkState.camMode === 'HOSPITAL') {
                        targetLookAt.set(pos.x, 1.3, pos.z - 0.8);
                        targetCamPos.set(pos.x + 3.8, 4.8, pos.z + 6.8);
                    } else {
                        targetLookAt.set(pos.x, 0.55, pos.z);
                        targetCamPos.set(pos.x + 2.8, 4.2, pos.z + 3.1);
                    }
                    isTransitioning = true;
                }
            }
        } else if (doctorPivot) {
            const cfg = STAGE_CONFIG[currentStage] || STAGE_CONFIG.GREETING;
            doctorPivot.position.lerp(activeDoctorPos, 0.12);
            const s = cfg.doctorScale || 1.0;
            doctorPivot.scale.lerp(new THREE.Vector3(s, s, s), 0.12);
            doctorPivot.rotation.y += snapAngleDelta(doctorPivot.rotation.y, cfg.doctorRotY) * 0.1;
        }

        if (isTransitioning) {
            camera.position.lerp(targetCamPos, 0.055);
            controls.target.lerp(targetLookAt, 0.065);
            if (!walkState.active && camera.position.distanceTo(targetCamPos) < 0.06 && controls.target.distanceTo(targetLookAt) < 0.06) {
                isTransitioning = false;
            }
        }

        controls.update();
        renderer.render(scene, camera);

        if (currentStage === 'RESULT_DOCUMENT' && docRenderer && docScene && docCamera) {
            if (documentGroup) {
                documentGroup.rotation.y = Math.sin(elapsed * 0.45) * 0.10;
            }
            docControls?.update();
            docRenderer.render(docScene, docCamera);
        }
    }

    animate();
}

function buildWalkCurve(coords, surfaceGroup, fallbackY, maxStartY, closed = false) {
    const pts = coords.map(([x, y, z]) => {
        const sy = getSurfaceY(x, z, surfaceGroup, y ?? fallbackY, maxStartY);
        return new THREE.Vector3(x, sy, z);
    });
    const curve = new THREE.CatmullRomCurve3(pts, closed, 'centripetal', 0.35);
    return { curve, totalLength: Math.max(curve.getLength(), 0.5) };
}

function initAmbientNpcs(maxAniso = 8) {
    const dracoLoader = new DRACOLoader();
    dracoLoader.setDecoderPath('/draco/');
    const npcLoader = new GLTFLoader();
    npcLoader.setDRACOLoader(dracoLoader);
    npcLoader.setMeshoptDecoder(MeshoptDecoder);

    const spawnNpc = (url, { parentGroup, pos, rotY = 0, targetHeight = 1.25, maxStartY = 1.2, patrolCoords = null, speed = 1.4 }) => {
        if (!parentGroup) return;
        npcLoader.load(url, (gltf) => {
            const npcModel = gltf.scene;
            fixMaterials(npcModel, maxAniso);
            npcModel.traverse((child) => {
                if (child.isMesh) {
                    child.frustumCulled = false;
                    child.geometry?.computeBoundingBox();
                }
            });

            let npcMixer = null;
            if (gltf.animations && gltf.animations.length > 0) {
                npcMixer = new THREE.AnimationMixer(npcModel);
                const npcActions = gltf.animations.map((clip) => npcMixer.clipAction(clip));
                npcActions[0].play();
                npcMixer.update(0.016);
                npcMixers.push(npcMixer);

                // Cycle through all animation clips on this character if it has 2+ clips
                if (npcActions.length > 1) {
                    let clipIdx = 0;
                    setInterval(() => {
                        const prev = npcActions[clipIdx];
                        clipIdx = (clipIdx + 1) % npcActions.length;
                        const next = npcActions[clipIdx];
                        next.reset().setEffectiveTimeScale(1).setEffectiveWeight(1).fadeIn(0.4).play();
                        prev.fadeOut(0.4);
                    }, 5000);
                }
            }

            npcModel.updateMatrixWorld(true);
            const box = new THREE.Box3().setFromObject(npcModel);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());
            const scale = targetHeight / (size.y || 1);
            npcModel.scale.setScalar(scale);
            npcModel.position.set(-center.x * scale, -box.min.y * scale, -center.z * scale);

            const npcPivot = new THREE.Group();
            npcPivot.add(npcModel);
            const sy = getSurfaceY(pos[0], pos[2], parentGroup, pos[1], maxStartY);
            npcPivot.position.set(pos[0], sy, pos[2]);
            npcPivot.rotation.y = rotY;
            parentGroup.add(npcPivot);

            if (patrolCoords && patrolCoords.length >= 2) {
                const { curve, totalLength } = buildWalkCurve(patrolCoords, parentGroup, pos[1], maxStartY, true);
                npcPatrols.push({ group: npcPivot, curve, totalLength, progress: 0, speed });
            }
        }, undefined, () => {});
    };

    // Outside Hospital NPCs (3 distinct moving NPCs on separate visible routes away from doctor)
    spawnNpc('/models/npc/jogging.glb', {
        parentGroup: hospitalGroup,
        pos: [6.2, 0.40, 7.2],
        targetHeight: 1.25,
        maxStartY: 1.2,
        speed: 2.2,
        patrolCoords: [
            [6.2, 0.40, 7.2],
            [8.6, 0.40, 3.5],
            [9.4, 0.40, -1.8],
            [8.6, 0.40, 3.5],
        ],
    });
    spawnNpc('/models/npc/jogging-1.glb', {
        parentGroup: hospitalGroup,
        pos: [2.8, 0.40, 8.8],
        targetHeight: 1.25,
        maxStartY: 1.2,
        speed: 1.9,
        patrolCoords: [
            [2.8, 0.40, 8.8],
            [4.6, 0.40, 6.2],
            [6.0, 0.40, 3.2],
            [4.6, 0.40, 6.2],
        ],
    });
    spawnNpc('/models/npc/strut-walking.glb', {
        parentGroup: hospitalGroup,
        pos: [-7.4, 0.40, 8.2],
        targetHeight: 1.25,
        maxStartY: 1.2,
        speed: 1.3,
        patrolCoords: [
            [-7.4, 0.40, 8.2],
            [-8.2, 0.40, 5.4],
            [-8.5, 0.40, 2.6],
            [-8.2, 0.40, 5.4],
        ],
    });

    // Inside Clinic Interior NPCs (4 unique static characters spread far apart in 4 different zones)
    spawnNpc('/models/npc/talking-on-phone.glb', {
        parentGroup: interiorGroup,
        pos: [6.8, 0.25, -4.2],
        rotY: -0.8,
        targetHeight: 0.98,
        maxStartY: 0.9,
    });
    spawnNpc('/models/npc/sitting-thumbs-up.glb', {
        parentGroup: interiorGroup,
        pos: [6.2, 0.25, 3.8],
        rotY: -0.4,
        targetHeight: 0.92,
        maxStartY: 0.9,
    });
    spawnNpc('/models/npc/checking-dice.glb', {
        parentGroup: interiorGroup,
        pos: [-3.4, 0.25, 3.8],
        rotY: 0.6,
        targetHeight: 0.98,
        maxStartY: 0.9,
    });
    spawnNpc('/models/npc/offensive-idle.glb', {
        parentGroup: interiorGroup,
        pos: [-6.4, 0.25, -5.2],
        rotY: 0.3,
        targetHeight: 0.98,
        maxStartY: 0.9,
    });
}

export function setStage(stage) {
    walkState.active = false;
    walkState.loop = false;
    currentStage = STAGE_CONFIG[stage] ? stage : 'GREETING';
    const cfg = STAGE_CONFIG[currentStage];

    targetCamPos.copy(cfg.cam);
    targetLookAt.copy(cfg.look);
    isTransitioning = true;

    const showHospital = cfg.sceneMode === 'HOSPITAL';
    const showInterior = cfg.sceneMode === 'INTERIOR';

    if (hospitalGroup) hospitalGroup.visible = showHospital;
    if (interiorGroup) interiorGroup.visible = showInterior;

    if (doctorPivot) {
        const surfaceGroup = showHospital ? hospitalGroup : interiorGroup;
        const maxStartY = showHospital ? 1.2 : 0.9;
        const pos = cfg.doctorPos.clone();
        pos.y = getSurfaceY(pos.x, pos.z, surfaceGroup, pos.y, maxStartY);
        activeDoctorPos.copy(pos);
        doctorPivot.position.copy(pos);
        const s = cfg.doctorScale || 1.0;
        doctorPivot.scale.setScalar(s);
        doctorPivot.rotation.y = cfg.doctorRotY;
    }

    if (cfg.anim && actions[cfg.anim]) {
        fadeToAction(cfg.anim, 0.35);
    } else if (actions['idle']) {
        fadeToAction('idle', 0.35);
    }
}

export function setAmbientWalk(enabled) {
    if (!enabled) {
        walkState.loop = false;
        setStage(currentStage);
        return;
    }
    if (!doctorPivot) return;
    if (hospitalGroup) hospitalGroup.visible = true;
    if (interiorGroup) interiorGroup.visible = false;

    doctorPivot.scale.setScalar(0.78);
    const { curve, totalLength } = buildWalkCurve([
        [-5.60, 0.40, 10.38],
        [-2.62, 0.40, 11.42],
        [-0.04, 0.40, 11.06],
        [0.68, 0.40, 8.07],
        [2.21, 0.40, 4.73],
        [3.77, 0.40, 0.70],
        [2.21, 0.40, 4.73],
        [0.46, 0.40, 9.37],
        [-2.62, 0.40, 11.42],
    ], hospitalGroup, 0.40, 1.2, true);

    walkState.curve = curve;
    walkState.totalLength = totalLength;
    walkState.progress = 0;
    walkState.speed = 2.6;
    walkState.camMode = 'HOSPITAL';
    walkState.loop = true;
    walkState.active = true;

    targetCamPos.set(16.5, 12.5, 26.5);
    targetLookAt.set(0, 2.0, 2.0);
    isTransitioning = true;

    if (actions['walk']) fadeToAction('walk', 0.3);
}

// Walk smoothly along curved road into the main hospital lobby canopy entrance
export function walkToRegistration(onArrived) {
    if (!doctorPivot) {
        setStage('REGISTRATION');
        if (typeof onArrived === 'function') onArrived();
        return;
    }

    if (hospitalGroup) hospitalGroup.visible = true;
    if (interiorGroup) interiorGroup.visible = false;

    doctorPivot.scale.setScalar(STAGE_CONFIG.GREETING.doctorScale || 0.78);
    const { curve, totalLength } = buildWalkCurve([
        [-5.60, 0.40, 10.38], [-4.50, 0.40, 11.07], [-3.17, 0.40, 11.42], [-1.28, 0.40, 11.55],
        [-0.04, 0.40, 11.06], [0.46, 0.40, 9.37],   [1.00, 0.40, 7.28],   [1.83, 0.40, 5.75],
        [2.56, 0.40, 3.65],   [3.27, 0.40, 1.90],   [3.77, 0.40, 0.70],   [4.00, 0.40, -0.54],
        [3.85, 0.59, -1.82],
    ], hospitalGroup, 0.40, 1.2, false);

    doctorPivot.position.copy(curve.getPointAt(0));
    walkState.curve = curve;
    walkState.totalLength = totalLength;
    walkState.progress = 0;
    walkState.speed = 4.6;
    walkState.camMode = 'HOSPITAL';
    walkState.nextStage = 'REGISTRATION';
    walkState.onArrived = onArrived;
    walkState.loop = false;
    walkState.active = true;

    if (actions['walk']) {
        fadeToAction('walk', 0.25);
    } else if (actions['idle']) {
        fadeToAction('idle', 0.25);
    }
}

// Walk smoothly through interior doorways & corridor into examination room
export function walkToExamination(onArrived) {
    if (!doctorPivot) {
        setStage('EXAMINATION');
        if (typeof onArrived === 'function') onArrived();
        return;
    }

    if (hospitalGroup) hospitalGroup.visible = false;
    if (interiorGroup) interiorGroup.visible = true;

    doctorPivot.scale.setScalar(STAGE_CONFIG.REGISTRATION.doctorScale || 0.62);
    const { curve, totalLength } = buildWalkCurve([
        [-1.72, 0.25, -2.50], [-2.88, 0.25, -2.52], [-3.70, 0.25, -2.39], [-3.91, 0.25, -1.53],
        [-3.77, 0.25, -0.82], [-2.46, 0.25, -0.79], [-0.44, 0.25, -0.79], [1.52, 0.25, -0.72],
        [3.24, 0.25, -0.62],  [5.26, 0.25, -0.83],  [5.84, 0.25, -1.13],  [5.82, 0.25, -1.70],
        [5.33, 0.25, -2.39],  [4.89, 0.25, -3.29],  [4.92, 0.25, -4.10],
    ], interiorGroup, 0.25, 0.9, false);

    doctorPivot.position.copy(curve.getPointAt(0));
    walkState.curve = curve;
    walkState.totalLength = totalLength;
    walkState.progress = 0;
    walkState.speed = 3.2;
    walkState.camMode = 'INTERIOR';
    walkState.nextStage = 'EXAMINATION';
    walkState.onArrived = onArrived;
    walkState.loop = false;
    walkState.active = true;

    if (actions['walk']) {
        fadeToAction('walk', 0.25);
    } else if (actions['idle']) {
        fadeToAction('idle', 0.25);
    }
}

export function updateDocumentData(payload) {
    if (!docSheetMesh) return;
    const oldTex = docSheetMesh.material.map;
    docSheetMesh.material.map = buildDocumentCanvasTexture(payload);
    docSheetMesh.material.needsUpdate = true;
    if (oldTex) oldTex.dispose();
}

export function resetCamera() {
    setStage(currentStage);
}

window.Screening3D = {
    init: initScreening3D,
    setStage,
    setAmbientWalk,
    walkToRegistration,
    walkToExamination,
    animateStageCard,
    updateDocumentData,
    resetCamera,
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScreening3D);
} else {
    initScreening3D();
}
