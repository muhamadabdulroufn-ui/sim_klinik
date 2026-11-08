import React, { useState, useEffect, useRef } from 'react';
import { 
    Phone, 
    ArrowUpRight, 
    ArrowRight, 
    ChevronLeft, 
    ChevronRight, 
    MessageCircle, 
    ExternalLink, 
    Play, 
    Menu, 
    X, 
    Clock, 
    Award, 
    Sparkles, 
    ShieldCheck, 
    Stethoscope, 
    Activity, 
    HeartPulse, 
    MapPin, 
    Plus,
    GraduationCap,
    CheckCircle2,
    Compass,
    Target,
    LogIn
} from 'lucide-react';
import LoginPage from './LoginPage';

// Komponen Video Jantung dengan Real-Time Luma-Keying (Menghapus Latar Belakang Hitam 100%)
function TransparentHeartbeat() {
    const videoRef = useRef(null);
    const canvasRef = useRef(null);

    useEffect(() => {
        const video = videoRef.current;
        const canvas = canvasRef.current;
        if (!video || !canvas) return;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        let animId;

        const processFrame = () => {
            if (video.readyState >= 2) {
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                try {
                    const frame = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const data = frame.data;
                    const len = data.length;

                    for (let i = 0; i < len; i += 4) {
                        const r = data[i];
                        const g = data[i + 1];
                        const b = data[i + 2];
                        
                        // Menghapus latar belakang hitam (Luma Thresholding)
                        const maxVal = Math.max(r, g, b);
                        if (maxVal < 42) {
                            data[i + 3] = 0; // Transparan 100%
                        } else if (maxVal < 90) {
                            data[i + 3] = Math.round(((maxVal - 42) / 48) * 255); // Feathering lembut
                        }
                    }
                    ctx.putImageData(frame, 0, 0);
                } catch (e) {
                    // Fallback
                }
            }
            animId = requestAnimationFrame(processFrame);
        };

        video.play().catch(() => {});
        animId = requestAnimationFrame(processFrame);
        return () => cancelAnimationFrame(animId);
    }, []);

    return (
        <div className="relative w-[440px] sm:w-[540px] lg:w-[620px] h-[460px] sm:h-[540px] lg:h-[600px] flex items-center justify-center pointer-events-none">
            {/* Sumber Video Tersembunyi */}
            <video
                ref={videoRef}
                src="/gemini_generated_video_c00aa5e8.mp4"
                autoPlay
                loop
                muted
                playsInline
                crossOrigin="anonymous"
                className="hidden"
            />
            {/* Canvas Output Transparan Tanpa Hitam (Jantung Diperlebar Mantap + Efek Pendar Hijau Aktif) */}
            <canvas
                ref={canvasRef}
                width={480}
                height={540}
                className="w-full h-full object-contain filter drop-shadow-[0_0_45px_rgba(124,214,107,0.75)] drop-shadow-[0_20px_35px_rgba(0,0,0,0.25)] scale-x-[1.32] transform"
            />
        </div>
    );
}

export default function App() {
    const [currentView, setCurrentView] = useState('landing'); // 'landing' | 'login'
    const [authTab, setAuthTab] = useState('login'); // 'login' | 'register'
    const [currentUser, setCurrentUser] = useState(null);

    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [showTopBar, setShowTopBar] = useState(false);
    const [isScrolled, setIsScrolled] = useState(false);
    const [activeVideoTab, setActiveVideoTab] = useState(0);
    const [videoPlaying, setVideoPlaying] = useState(false);
    
    // State Carousel Layanan Melingkar Otomatis
    const [activeServiceIdx, setActiveServiceIdx] = useState(0);
    const [isAutoPlaying, setIsAutoPlaying] = useState(true);

    const youtubeVideos = [
        {
            id: "_WqTZAoy3fI",
            title: "Pelayanan Kesehatan & Pengabdian Medis",
            url: "https://www.youtube-nocookie.com/embed/_WqTZAoy3fI?autoplay=1",
            originalLink: "https://www.youtube.com/watch?v=_WqTZAoy3fI",
            desc: "Dedikasi dokter penanggung jawab dan tim medis dalam melayani faskes BPJS dan civitas akademika."
        },
        {
            id: "6i0NBWCYFjI",
            title: "Profil & Fasilitas Klinik Pratama UNUSA",
            url: "https://www.youtube-nocookie.com/embed/6i0NBWCYFjI?autoplay=1",
            originalLink: "https://www.youtube.com/watch?v=6i0NBWCYFjI",
            desc: "Pengenalan fasilitas sterilisasi, sarana IGD primer, dan sistem penanganan pasien terintegrasi."
        }
    ];

    // 8 LAYANAN KLINIS LENGKAP UNUSA DENGAN FOTO ASLI KLINIK
    const clinicServices = [
        { 
            id: 1, 
            title: "Pengobatan Umum & Demam", 
            badge: "Pemeriksaan Primer",
            image: "/gambar2.jpeg",
            desc: "Diagnosis berbasis bukti untuk demam akut, infeksi pernapasan, hipertensi, dan keluhan umum harian." 
        },
        { 
            id: 2, 
            title: "Tindakan Bedah Minor", 
            badge: "One-Day Care",
            image: "/gambar3.jpeg",
            desc: "Pembedahan mata ikan, ekstraksi kuku steril, penanganan luka robek, dan tindakan bedah rawat jalan." 
        },
        { 
            id: 3, 
            title: "Laboratorium Sederhana", 
            badge: "Hasil Instan 5 Mnt",
            image: "/gambar4.jpeg",
            desc: "Skrining instan kadar Glukosa Darah Acak (GDA), Asam Urat, dan Kolesterol total langsung di tempat." 
        },
        { 
            id: 4, 
            title: "Nebulizer & Terapi Inhalasi", 
            badge: "Pelega Cepat",
            image: "/gambar5.jpeg",
            desc: "Inhalasi pelega saluran napas cepat untuk asma akut dan sesak dengan pemantauan saturasi oksigen." 
        },
        { 
            id: 5, 
            title: "Skrining Penyakit Kronis", 
            badge: "Pemantauan Prolanis",
            image: "/gambar6.jpeg",
            desc: "Manajemen rutin diabetes melitus, pemantauan tekanan darah, dan konseling pencegahan komplikasi." 
        },
        { 
            id: 6, 
            title: "Konsultasi Medis & Farmasi", 
            badge: "Farmasi Terpadu",
            image: "/gambar7.jpeg",
            desc: "Pelayanan resep obat rasional, pemantauan efek samping, dan edukasi kepatuhan terapi dari apoteker." 
        },
        { 
            id: 7, 
            title: "Pemeriksaan Kesehatan Berkala", 
            badge: "Medical Check-Up",
            image: "/gambar8.jpeg",
            desc: "Pemeriksaan fisik komprehensif untuk syarat akademik, kerja, dan evaluasi kebugaran rutin civitas." 
        },
        { 
            id: 8, 
            title: "Triase & Faskes BPJS", 
            badge: "Mitra Faskes Resmi",
            image: "/gambar1.jpeg",
            desc: "Layanan tingkat pertama resmi terakreditasi dengan sistem penanganan cepat dan alur rujukan terpadu." 
        },
    ];

    // Otomatis Berputar Sendiri Mengikuti Siklus Busur Matahari (Terbit dari Kiri -> Puncak Tengah -> Tenggelam ke Kanan)
    useEffect(() => {
        if (!isAutoPlaying) return;
        const timer = setInterval(() => {
            setActiveServiceIdx((prev) => (prev - 1 + clinicServices.length) % clinicServices.length);
        }, 3400);
        return () => clearInterval(timer);
    }, [isAutoPlaying, clinicServices.length]);

    // Auto-Show Topbar saat kursor mouse berada di bibir atas layar (<= 75px)
    useEffect(() => {
        const handleMouseMove = (e) => {
            if (e.clientY <= 75) {
                setShowTopBar(true);
            } else if (e.clientY > 120 && !mobileMenuOpen) {
                setShowTopBar(false);
            }
        };
        window.addEventListener('mousemove', handleMouseMove);
        return () => window.removeEventListener('mousemove', handleMouseMove);
    }, [mobileMenuOpen]);

    // Deteksi Scroll untuk Adaptasi Kontras Warna Topbar (Hero Hijau vs Konten Terang)
    useEffect(() => {
        const handleScroll = () => {
            setIsScrolled(window.scrollY > 400);
        };
        window.addEventListener('scroll', handleScroll);
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    const handlePrevService = () => {
        setActiveServiceIdx((prev) => (prev + 1) % clinicServices.length);
    };

    const handleNextService = () => {
        setActiveServiceIdx((prev) => (prev - 1 + clinicServices.length) % clinicServices.length);
    };

    const handlePlayVideo = () => {
        setVideoPlaying(true);
    };

    const handleTabChange = (idx) => {
        setActiveVideoTab(idx);
        setVideoPlaying(false);
    };

    if (currentView === 'login') {
        return (
            <LoginPage 
                initialTab={authTab}
                onBackToHome={() => setCurrentView('landing')}
                onLoginSuccess={(user) => {
                    setCurrentUser(user);
                    alert(`Autentikasi Berhasil!\n\nSelamat datang: ${user.name}\nPeran: ${user.role.toUpperCase()}\n\nSistem siap dihubungkan ke Dashboard ${user.role.toUpperCase()} begitu referensi layout dikirimkan.`);
                }}
            />
        );
    }

    return (
        <div className="relative min-h-screen bg-[#F4F7F5] text-[#0E1A14] font-sans antialiased selection:bg-[#F2B705] selection:text-black overflow-x-hidden">
            
            {/* AMBIENT BACKGROUND GLOWING ORBS (BERGERAK DI LATAR BELAKANG UNTUK MEMPERKUAT EFEK KACA) */}
            <div className="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
                <div className="absolute -top-32 -left-32 size-[500px] rounded-full bg-[#7CD66B]/25 blur-[130px] animate-pulse-glow"></div>
                <div className="absolute top-[25%] -right-40 size-[650px] rounded-full bg-[#0F7B45]/18 blur-[160px] animate-float-slow"></div>
                <div className="absolute top-[55%] -left-40 size-[600px] rounded-full bg-[#7CD66B]/20 blur-[150px] animate-pulse-glow"></div>
                <div className="absolute top-[80%] right-10 size-[550px] rounded-full bg-[#0A5C36]/15 blur-[140px] animate-float-slow"></div>
                <div className="absolute -bottom-40 left-1/3 size-[550px] rounded-full bg-[#F2B705]/12 blur-[140px] animate-float-reverse"></div>
            </div>

            {/* INVISIBLE TOP HOVER SENSOR (Sensor kursor mendekat ke bibir atas layar) */}
            <div 
                onMouseEnter={() => setShowTopBar(true)}
                className="fixed top-0 left-0 right-0 h-6 z-50 pointer-events-auto"
                aria-hidden="true"
            />

            {/* ========================================================
                AUTO-SHOW TOPBAR — ULTRA-CLEAR GLASSIFY (HAMPIR TRANSPARAN)
                ======================================================== */}
            <header 
                onMouseEnter={() => setShowTopBar(true)}
                onMouseLeave={() => { if (!mobileMenuOpen) setShowTopBar(false); }}
                className={`fixed top-3 inset-x-3 sm:inset-x-6 lg:inset-x-8 z-50 transition-all duration-300 ease-out max-w-[1380px] mx-auto ${
                    showTopBar || mobileMenuOpen 
                        ? 'translate-y-0 opacity-100 pointer-events-auto' 
                        : '-translate-y-24 opacity-0 pointer-events-none'
                }`}
            >
                <nav className={`w-full rounded-full transition-all duration-300 px-4 sm:px-6 py-2.5 flex items-center justify-between shadow-[0_8px_32px_rgba(0,0,0,0.12)] flex-nowrap ${
                    isScrolled 
                        ? 'border border-slate-200/90 bg-white/80 backdrop-blur-2xl text-slate-800' 
                        : 'border border-white/40 bg-white/15 backdrop-blur-2xl text-white'
                }`}>
                        
                        {/* Logo */}
                        <a href="#" className="flex items-center gap-3 font-extrabold tracking-tight group shrink-0 whitespace-nowrap">
                            <div className="relative grid size-8 place-items-center rounded-xl text-white text-base font-black shadow-md shadow-[#0A5C36]/25 transition-transform duration-300 group-hover:scale-105"
                                 style={{ background: 'linear-gradient(135deg,#0A5C36,#1FA45B 60%,#7CD66B)' }}>
                                <span>+</span>
                                <span className="absolute -top-0.5 -right-0.5 flex size-2">
                                    <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#F2B705] opacity-75"></span>
                                    <span className="relative inline-flex size-2 rounded-full bg-[#F2B705]"></span>
                                </span>
                            </div>
                            <div className="flex flex-col">
                                <span className={`text-sm sm:text-base font-heading font-black tracking-tight leading-none transition-colors duration-200 ${
                                    isScrolled ? 'text-[#0A4D2E]' : 'text-white drop-shadow-xs'
                                }`}>
                                    Klinik Pratama UNUSA
                                </span>
                                <span className={`text-[10px] font-semibold tracking-wider transition-colors duration-200 ${
                                    isScrolled ? 'text-[#5B6B62]' : 'text-emerald-100'
                                }`}>
                                    Mitra Faskes Resmi Surabaya
                                </span>
                            </div>
                        </a>

                        {/* Menu Desktop (1 Baris Memanjang, Tidak Terpotong 2 Layer) */}
                        <div className={`hidden lg:flex items-center gap-4 xl:gap-6 text-[12.5px] xl:text-[13px] font-bold transition-colors duration-200 flex-nowrap shrink-0 ${
                            isScrolled ? 'text-[#4A5D52]' : 'text-white/95'
                        }`}>
                            <a href="#layanan" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Layanan Medis
                            </a>
                            <a href="#video" className={`whitespace-nowrap transition hover:-translate-y-0.5 flex items-center gap-1.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                <span>Video Profil</span>
                                <span className={`size-1.5 rounded-full animate-ping ${isScrolled ? 'bg-[#0F7B45]' : 'bg-[#F2B705]'}`}></span>
                            </a>
                            <a href="#profil" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Visi & Misi
                            </a>
                            <a href="#standar" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Standar Klinis
                            </a>
                            <a href="#solusi" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Solusi Pasien
                            </a>
                            <a href="#promo" className={`whitespace-nowrap transition hover:-translate-y-0.5 flex items-center gap-1 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                <span>Promo</span>
                                <span className="rounded-full bg-[#F2B705] text-[#2a2000] px-1.5 py-0.2 text-[9px] font-extrabold shadow-sm">Hot</span>
                            </a>
                            <a href="#jadwal" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Jadwal & Kontak
                            </a>
                        </div>

                        {/* Aksi Kanan (Memanjang 1 Baris Lega, Tidak Mepet / 2 Layer) */}
                        <div className="flex items-center gap-2 sm:gap-3 ml-3 lg:ml-6 shrink-0 flex-nowrap">
                            <button
                                onClick={() => {
                                    setAuthTab('login');
                                    setCurrentView('login');
                                }}
                                className={`inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-full text-xs sm:text-sm font-bold whitespace-nowrap transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer ${
                                    isScrolled 
                                        ? 'bg-emerald-50 text-[#0A5C36] border border-[#0A5C36]/25 hover:bg-[#0A5C36] hover:text-white' 
                                        : 'border border-white/40 bg-white/20 text-white hover:bg-white hover:text-[#0A5C36]'
                                }`}
                            >
                                <LogIn className="size-3.5" />
                                <span>Masuk SIM</span>
                            </button>

                            <button 
                                onClick={() => {
                                    setAuthTab('register');
                                    setCurrentView('login');
                                }}
                                className="relative group overflow-hidden rounded-full px-4 sm:px-5 py-2 sm:py-2.5 text-xs sm:text-sm font-extrabold text-white shadow-lg shadow-[#0F7B45]/25 whitespace-nowrap transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer"
                                style={{ background: 'linear-gradient(135deg,#0A5C36,#1FA45B 60%,#7CD66B)' }}
                            >
                                <span className="relative z-10 flex items-center gap-1.5">
                                    <span>Daftar</span>
                                    <span className="text-[#F2B705] font-black">+</span>
                                </span>
                                <div className="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full"></div>
                            </button>

                            <button 
                                onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                                className={`lg:hidden grid size-10 place-items-center rounded-full border shadow-sm transition-colors cursor-pointer ${
                                    isScrolled ? 'bg-white/80 border-slate-200 text-slate-800' : 'bg-white/20 border-white/40 text-white'
                                }`}
                                aria-label="Toggle Menu"
                            >
                                {mobileMenuOpen ? <X className="size-5" /> : <Menu className="size-5" />}
                            </button>
                        </div>
                    </nav>

                    {/* Mobile Dropdown Menu */}
                    {mobileMenuOpen && (
                        <div className="mt-2 w-full rounded-3xl border border-white/60 bg-white/90 backdrop-blur-2xl p-5 shadow-2xl lg:hidden space-y-2 animate-in fade-in slide-in-from-top-3">
                            {[
                                { name: 'Layanan Medis', href: '#layanan' },
                                { name: 'Video Profil', href: '#video' },
                                { name: 'Visi & Misi', href: '#profil' },
                                { name: 'Standar Klinis', href: '#standar' },
                                { name: 'Solusi Pasien', href: '#solusi' },
                                { name: 'Promo & Paket', href: '#promo' },
                                { name: 'Jadwal & Kontak', href: '#jadwal' },
                            ].map((item) => (
                                <a 
                                    key={item.name} 
                                    href={item.href} 
                                    onClick={() => setMobileMenuOpen(false)}
                                    className="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm font-bold text-slate-800 hover:bg-[#E8EFEA] hover:text-[#0A5C36] transition"
                                >
                                    <span>{item.name}</span>
                                    <ArrowRight className="size-4 opacity-40" />
                                </a>
                            ))}
                            <div className="pt-3 border-t border-slate-200/80 grid grid-cols-2 gap-2">
                                <button
                                    onClick={() => {
                                        setMobileMenuOpen(false);
                                        setAuthTab('login');
                                        setCurrentView('login');
                                    }}
                                    className="flex items-center justify-center gap-1.5 rounded-xl border border-[#0A5C36]/30 bg-emerald-50 px-3 py-2.5 text-xs font-bold text-[#0A5C36]"
                                >
                                    <LogIn className="size-3.5" />
                                    <span>Masuk SIM</span>
                                </button>
                                <button
                                    onClick={() => {
                                        setMobileMenuOpen(false);
                                        setAuthTab('register');
                                        setCurrentView('login');
                                    }}
                                    className="flex items-center justify-center gap-1.5 rounded-xl bg-[#0A5C36] text-white px-3 py-2.5 text-xs font-bold"
                                >
                                    <span>Daftar Pasien +</span>
                                </button>
                            </div>
                        </div>
                    )}
                </header>

                {/* MAIN WRAPPER CONTAINER — FULL-WIDTH EDGE-TO-EDGE DENGAN SPASI ANTAR KONTEN */}
                <div className="w-full space-y-12 sm:space-y-16">

                    {/* ========================================================
                        ISLAND 1: HERO SECTION — FULL KANAN-KIRI-ATAS & LENGKUNGAN ORGANIK BAWAH
                        ======================================================== */}
                    <section id="hero" className="relative w-full overflow-hidden rounded-t-none rounded-b-[3.5rem] sm:rounded-b-[4.5rem] lg:rounded-b-[5rem] text-white shadow-2xl border-b border-white/20"
                             style={{ 
                                 background: 'radial-gradient(75% 90% at 85% 15%, rgba(124,214,107,0.65), transparent 60%), radial-gradient(60% 70% at 5% 95%, rgba(6,48,29,0.85), transparent 65%), linear-gradient(135deg, #0A5C36 0%, #0F7B45 50%, #1FA45B 100%)',
                                 minHeight: '760px',
                                 padding: '88px clamp(24px, 5vw, 84px) 0',
                             }}>
                    
                    {/* Glowing Mesh Orbs Di Dalam Hero */}
                    <div className="pointer-events-none absolute top-10 right-1/4 size-96 rounded-full bg-[#7CD66B]/30 blur-[90px] animate-pulse-glow"></div>
                    <div className="pointer-events-none absolute bottom-0 left-10 size-80 rounded-full bg-[#06301d]/60 blur-[100px]"></div>

                    <div className="relative z-10 grid items-end gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                        
                        {/* Kiri: Teks & CTA */}
                        <div className="pb-12 sm:pb-16 max-w-2xl">
                            
                            {/* Glass Badge Kategori */}
                            <div className="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-bold tracking-wide backdrop-blur-xl border border-white/30 bg-white/15 shadow-sm">
                                <Award className="size-4 text-[#F2B705]" />
                                <span>Penanggung Jawab Klinis Resmi</span>
                            </div>

                            {/* Nama Dokter Headline */}
                            <h1 className="mt-5 text-[clamp(2.75rem,6.5vw,5.5rem)] font-black leading-[1.05] tracking-tight drop-shadow-[0_4px_16px_rgba(0,0,0,0.18)] text-white">
                                <span className="font-bold text-white/90 block">dr. David Sajid</span>
                                <span className="block text-white">Muhammad</span>
                            </h1>

                            <p className="mt-5 text-base sm:text-lg leading-relaxed text-white/90 max-w-xl font-medium">
                                Pelayanan kesehatan primer berbasis bukti di lingkungan Universitas Nahdlatul Ulama Surabaya. Ketepatan diagnosis, fasilitas steril, dan kenyamanan pasien tanpa antrean berbelit.
                            </p>

                            {/* Tombol CTA Hero */}
                            <div className="mt-8 flex flex-wrap items-center gap-3.5">
                                <button 
                                    onClick={() => {
                                        setAuthTab('register');
                                        setCurrentView('login');
                                    }}
                                    className="group inline-flex items-center gap-2.5 rounded-full bg-white px-7 py-4 text-sm font-black tracking-wide text-[#0A4D2E] shadow-2xl transition-all duration-300 hover:scale-105 hover:bg-emerald-50 active:scale-95"
                                >
                                    <span>Daftar Konsultasi SIM</span>
                                    <span className="grid size-5 place-items-center rounded-full bg-[#0A4D2E] text-[#F2B705] text-xs font-black transition-transform duration-300 group-hover:rotate-90">
                                        +
                                    </span>
                                </button>

                                <a 
                                    href="#video" 
                                    className="inline-flex items-center gap-2.5 rounded-full px-6 py-4 text-sm font-bold text-white backdrop-blur-xl border border-white/35 bg-white/15 shadow-lg transition-all duration-300 hover:scale-105 hover:bg-white/25"
                                >
                                    <Play className="size-4 fill-white" />
                                    <span>Tonton Video Profil</span>
                                </a>
                            </div>

                            {/* Statistik */}
                            <div className="mt-12 flex items-center gap-10 border-t border-white/20 pt-8">
                                <div>
                                    <b className="block text-4xl sm:text-5xl font-black leading-none tracking-tight">20+</b>
                                    <small className="text-xs sm:text-sm font-semibold text-white/80 mt-1 block">Tahun Pengabdian Medis</small>
                                </div>
                                <div className="h-12 w-px bg-white/25"></div>
                                <div>
                                    <b className="block text-4xl sm:text-5xl font-black leading-none tracking-tight">300+</b>
                                    <small className="text-xs sm:text-sm font-semibold text-white/80 mt-1 block">Tindakan Klinis per Bulan</small>
                                </div>
                            </div>
                        </div>

                        {/* Kanan: Figur Dokter & Floating Animated Glass Badges */}
                        <div className="relative mx-auto flex w-full max-w-2xl items-end justify-center self-stretch" style={{ minHeight: '520px' }}>
                            
                            {/* FLOATING GLASS BADGE 1 (BERGERAK PERLAHAN - FLOAT SLOW) */}
                            <div className="animate-float-slow absolute top-8 -left-4 sm:left-0 z-20 max-w-[240px] rounded-2xl px-4 py-3 text-xs font-bold leading-snug backdrop-blur-2xl border border-white/35 bg-white/20 text-white shadow-[0_16px_36px_rgba(0,0,0,0.22)]">
                                <div className="flex items-center gap-2.5 mb-1">
                                    <span className="relative flex size-2.5">
                                        <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#7CD66B] opacity-80"></span>
                                        <span className="relative inline-flex size-2.5 rounded-full bg-[#7CD66B]"></span>
                                    </span>
                                    <span className="text-[10px] uppercase tracking-wider text-emerald-200 font-extrabold">Fasilitas Resmi</span>
                                </div>
                                <span>Mitra Faskes BPJS & Civitas UNUSA</span>
                            </div>

                            {/* FLOATING GLASS BADGE 2 (BERGERAK BERLAWANAN - FLOAT REVERSE) */}
                            <div className="animate-float-reverse absolute bottom-24 -right-2 sm:right-2 z-20 max-w-[250px] rounded-2xl px-4 py-3 text-xs font-bold leading-snug backdrop-blur-2xl border border-white/35 bg-white/20 text-white shadow-[0_16px_36px_rgba(0,0,0,0.22)]">
                                <div className="flex items-center gap-2 mb-1">
                                    <ShieldCheck className="size-4 text-[#F2B705]" />
                                    <span className="text-[10px] uppercase tracking-wider text-amber-200 font-extrabold">Pelayanan Paripurna</span>
                                </div>
                                <span>Steril Bedah Minor, Laboratorium & Terapi Uap</span>
                            </div>

                            {/* BAYANGAN REALISTIS DI BELAKANG DOKTER (HALO DEPTH SHADOW) */}
                            <div className="absolute bottom-4 w-[420px] h-[520px] rounded-full bg-black/40 blur-3xl -z-0 pointer-events-none"></div>
                            <div className="absolute bottom-12 w-[360px] h-[460px] rounded-full bg-[#06301d]/60 blur-2xl -z-0 pointer-events-none"></div>

                            {/* FOTO DOKTER CUTOUT TRANSPARAN HD (DIPERBESAR & TINGGI MENJULANG) */}
                            <img 
                                src="/doctor-male-4.png" 
                                alt="dr. David Sajid Muhammad"
                                className="relative z-10 w-full max-w-[560px] lg:max-w-[620px] object-contain object-bottom drop-shadow-[0_32px_55px_rgba(0,0,0,0.45)] contrast-[1.07] brightness-[1.02] saturate-[1.08]"
                                style={{ maxHeight: '700px' }}
                                loading="eager"
                            />
                        </div>

                    </div>
                </section>


                {/* ========================================================
                    ISLAND 2: LAYANAN — KARTU KIPAS BUSUR (FAN DECK)
                    ======================================================== */}
                <section id="layanan" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_12px_40px_rgba(10,77,46,0.04)]">
                    
                    {/* Header Layanan Bersih & Berwibawa */}
                    <div className="mb-8 sm:mb-10 pb-6 border-b border-[#0A4D2E]/10">
                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/80 border border-emerald-900/10 text-emerald-800 text-xs font-bold tracking-wider uppercase mb-3 shadow-xs">
                            <span className="w-2 h-2 rounded-full bg-[#0F7B45] animate-pulse"></span>
                            Spesialisasi & Tindakan Klinis
                        </div>
                        <h2 className="text-3xl sm:text-4xl lg:text-[2.75rem] font-black tracking-tight text-[#0E1A14] leading-[1.15]">
                            Keahlian Klinis dalam <br className="hidden sm:inline" />
                            <span className="text-[#0A4D2E]">Satu Faskes Terpadu</span>
                        </h2>
                    </div>

                    {/* 3D SOLAR ARC CAROUSEL (LENGKUNGAN BUSUR LINGKARAN MURNI — UKURAN BESAR & BAYANGAN BAWAH REALISTIS) */}
                    <div 
                        className="relative overflow-hidden py-12 select-none" 
                        style={{ height: '760px', margin: '0 -20px' }}
                    >
                        {clinicServices.map((service, idx) => {
                            const N = clinicServices.length;
                            let offset = ((idx - activeServiceIdx + N) % N);
                            if (offset > N / 2) offset -= N;

                            // Posisi Busur Lingkaran Presisi untuk Kartu Ukuran Besar (390px x 565px)
                            const solarArcPositions = {
                                '0':  { x: 0,    y: 0,   rot: 0,     opacity: 1,    z: 40 },
                                '-1': { x: -415, y: 52,  rot: -13.5, opacity: 0.96, z: 30 },
                                '1':  { x: 415,  y: 52,  rot: 13.5,  opacity: 0.96, z: 30 },
                                '-2': { x: -800, y: 195, rot: -27,   opacity: 0.75, z: 20 },
                                '2':  { x: 800,  y: 195, rot: 27,    opacity: 0.75, z: 20 },
                            };

                            const isOutside = Math.abs(offset) > 2;
                            const pos = solarArcPositions[String(offset)] || { 
                                x: offset < 0 ? -1180 : 1180, 
                                y: 420, 
                                rot: offset < 0 ? -40 : 40, 
                                opacity: 0, 
                                z: 0 
                            };

                            return (
                                <div 
                                    key={service.id}
                                    onClick={() => setActiveServiceIdx(idx)}
                                    onMouseEnter={() => setIsAutoPlaying(false)}
                                    onMouseLeave={() => setIsAutoPlaying(true)}
                                    className="absolute block text-white group cursor-pointer"
                                    style={{
                                        width: '390px',
                                        height: '565px',
                                        left: '50%',
                                        top: '25px',
                                        marginLeft: '-195px',
                                        zIndex: pos.z,
                                        opacity: pos.opacity,
                                        pointerEvents: isOutside ? 'none' : 'auto',
                                        transformOrigin: '50% 100%',
                                        transform: `translate3d(${pos.x}px, ${pos.y}px, 0) rotate(${pos.rot}deg)`,
                                        transition: 'transform 0.85s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.85s ease, z-index 0.85s ease',
                                    }}
                                >
                                    {/* BAYANGAN JATUH KE BAWAH REALISTIS (HANYA JATUH KE BAWAH TANPA NODA DI ATAS) */}
                                    <div className="absolute -bottom-7 inset-x-8 h-20 rounded-[44px] bg-black/45 blur-2xl -z-10 opacity-75 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500 pointer-events-none"></div>
                                    <div className="absolute -bottom-3 inset-x-12 h-14 rounded-[40px] bg-[#0A4D2E]/35 blur-xl -z-10 opacity-60 pointer-events-none"></div>

                                    {/* WADAH KARTU DALAM DENGAN SUDUT BULAT MELENGKUNG */}
                                    <div 
                                        className="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/40 transition-transform duration-500 group-hover:scale-[1.02]"
                                        style={{
                                            boxShadow: '0 28px 56px -14px rgba(0, 0, 0, 0.45), 0 14px 28px -10px rgba(10, 77, 46, 0.3), inset 0 0 0 1px rgba(255, 255, 255, 0.35)',
                                        }}
                                    >
                                        {/* FOTO FULL BLEED BACKGROUND HD TAJAM */}
                                        <img 
                                            src={service.image} 
                                            alt={service.title}
                                            className="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 contrast-[1.08] brightness-[1.02] saturate-[1.12]"
                                        />

                                        {/* GRADASI ZAMRUD UNUSA BERSIH & MEWAH (TANPA HITAM PEKAT KUSAM) */}
                                        <div className="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/92 via-[#0F7B45]/45 to-transparent pointer-events-none transition-opacity duration-300 group-hover:opacity-85"></div>

                                        {/* Shimmer Glass Top Reflection */}
                                        <div className="absolute top-0 left-0 right-0 h-1/3 bg-gradient-to-b from-white/30 to-transparent pointer-events-none"></div>

                                        {/* FLOATING TOP GLASS: Badge & Tombol Panah Kaca */}
                                        <div className="relative z-10 flex items-start justify-between gap-2">
                                            <span className="inline-block rounded-full bg-white/30 backdrop-blur-xl px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-white border border-white/50 shadow-md">
                                                {service.badge}
                                            </span>
                                            <span className="grid size-10 place-items-center rounded-full bg-white/95 backdrop-blur-md text-[#0A4D2E] shadow-xl transition-all duration-300 group-hover:scale-110 group-hover:bg-white">
                                                <ArrowUpRight className="size-4 stroke-[3]" />
                                            </span>
                                        </div>

                                        {/* BOTTOM TEXT: Judul & Deskripsi dengan Ruang Lega */}
                                        <div className="absolute bottom-9 left-7 right-7 z-10">
                                            <h3 className="text-2xl font-black leading-snug tracking-tight text-white drop-shadow-md mb-2.5">
                                                {service.title}
                                            </h3>
                                            <p className="text-xs sm:text-sm leading-relaxed text-white/95 font-medium line-clamp-3 drop-shadow-sm border-t border-white/25 pt-3">
                                                {service.desc}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>

                    {/* PAGINATION DOTS INDICATOR (8 LAYANAN) */}
                    <div className="mt-2 flex items-center justify-center gap-2">
                        {clinicServices.map((_, i) => (
                            <button
                                key={i}
                                onClick={() => setActiveServiceIdx(i)}
                                className={`h-2 rounded-full transition-all duration-300 cursor-pointer border-0 ${
                                    activeServiceIdx === i 
                                        ? 'w-8 bg-[#0F7B45] shadow-sm' 
                                        : 'w-2 bg-slate-300 hover:bg-slate-400'
                                }`}
                                aria-label={`Pilih Layanan ${i + 1}`}
                            />
                        ))}
                    </div>

                    {/* Mobile fallback */}
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:hidden mt-4">
                        {clinicServices.map((service, idx) => (
                            <a 
                                key={service.id} 
                                href="#jadwal"
                                className="relative block rounded-3xl p-6 text-white shadow-xl transition hover:scale-[1.02] overflow-hidden min-h-[260px] flex flex-col justify-end"
                            >
                                <img src={service.image} alt={service.title} className="absolute inset-0 h-full w-full object-cover" />
                                <div className="absolute inset-0 bg-gradient-to-t from-[#06301d] via-[#0A4D2E]/80 to-transparent"></div>
                                <div className="relative z-10">
                                    <span className="inline-block rounded-full bg-white/20 backdrop-blur-md px-3 py-1 text-[10px] font-black uppercase tracking-wider text-[#F2B705] mb-2 border border-white/20">
                                        {service.badge}
                                    </span>
                                    <h3 className="text-lg font-bold mb-1.5">{service.title}</h3>
                                    <p className="text-xs text-white/85 leading-relaxed">{service.desc}</p>
                                </div>
                            </a>
                        ))}
                    </div>
                </section>


                {/* ========================================================
                    ISLAND 3: VIDEO PROFIL RESMI — FLOATING GLASS PLAYER
                    ======================================================== */}
                <section id="video" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_12px_40px_rgba(10,77,46,0.04)]">
                    
                    {/* Header Video yang Menarik & Berwibawa */}
                    <div className="max-w-3xl mb-8 sm:mb-10">
                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/80 border border-emerald-900/10 text-emerald-800 text-xs font-bold tracking-wider uppercase mb-3 shadow-xs">
                            <span className="w-2 h-2 rounded-full bg-[#0F7B45] animate-pulse"></span>
                            Dokumentasi & Tur Fasilitas
                        </div>
                        <h2 className="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0E1A14] leading-[1.15]">
                            Melihat Lebih Dekat <br className="hidden sm:inline" />
                            <span className="text-[#0A4D2E]">Pelayanan & Fasilitas Medis Kami</span>
                        </h2>
                    </div>

                    {/* Frame Video: Lebar Maksimal Megah (Full Width Pulau) + Bayangan Melayang */}
                    <div className="relative w-full mx-auto my-4">
                        
                        {/* Floor Shadow Realistis di Bawah Video */}
                        <div className="absolute -bottom-8 inset-x-8 sm:inset-x-14 h-28 bg-black/60 blur-3xl rounded-full -z-10 pointer-events-none"></div>
                        <div className="absolute -bottom-4 inset-x-16 sm:inset-x-24 h-20 bg-[#0A4D2E]/40 blur-2xl rounded-full -z-10 pointer-events-none"></div>

                        {/* Player Video Langsung (Full-Width, Border Hairline Kaca Presisi) */}
                        <div className="relative overflow-hidden rounded-[2.5rem] sm:rounded-[3.25rem] bg-black shadow-[0_35px_80px_-15px_rgba(0,0,0,0.6)] border border-white/25 w-full" style={{ aspectRatio: '16/9' }}>
                            <iframe 
                                src={`https://www.youtube.com/embed/${youtubeVideos[activeVideoTab].id}?rel=0&modestbranding=1`}
                                title={youtubeVideos[activeVideoTab].title}
                                className="absolute inset-0 w-full h-full border-0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowFullScreen
                            />
                        </div>

                    </div>

                    {/* Switcher Tabs Video Minimalis & Sejajar Presisi dengan Video */}
                    <div className="mt-5 flex items-center justify-between gap-4 w-full px-1">
                        <div className="inline-flex p-1 rounded-full bg-white/70 backdrop-blur-xl border border-white/80 shadow-xs">
                            {youtubeVideos.map((video, idx) => (
                                <button 
                                    key={idx}
                                    onClick={() => handleTabChange(idx)}
                                    className={`rounded-full px-4 sm:px-5 py-1.5 text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer ${
                                        activeVideoTab === idx 
                                            ? 'bg-[#0A4D2E] text-white shadow-xs' 
                                            : 'text-[#4A5D52] hover:text-[#0A4D2E] hover:bg-white/60'
                                    }`}
                                >
                                    Video {idx + 1}
                                </button>
                            ))}
                        </div>

                        <a 
                            href={youtubeVideos[activeVideoTab].originalLink}
                            target="_blank" 
                            rel="noopener noreferrer"
                            className="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#0F7B45] hover:text-[#0A4D2E] transition-colors group"
                        >
                            <span>Tonton di YouTube</span>
                            <ExternalLink className="size-3.5 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                        </a>
                    </div>
                </section>


                {/* ========================================================
                    ISLAND: PROFIL INSTITUSI — VISI, MISI, TUJUAN & MOTTO
                    ======================================================== */}
                <section id="profil" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_20px_50px_rgba(10,77,46,0.08)]">
                    
                    {/* Header Section */}
                    <div className="max-w-3xl mb-8 sm:mb-12">
                        <span className="inline-flex items-center gap-1.5 rounded-xl bg-white/70 backdrop-blur-md px-3.5 py-1 text-xs font-bold text-[#0F7B45] border border-white/80 shadow-xs mb-3">
                            <Award className="size-3.5 text-[#0F7B45]" />
                            Profil & Komitmen Mutu
                        </span>
                        <h2 className="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0E1A14] leading-[1.15]">
                            Landasan Visi, Misi & <br className="hidden sm:inline" />
                            <span className="text-[#0A4D2E]">Komitmen Pelayanan Medis</span>
                        </h2>
                        <p className="mt-3.5 text-sm sm:text-base text-[#5B6B62] leading-relaxed max-w-2xl">
                            Dedikasi institusional Klinik Pratama UNUSA dalam mewujudkan pelayanan kesehatan primer berstandar tinggi, profesional, dan akuntabel bagi seluruh sivitas dan masyarakat.
                        </p>
                    </div>

                    {/* HERO MOTTO BANNER */}
                    <div className="group relative overflow-hidden rounded-[2.5rem] p-8 sm:p-10 text-white shadow-[0_20px_50px_-10px_rgba(6,48,29,0.45)] border border-emerald-500/30 mb-8 transition-all duration-500 hover:-translate-y-1 hover:shadow-2xl"
                         style={{ background: 'linear-gradient(135deg, #06301D 0%, #0A4D2E 50%, #0F7B45 100%)' }}>
                        {/* Ambient Glow Orbs */}
                        <div className="pointer-events-none absolute -bottom-10 -right-10 size-60 rounded-full bg-[#7CD66B]/20 blur-3xl animate-pulse-glow" aria-hidden="true" />
                        <div className="pointer-events-none absolute -top-10 -left-10 size-60 rounded-full bg-[#F2B705]/15 blur-3xl" aria-hidden="true" />

                        <div className="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div>
                                <span className="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black tracking-wider uppercase bg-white/15 text-[#F2B705] border border-white/20 shadow-xs mb-3">
                                    <Sparkles className="size-3.5 fill-current" />
                                    Motto Klinik Pratama UNUSA
                                </span>
                                <h3 className="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight leading-tight text-white drop-shadow-sm">
                                    “Profesional, Cepat, Tanggap & Menjunjung Tinggi Integritas”
                                </h3>
                                <p className="mt-2 text-xs sm:text-sm text-emerald-100/90 leading-relaxed max-w-xl">
                                    Empat pilar nilai yang menjadi nafas operasional setiap dokter, perawat, analis, dan tenaga penunjang medis dalam melayani pasien setiap hari.
                                </p>
                            </div>
                            <div className="shrink-0">
                                <div className="size-16 sm:size-20 rounded-3xl bg-white/10 backdrop-blur-xl border border-white/25 flex items-center justify-center text-white shadow-inner transition-transform duration-300 group-hover:scale-110">
                                    <ShieldCheck className="size-8 sm:size-10 text-[#7CD66B]" />
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* BENTO GRID: VISI & TUJUAN (Top Row) + MISI (Bottom Row) */}
                    <div className="grid gap-6">
                        
                        {/* ROW 1: VISI & TUJUAN */}
                        <div className="grid gap-6 md:grid-cols-2">
                            
                            {/* Card Visi */}
                            <div className="group rounded-[2.5rem] bg-white/80 hover:bg-white/95 backdrop-blur-2xl p-7 sm:p-9 border border-white/90 shadow-[0_16px_40px_-8px_rgba(10,77,46,0.12),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl flex flex-col justify-between">
                                <div>
                                    <div className="flex items-center justify-between gap-4 mb-5">
                                        <div className="size-12 rounded-2xl bg-gradient-to-br from-[#0A5C36] to-[#1FA45B] text-white flex items-center justify-center shadow-lg shadow-[#0A5C36]/25 transition-transform duration-300 group-hover:scale-110">
                                            <Compass className="size-6 text-white" />
                                        </div>
                                        <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold tracking-wide uppercase bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                            <span className="size-1.5 rounded-full bg-[#0F7B45]" />
                                            Visi Institusi
                                        </span>
                                    </div>
                                    <h3 className="text-xl sm:text-2xl font-black text-[#0E1A14] tracking-tight mb-3">
                                        Visi Klinik Pratama UNUSA
                                    </h3>
                                    <div className="relative pl-4 border-l-3 border-[#0F7B45] mb-4">
                                        <p className="text-sm sm:text-base font-bold text-[#0E1A14] leading-relaxed italic">
                                            “Klinik Pratama dengan pelayanan kesehatan berkualitas yang mengedepankan profesionalisme, dan integritas untuk kepuasan pelanggan.”
                                        </p>
                                    </div>
                                </div>
                                <div className="pt-4 border-t border-emerald-900/10 flex items-center gap-2">
                                    <CheckCircle2 className="size-4 text-[#0F7B45]" />
                                    <span className="text-xs font-semibold text-[#5B6B62]">Orientasi Mutu & Keselamatan Pasien</span>
                                </div>
                            </div>

                            {/* Card Tujuan */}
                            <div className="group rounded-[2.5rem] bg-white/80 hover:bg-white/95 backdrop-blur-2xl p-7 sm:p-9 border border-white/90 shadow-[0_16px_40px_-8px_rgba(10,77,46,0.12),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl flex flex-col justify-between">
                                <div>
                                    <div className="flex items-center justify-between gap-4 mb-5">
                                        <div className="size-12 rounded-2xl bg-gradient-to-br from-[#0F7B45] to-[#34A853] text-white flex items-center justify-center shadow-lg shadow-[#0F7B45]/25 transition-transform duration-300 group-hover:scale-110">
                                            <Target className="size-6 text-white" />
                                        </div>
                                        <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold tracking-wide uppercase bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                            <span className="size-1.5 rounded-full bg-[#0F7B45]" />
                                            Tujuan Strategis
                                        </span>
                                    </div>
                                    <h3 className="text-xl sm:text-2xl font-black text-[#0E1A14] tracking-tight mb-3">
                                        Tujuan Klinik Pratama UNUSA
                                    </h3>
                                    <p className="text-xs sm:text-sm text-[#5B6B62] leading-relaxed mb-4">
                                        Sebagai pemenuhan peraturan dan perundang-undangan serta upaya peningkatan pelayanan kesehatan dan upaya pemberian Pertolongan Pertama Pada Kecelakaan (P3K) bagi seluruh pekerja yang terlibat dalam kegiatan bisnis di UNUSA.
                                    </p>
                                </div>
                                <div className="pt-4 border-t border-emerald-900/10 flex flex-wrap items-center gap-2">
                                    <span className="inline-flex items-center gap-1 text-[11px] font-semibold text-[#0E1A14] bg-white/80 px-2.5 py-0.5 rounded-md border border-slate-200 shadow-xs">
                                        <CheckCircle2 className="size-3 text-[#0F7B45]" /> Standar K3 Kampus
                                    </span>
                                    <span className="inline-flex items-center gap-1 text-[11px] font-semibold text-[#0E1A14] bg-white/80 px-2.5 py-0.5 rounded-md border border-slate-200 shadow-xs">
                                        <CheckCircle2 className="size-3 text-[#0F7B45]" /> Tanggap Darurat P3K
                                    </span>
                                </div>
                            </div>

                        </div>

                        {/* ROW 2: MISI (4 PILAR BESAR) */}
                        <div className="rounded-[2.5rem] bg-white/80 hover:bg-white/95 backdrop-blur-2xl p-8 sm:p-10 border border-white/90 shadow-[0_16px_40px_-8px_rgba(10,77,46,0.12),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300">
                            <div className="flex flex-wrap items-center justify-between gap-4 mb-8">
                                <div>
                                    <div className="flex items-center gap-2 mb-1.5">
                                        <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold tracking-wide uppercase bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                            <Award className="size-3 text-[#0F7B45]" />
                                            Pedoman Kerja
                                        </span>
                                    </div>
                                    <h3 className="text-2xl sm:text-3xl font-black text-[#0E1A14] tracking-tight">
                                        Misi Klinik Pratama UNUSA
                                    </h3>
                                </div>
                                <span className="text-xs font-bold text-[#5B6B62]">
                                    4 Pilar Operasional Berkelanjutan
                                </span>
                            </div>

                            <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                                {[
                                    {
                                        no: '01',
                                        title: 'Pelayanan Medis Terbaik',
                                        desc: 'Memberikan pelayanan kesehatan terbaik dan dapat dipertanggung jawabkan secara medis professional.'
                                    },
                                    {
                                        no: '02',
                                        title: 'Kepatuhan Regulasi',
                                        desc: 'Pemenuhan peraturan dan perundang-undangan Kesehatan yang berlaku.'
                                    },
                                    {
                                        no: '03',
                                        title: 'Kesehatan Lingkungan',
                                        desc: 'Perlindungan kesehatan lingkungan di wilayah Klinik Pratama dan perusahaan.'
                                    },
                                    {
                                        no: '04',
                                        title: 'Mutu Berkesinambungan',
                                        desc: 'Pengembangan pelayanan dan mutu Klinik Pratama secara berkesinambungan.'
                                    }
                                ].map((misi, i) => (
                                    <div 
                                        key={i}
                                        className="group/item rounded-2xl bg-white/90 p-5 sm:p-6 border border-emerald-900/10 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md hover:border-[#0F7B45]/40 flex flex-col justify-between min-h-[170px]"
                                    >
                                        <div>
                                            <div className="flex items-center justify-between gap-2 mb-3">
                                                <span className="text-xl font-black text-[#0F7B45] tracking-tight font-mono">
                                                    {misi.no}
                                                </span>
                                                <div className="size-7 rounded-lg bg-emerald-50 text-[#0F7B45] grid place-items-center group-hover/item:bg-[#0F7B45] group-hover/item:text-white transition-colors">
                                                    <CheckCircle2 className="size-4" />
                                                </div>
                                            </div>
                                            <h4 className="text-sm font-black text-[#0E1A14] mb-1.5 group-hover/item:text-[#0F7B45] transition-colors">
                                                {misi.title}
                                            </h4>
                                            <p className="text-xs text-[#5B6B62] leading-relaxed">
                                                {misi.desc}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                    </div>
                </section>


                {/* ========================================================
                    ISLAND 4: STANDAR MEDIS — RADIAL LAYOUT & ROTATING RADAR
                    ======================================================== */}
                <section id="standar" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_12px_40px_rgba(10,77,46,0.04)]">
                    
                    <span className="inline-flex items-center gap-1.5 rounded-xl bg-white/60 backdrop-blur-md px-3.5 py-1 text-xs font-bold text-[#0F7B45] border border-white/60">
                        <Activity className="size-3.5" />
                        Standar Medis
                    </span>
                    <h2 className="mt-3.5 text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0E1A14] max-w-2xl">
                        Layanan terpadu untuk setiap kebutuhan pasien
                    </h2>

                    {/* Radial Layout dengan Radar Berputar */}
                    <div className="relative mt-12 grid min-h-[580px] place-items-center lg:block">
                        
                        {/* Lingkaran Konsentris Berputar (Radar Motion) */}
                        <div className="pointer-events-none absolute left-1/2 top-1/2 hidden size-[560px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-dashed border-[#0F7B45]/20 animate-spin-slow lg:block"></div>
                        <div className="pointer-events-none absolute left-1/2 top-1/2 hidden size-[780px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-slate-200/70 lg:block"></div>

                        {/* Pusat Inti (Core Circle Video Detak Jantung — Bervolume Lebih Lebar dengan Pendaran Hijau Seperti Foto) */}
                        <div className="relative z-10 mx-auto mb-8 flex items-center justify-center lg:absolute lg:left-1/2 lg:top-1/2 lg:-translate-x-1/2 lg:-translate-y-1/2 lg:mb-0 pointer-events-none">
                            {/* Pendaran Aura Hijau Bulat Seperti Foto Awal */}
                            <div className="absolute size-[380px] sm:size-[450px] rounded-full animate-pulse-glow bg-[#7CD66B]/35 blur-3xl pointer-events-none"></div>
                            <div className="absolute size-[320px] sm:size-[380px] rounded-full bg-[#0F7B45]/25 blur-2xl pointer-events-none"></div>
                            <TransparentHeartbeat />
                        </div>

                        {/* 4 Kartu Layanan — Murni Glassmorphism Transparan 80% (Garis Radar & Warna Hijau Tembus Pandang) */}
                        {[
                            { 
                                pos: 'lg:top-[5%] lg:left-[2%]', 
                                title: 'Skrining Kegawatdaruratan', 
                                desc: 'Cek kondisi mandiri secara cepat: tentukan apakah perlu penanganan IGD, rawat jalan, atau cukup telekonsultasi.' 
                            },
                            { 
                                pos: 'lg:top-[5%] lg:right-[2%]', 
                                title: 'Laboratorium Cepat', 
                                desc: 'Pemeriksaan glukosa darah, asam urat, dan kolesterol dengan sampel darah kapiler berakurasi tinggi seketika.' 
                            },
                            { 
                                pos: 'lg:bottom-[5%] lg:left-[4%]', 
                                title: 'Direct WhatsApp Terintegrasi', 
                                desc: 'Form keluhan digital langsung tersambung ke meja dokter tanpa perlu mengulang ketik biodata pasien.' 
                            },
                            { 
                                pos: 'lg:bottom-[5%] lg:right-[4%]', 
                                title: 'Tindakan Steril Bedah Minor', 
                                desc: 'Ekstraksi kuku, bedah mata ikan, dan rawat luka dengan paket instrumen steril autoklaf sekali pakai.' 
                            },
                        ].map((item, i) => (
                            <div 
                                key={i} 
                                className={`group z-20 max-w-[310px] sm:max-w-[335px] rounded-[2rem] p-6 sm:p-7 backdrop-blur-2xl bg-white/20 hover:bg-white/30 border border-white/80 border-b-emerald-900/10 shadow-[0_16px_40px_rgba(10,77,46,0.08),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300 hover:scale-105 hover:border-white lg:absolute ${item.pos} mb-4 lg:mb-0`}
                            >
                                <h3 className="mb-2 flex items-center gap-2.5 text-base sm:text-lg font-black text-[#0E1A14] tracking-tight">
                                    <span className="size-2.5 shrink-0 rounded-full bg-[#0F7B45] ring-4 ring-[#7CD66B]/40"></span>
                                    {item.title}
                                </h3>
                                <p className="text-xs sm:text-[13px] text-[#2E4035] leading-relaxed font-semibold">{item.desc}</p>
                                <a href="#jadwal" className="mt-3.5 inline-flex items-center gap-1.5 font-bold text-xs sm:text-sm text-[#0F7B45] group-hover:text-[#0A4D2E] transition">
                                    <span>Selengkapnya</span>
                                    <Plus className="size-3.5 transition-transform group-hover:rotate-90" />
                                </a>
                            </div>
                        ))}
                    </div>
                </section>


                {/* ========================================================
                    ISLAND 5: SOLUSI PASIEN — MODERN BENTO GRID + ULTRA GLASSIFY
                    ======================================================== */}
                <section id="solusi" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_12px_40px_rgba(10,77,46,0.04)]">
                    
                    {/* Ambient Glow Orbs behind Cards */}
                    <div className="pointer-events-none absolute -top-24 -left-20 size-80 rounded-full bg-emerald-400/15 blur-3xl" aria-hidden="true" />
                    <div className="pointer-events-none absolute -bottom-28 -right-20 size-96 rounded-full bg-teal-400/15 blur-3xl" aria-hidden="true" />

                    {/* Section Header */}
                    <div className="relative z-10 mb-10">
                        <span className="inline-flex items-center gap-1.5 rounded-xl bg-white/70 backdrop-blur-md px-3.5 py-1 text-xs font-bold text-[#0F7B45] border border-white/80 shadow-xs">
                            <HeartPulse className="size-3.5 text-[#0F7B45]" />
                            Solusi Pasien
                        </span>
                        <h2 className="mt-3.5 text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0E1A14]">
                            Siapa pun Anda, ada layanan yang sesuai
                        </h2>
                    </div>

                    {/* Bento Grid Layout (2-1 Top, 1-2 Bottom) */}
                    <div className="relative z-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        
                        {/* BENTO CARD 1: Civitas Akademika UNUSA (Featured - 2 Columns) */}
                        <div className="group relative overflow-hidden rounded-[2.5rem] bg-white/45 hover:bg-white/65 backdrop-blur-2xl p-7 sm:p-9 border border-white/80 shadow-[0_12px_36px_rgba(10,77,46,0.06),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_rgba(10,77,46,0.12)] flex flex-col justify-between sm:col-span-2 lg:col-span-2 min-h-[260px]">
                            <div>
                                <div className="flex items-center justify-between gap-4 mb-5">
                                    <div className="size-12 rounded-2xl bg-gradient-to-br from-[#0A5C36] via-[#1FA45B] to-[#7CD66B] text-white flex items-center justify-center shadow-lg shadow-[#0A5C36]/25 transition-transform duration-300 group-hover:scale-110">
                                        <GraduationCap className="size-6 text-white" />
                                    </div>
                                    <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold tracking-wide uppercase bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                        <span className="size-1.5 rounded-full bg-[#0F7B45] animate-pulse" />
                                        Prioritas Kampus
                                    </span>
                                </div>
                                <h3 className="text-xl sm:text-2xl font-black text-[#0E1A14] tracking-tight mb-2.5">
                                    Civitas Akademika UNUSA
                                </h3>
                                <p className="text-sm text-[#5B6B62] leading-relaxed max-w-2xl mb-6">
                                    Fasilitas kesehatan primer terpadu khusus mahasiswa, dosen, dan tenaga kependidikan UNUSA. Cukup tunjukkan KTM atau NIDN aktif untuk mendapatkan kemudahan penanganan medis langsung dan tarif khusus sivitas.
                                </p>
                            </div>

                            <div className="pt-4 border-t border-emerald-900/10 flex flex-wrap items-center justify-between gap-3">
                                <div className="flex flex-wrap items-center gap-2">
                                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#0E1A14] bg-white/70 px-3 py-1 rounded-xl border border-white shadow-xs">
                                        <CheckCircle2 className="size-3.5 text-[#0F7B45]" />
                                        Tarif Khusus Sivitas
                                    </span>
                                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#0E1A14] bg-white/70 px-3 py-1 rounded-xl border border-white shadow-xs">
                                        <CheckCircle2 className="size-3.5 text-[#0F7B45]" />
                                        Surat Sakit Resmi Terverifikasi
                                    </span>
                                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#0E1A14] bg-white/70 px-3 py-1 rounded-xl border border-white shadow-xs">
                                        <CheckCircle2 className="size-3.5 text-[#0F7B45]" />
                                        Dekat Kampus A & B
                                    </span>
                                </div>
                                <a href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20saya%20mahasiswa/dosen%20UNUSA%20ingin%20konsultasi"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   className="inline-flex items-center gap-1 text-xs font-bold text-[#0F7B45] group-hover:translate-x-0.5 transition-transform">
                                    Alur Kampus <ArrowUpRight className="size-3.5" />
                                </a>
                            </div>
                        </div>

                        {/* BENTO CARD 2: Pasien BPJS Kesehatan (1 Column) */}
                        <div className="group relative overflow-hidden rounded-[2.5rem] bg-white/45 hover:bg-white/65 backdrop-blur-2xl p-7 sm:p-9 border border-white/80 shadow-[0_12px_36px_rgba(10,77,46,0.06),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_rgba(10,77,46,0.12)] flex flex-col justify-between sm:col-span-1 lg:col-span-1 min-h-[260px]">
                            <div>
                                <div className="flex items-center justify-between gap-4 mb-5">
                                    <div className="size-12 rounded-2xl bg-gradient-to-br from-[#0F7B45] to-[#34A853] text-white flex items-center justify-center shadow-lg shadow-[#0F7B45]/25 transition-transform duration-300 group-hover:scale-110">
                                        <ShieldCheck className="size-6 text-white" />
                                    </div>
                                    <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold tracking-wide uppercase bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                        <span className="size-1.5 rounded-full bg-[#0F7B45]" />
                                        Faskes Resmi
                                    </span>
                                </div>
                                <h3 className="text-xl sm:text-2xl font-black text-[#0E1A14] tracking-tight mb-2.5">
                                    Pasien BPJS Kesehatan
                                </h3>
                                <p className="text-sm text-[#5B6B62] leading-relaxed mb-6">
                                    Faskes Tingkat Pertama (FKTP) resmi. Konsultasi dokter umum, obat formularium nasional, serta rujukan digital berjenjang via Mobile JKN.
                                </p>
                            </div>

                            <div className="pt-4 border-t border-emerald-900/10 flex items-center justify-between gap-3">
                                <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#0E1A14] bg-white/70 px-3 py-1 rounded-xl border border-white shadow-xs">
                                    <CheckCircle2 className="size-3.5 text-[#0F7B45]" />
                                    Rujukan RS Terpadu
                                </span>
                                <a href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20apakah%20bisa%20pindah%20faskes%20BPJS?"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   className="inline-flex items-center gap-1 text-xs font-bold text-[#0F7B45] group-hover:translate-x-0.5 transition-transform">
                                    Cek BPJS <ArrowUpRight className="size-3.5" />
                                </a>
                            </div>
                        </div>

                        {/* BENTO CARD 3: Pasien Umum & Mandiri (1 Column) */}
                        <div className="group relative overflow-hidden rounded-[2.5rem] bg-white/45 hover:bg-white/65 backdrop-blur-2xl p-7 sm:p-9 border border-white/80 shadow-[0_12px_36px_rgba(10,77,46,0.06),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_rgba(10,77,46,0.12)] flex flex-col justify-between sm:col-span-1 lg:col-span-1 min-h-[260px]">
                            <div>
                                <div className="flex items-center justify-between gap-4 mb-5">
                                    <div className="size-12 rounded-2xl bg-gradient-to-br from-[#0A5C36] via-[#1FA45B] to-[#7CD66B] text-white flex items-center justify-center shadow-lg shadow-[#0A5C36]/25 transition-transform duration-300 group-hover:scale-110">
                                        <Stethoscope className="size-6 text-white" />
                                    </div>
                                    <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold tracking-wide uppercase bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                        <span className="size-1.5 rounded-full bg-[#0F7B45]" />
                                        Walk-In / Reservasi
                                    </span>
                                </div>
                                <h3 className="text-xl sm:text-2xl font-black text-[#0E1A14] tracking-tight mb-2.5">
                                    Pasien Umum & Mandiri
                                </h3>
                                <p className="text-sm text-[#5B6B62] leading-relaxed mb-6">
                                    Layanan fleksibel tanpa batasan domisili. Datang langsung atau konsultasi awal via WhatsApp tanpa administrasi berbelit.
                                </p>
                            </div>

                            <div className="pt-4 border-t border-emerald-900/10 flex items-center justify-between gap-3">
                                <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#0E1A14] bg-white/70 px-3 py-1 rounded-xl border border-white shadow-xs">
                                    <CheckCircle2 className="size-3.5 text-[#0F7B45]" />
                                    Bebas Antrean Lama
                                </span>
                                <a href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20saya%20pasien%20umum%20ingin%20periksa"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   className="inline-flex items-center gap-1 text-xs font-bold text-[#0F7B45] group-hover:translate-x-0.5 transition-transform">
                                    Daftar <ArrowUpRight className="size-3.5" />
                                </a>
                            </div>
                        </div>

                        {/* BENTO CARD 4: Tindakan Cepat & One-Day Care (Featured - 2 Columns) */}
                        <div className="group relative overflow-hidden rounded-[2.5rem] bg-white/45 hover:bg-white/65 backdrop-blur-2xl p-7 sm:p-9 border border-white/80 shadow-[0_12px_36px_rgba(10,77,46,0.06),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_20px_50px_rgba(10,77,46,0.12)] flex flex-col justify-between sm:col-span-2 lg:col-span-2 min-h-[260px]">
                            <div>
                                <div className="flex items-center justify-between gap-4 mb-5">
                                    <div className="size-12 rounded-2xl bg-gradient-to-br from-[#0F7B45] via-[#1FA45B] to-[#7CD66B] text-white flex items-center justify-center shadow-lg shadow-[#0F7B45]/25 transition-transform duration-300 group-hover:scale-110">
                                        <Activity className="size-6 text-white" />
                                    </div>
                                    <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold tracking-wide uppercase bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                        <span className="size-1.5 rounded-full bg-[#0F7B45] animate-pulse" />
                                        Siaga Tindakan
                                    </span>
                                </div>
                                <h3 className="text-xl sm:text-2xl font-black text-[#0E1A14] tracking-tight mb-2.5">
                                    Tindakan Cepat & One-Day Care
                                </h3>
                                <p className="text-sm text-[#5B6B62] leading-relaxed max-w-2xl mb-6">
                                    Penanganan awal luka robek (hecting bedah minor steril), nebulizer untuk sesak napas akut, perawatan luka bakar ringan, serta observasi cairan medis harian dengan dokter jaga dan perawat terstandar.
                                </p>
                            </div>

                            <div className="pt-4 border-t border-emerald-900/10 flex flex-wrap items-center justify-between gap-3">
                                <div className="flex flex-wrap items-center gap-2">
                                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#0E1A14] bg-white/70 px-3 py-1 rounded-xl border border-white shadow-xs">
                                        <CheckCircle2 className="size-3.5 text-[#0F7B45]" />
                                        Alat Steril Autoklaf Sekali Pakai
                                    </span>
                                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#0E1A14] bg-white/70 px-3 py-1 rounded-xl border border-white shadow-xs">
                                        <CheckCircle2 className="size-3.5 text-[#0F7B45]" />
                                        Nebulizer & Oksigen Siaga
                                    </span>
                                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#0E1A14] bg-white/70 px-3 py-1 rounded-xl border border-white shadow-xs">
                                        <CheckCircle2 className="size-3.5 text-[#0F7B45]" />
                                        Ruang Observasi Tenang
                                    </span>
                                </div>
                                <a href="https://wa.me/6282141190600?text=Halo%20Klinik%20UNUSA,%20butuh%20tindakan%20medis%20segera"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   className="inline-flex items-center gap-1 text-xs font-bold text-[#0F7B45] group-hover:translate-x-0.5 transition-transform">
                                    Respon Darurat <ArrowUpRight className="size-3.5" />
                                </a>
                            </div>
                        </div>

                    </div>

                    {/* Subtle Medical EKG Pulse Line SVG (Replacing Clunky Static Watermark) */}
                    <div className="pointer-events-none absolute inset-x-0 bottom-2 flex justify-center opacity-30 select-none overflow-hidden" aria-hidden="true">
                        <svg className="w-full max-w-6xl h-20" viewBox="0 0 1200 80" fill="none" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="ekg-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stopColor="#0F7B45" stopOpacity="0" />
                                    <stop offset="25%" stopColor="#0F7B45" stopOpacity="0.3" />
                                    <stop offset="50%" stopColor="#1FA45B" stopOpacity="0.8" />
                                    <stop offset="75%" stopColor="#7CD66B" stopOpacity="0.3" />
                                    <stop offset="100%" stopColor="#0F7B45" stopOpacity="0" />
                                </linearGradient>
                            </defs>
                            <path 
                                d="M0,40 L380,40 L395,40 L405,15 L415,65 L425,25 L435,48 L445,40 L760,40 L775,40 L785,10 L795,70 L805,20 L815,52 L825,40 L1200,40" 
                                stroke="url(#ekg-grad)" 
                                strokeWidth="2.5" 
                                strokeLinecap="round" 
                                strokeLinejoin="round" 
                            />
                        </svg>
                    </div>
                </section>


                {/* ========================================================
                    ISLAND 6: PROMO — MODERN FEATURED GLASS PANEL (1.5fr + 1fr)
                    ======================================================== */}
                <section id="promo" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_20px_50px_rgba(10,77,46,0.08)]">
                    
                    <div className="flex flex-wrap items-end justify-between gap-6 mb-10">
                        <div>
                            <span className="inline-flex items-center gap-1.5 rounded-xl bg-white/60 backdrop-blur-md px-3.5 py-1 text-xs font-bold text-[#0F7B45] border border-white/60 shadow-xs">
                                <Sparkles className="size-3.5" />
                                Promo & Penawaran
                            </span>
                            <h2 className="mt-3.5 text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0E1A14]">
                                Promo & penawaran klinik
                            </h2>
                        </div>
                        <div className="flex items-center gap-2">
                            <span className="text-xs font-bold text-[#5B6B62]">Klaim langsung via WhatsApp</span>
                        </div>
                    </div>

                    {/* Grid Promo 1.5fr + 1fr */}
                    <div className="grid gap-6 lg:grid-cols-[1.5fr_1fr]">
                        
                        {/* Featured Promo Card Besar */}
                        <div className="group relative overflow-hidden flex flex-col justify-end rounded-[2.5rem] p-8 sm:p-12 text-white min-h-[480px] border border-emerald-900/40 shadow-[0_25px_60px_-12px_rgba(6,48,29,0.5),0_12px_28px_-6px_rgba(0,0,0,0.3)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_35px_80px_-15px_rgba(6,48,29,0.7),0_18px_36px_-6px_rgba(0,0,0,0.4)]">
                            {/* Generated Medical Lab Photo with Micro-Zoom */}
                            <img 
                                src="/promo-lab.jpg" 
                                alt="Pemeriksaan Laboratorium Cepat" 
                                className="absolute inset-0 size-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" 
                            />
                            {/* Multi-Stop Cinematic Gradient Overlay for Maximum WCAG AA Contrast */}
                            <div className="absolute inset-0 bg-gradient-to-t from-[#06301D] via-[#06301D]/80 to-transparent" />
                            <div className="absolute inset-0 bg-gradient-to-r from-[#06301D]/90 via-[#06301D]/45 to-transparent" />

                            {/* Ambient Light */}
                            <div className="pointer-events-none absolute -top-10 -right-10 size-60 rounded-full bg-[#F2B705]/20 blur-3xl animate-pulse-glow" aria-hidden="true" />

                            <div className="relative z-10 flex flex-wrap items-center gap-2 mb-3">
                                <span className="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1 text-xs font-black shadow-lg shadow-black/20 bg-[#F2B705] text-[#2A2000]">
                                    <Sparkles className="size-3.5 fill-current" />
                                    Promo Terbatas Bulan Ini
                                </span>
                                <span className="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold bg-white/20 backdrop-blur-md text-white border border-white/30 shadow-sm">
                                    <Clock className="size-3" /> Hasil 5 Menit
                                </span>
                            </div>

                            <h3 className="relative z-10 text-3xl sm:text-4xl font-black tracking-tight leading-tight text-white mb-2 drop-shadow-md">
                                Paket Cek Lab Hemat Lengkap
                            </h3>
                            <p className="relative z-10 text-sm text-white/90 max-w-lg leading-relaxed mb-4 drop-shadow-sm">
                                Pemeriksaan Gula Darah Acak (GDA), Asam Urat, dan Kolesterol total hanya dalam satu kali kunjungan dengan konsultasi dokter langsung.
                            </p>
                            
                            <div className="relative z-10 flex flex-wrap items-baseline gap-3 mb-6">
                                <span className="text-3xl font-black text-[#F2B705] drop-shadow-md">Hemat 35%</span>
                                <span className="text-xs font-medium text-emerald-100/90 drop-shadow-sm">Berlaku untuk Pasien Umum & Civitas Akademika</span>
                            </div>

                            <div className="relative z-10">
                                <a 
                                    href="https://wa.me/6282141190600?text=Halo%20Admin,%20saya%20ingin%20klaim%20Paket%20Cek%20Lab%20Hemat" 
                                    target="_blank" 
                                    rel="noreferrer"
                                    className="inline-flex items-center gap-2.5 rounded-full bg-white px-7 py-3.5 text-sm font-black text-[#0A4D2E] shadow-[0_12px_30px_rgba(0,0,0,0.35)] transition-all duration-300 hover:bg-[#F2B705] hover:text-[#2A2000] hover:scale-105 hover:shadow-[0_16px_40px_rgba(242,183,5,0.45)] active:scale-95"
                                >
                                    <span>Ambil Promo Cek Lab</span>
                                    <ArrowRight className="size-4" />
                                </a>
                            </div>
                        </div>

                        {/* 2 Kartu Promo Kanan */}
                        <div className="flex flex-col gap-6">
                            
                            {/* Kartu Promo 1: Civitas UNUSA */}
                            <div className="group flex-1 rounded-[2.25rem] bg-white/80 hover:bg-white/95 backdrop-blur-2xl p-6 sm:p-7 border border-white/90 shadow-[0_16px_40px_-8px_rgba(10,77,46,0.14),0_6px_16px_rgba(0,0,0,0.05),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_28px_60px_-10px_rgba(10,77,46,0.24),0_12px_24px_rgba(0,0,0,0.08)] flex flex-col justify-between">
                                <div>
                                    {/* Thumbnail Foto Mahasiswa Generated dengan Shadow & Zoom Halus */}
                                    <div className="relative h-32 sm:h-36 rounded-2xl mb-4 overflow-hidden shadow-[0_8px_20px_rgba(0,0,0,0.12)] border border-white/60">
                                        <img 
                                            src="/promo-student.jpg" 
                                            alt="Civitas Akademika UNUSA" 
                                            className="size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" 
                                        />
                                        <div className="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent" />
                                        <span className="absolute bottom-2.5 left-2.5 inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-bold tracking-wide uppercase bg-white/95 text-[#0F7B45] shadow-md backdrop-blur-sm">
                                            <GraduationCap className="size-3" />
                                            KTM / NIDN Aktif
                                        </span>
                                    </div>

                                    <div className="flex items-center justify-between gap-2 mb-1.5">
                                        <span className="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                            Civitas UNUSA
                                        </span>
                                        <span className="text-xs font-bold text-[#0F7B45] bg-emerald-100/50 px-2 py-0.5 rounded-md">Diskon 20%</span>
                                    </div>

                                    <h3 className="text-lg font-black text-[#0E1A14] tracking-tight mb-1 group-hover:text-[#0F7B45] transition-colors">
                                        Diskon Khusus Mahasiswa & Dosen UNUSA
                                    </h3>
                                    <p className="text-xs text-[#5B6B62] leading-relaxed">
                                        Cukup tunjukkan Kartu Tanda Mahasiswa (KTM) atau ID Pegawai aktif saat verifikasi di bagian administrasi.
                                    </p>
                                </div>

                                <div className="mt-4 pt-3 border-t border-emerald-900/10 flex items-center justify-between">
                                    <span className="text-[11px] text-[#5B6B62]">Berlaku setiap hari kerja</span>
                                    <a 
                                        href="https://wa.me/6282141190600?text=Halo%20Admin,%20saya%20ingin%20tanya%20diskon%20civitas%20UNUSA" 
                                        target="_blank" 
                                        rel="noreferrer" 
                                        className="inline-flex items-center gap-1 text-xs font-bold text-[#0F7B45] group-hover:translate-x-0.5 transition-transform"
                                    >
                                        <span>Klaim Diskon Sivitas</span>
                                        <ArrowUpRight className="size-3.5" />
                                    </a>
                                </div>
                            </div>

                            {/* Kartu Promo 2: Konsultasi Digital Terintegrasi WhatsApp */}
                            <div className="group flex-1 rounded-[2.25rem] bg-white/80 hover:bg-white/95 backdrop-blur-2xl p-6 sm:p-7 border border-white/90 shadow-[0_16px_40px_-8px_rgba(10,77,46,0.14),0_6px_16px_rgba(0,0,0,0.05),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_28px_60px_-10px_rgba(10,77,46,0.24),0_12px_24px_rgba(0,0,0,0.08)] flex flex-col justify-between">
                                <div>
                                    {/* Thumbnail Foto Dokter Generated dengan Shadow & Zoom Halus */}
                                    <div className="relative h-32 sm:h-36 rounded-2xl mb-4 overflow-hidden shadow-[0_8px_20px_rgba(0,0,0,0.12)] border border-white/60">
                                        <img 
                                            src="/promo-telemed.jpg" 
                                            alt="Konsultasi Terintegrasi WhatsApp" 
                                            className="size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" 
                                        />
                                        <div className="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent" />
                                        <span className="absolute bottom-2.5 left-2.5 inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-bold tracking-wide uppercase bg-emerald-950/85 text-emerald-200 border border-emerald-500/30 backdrop-blur-sm shadow-md">
                                            <span className="size-1.5 rounded-full bg-emerald-400 animate-pulse" />
                                            Siaga Online
                                        </span>
                                    </div>

                                    <div className="flex items-center justify-between gap-2 mb-1.5">
                                        <span className="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-[#0F7B45] border border-emerald-200/60 shadow-xs">
                                            Layanan Cepat
                                        </span>
                                        <span className="text-xs font-bold text-[#0F7B45] bg-emerald-100/50 px-2 py-0.5 rounded-md">Respon &lt; 5 Menit</span>
                                    </div>

                                    <h3 className="text-lg font-black text-[#0E1A14] tracking-tight mb-1 group-hover:text-[#0F7B45] transition-colors">
                                        Konsultasi Digital Terintegrasi WhatsApp
                                    </h3>
                                    <p className="text-xs text-[#5B6B62] leading-relaxed">
                                        Kirim keluhan sebelum tiba di faskes agar rekam medis Anda dapat disiapkan lebih dini oleh tim perawat.
                                    </p>
                                </div>

                                <div className="mt-4 pt-3 border-t border-emerald-900/10 flex items-center justify-between">
                                    <span className="text-[11px] text-[#5B6B62]">Langsung ke tim medis</span>
                                    <a 
                                        href="https://wa.me/6282141190600?text=Halo%20Dokter%20Klinik%20UNUSA,%20saya%20ingin%20konsultasi%20keluhan" 
                                        target="_blank" 
                                        rel="noreferrer" 
                                        className="inline-flex items-center gap-1 text-xs font-bold text-[#0F7B45] group-hover:translate-x-0.5 transition-transform"
                                    >
                                        <span>Mulai Chat Dokter</span>
                                        <ArrowUpRight className="size-3.5" />
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>


                {/* ========================================================
                    ISLAND 7: JADWAL & KONTAK — MODERN GLASS SCHEDULE & LIVE MAP
                    ======================================================== */}
                <section id="jadwal" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_20px_50px_rgba(10,77,46,0.08)]">
                    
                    <div className="flex flex-wrap items-end justify-between gap-4 mb-8">
                        <div>
                            <span className="inline-flex items-center gap-1.5 rounded-xl bg-white/70 backdrop-blur-md px-3.5 py-1 text-xs font-bold text-[#0F7B45] border border-white/80 shadow-xs">
                                <Clock className="size-3.5" />
                                Jadwal & Lokasi Pelayanan
                            </span>
                            <h2 className="mt-3.5 text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0E1A14]">
                                Jam operasional pelayanan
                            </h2>
                        </div>
                        <div className="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-black bg-emerald-100/80 text-[#0F7B45] border border-emerald-300/60 shadow-xs">
                            <span className="size-2 rounded-full bg-[#0F7B45] animate-pulse" />
                            Buka Hari Ini: 07.00 – 16.00 WIB
                        </div>
                    </div>

                    <div className="grid gap-6 lg:grid-cols-[1.1fr_1fr]">
                        
                        {/* Jadwal Operasional Modern Glass Cards */}
                        <div className="flex flex-col gap-4">
                            
                            {/* Card 1: Senin - Jumat (Hari Utama) */}
                            <div className="group rounded-[2rem] bg-white/80 hover:bg-white/95 backdrop-blur-xl p-6 sm:p-7 border border-white/90 shadow-[0_12px_32px_rgba(10,77,46,0.06),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                                <div className="flex flex-wrap items-center justify-between gap-3 mb-2.5">
                                    <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-100/80 text-[#0F7B45] border border-emerald-300/60">
                                        <span className="size-2 rounded-full bg-[#0F7B45] animate-pulse" />
                                        Senin – Jumat
                                    </span>
                                    <span className="text-base sm:text-lg font-black text-[#0A5C36]">
                                        07.00 – 16.00 WIB
                                    </span>
                                </div>
                                <h3 className="text-sm sm:text-base text-[#0E1A14] font-black mb-1 group-hover:text-[#0F7B45] transition-colors">
                                    Pelayanan Faskes Primer & Poli Umum
                                </h3>
                                <p className="text-xs text-[#5B6B62] leading-relaxed mb-3">
                                    Pemeriksaan dokter umum, tindakan bedah minor steril, pelayanan KIA/KB, tes laboratorium cepat, dan pengambilan resep obat farmasi.
                                </p>
                                <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-emerald-900/10">
                                    <span className="text-[11px] font-semibold text-[#0F7B45] bg-emerald-50 px-2.5 py-0.5 rounded-md">
                                        Terbuka untuk BPJS Kesehatan & Umum
                                    </span>
                                </div>
                            </div>

                            {/* Card 2: Sabtu (Pelayanan Terjadwal) */}
                            <div className="group rounded-[2rem] bg-white/80 hover:bg-white/95 backdrop-blur-xl p-6 sm:p-7 border border-white/90 shadow-[0_12px_32px_rgba(10,77,46,0.06),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                                <div className="flex flex-wrap items-center justify-between gap-3 mb-2.5">
                                    <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                                        Sabtu
                                    </span>
                                    <span className="text-base sm:text-lg font-black text-[#0A5C36]">
                                        08.00 – 13.00 WIB
                                    </span>
                                </div>
                                <h3 className="text-sm sm:text-base text-[#0E1A14] font-black mb-1 group-hover:text-[#0F7B45] transition-colors">
                                    Layanan Perjanjian & Telekonsultasi
                                </h3>
                                <p className="text-xs text-[#5B6B62] leading-relaxed mb-3">
                                    Konsultasi dokter berbasis janji temu awal, perawatan rawat jalan lanjutan, dan skrining kesehatan terjadwal.
                                </p>
                                <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-emerald-900/10">
                                    <span className="text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-md">
                                        Reservasi via WhatsApp
                                    </span>
                                </div>
                            </div>

                            {/* Card 3: Minggu & Libur Nasional */}
                            <div className="group rounded-[2rem] bg-white/80 hover:bg-white/95 backdrop-blur-xl p-6 sm:p-7 border border-white/90 shadow-[0_12px_32px_rgba(10,77,46,0.06),inset_0_1.5px_2px_rgba(255,255,255,0.95)] transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                                <div className="flex flex-wrap items-center justify-between gap-3 mb-2.5">
                                    <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                        Minggu & Libur Nasional
                                    </span>
                                    <span className="text-base sm:text-lg font-black text-[#0A5C36]">
                                        On-Call / Siaga
                                    </span>
                                </div>
                                <h3 className="text-sm sm:text-base text-[#0E1A14] font-black mb-1 group-hover:text-[#0F7B45] transition-colors">
                                    Hotline Gawat Darurat & Rujukan
                                </h3>
                                <p className="text-xs text-[#5B6B62] leading-relaxed mb-3">
                                    Penanganan kasus darurat terkoordinasi langsung dengan jejaring Rumah Sakit Islam Surabaya (RSI Jemursari & RSI A. Yani).
                                </p>
                                <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-emerald-900/10">
                                    <span className="text-[11px] font-semibold text-amber-800 bg-amber-100/60 px-2.5 py-0.5 rounded-md">
                                        Hotline Siaga 24 Jam
                                    </span>
                                </div>
                            </div>

                        </div>

                        {/* Lokasi Gedung & Live Google Maps Interaktif */}
                        <div className="flex flex-col justify-between rounded-[2.5rem] border border-white/90 bg-white/80 backdrop-blur-2xl p-7 sm:p-9 shadow-[0_16px_40px_-8px_rgba(10,77,46,0.14),0_6px_16px_rgba(0,0,0,0.05),inset_0_1.5px_2px_rgba(255,255,255,0.95)]">
                            <div>
                                <div className="flex items-center gap-3 mb-3">
                                    <div className="size-11 rounded-2xl bg-gradient-to-br from-[#0A5C36] to-[#1FA45B] text-white flex items-center justify-center shadow-lg shadow-[#0A5C36]/25">
                                        <MapPin className="size-5.5 text-white" />
                                    </div>
                                    <div>
                                        <h3 className="text-lg sm:text-xl font-black text-[#0E1A14] tracking-tight">Klinik Pratama UNUSA</h3>
                                        <span className="text-xs font-bold text-[#0F7B45]">Area Kampus A Universitas Nahdlatul Ulama Surabaya</span>
                                    </div>
                                </div>
                                
                                <p className="text-xs sm:text-sm text-[#5B6B62] leading-relaxed mb-4">
                                    Jl. SMEA No. 60, Wonokromo, Kota Surabaya, Jawa Timur 60243 (Area Kampus A UNUSA).
                                </p>

                                <div className="flex flex-wrap items-center gap-2 mb-4">
                                    <span className="inline-flex items-center gap-1.5 text-xs font-black text-[#0F7B45] bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200/80 shadow-xs">
                                        <ShieldCheck className="size-3.5 text-[#0F7B45]" />
                                        Kode FKTP BPJS: 0217B166
                                    </span>
                                    <span className="inline-flex items-center gap-1 text-[11px] font-semibold text-[#0E1A14] bg-white/90 px-3 py-1.5 rounded-xl border border-slate-200/80 shadow-xs">
                                        Parkir Luas & Akses Kursi Roda
                                    </span>
                                </div>

                                {/* Live Interactive Google Maps Iframe: Jl. SMEA No. 60 Wonokromo Surabaya */}
                                <div className="relative w-full h-[250px] sm:h-[280px] rounded-2xl overflow-hidden border border-emerald-900/15 shadow-[0_10px_25px_rgba(10,77,46,0.12)] mb-5">
                                    <iframe
                                        title="Peta Lokasi Klinik Pratama UNUSA Kampus A"
                                        src="https://maps.google.com/maps?q=Jl.%20SMEA%20No.60,%20Wonokromo,%20Surabaya&t=&z=17&ie=UTF8&iwloc=&output=embed"
                                        className="size-full border-0"
                                        loading="lazy"
                                        allowFullScreen
                                        referrerPolicy="no-referrer-when-downgrade"
                                    />
                                </div>
                            </div>

                            <a 
                                href="https://maps.google.com/?q=Jl.+SMEA+No.+60,+Wonokromo,+Surabaya" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                className="self-start inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-xs sm:text-sm font-black text-white shadow-[0_12px_30px_rgba(10,77,46,0.35)] transition-all duration-300 hover:scale-105 hover:shadow-[0_16px_40px_rgba(10,77,46,0.45)] active:scale-95"
                                style={{ background: 'linear-gradient(135deg,#0A5C36,#1FA45B 60%,#7CD66B)' }}
                            >
                                <span>Petunjuk Arah Google Maps</span>
                                <ArrowUpRight className="size-4" />
                            </a>
                        </div>

                    </div>
                </section>


                {/* ========================================================
                    ISLAND 8: FOOTER — FULL-WIDTH DENGAN LENGKUNGAN ORGANIK ATAS
                    ======================================================== */}
                <footer className="relative w-full overflow-hidden rounded-t-[3.5rem] sm:rounded-t-[4.5rem] text-[#d9efe1] p-8 sm:p-12 lg:p-16 shadow-2xl"
                        style={{ background: 'linear-gradient(135deg, #0A4D2E 0%, #06301d 100%)' }}>
                    
                    <div className="flex flex-wrap items-start justify-between gap-8 pb-10 border-b border-white/10">
                        
                        <div className="flex flex-col gap-3 max-w-md">
                            <a href="#" className="flex items-center gap-3 text-2xl font-black text-white tracking-tight">
                                <b className="grid size-8 place-items-center rounded-xl text-base text-white"
                                   style={{ background: 'linear-gradient(135deg,#1FA45B,#7CD66B)' }}>+</b>
                                <span>Klinik Pratama UNUSA</span>
                            </a>
                            <p className="text-xs sm:text-sm leading-relaxed text-white/80">
                                Pusat pelayanan kesehatan primer civitas akademika Universitas Nahdlatul Ulama Surabaya dan masyarakat umum dengan standar medis berbasis bukti.
                            </p>
                        </div>

                        <div className="flex flex-wrap gap-8 text-xs sm:text-sm font-bold">
                            <div className="flex flex-col gap-3">
                                <span className="text-[#F2B705] text-[10px] uppercase tracking-wider font-black">Navigasi</span>
                                <a href="#layanan" className="hover:text-white transition">Layanan Medis</a>
                                <a href="#video" className="hover:text-white transition">Video Profil</a>
                                <a href="#profil" className="hover:text-white transition">Visi & Misi</a>
                                <a href="#standar" className="hover:text-white transition">Standar Klinis</a>
                                <a href="#solusi" className="hover:text-white transition">Solusi Pasien</a>
                                <button 
                                    onClick={() => {
                                        setAuthTab('login');
                                        setCurrentView('login');
                                    }}
                                    className="text-left text-[#F2B705] hover:text-white transition font-bold"
                                >
                                    Portal Masuk SIM →
                                </button>
                            </div>

                            <div className="flex flex-col gap-3">
                                <span className="text-[#F2B705] text-[10px] uppercase tracking-wider font-black">Kontak</span>
                                <a href="https://wa.me/6282141190600" target="_blank" rel="noreferrer" className="hover:text-white transition">WhatsApp Admin</a>
                                <a href="tel:+62318472800" className="hover:text-white transition">Hotline Kampus A</a>
                                <a href="#jadwal" className="hover:text-white transition">Jam Pelayanan</a>
                            </div>
                        </div>

                    </div>

                    <div className="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/60">
                        <span>© 2026 Klinik Pratama UNUSA. Hak Cipta Dilindungi Undang-Undang.</span>
                        <div className="flex items-center gap-2 text-white/80 font-semibold">
                            <span className="size-2 rounded-full bg-[#7CD66B]"></span>
                            <span>Universitas Nahdlatul Ulama Surabaya</span>
                        </div>
                    </div>
                </footer>

            </div>

            {/* ========================================================
                FLOATING PILL CTA — MODERN GLASSMORPHISM DI BAWAH
                ======================================================== */}
            <aside aria-label="Aksi Cepat" className="fixed bottom-4 left-1/2 z-50 -translate-x-1/2 w-max max-w-[calc(100%-24px)]">
                <div className="flex items-center gap-4 rounded-full border border-white/20 bg-[#0A4D2E]/90 backdrop-blur-2xl px-5 py-2.5 text-white shadow-[0_12px_36px_rgba(0,0,0,0.35)]">
                    <div className="hidden md:flex items-center gap-2 text-xs font-semibold">
                        <span className="size-2 rounded-full bg-[#7CD66B] animate-ping"></span>
                        <span>Butuh konsultasi sekarang? Hubungi dokter atau admin</span>
                    </div>
                    <a 
                        href="https://wa.me/6282141190600?text=Halo%20Dokter%20David,%20saya%20ingin%20konsultasi"
                        target="_blank" 
                        rel="noreferrer"
                        className="inline-flex items-center gap-2 rounded-full px-5 py-2 text-xs sm:text-sm font-black text-[#0A2417] shadow-lg transition-transform duration-300 hover:scale-105 active:scale-95 whitespace-nowrap"
                        style={{ background: 'linear-gradient(135deg, #7CD66B, #F2B705)' }}
                    >
                        <MessageCircle className="size-4 fill-current" />
                        <span>Konsultasi via WhatsApp</span>
                    </a>
                </div>
            </aside>

        </div>
    );
}
