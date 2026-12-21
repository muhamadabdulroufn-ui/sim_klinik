<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klinik Pratama UNUSA — Pelayanan Medis Sivitas & Masyarakat')</title>
    <script>
        try {
            const theme = localStorage.getItem('klik-theme');
            document.documentElement.classList.toggle('dark', theme ? theme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
        } catch (_) {}
    </script>
    
    <!-- Google Fonts: Plus Jakarta Sans, Inter, Instrument Serif -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800;900&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/doctor-3d.js'])

    <style>
        body {
            background-color: #f4f9f7;
            color: #1e2f2b;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        html.dark body {
            background-color: #183a34;
            color: #f4faf8;
        }

        /* Unified single-color page surface & adaptive contrast */
        html:not(.dark) main > section,
        html:not(.dark) footer#kontak {
            background-color: #f4f9f7 !important;
            background-image: none !important;
            color: #1e2f2b !important;
        }
        html.dark main > section,
        html.dark footer#kontak {
            background-color: #183a34 !important;
            background-image: none !important;
            color: #f4faf8 !important;
        }

        /* =========================================================
           LIGHT MODE ADAPTATIONS (untuk seksi & elemen dark-authored)
           ========================================================= */
        html:not(.dark) :is(#promo, #video, #layanan, #kalkulator, #jam-layanan, #kontak) :is(.text-white, .text-white\/90) {
            color: #122314 !important;
        }
        html:not(.dark) :is(#promo, #video, #layanan, #kalkulator, #jam-layanan, #kontak) :is(.text-bone, .text-bone\/90, .text-fern, .text-fern\/80, .text-fern\/60) {
            color: #30322a !important;
        }
        html:not(.dark) :is(#promo, #video, #layanan, #kalkulator, #jam-layanan, #kontak) .text-sage {
            color: #525848 !important;
        }
        html:not(.dark) :is(#promo, #video, #layanan, #kalkulator, #jam-layanan, #kontak) :is(.text-sprout, .text-sprout\/60) {
            color: #15803d !important;
        }
        html:not(.dark) :is(#promo, #video, #layanan, #kalkulator, #jam-layanan, #kontak) :is(.bg-sprout, .bg-sprout\/90) {
            color: #122314 !important;
        }
        html:not(.dark) :is(#promo, #video, #layanan, #kalkulator, #jam-layanan, #kontak) :is(
            .bg-forest, .bg-forest\/80, .bg-moss, .bg-moss\/70,
            .bg-\[\#1a2d1d\], .bg-\[\#1a2d1d\]\/90, .bg-\[\#162a19\], .bg-\[\#162a19\]\/85,
            .bg-\[\#142316\]\/80, .bg-\[\#141a15\], .bg-\[\#0f1411\], .bg-\[\#080c09\],
            .bg-\[\#0a0f0c\], .bg-\[\#0e1510\], .bg-\[\#111913\], .bg-white\/5
        ) {
            background-color: #ffffff !important;
            background-image: none !important;
            border-color: rgba(48, 50, 42, 0.14) !important;
        }
        html:not(.dark) #kalkulator .bg-gradient-to-b {
            background-color: #ffffff !important;
            background-image: none !important;
            border-color: rgba(48, 50, 42, 0.14) !important;
        }
        html:not(.dark) #kalkulator :is(.bg-\[\#0a0f0c\], .bg-\[\#080c09\], .bg-\[\#162a19\], .bg-white\/5) {
            background-color: #f7f8f3 !important;
        }
        html:not(.dark) #kalkulator .bg-amber-950\/80 { background-color: #fef3c7 !important; border-color: #f59e0b !important; }
        html:not(.dark) #kalkulator .bg-sky-950\/80 { background-color: #e0f2fe !important; border-color: #38bdf8 !important; }
        html:not(.dark) #kalkulator .bg-rose-950\/80 { background-color: #ffe4e6 !important; border-color: #fb7185 !important; }
        html:not(.dark) #kalkulator .bg-moss { background-color: #e7f9dd !important; border-color: rgba(21, 128, 61, 0.35) !important; }
        html:not(.dark) #kalkulator select option { background-color: #ffffff; color: #122314; }
        html:not(.dark) #kontak .bg-moss {
            background-color: #e7f9dd !important;
            color: #15803d !important;
        }
        html:not(.dark) :is(#video, #layanan, #kalkulator, #jam-layanan, #kontak) :is(
            .border-fern\/20, .border-fern\/15, .border-fern\/30,
            .border-white\/15, .border-white\/10, .border-white\/5
        ) {
            border-color: rgba(48, 50, 42, 0.14) !important;
        }
        html:not(.dark) #kalkulator .text-amber-300 { color: #b45309 !important; }
        html:not(.dark) #kalkulator .text-sky-300 { color: #0369a1 !important; }
        html:not(.dark) #kalkulator .text-rose-300 { color: #be123c !important; }

        /* Pertahankan teks terang di atas overlay foto gelap (video & fasilitas) */
        html:not(.dark) :is(.fan-card, .video-slide-card, .solar-arc-card, .promo-3d-card) .text-white,
        html:not(.dark) :is(.fan-card, .video-slide-card, .solar-arc-card, .promo-3d-card) .text-white\/90 {
            color: #ffffff !important;
        }
        html:not(.dark) :is(.fan-card, .video-slide-card, .solar-arc-card, .promo-3d-card) .text-sprout {
            color: #68ef3f !important;
        }
        html:not(.dark) :is(.fan-card, .video-slide-card, .solar-arc-card, .promo-3d-card) :is(.text-bone, .text-fern) {
            color: #f2f5eb !important;
        }
        html:not(.dark) .fan-card .bg-forest\/80 {
            background-color: rgba(18, 35, 20, 0.85) !important;
            color: #68ef3f !important;
        }

        html:not(.dark) .promo-nav-btn {
            background: rgba(255, 255, 255, 0.9);
            color: #122314;
            border-color: rgba(48, 50, 42, 0.2);
        }
        html:not(.dark) .promo-dot {
            background: rgba(48, 50, 42, 0.25);
        }

        /* =========================================================
           DARK MODE ADAPTATIONS (untuk seksi & elemen light-authored)
           ========================================================= */
        html.dark :is(#profil, #struktur, #fasilitas, #jam-layanan) :is(
            .text-onyx, .text-slate-900, .text-slate-800, .text-slate-700
        ) {
            color: #f2f5eb !important;
        }
        html.dark :is(#profil, #struktur, #fasilitas, #jam-layanan) :is(
            .text-slate-600, .text-slate-500, .text-onyx\/85, .text-onyx\/80, .text-onyx\/70, .text-sage
        ) {
            color: #b7bda5 !important;
        }
        html.dark :is(#profil, #struktur, #fasilitas, #jam-layanan) :is(.text-verdant, .text-\[\#0A4D2E\]) {
            color: #68ef3f !important;
        }
        html.dark :is(#profil, #struktur, #fasilitas, #jam-layanan) :is(
            .bg-white, .bg-white\/95, .bg-white\/90, .bg-white\/80, .bg-white\/70,
            .bg-\[\#f7f8f3\], .bg-\[\#f7f8f3\]\/95, .bg-sproutWash\/40, .bg-slate-50
        ) {
            background-color: #224d44 !important;
            border-color: rgba(167, 243, 208, 0.22) !important;
        }
        html.dark :is(#promo, #video, #layanan, #jam-layanan, #kontak, #letak-kami) :is(
            .bg-forest, .bg-forest\/80, .bg-moss, .bg-moss\/70,
            .bg-\[\#1a2d1d\], .bg-\[\#1a2d1d\]\/90, .bg-\[\#162a19\], .bg-\[\#162a19\]\/85,
            .bg-\[\#142316\]\/80
        ) {
            background-color: #224d44 !important;
            border-color: rgba(167, 243, 208, 0.22) !important;
        }
        html.dark :is(#profil, #struktur) .bg-bone {
            background-color: #183a34 !important;
            color: #68ef3f !important;
        }
        html.dark :is(#profil, #struktur) .bg-sproutWash {
            background-color: #285a4f !important;
            color: #68ef3f !important;
        }
        html.dark #struktur :is(.bg-emerald-50, .bg-sky-50, .bg-amber-50, .bg-slate-100) {
            background-color: #285a4f !important;
            border-color: rgba(104, 239, 63, 0.3) !important;
        }
        html.dark #struktur .text-sky-700 { color: #7dd3fc !important; }
        html.dark #struktur .text-amber-700 { color: #fcd34d !important; }
        html.dark :is(#profil, #struktur, #fasilitas, #jam-layanan) :is(
            .border-onyx\/10, .border-onyx\/15, .border-slate-200, .border-white\/90, .border-white\/40, .border-emerald-200\/80
        ) {
            border-color: rgba(167, 243, 208, 0.22) !important;
        }
        html.dark #profil .bg-forest {
            background-color: #224d44 !important;
            border-color: rgba(167, 243, 208, 0.25) !important;
        }
        html.dark #kalkulator :is(.bg-\[\#0f1411\], .bg-\[\#141a15\]) {
            background-color: #224d44 !important;
            border-color: rgba(167, 243, 208, 0.22) !important;
        }
        html.dark #kalkulator .bg-gradient-to-b {
            background-color: #224d44 !important;
            background-image: none !important;
            border-color: rgba(104, 239, 63, 0.28) !important;
        }
        html.dark #kalkulator :is(.bg-\[\#080c09\], .bg-\[\#0a0f0c\], .bg-\[\#162a19\]) {
            background-color: #183a34 !important;
            border-color: rgba(167, 243, 208, 0.2) !important;
        }
        html.dark #kalkulator .text-sage {
            color: #c5e6de !important;
        }
        html.dark #kalkulator select option {
            background-color: #183a34;
            color: #f4faf8;
        }

        .display-tight {
            line-height: 0.88;
            letter-spacing: -0.028em;
        }
        .display-tight-sm {
            line-height: 0.94;
            letter-spacing: -0.02em;
        }

        .hairline-dark {
            border: 1px solid rgba(183, 189, 165, 0.22);
        }
        .hairline-light {
            border: 1px solid rgba(48, 50, 42, 0.14);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Animasi Jantung 3D Berdetak Mantap */
        @keyframes heartPulse {
            0%, 100% { transform: scale(1); }
            14% { transform: scale(1.08); }
            28% { transform: scale(1); }
            42% { transform: scale(1.05); }
            70% { transform: scale(1); }
        }
        .heart-beating {
            animation: heartPulse 1.15s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spinSlow 38s linear infinite;
        }

        /* Transisi Halus Kartu 3D Solar Arc */
        .solar-card-transition {
            transition: transform 0.85s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.85s ease, z-index 0.85s ease;
        }

        /* ── 3D PROMO CAROUSEL (REFERENCE MATCH) ── */
        .promo-3d-wrapper {
            width: 100%;
            position: relative;
            margin: 1.5rem 0 1rem;
        }
        .promo-cards-track {
            position: relative;
            height: 380px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1100px;
        }
        .promo-3d-card {
            position: absolute;
            width: 260px;
            height: 350px;
            border-radius: 24px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.65s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 20px 50px rgba(0,0,0,0.65);
            border: 1px solid rgba(255,255,255,0.18);
            background: #142617;
            display: flex;
            flex-direction: column;
            user-select: none;
        }
        .promo-3d-card .promo-card-img-wrap {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        .promo-3d-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .promo-3d-card:hover img {
            transform: scale(1.08);
        }
        .promo-3d-card .promo-card-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 3rem 1.25rem 1.25rem;
            background: linear-gradient(to top, rgba(10,31,21,0.98) 0%, rgba(10,31,21,0.85) 55%, rgba(10,31,21,0.3) 85%, transparent 100%);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .promo-card-tag {
            font-size: 0.68rem;
            font-weight: 700;
            color: #68ef3f;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }
        .promo-card-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: white;
            line-height: 1.25;
            margin-bottom: 0.35rem;
        }
        .promo-card-price {
            font-size: 0.88rem;
            font-weight: 800;
            color: #68ef3f;
        }

        /* Posisi Kartu 3D */
        .promo-3d-card[data-pos="-2"] {
            transform: translateX(-370px) rotateY(36deg) scale(0.68);
            filter: brightness(0.35) blur(1.5px);
            z-index: 1;
        }
        .promo-3d-card[data-pos="-1"] {
            transform: translateX(-210px) rotateY(20deg) scale(0.85);
            filter: brightness(0.6);
            z-index: 2;
        }
        .promo-3d-card[data-pos="0"] {
            transform: translateX(0) rotateY(0) scale(1.08);
            filter: brightness(1);
            z-index: 5;
            border-color: rgba(104,239,63,0.7);
            box-shadow: 0 25px 60px rgba(0,0,0,0.85), 0 0 35px rgba(104,239,63,0.3);
        }
        .promo-3d-card[data-pos="1"] {
            transform: translateX(210px) rotateY(-20deg) scale(0.85);
            filter: brightness(0.6);
            z-index: 2;
        }
        .promo-3d-card[data-pos="2"] {
            transform: translateX(370px) rotateY(-36deg) scale(0.68);
            filter: brightness(0.35) blur(1.5px);
            z-index: 1;
        }
        .promo-3d-card[data-pos="99"] {
            opacity: 0;
            pointer-events: none;
            transform: scale(0.5);
        }

        @media (max-width: 768px) {
            .promo-cards-track { height: 320px; }
            .promo-3d-card { width: 200px; height: 290px; }
            .promo-3d-card[data-pos="-2"] { transform: translateX(-240px) rotateY(36deg) scale(0.62); }
            .promo-3d-card[data-pos="-1"] { transform: translateX(-130px) rotateY(20deg) scale(0.8); }
            .promo-3d-card[data-pos="0"]  { transform: translateX(0) rotateY(0) scale(1.04); }
            .promo-3d-card[data-pos="1"]  { transform: translateX(130px) rotateY(-20deg) scale(0.8); }
            .promo-3d-card[data-pos="2"]  { transform: translateX(240px) rotateY(-36deg) scale(0.62); }
        }
        @media (max-width: 480px) {
            .promo-cards-track { height: 290px; }
            .promo-3d-card { width: 175px; height: 260px; }
            .promo-3d-card[data-pos="-2"] { transform: translateX(-170px) rotateY(36deg) scale(0.55); }
            .promo-3d-card[data-pos="-1"] { transform: translateX(-95px) rotateY(20deg) scale(0.75); }
            .promo-3d-card[data-pos="0"]  { transform: translateX(0) rotateY(0) scale(1.02); }
            .promo-3d-card[data-pos="1"]  { transform: translateX(95px) rotateY(-20deg) scale(0.75); }
            .promo-3d-card[data-pos="2"]  { transform: translateX(170px) rotateY(-36deg) scale(0.55); }
        }

        .promo-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.25rem;
            margin-top: 1.5rem;
        }
        .promo-nav-btn {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(18, 35, 20, 0.75);
            color: white;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(12px);
        }
        .promo-nav-btn:hover {
            background: rgba(104,239,63,0.2);
            border-color: rgba(104,239,63,0.6);
            color: #68ef3f;
            transform: scale(1.1);
        }
        .promo-dots {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .promo-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: rgba(255,255,255,0.25);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .promo-dot.on {
            background: #68ef3f;
            width: 26px;
        }

        @keyframes slowZoom {
            from { transform: scale(1.03); }
            to { transform: scale(1.12); }
        }
        .animate-slow-zoom {
            animation: slowZoom 22s ease-in-out infinite alternate;
        }

        /* Dropdown animation */
        .nav-dropdown { opacity: 0; visibility: hidden; transform: translateY(-8px); transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .nav-dropdown-trigger:hover .nav-dropdown,
        .nav-dropdown-trigger:focus-within .nav-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
        .nav-dropdown-trigger:hover .nav-chevron { transform: rotate(180deg); }
        .nav-chevron { transition: transform 0.25s ease; }
        /* Mobile menu */
        .mobile-panel { max-height: 0; overflow: hidden; transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1); }
        .mobile-panel.is-open { max-height: 820px; }
        .mobile-sub { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .mobile-sub.is-open { max-height: 360px; }
    </style>
    @stack('styles')
</head>
<body class="selection:bg-sprout selection:text-forest min-h-screen flex flex-col bg-bone text-onyx dark:bg-forest dark:text-bone transition-colors duration-300">

    @include('layouts.partials.public-header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('layouts.partials.public-footer')

    @include('layouts.partials.doctor-widget')

    @stack('scripts')
</body>
</html>
