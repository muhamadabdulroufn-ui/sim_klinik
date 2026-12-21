import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animate, inView } from 'motion';

// Register GSAP Plugin
gsap.registerPlugin(ScrollTrigger);

// ========================================================
// 1. LENIS SMOOTH SCROLL + GSAP TICKER SYNCHRONIZATION
// ========================================================
function initLenis() {
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        orientation: 'vertical',
        gestureOrientation: 'vertical',
        smoothWheel: true,
        wheelMultiplier: 1.0,
        touchMultiplier: 1.5,
    });

    // Synchronize Lenis scroll event with GSAP ScrollTrigger
    lenis.on('scroll', ScrollTrigger.update);

    // Bind GSAP ticker to Lenis requestAnimationFrame
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });

    gsap.ticker.lagSmoothing(0);

    window.lenis = lenis;
    return lenis;
}

// ========================================================
// 2. GSAP SCROLLTRIGGER: REVEAL JUDUL PER KATA (RECURSIVE)
// ========================================================
function splitNodeIntoWords(node) {
    if (node.nodeType === Node.TEXT_NODE) {
        const text = node.textContent;
        if (!text || !text.trim()) return;

        const words = text.split(/(\s+)/);
        const fragment = document.createDocumentFragment();

        words.forEach(w => {
            if (/^\s+$/.test(w)) {
                fragment.appendChild(document.createTextNode(w));
            } else if (w.length > 0) {
                const wrapper = document.createElement('span');
                wrapper.className = 'inline-block overflow-hidden align-top pb-[0.06em]';
                const inner = document.createElement('span');
                inner.className = 'word-span inline-block will-change-transform';
                inner.textContent = w;
                wrapper.appendChild(inner);
                fragment.appendChild(wrapper);
            }
        });

        node.parentNode.replaceChild(fragment, node);
    } else if (node.nodeType === Node.ELEMENT_NODE) {
        if (node.tagName === 'BR' || node.classList.contains('word-span')) return;
        Array.from(node.childNodes).forEach(child => splitNodeIntoWords(child));
    }
}

function initWordRevealAnimation() {
    const headingSelectors = [
        '.reveal-words',
        '[data-reveal-title]',
        'section h2.font-display',
        'h1.font-display'
    ];

    const headings = document.querySelectorAll(headingSelectors.join(', '));

    headings.forEach((heading) => {
        if (heading.dataset.splitDone) return;
        heading.dataset.splitDone = 'true';

        splitNodeIntoWords(heading);

        const wordSpans = heading.querySelectorAll('.word-span');
        if (wordSpans.length === 0) return;

        gsap.fromTo(
            wordSpans,
            {
                yPercent: 110,
                opacity: 0,
            },
            {
                yPercent: 0,
                opacity: 1,
                duration: 0.65,
                ease: 'power3.out',
                stagger: 0.03,
                scrollTrigger: {
                    trigger: heading,
                    start: 'top 88%',
                    toggleActions: 'play none none none',
                    once: true,
                },
            }
        );
    });
}

// ========================================================
// 3. MOTION: ANIMASI CARD MASUK (INVIEW) & HOVER
// ========================================================
function initMotionCards() {
    // A. Card InView Entrance Animations
    const cardSelectors = [
        '#jam-layanan .grid > div',
        '#visi-misi .grid > div',
        '#layanan-unggulan .grid > div',
        '.motion-card',
        '[data-motion-card]'
    ];

    cardSelectors.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach((el, index) => {
            if (el.dataset.motionDone) return;
            el.dataset.motionDone = 'true';

            // Initial hide for smooth entrance
            el.style.opacity = '0';
            el.style.transform = 'translateY(36px)';

            inView(el, () => {
                animate(
                    el,
                    { 
                        opacity: [0, 1], 
                        y: [36, 0],
                        scale: [0.97, 1]
                    },
                    { 
                        duration: 0.65, 
                        delay: (index % 4) * 0.08, 
                        easing: [0.16, 1, 0.3, 1] 
                    }
                );
            }, { margin: '-20px' });
        });
    });

    // B. Card Hover Micro-Interactions
    const interactiveCards = document.querySelectorAll('.motion-hover, #jam-layanan .grid > div, .motion-card');
    interactiveCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            animate(card, { y: -5, scale: 1.015 }, { duration: 0.25, easing: [0.2, 0.8, 0.2, 1] });
        });
        card.addEventListener('mouseleave', () => {
            animate(card, { y: 0, scale: 1 }, { duration: 0.25, easing: [0.2, 0.8, 0.2, 1] });
        });
    });
}

// ========================================================
// 4. GSAP + SCROLLTRIGGER + MOTION + LENIS UNTUK AUTH (LOGIN & REGISTER)
// ========================================================
export function initAuthAnimations() {
    const authCard = document.querySelector('.auth-card');
    if (!authCard) return;

    // A. Entrance GSAP Timeline untuk Card Utama & Form
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    tl.fromTo(
        authCard,
        { opacity: 0, y: 45, scale: 0.96 },
        { opacity: 1, y: 0, scale: 1, duration: 0.85 }
    );

    const doctorImg = document.querySelector('.auth-doctor-img');
    if (doctorImg) {
        tl.fromTo(
            doctorImg,
            { opacity: 0, y: 40, scale: 0.95 },
            { opacity: 1, y: 0, scale: 1, duration: 0.8, ease: 'power2.out' },
            '-=0.55'
        );
        // Dokter tetap statis
    }

    const floatingElements = document.querySelectorAll('.auth-float');
    if (floatingElements.length > 0) {
        tl.fromTo(
            floatingElements,
            { opacity: 0, y: 20, scale: 0.95 },
            { opacity: 1, y: 0, scale: 1, duration: 0.6, stagger: 0.1, ease: 'power2.out' },
            '-=0.5'
        );

        // ANIMASI GERAK MELAYANG HALUS (FLOATING MOTION) UNTUK IKON DI SEKITAR DOKTER
        floatingElements.forEach((el, index) => {
            gsap.to(el, {
                y: index % 2 === 0 ? -10 : 10,
                rotation: index % 2 === 0 ? -2 : 2,
                duration: 2.8 + (index * 0.5),
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
                delay: index * 0.25,
            });
        });
    }

    const formItems = document.querySelectorAll('.auth-form-item');
    if (formItems.length > 0) {
        tl.fromTo(
            formItems,
            { opacity: 0, x: 20 },
            { opacity: 1, x: 0, duration: 0.5, stagger: 0.05, ease: 'power2.out' },
            '-=0.5'
        );
    }

    // B. ScrollTrigger untuk Form Registrasi yang Panjang
    const scrollSections = document.querySelectorAll('.auth-scroll-trigger');
    if (scrollSections.length > 0) {
        scrollSections.forEach((sec) => {
            gsap.from(sec, {
                opacity: 0,
                y: 20,
                duration: 0.5,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: sec,
                    start: 'top 92%',
                    toggleActions: 'play none none none',
                },
            });
        });
    }

    // C. Motion Micro-Interactions untuk Tombol & Input
    const authBtn = document.querySelector('.auth-submit-btn');
    if (authBtn) {
        authBtn.addEventListener('mouseenter', () => {
            animate(authBtn, { scale: 1.015, y: -2 }, { duration: 0.2, easing: [0.2, 0.8, 0.2, 1] });
        });
        authBtn.addEventListener('mouseleave', () => {
            animate(authBtn, { scale: 1, y: 0 }, { duration: 0.2, easing: [0.2, 0.8, 0.2, 1] });
        });
        authBtn.addEventListener('mousedown', () => {
            animate(authBtn, { scale: 0.98 }, { duration: 0.1 });
        });
        authBtn.addEventListener('mouseup', () => {
            animate(authBtn, { scale: 1.015 }, { duration: 0.15 });
        });
    }

    const demoChips = document.querySelectorAll('.auth-chip');
    demoChips.forEach(chip => {
        chip.addEventListener('mouseenter', () => {
            animate(chip, { scale: 1.04, y: -2 }, { duration: 0.2 });
        });
        chip.addEventListener('mouseleave', () => {
            animate(chip, { scale: 1, y: 0 }, { duration: 0.2 });
        });
    });
}

// ========================================================
// INITIALIZE ON DOM READY
// ========================================================
export function initLandingAnimations() {
    if (typeof window === 'undefined') return;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            initLenis();
            initWordRevealAnimation();
            initMotionCards();
            initAuthAnimations();
        });
    } else {
        initLenis();
        initWordRevealAnimation();
        initMotionCards();
        initAuthAnimations();
    }
}
