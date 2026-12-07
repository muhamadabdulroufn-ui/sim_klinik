import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';

let scene, camera, renderer, doctorModel, pivotGroup;
let mixer = null;
const actions = {};
let activeAction = null;

let baseY = -0.58;
let baseScale = 1.0;
let isHovered = false;
let isChatOpen = false;
let isBusy = false;
const chatHistory = [];

// Roaming / Walking state
let roamX = 0;
let roamDirection = -1; // -1 = walk left, +1 = walk right
let roamState = 'PAUSED'; // 'WALKING' or 'PAUSED'
let pauseTimer = 2.5; // Initial greeting pause
const ROAM_SPEED = 28; // pixels per second (matches walk cadence)
const ROAM_MAX_DISTANCE = -160; // walk up to 160px left

export function initDoctor3D() {
    const container = document.getElementById('doctor3dCanvasContainer');
    if (!container) return;

    container.innerHTML = '';

    const width = container.clientWidth || 240;
    const height = container.clientHeight || 340;

    scene = new THREE.Scene();

    camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 100);
    // Positioned to frame full doctor with generous headroom above hair
    camera.position.set(0, 0.05, 2.35);

    renderer = new THREE.WebGLRenderer({
        alpha: true,
        antialias: true,
        powerPreference: 'high-performance'
    });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.05;
    container.appendChild(renderer.domElement);

    // Dynamic Lighting (Balanced so colors are rich and vibrant)
    const ambientLight = new THREE.AmbientLight(0xffffff, 1.1);
    scene.add(ambientLight);

    const keyLight = new THREE.DirectionalLight(0xffffff, 1.6);
    keyLight.position.set(2, 4, 3);
    scene.add(keyLight);

    // Sprout Emerald rim light (UNUSA signature clinic glow)
    const rimLight = new THREE.DirectionalLight(0x68ef3f, 1.8);
    rimLight.position.set(-2, 2.5, -1.8);
    scene.add(rimLight);

    const fillLight = new THREE.DirectionalLight(0xdcfce7, 0.8);
    fillLight.position.set(-1.8, 0, 2);
    scene.add(fillLight);

    // Soft Contact Shadow under doctor's shoes
    const shadowCanvas = document.createElement('canvas');
    shadowCanvas.width = 128;
    shadowCanvas.height = 128;
    const sCtx = shadowCanvas.getContext('2d');
    const grad = sCtx.createRadialGradient(64, 64, 10, 64, 64, 60);
    grad.addColorStop(0, 'rgba(0, 30, 15, 0.65)');
    grad.addColorStop(0.5, 'rgba(0, 20, 10, 0.25)');
    grad.addColorStop(1, 'rgba(0, 0, 0, 0)');
    sCtx.fillStyle = grad;
    sCtx.fillRect(0, 0, 128, 128);

    const shadowTex = new THREE.CanvasTexture(shadowCanvas);
    const shadowGeo = new THREE.PlaneGeometry(0.85, 0.85);
    const shadowMat = new THREE.MeshBasicMaterial({ map: shadowTex, transparent: true, opacity: 0.8 });
    const shadowMesh = new THREE.Mesh(shadowGeo, shadowMat);
    shadowMesh.rotation.x = -Math.PI / 2;
    shadowMesh.position.set(0, -0.68, 0);
    scene.add(shadowMesh);

    const loader = new GLTFLoader();
    const spinner = document.getElementById('doctor3dSpinner');
    const fallback = document.getElementById('doctor3dFallback');

    // Anti-cache versioning to force browser to load fresh textured model
    const modelUrl = '/models/doctor-unusa.glb?v=' + Date.now();
    const modelUrl = '/models/doctor-unusa.glb';

    loader.load(
        modelUrl,
        (gltf) => {
            const model = gltf.scene;

            // Traverse and correct materials for authentic PBR fabric and skin colors
            model.traverse((child) => {
                if (child.isMesh && child.material) {
                    // Fix metallic blowout from glTF exporter
                    child.material.metalness = 0.05;
                    child.material.roughness = 0.65;
                    if (child.material.specularColor) {
                        child.material.specularColor.setRGB(0.1, 0.1, 0.1);
                    }
                    if (child.material.specularIntensity !== undefined) {
                        child.material.specularIntensity = 0.2;
                    }
                    if (child.material.map) {
                        child.material.map.colorSpace = THREE.SRGBColorSpace;
                        child.material.map.needsUpdate = true;
                    }
                    child.material.needsUpdate = true;
                }
            });

            // Compute exact bounding box
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());

            // Center model geometry horizontally and position vertically
            model.position.x = -center.x;
            model.position.y = -center.y - 0.04;
            model.position.z = -center.z;

            // Fit scale so character is large, bold, and prominent
            const maxDim = Math.max(size.x, size.y);
            baseScale = 1.30 / maxDim;
            model.scale.setScalar(baseScale);

            // Wrap in pivot group for walk rotations and steps
            pivotGroup = new THREE.Group();
            pivotGroup.add(model);
            scene.add(pivotGroup);
            doctorModel = pivotGroup;
            baseY = pivotGroup.position.y;

            // Setup Skeletal Animation Mixer
            if (gltf.animations && gltf.animations.length > 0) {
                mixer = new THREE.AnimationMixer(model);
                gltf.animations.forEach((clip) => {
                    const clipName = clip.name.toLowerCase();
                    actions[clipName] = mixer.clipAction(clip);
                });

                // Start with Idle or Wave animation
                if (actions['wave']) {
                    fadeToAction('wave', 0.2);
                } else if (actions['idle']) {
                    fadeToAction('idle', 0.2);
                }
            }

            if (spinner) {
                spinner.style.opacity = '0';
                setTimeout(() => spinner.remove(), 300);
            }
        },
        undefined,
        (err) => {
            console.warn('Could not load 3D doctor, using fallback:', err);
            if (spinner) spinner.remove();
            if (fallback) fallback.classList.remove('hidden');
        }
    );

    // Helper to crossfade between skeletal animations
    function fadeToAction(name, duration = 0.3) {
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

    // Mouse tracking for interactive eye/head following
    let mouseNormX = 0;
    let mouseNormY = 0;
    window.addEventListener('mousemove', (e) => {
        const cx = window.innerWidth / 2;
        const cy = window.innerHeight / 2;
        mouseNormX = (e.clientX - cx) / cx;
        mouseNormY = (e.clientY - cy) / cy;
    });

    const roamWrapper = document.getElementById('doctorRoamWrapper');
    if (roamWrapper) {
        roamWrapper.addEventListener('mouseenter', () => { isHovered = true; });
        roamWrapper.addEventListener('mouseleave', () => { isHovered = false; });
    }

    // Animation & Smooth Walking Loop (60 FPS)
    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);

        const delta = Math.min(clock.getDelta(), 0.1);
        const time = clock.getElapsedTime();

        // Update Three.js Skeletal Animation Mixer
        if (mixer) {
            mixer.update(delta);
        }

        if (doctorModel) {
            const shouldPauseWalk = isHovered || isChatOpen;

            if (shouldPauseWalk) {
                // Play Wave or Idle when interacting with user
                if (actions['wave'] && isHovered) {
                    fadeToAction('wave', 0.25);
                } else if (actions['idle']) {
                    fadeToAction('idle', 0.25);
                }

                // Look at user's mouse cursor smoothly
                const targetRotY = mouseNormX * 0.75;
                const targetRotX = -mouseNormY * 0.20;
                doctorModel.rotation.y += (targetRotY - doctorModel.rotation.y) * 0.09;
                doctorModel.rotation.x += (targetRotX - doctorModel.rotation.x) * 0.09;
                doctorModel.rotation.z += (0 - doctorModel.rotation.z) * 0.09;
            } else {
                // Auto Walking Patrol
                if (roamState === 'WALKING') {
                    // Trigger real skeletal walking animation!
                    if (actions['walk']) {
                        fadeToAction('walk', 0.25);
                    }

                    roamX += roamDirection * ROAM_SPEED * delta;

                    // Smooth heading towards walk direction (angled naturally forward)
                    const headingY = roamDirection === -1 ? -1.25 : 1.25;
                    doctorModel.rotation.y += (headingY - doctorModel.rotation.y) * 0.08;
                    doctorModel.rotation.x += (0.01 - doctorModel.rotation.x) * 0.08;
                    doctorModel.rotation.z += (0 - doctorModel.rotation.z) * 0.08;

                    // Boundary checks
                    if (roamX <= ROAM_MAX_DISTANCE) {
                        roamX = ROAM_MAX_DISTANCE;
                        roamState = 'PAUSED';
                        pauseTimer = 4.0;
                    } else if (roamX >= 0) {
                        roamX = 0;
                        roamState = 'PAUSED';
                        pauseTimer = 4.5;
                    }
                } else if (roamState === 'PAUSED') {
                    pauseTimer -= delta;

                    // Play Wave or Idle at the pause spots
                    if (pauseTimer > 2.0 && actions['wave']) {
                        fadeToAction('wave', 0.3);
                    } else if (actions['idle']) {
                        fadeToAction('idle', 0.3);
                    }

                    // Turn gracefully to face website visitor
                    doctorModel.rotation.y += (0 - doctorModel.rotation.y) * 0.06;
                    doctorModel.rotation.x += (0 - doctorModel.rotation.x) * 0.06;
                    doctorModel.rotation.z += (0 - doctorModel.rotation.z) * 0.06;

                    if (pauseTimer <= 0) {
                        roamDirection = -roamDirection;
                        roamState = 'WALKING';
                    }
                }

                // Translate wrapper across screen
                if (roamWrapper) {
                    roamWrapper.style.transform = `translate3d(${roamX}px, 0, 0)`;
                }
            }
        }

        renderer.render(scene, camera);
    }
    animate();

    // Resize
    window.addEventListener('resize', () => {
        if (!container) return;
        const nw = container.clientWidth || 240;
        const nh = container.clientHeight || 340;
        camera.aspect = nw / nh;
        camera.updateProjectionMatrix();
        renderer.setSize(nw, nh);
    });
}

// -------------------------------------------------------------
// CHAT DRAWER CONTROLLER
// -------------------------------------------------------------
export function toggleDoctorChat(forceState) {
    const drawer = document.getElementById('doctorChatDrawer');
    const bubble = document.getElementById('doctorSpeechBubble');
    const input = document.getElementById('doctorChatInput');

    if (!drawer) return;

    isChatOpen = typeof forceState === 'boolean' ? forceState : !isChatOpen;

    if (isChatOpen) {
        drawer.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-8', 'scale-95');
        drawer.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0', 'scale-100');
        setTimeout(() => input?.focus(), 350);
    } else {
        drawer.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0', 'scale-100');
        drawer.classList.add('opacity-0', 'pointer-events-none', 'translate-y-8', 'scale-95');
    }
}

export async function sendDoctorMessage(customText) {
    const input = document.getElementById('doctorChatInput');
    const list = document.getElementById('doctorChatList');
    const typingIndicator = document.getElementById('doctorTypingIndicator');
    const sendBtn = document.getElementById('doctorChatSendBtn');

    const text = customText || input?.value?.trim();
    if (!text || isBusy) return;

    if (input && !customText) input.value = '';

    appendMessage('user', text);
    chatHistory.push({ role: 'user', content: text });

    isBusy = true;
    if (typingIndicator) typingIndicator.classList.remove('hidden');
    if (sendBtn) sendBtn.disabled = true;
    scrollChatToBottom();

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await fetch('/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                message: text,
                history: chatHistory.slice(-8, -1)
            })
        });

        if (!response.ok) {
            throw new Error(`Permintaan gagal (${response.status})`);
        }

        const data = await response.json();
        const botReply = data.answer || 'Mohon maaf, terjadi gangguan saat memproses jawaban. Silakan coba kembali.';
        appendMessage('assistant', botReply);
        chatHistory.push({ role: 'assistant', content: botReply });
    } catch (err) {
        console.error('Chat error:', err);
        appendMessage('assistant', 'dr. Nusa saat ini sedang sibuk melayani pasien. Silakan coba lagi sebentar atau hubungi kami langsung via WhatsApp.');
    } finally {
        isBusy = false;
        if (typingIndicator) typingIndicator.classList.add('hidden');
        if (sendBtn) sendBtn.disabled = false;
        scrollChatToBottom();
    }
}

function appendMessage(role, content) {
    const list = document.getElementById('doctorChatList');
    if (!list) return;

    const wrapper = document.createElement('div');
    wrapper.className = `flex gap-2.5 items-end ${role === 'user' ? 'justify-end' : 'justify-start'} animate-fade-in`;

    if (role === 'assistant') {
        wrapper.innerHTML = `
            <img src="/images/doctor-avatar.png" alt="dr. Nusa" class="size-7 rounded-full object-cover border border-sprout/60 shadow-sm shrink-0 mb-1">
            <div class="max-w-[80%] rounded-2xl rounded-bl-xs bg-emerald-950/80 border border-sprout/20 px-3.5 py-2.5 text-xs text-white leading-relaxed shadow-md">
                ${escapeHtml(content)}
            </div>
        `;
    } else {
        wrapper.innerHTML = `
            <div class="max-w-[80%] rounded-2xl rounded-br-xs bg-gradient-to-r from-sprout to-sproutWash text-forest font-semibold px-3.5 py-2.5 text-xs leading-relaxed shadow-md">
                ${escapeHtml(content)}
            </div>
        `;
    }

    list.appendChild(wrapper);
}

function escapeHtml(str) {
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\n/g, '<br>');
}

function scrollChatToBottom() {
    const list = document.getElementById('doctorChatList');
    if (list) {
        list.scrollTop = list.scrollHeight;
    }
}

// Global exposure
if (typeof window !== 'undefined') {
    window.initDoctor3D = initDoctor3D;
    window.toggleDoctorChat = toggleDoctorChat;
    window.sendDoctorMessage = sendDoctorMessage;

    document.addEventListener('DOMContentLoaded', () => {
        initDoctor3D();

        const input = document.getElementById('doctorChatInput');
        if (input) {
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendDoctorMessage();
                }
            });
        }
    });
}
