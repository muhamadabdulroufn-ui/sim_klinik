import React, { useState, useEffect, useRef } from 'react';
import { 
    Phone, 
    ArrowUpRight, 
    ArrowRight, 
    ChevronLeft, 
    ChevronRight, 
    ChevronDown,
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
    LogIn,
    Moon,
    Sun,
    Globe,
    Calculator,
    Users,
    Scale,
    Droplet,
    Flame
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
    
    // State Dark Mode (Simpan di localStorage & Sync dengan html.dark)
    const [darkMode, setDarkMode] = useState(() => {
        if (typeof window !== 'undefined') {
            return localStorage.getItem('theme') === 'dark';
        }
        return false;
    });

    useEffect(() => {
        if (darkMode) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    }, [darkMode]);

    // State Bahasa (ID / EN)
    const [lang, setLang] = useState(() => {
        if (typeof window !== 'undefined') {
            return localStorage.getItem('lang') || 'id';
        }
        return 'id';
    });
    const [langDropdownOpen, setLangDropdownOpen] = useState(false);

    const handleSelectLang = (newLang) => {
        setLang(newLang);
        localStorage.setItem('lang', newLang);
        setLangDropdownOpen(false);
    };

    // State Dropdown Submenu Tentang Kami
    const [tentangDropdownOpen, setTentangDropdownOpen] = useState(false);
    const [mobileTentangOpen, setMobileTentangOpen] = useState(false);

    // State Hero Promo Carousel (Gonta-ganti Otomatis Sisi Kanan Hero)
    const [activePromoIdx, setActivePromoIdx] = useState(0);
    const [isPromoAutoPlaying, setIsPromoAutoPlaying] = useState(true);

    const heroPromos = [
        {
            id: 'lab',
            title: 'Paket Cek Lab Hemat Lengkap',
            tagline: 'Hasil Akurat 5 Menit di Tempat',
            badge: 'Hemat 35%',
            desc: 'Pemeriksaan Glukosa Darah Acak (GDA), Asam Urat, & Kolesterol total dalam 1 kali kunjungan dengan konsultasi dokter langsung.',
            image: '/promo-lab.jpg',
            waText: 'Halo Admin Klinik UNUSA, saya ingin klaim Paket Cek Lab Hemat Lengkap',
            tag: 'Paling Diminati',
            badgeColor: 'bg-[#F2B705] text-[#2A2000]'
        },
        {
            id: 'student',
            title: 'Diskon Khusus Mahasiswa & Dosen',
            tagline: 'Sivitas Akademika UNUSA',
            badge: 'Diskon 20%',
            desc: 'Kemudahan berobat & tindakan klinis dengan subsidi civitas. Cukup tunjukkan KTM atau NIDN aktif saat verifikasi di bagian administrasi.',
            image: '/promo-student.jpg',
            waText: 'Halo Admin Klinik UNUSA, saya ingin tanya diskon civitas UNUSA',
            tag: 'Civitas UNUSA',
            badgeColor: 'bg-[#7CD66B] text-[#0A4D2E]'
        },
        {
            id: 'telemed',
            title: 'Konsultasi Digital Terintegrasi WhatsApp',
            tagline: 'Respon Cepat Tim Medis < 5 Menit',
            badge: 'Siaga Online',
            desc: 'Kirimkan keluhan sebelum tiba di faskes agar rekam medis Anda dapat disiapkan lebih dini oleh tim perawat dan dokter jaga.',
            image: '/promo-telemed.jpg',
            waText: 'Halo Dokter Klinik UNUSA, saya ingin konsultasi keluhan sebelum periksa',
            tag: 'Layanan Cepat',
            badgeColor: 'bg-emerald-500 text-white'
        }
    ];

    useEffect(() => {
        if (!isPromoAutoPlaying) return;
        const timer = setInterval(() => {
            setActivePromoIdx((prev) => (prev + 1) % heroPromos.length);
        }, 4200);
        return () => clearInterval(timer);
    }, [isPromoAutoPlaying, heroPromos.length]);

    // State Kalkulator Kesehatan Multi-Tool (Saran Bu Sulis)
    const [calcTab, setCalcTab] = useState('bmi'); // 'bmi' | 'tensi' | 'gda' | 'kalori'
    const [bmiHeight, setBmiHeight] = useState('170');
    const [bmiWeight, setBmiWeight] = useState('65');
    const [tensiSys, setTensiSys] = useState('120');
    const [tensiDia, setTensiDia] = useState('80');
    const [gdaVal, setGdaVal] = useState('110');
    const [gdaCondition, setGdaCondition] = useState('sewaktu'); // 'puasa' | 'sewaktu'
    const [kalAge, setKalAge] = useState('25');
    const [kalGender, setKalGender] = useState('pria'); // 'pria' | 'wanita'
    const [kalWeight, setKalWeight] = useState('65');
    const [kalHeight, setKalHeight] = useState('170');
    const [kalActivity, setKalActivity] = useState('1.375'); // faktor aktivitas

    // Fungsi Kalkulasi BMI
    const calculateBMI = () => {
        const h = parseFloat(bmiHeight) / 100;
        const w = parseFloat(bmiWeight);
        if (!h || !w || h <= 0 || w <= 0) return null;
        const val = +(w / (h * h)).toFixed(1);
        let category = 'Normal';
        let color = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
        let advice = 'Berat badan Anda ideal. Pertahankan pola makan bergizi seimbang dan aktivitas fisik teratur.';
        if (val < 18.5) {
            category = 'Berat Badan Kurang (Underweight)';
            color = 'text-sky-700 bg-sky-100/90 border-sky-300';
            advice = 'Tingkatkan asupan kalori padat gizi dan konsultasikan status nutrisi dengan dokter/ahli gizi.';
        } else if (val >= 23 && val < 25) {
            category = 'Kelebihan Berat Badan (Overweight)';
            color = 'text-amber-800 bg-amber-100/90 border-amber-300';
            advice = 'Waspadai potensi kenaikan berat badan. Kurangi asupan gula/lemak dan tingkatkan olahraga.';
        } else if (val >= 25 && val < 30) {
            category = 'Obesitas Derajat 1';
            color = 'text-orange-800 bg-orange-100/90 border-orange-300';
            advice = 'Disarankan melakukan skrining profil lipid & gula darah di Klinik UNUSA serta evaluasi pola makan.';
        } else if (val >= 30) {
            category = 'Obesitas Derajat 2';
            color = 'text-rose-800 bg-rose-100/90 border-rose-300';
            advice = 'Risiko tinggi komorbiditas metabolik. Segera konsultasikan manajemen berat badan dengan dr. David.';
        }
        return { val, category, color, advice };
    };

    // Fungsi Kalkulasi Tekanan Darah (Tensi)
    const calculateTensi = () => {
        const sys = parseInt(tensiSys, 10);
        const dia = parseInt(tensiDia, 10);
        if (!sys || !dia) return null;
        let category = 'Tekanan Darah Normal';
        let color = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
        let advice = 'Tekanan darah Anda prima (<120/<80 mmHg). Lakukan pemantauan berkala minimal 6 bulan sekali.';
        if (sys >= 180 || dia >= 120) {
            category = 'Krisis Hipertensi (Bahaya Darurat)';
            color = 'text-rose-900 bg-rose-200 border-rose-500 font-black';
            advice = 'Kondisi gawat darurat! Istirahat segera dan datangi IGD terdekat atau hubungi hotline klinik.';
        } else if (sys >= 140 || dia >= 90) {
            category = 'Hipertensi Derajat 2';
            color = 'text-rose-800 bg-rose-100/90 border-rose-300';
            advice = 'Perlu terapi medikamentosa dan pemantauan ketat oleh dokter faskes primer.';
        } else if ((sys >= 130 && sys <= 139) || (dia >= 80 && dia <= 89)) {
            category = 'Hipertensi Derajat 1';
            color = 'text-orange-800 bg-orange-100/90 border-orange-300';
            advice = 'Batasi konsumsi garam harian (<1 sendok teh) dan ikuti program Prolanis di faskes.';
        } else if (sys >= 120 && sys <= 129 && dia < 80) {
            category = 'Elevated (Pre-Hipertensi)';
            color = 'text-amber-800 bg-amber-100/90 border-amber-300';
            advice = 'Mulai perbaiki gaya hidup, hindari begadang dan kurangi stres akademik/pekerjaan.';
        } else if (sys < 90 || dia < 60) {
            category = 'Hipotensi (Tekanan Darah Rendah)';
            color = 'text-blue-700 bg-blue-100/90 border-blue-300';
            advice = 'Pastikan hidrasi cukup (2-2.5L/hari). Jika disertai pusing berputar, periksakan ke dokter.';
        }
        return { sys, dia, category, color, advice };
    };

    // Fungsi Kalkulasi Gula Darah Acak (GDA)
    const calculateGDA = () => {
        const val = parseInt(gdaVal, 10);
        if (!val) return null;
        let category = 'Gula Darah Normal';
        let color = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
        let advice = 'Kadar glukosa darah Anda dalam batas normal fisiologis.';
        if (gdaCondition === 'puasa') {
            if (val < 70) {
                category = 'Hipoglikemia (Rendah)';
                color = 'text-sky-700 bg-sky-100/90 border-sky-300';
                advice = 'Kadar gula terlalu rendah. Konsumsi air gula atau kurma jika tubuh terasa gemetar/keringat dingin.';
            } else if (val >= 70 && val <= 99) {
                category = 'Normal (Gula Darah Puasa)';
                color = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
                advice = 'Kadar gula darah puasa prima. Pertahankan konsumsi karbohidrat kompleks berserat.';
            } else if (val >= 100 && val <= 125) {
                category = 'Prediabetes (Toleransi Glukosa Terganggu)';
                color = 'text-amber-800 bg-amber-100/90 border-amber-300';
                advice = 'Waspada risiko diabetes melitus tipe 2. Lakukan cek HbA1c dan konsultasi pencegahan di faskes.';
            } else {
                category = 'Diabetes Melitus (Hiperglikemia Puasa)';
                color = 'text-rose-800 bg-rose-100/90 border-rose-300';
                advice = 'Kadar gula puasa tinggi (>=126 mg/dL). Segera periksakan diri ke dokter Klinik UNUSA.';
            }
        } else {
            if (val < 70) {
                category = 'Hipoglikemia (Rendah)';
                color = 'text-sky-700 bg-sky-100/90 border-sky-300';
                advice = 'Kadar gula terlalu rendah. Segera konsumsi asupan manis hangat.';
            } else if (val <= 140) {
                category = 'Normal (Gula Darah Sewaktu)';
                color = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
                advice = 'Hasil pemeriksaan GDA Anda ideal (<140 mg/dL).';
            } else if (val >= 141 && val <= 199) {
                category = 'Prediabetes (Kuning Waspada)';
                color = 'text-amber-800 bg-amber-100/90 border-amber-300';
                advice = 'Kadar gula berada di ambang batas waspada (140-199 mg/dL). Evaluasi diet rendah gula/tepung.';
            } else {
                category = 'Tinggi / Curiga Diabetes (GDA >= 200)';
                color = 'text-rose-800 bg-rose-100/90 border-rose-300';
                advice = 'Kadar GDA tinggi (>=200 mg/dL). Lakukan tes konfirmasi darah vena di laboratorium klinik.';
            }
        }
        return { val, category, color, advice };
    };

    // Fungsi Kalkulasi Kebutuhan Kalori Harian (Harris-Benedict TDEE)
    const calculateKalori = () => {
        const w = parseFloat(kalWeight);
        const h = parseFloat(kalHeight);
        const a = parseFloat(kalAge);
        const act = parseFloat(kalActivity);
        if (!w || !h || !a || !act) return null;
        let bmr = 0;
        if (kalGender === 'pria') {
            bmr = 66.5 + (13.75 * w) + (5.003 * h) - (6.75 * a);
        } else {
            bmr = 655.1 + (9.563 * w) + (1.850 * h) - (4.676 * a);
        }
        const tdee = Math.round(bmr * act);
        return {
            bmr: Math.round(bmr),
            tdee: tdee,
            maintain: tdee,
            cut: Math.max(1200, Math.round(tdee - 450)),
            bulk: Math.round(tdee + 400)
        };
    };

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
                AUTO-SHOW TOPBAR — ULTRA-CLEAR GLASSIFY DENGAN MENU TERKELOMPOK & TOGGLE
                ======================================================== */}
            <header 
                onMouseEnter={() => setShowTopBar(true)}
                onMouseLeave={() => { 
                    if (!mobileMenuOpen) {
                        setShowTopBar(false); 
                        setTentangDropdownOpen(false);
                        setLangDropdownOpen(false);
                    }
                }}
                className={`fixed top-3 inset-x-3 sm:inset-x-6 lg:inset-x-8 z-50 transition-all duration-300 ease-out max-w-[1400px] mx-auto ${
                    showTopBar || mobileMenuOpen 
                        ? 'translate-y-0 opacity-100 pointer-events-auto' 
                        : '-translate-y-24 opacity-0 pointer-events-none'
                }`}
            >
                <nav className={`w-full rounded-full transition-all duration-300 px-4 sm:px-6 py-2 flex items-center justify-between shadow-[0_8px_32px_rgba(0,0,0,0.12)] flex-nowrap ${
                    isScrolled 
                        ? 'border border-slate-200/90 bg-white/85 backdrop-blur-2xl text-slate-800' 
                        : 'border border-white/40 bg-white/15 backdrop-blur-2xl text-white'
                }`}>
                        
                        {/* Logo */}
                        <a href="#hero" className="flex items-center gap-2.5 sm:gap-3 font-extrabold tracking-tight group shrink-0 whitespace-nowrap">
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

                        {/* Menu Desktop: 1 Baris Memanjang Rapi Sesuai Saran Teman */}
                        <div className={`hidden lg:flex items-center gap-3 xl:gap-5 text-[12.5px] xl:text-[13px] font-bold transition-colors duration-200 flex-nowrap shrink-0 ${
                            isScrolled ? 'text-[#4A5D52]' : 'text-white/95'
                        }`}>
                            <a href="#hero" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Beranda
                            </a>

                            {/* Dropdown Tentang Kami */}
                            <div 
                                className="relative"
                                onMouseEnter={() => setTentangDropdownOpen(true)}
                                onMouseLeave={() => setTentangDropdownOpen(false)}
                            >
                                <button 
                                    type="button"
                                    onClick={() => setTentangDropdownOpen(!tentangDropdownOpen)}
                                    className={`inline-flex items-center gap-1 whitespace-nowrap transition hover:-translate-y-0.5 cursor-pointer ${
                                        isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'
                                    }`}
                                >
                                    <span>Tentang Kami</span>
                                    <ChevronDown className={`size-3.5 transition-transform duration-200 ${tentangDropdownOpen ? 'rotate-180' : ''}`} />
                                </button>

                                {tentangDropdownOpen && (
                                    <div className="absolute top-full left-0 mt-2 w-56 rounded-2xl border border-slate-200/80 bg-white/95 backdrop-blur-2xl p-2 shadow-2xl text-slate-800 animate-in fade-in slide-in-from-top-2 z-50">
                                        <a 
                                            href="#profil" 
                                            onClick={() => setTentangDropdownOpen(false)}
                                            className="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-bold hover:bg-emerald-50 hover:text-[#0A5C36] transition"
                                        >
                                            <Compass className="size-4 text-[#0F7B45]" />
                                            <span>Visi, Misi & Tujuan</span>
                                        </a>
                                        <a 
                                            href="#profil" 
                                            onClick={() => setTentangDropdownOpen(false)}
                                            className="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-bold hover:bg-emerald-50 hover:text-[#0A5C36] transition"
                                        >
                                            <Sparkles className="size-4 text-[#F2B705]" />
                                            <span>Moto Pelayanan</span>
                                        </a>
                                        <a 
                                            href="#struktur" 
                                            onClick={() => setTentangDropdownOpen(false)}
                                            className="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-bold hover:bg-emerald-50 hover:text-[#0A5C36] transition border-t border-slate-100 mt-1 pt-1.5"
                                        >
                                            <Users className="size-4 text-[#0F7B45]" />
                                            <span>Struktur Organisasi</span>
                                        </a>
                                    </div>
                                )}
                            </div>

                            <a href="#layanan" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Layanan Klinik
                            </a>

                            <a href="#standar" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Fasilitas
                            </a>

                            <a href="#kalkulator" className={`whitespace-nowrap transition hover:-translate-y-0.5 flex items-center gap-1.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                <Calculator className="size-3.5" />
                                <span>Kalkulator</span>
                                <span className="rounded-full bg-[#7CD66B] text-[#0A4D2E] px-1.5 py-0.2 text-[9px] font-black shadow-xs">Medis</span>
                            </a>

                            <a href="#jadwal" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
                                Jam Operasional
                            </a>
                        </div>

                        {/* Aksi Kanan (Toggle Mode, Bahasa, Login & Daftar) */}
                        <div className="flex items-center gap-2 sm:gap-2.5 ml-2 lg:ml-4 shrink-0 flex-nowrap">
                            
                            {/* Toggle Dark / Light Mode */}
                            <button
                                type="button"
                                onClick={() => setDarkMode(!darkMode)}
                                title={darkMode ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'}
                                className={`grid size-8 sm:size-8.5 place-items-center rounded-full border transition-all cursor-pointer ${
                                    isScrolled 
                                        ? 'border-slate-200 bg-slate-100/80 text-slate-700 hover:bg-slate-200' 
                                        : 'border-white/35 bg-white/15 text-white hover:bg-white/25'
                                }`}
                                aria-label="Toggle Dark Mode"
                            >
                                {darkMode ? <Sun className="size-3.5 text-[#F2B705]" /> : <Moon className="size-3.5" />}
                            </button>

                            {/* Toggle Bahasa ID / EN */}
                            <div className="relative">
                                <button
                                    type="button"
                                    onClick={() => setLangDropdownOpen(!langDropdownOpen)}
                                    className={`inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full text-xs font-black border transition-all cursor-pointer ${
                                        isScrolled 
                                            ? 'border-slate-200 bg-slate-100/80 text-slate-700 hover:bg-slate-200' 
                                            : 'border-white/35 bg-white/15 text-white hover:bg-white/25'
                                    }`}
                                    aria-label="Pilih Bahasa"
                                >
                                    <Globe className="size-3" />
                                    <span>{lang.toUpperCase()}</span>
                                    <ChevronDown className="size-2.5" />
                                </button>

                                {langDropdownOpen && (
                                    <div className="absolute top-full right-0 mt-2 w-32 rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl text-slate-800 animate-in fade-in slide-in-from-top-1 z-50">
                                        <button 
                                            type="button"
                                            onClick={() => handleSelectLang('id')}
                                            className={`w-full text-left px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center justify-between ${
                                                lang === 'id' ? 'bg-emerald-50 text-[#0A5C36]' : 'hover:bg-slate-50'
                                            }`}
                                        >
                                            <span>Bahasa (ID)</span>
                                            {lang === 'id' && <CheckCircle2 className="size-3 text-[#0F7B45]" />}
                                        </button>
                                        <button 
                                            type="button"
                                            onClick={() => handleSelectLang('en')}
                                            className={`w-full text-left px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center justify-between ${
                                                lang === 'en' ? 'bg-emerald-50 text-[#0A5C36]' : 'hover:bg-slate-50'
                                            }`}
                                        >
                                            <span>English (EN)</span>
                                            {lang === 'en' && <CheckCircle2 className="size-3 text-[#0F7B45]" />}
                                        </button>
                                    </div>
                                )}
                            </div>

                            {/* Tombol Login */}
                            <button
                                onClick={() => {
                                    setAuthTab('login');
                                    setCurrentView('login');
                                }}
                                className={`inline-flex items-center gap-1 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-full text-xs sm:text-xs font-bold whitespace-nowrap transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer ${
                                    isScrolled 
                                        ? 'bg-emerald-50 text-[#0A5C36] border border-[#0A5C36]/25 hover:bg-[#0A5C36] hover:text-white' 
                                        : 'border border-white/40 bg-white/20 text-white hover:bg-white hover:text-[#0A5C36]'
                                }`}
                            >
                                <LogIn className="size-3.5" />
                                <span>Login</span>
                            </button>

                            {/* Tombol Daftar */}
                            <button 
                                onClick={() => {
                                    setAuthTab('register');
                                    setCurrentView('login');
                                }}
                                className="relative group overflow-hidden rounded-full px-3.5 sm:px-4 py-1.5 sm:py-2 text-xs font-extrabold text-white shadow-lg shadow-[#0F7B45]/25 whitespace-nowrap transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer"
                                style={{ background: 'linear-gradient(135deg,#0A5C36,#1FA45B 60%,#7CD66B)' }}
                            >
                                <span className="relative z-10 flex items-center gap-1">
                                    <span>Daftar</span>
                                    <span className="text-[#F2B705] font-black">+</span>
                                </span>
                                <div className="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full"></div>
                            </button>

                            {/* Tombol Hamburger Mobile */}
                            <button 
                                onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                                className={`lg:hidden grid size-8 sm:size-9 place-items-center rounded-full border shadow-sm transition-colors cursor-pointer ${
                                    isScrolled ? 'bg-white/80 border-slate-200 text-slate-800' : 'bg-white/20 border-white/40 text-white'
                                }`}
                                aria-label="Toggle Menu"
                            >
                                {mobileMenuOpen ? <X className="size-4.5" /> : <Menu className="size-4.5" />}
                            </button>
                        </div>
                    </nav>

                    {/* Mobile Dropdown Menu dengan Submenu Accordion */}
                    {mobileMenuOpen && (
                        <div className="mt-2 w-full rounded-3xl border border-white/60 bg-white/95 backdrop-blur-2xl p-4 shadow-2xl lg:hidden space-y-1.5 animate-in fade-in slide-in-from-top-3">
                            <a 
                                href="#hero" 
                                onClick={() => setMobileMenuOpen(false)}
                                className="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 hover:bg-[#E8EFEA] hover:text-[#0A5C36] transition"
                            >
                                <span>Beranda</span>
                                <ArrowRight className="size-3.5 opacity-40" />
                            </a>

                            {/* Mobile Accordion Tentang Kami */}
                            <div>
                                <button
                                    type="button"
                                    onClick={() => setMobileTentangOpen(!mobileTentangOpen)}
                                    className="w-full flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 hover:bg-[#E8EFEA] hover:text-[#0A5C36] transition"
                                >
                                    <span>Tentang Kami</span>
                                    <ChevronDown className={`size-3.5 transition-transform ${mobileTentangOpen ? 'rotate-180' : ''}`} />
                                </button>
                                {mobileTentangOpen && (
                                    <div className="pl-4 pr-1 py-1 space-y-1">
                                        <a 
                                            href="#profil" 
                                            onClick={() => setMobileMenuOpen(false)}
                                            className="block rounded-lg px-3 py-1.5 text-xs text-slate-600 font-semibold hover:bg-emerald-50 hover:text-[#0A5C36]"
                                        >
                                            • Visi, Misi & Tujuan
                                        </a>
                                        <a 
                                            href="#profil" 
                                            onClick={() => setMobileMenuOpen(false)}
                                            className="block rounded-lg px-3 py-1.5 text-xs text-slate-600 font-semibold hover:bg-emerald-50 hover:text-[#0A5C36]"
                                        >
                                            • Moto Pelayanan
                                        </a>
                                        <a 
                                            href="#struktur" 
                                            onClick={() => setMobileMenuOpen(false)}
                                            className="block rounded-lg px-3 py-1.5 text-xs text-slate-600 font-semibold hover:bg-emerald-50 hover:text-[#0A5C36]"
                                        >
                                            • Struktur Organisasi
                                        </a>
                                    </div>
                                )}
                            </div>

                            <a 
                                href="#layanan" 
                                onClick={() => setMobileMenuOpen(false)}
                                className="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 hover:bg-[#E8EFEA] hover:text-[#0A5C36] transition"
                            >
                                <span>Layanan Klinik</span>
                                <ArrowRight className="size-3.5 opacity-40" />
                            </a>

                            <a 
                                href="#standar" 
                                onClick={() => setMobileMenuOpen(false)}
                                className="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 hover:bg-[#E8EFEA] hover:text-[#0A5C36] transition"
                            >
                                <span>Fasilitas</span>
                                <ArrowRight className="size-3.5 opacity-40" />
                            </a>

                            <a 
                                href="#kalkulator" 
                                onClick={() => setMobileMenuOpen(false)}
                                className="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 hover:bg-[#E8EFEA] hover:text-[#0A5C36] transition"
                            >
                                <span className="flex items-center gap-1.5">
                                    <Calculator className="size-3.5 text-[#0F7B45]" />
                                    <span>Kalkulator Kesehatan</span>
                                </span>
                                <ArrowRight className="size-3.5 opacity-40" />
                            </a>

                            <a 
                                href="#jadwal" 
                                onClick={() => setMobileMenuOpen(false)}
                                className="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-bold text-slate-800 hover:bg-[#E8EFEA] hover:text-[#0A5C36] transition"
                            >
                                <span>Jam Operasional</span>
                                <ArrowRight className="size-3.5 opacity-40" />
                            </a>

                            <div className="pt-3 border-t border-slate-200 grid grid-cols-2 gap-2">
                                <button
                                    onClick={() => {
                                        setMobileMenuOpen(false);
                                        setAuthTab('login');
                                        setCurrentView('login');
                                    }}
                                    className="flex items-center justify-center gap-1.5 rounded-xl border border-[#0A5C36]/30 bg-emerald-50 px-3 py-2 text-xs font-bold text-[#0A5C36]"
                                >
                                    <LogIn className="size-3.5" />
                                    <span>Login</span>
                                </button>
                                <button
                                    onClick={() => {
                                        setMobileMenuOpen(false);
                                        setAuthTab('register');
                                        setCurrentView('login');
                                    }}
                                    className="flex items-center justify-center gap-1.5 rounded-xl bg-[#0A5C36] text-white px-3 py-2 text-xs font-bold"
                                >
                                    <span>Daftar +</span>
                                </button>
                            </div>
                        </div>
                    )}
                </header>

                {/* MAIN WRAPPER CONTAINER — FULL-WIDTH EDGE-TO-EDGE DENGAN SPASI ANTAR KONTEN */}
                <div className="w-full space-y-12 sm:space-y-16">

                    {/* ========================================================
                        ISLAND 1: HERO SECTION — FOTO GEDUNG KLINIK ASLI & PROMO CAROUSEL
                        ======================================================== */}
                    <section id="hero" className="relative w-full overflow-hidden rounded-t-none rounded-b-[3.5rem] sm:rounded-b-[4.5rem] lg:rounded-b-[5rem] text-white shadow-2xl border-b border-white/20 bg-cover bg-center"
                             style={{ 
                                 backgroundImage: `linear-gradient(135deg, rgba(6,48,29,0.92) 0%, rgba(10,77,46,0.86) 50%, rgba(15,123,69,0.88) 100%), url('/images.jpeg')`,
                                 minHeight: '740px',
                                 padding: '88px clamp(24px, 5vw, 84px) 3rem',
                             }}>
                    
                    {/* Glowing Mesh Orbs Di Dalam Hero */}
                    <div className="pointer-events-none absolute top-10 right-1/4 size-96 rounded-full bg-[#7CD66B]/25 blur-[90px] animate-pulse-glow"></div>
                    <div className="pointer-events-none absolute bottom-0 left-10 size-80 rounded-full bg-[#06301d]/60 blur-[100px]"></div>

                    <div className="relative z-10 grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr] pt-4">
                        
                        {/* Kiri: Teks & CTA */}
                        <div className="pb-6 sm:pb-10 max-w-2xl">
                            
                            {/* Glass Badge Kategori */}
                            <div className="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-bold tracking-wide backdrop-blur-xl border border-white/30 bg-white/15 shadow-sm">
                                <Award className="size-4 text-[#F2B705]" />
                                <span>Penanggung Jawab Klinis Resmi</span>
                            </div>

                            {/* Nama Dokter Headline */}
                            <h1 className="mt-5 text-[clamp(2.5rem,5.8vw,5rem)] font-heading font-black leading-[1.08] tracking-tight drop-shadow-[0_4px_16px_rgba(0,0,0,0.25)] text-white">
                                <span className="font-bold text-emerald-100 block">dr. David Sajid</span>
                                <span className="block text-white">Muhammad</span>
                            </h1>

                            <p className="mt-4 text-sm sm:text-base lg:text-lg leading-relaxed text-white/90 max-w-xl font-medium drop-shadow-sm">
                                Pelayanan kesehatan primer berbasis bukti di lingkungan Universitas Nahdlatul Ulama Surabaya. Ketepatan diagnosis, fasilitas steril, dan kenyamanan pasien tanpa antrean berbelit.
                            </p>

                            {/* Tombol CTA Hero */}
                            <div className="mt-7 flex flex-wrap items-center gap-3.5">
                                <button 
                                    onClick={() => {
                                        setAuthTab('register');
                                        setCurrentView('login');
                                    }}
                                    className="group inline-flex items-center gap-2.5 rounded-full bg-white px-7 py-3.5 text-xs sm:text-sm font-black tracking-wide text-[#0A4D2E] shadow-2xl transition-all duration-300 hover:scale-105 hover:bg-emerald-50 active:scale-95 cursor-pointer"
                                >
                                    <span>Daftar Pasien Baru</span>
                                    <span className="grid size-5 place-items-center rounded-full bg-[#0A4D2E] text-[#F2B705] text-xs font-black transition-transform duration-300 group-hover:rotate-90">
                                        +
                                    </span>
                                </button>

                                <a 
                                    href="#video" 
                                    className="inline-flex items-center gap-2.5 rounded-full px-6 py-3.5 text-xs sm:text-sm font-bold text-white backdrop-blur-xl border border-white/35 bg-white/15 shadow-lg transition-all duration-300 hover:scale-105 hover:bg-white/25"
                                >
                                    <Play className="size-4 fill-white" />
                                    <span>Tonton Video Profil</span>
                                </a>
                            </div>

                            {/* Statistik */}
                            <div className="mt-10 flex items-center gap-8 sm:gap-10 border-t border-white/20 pt-6">
                                <div>
                                    <b className="block text-3xl sm:text-4xl lg:text-5xl font-heading font-black leading-none tracking-tight">20+</b>
                                    <small className="text-xs sm:text-sm font-semibold text-white/80 mt-1 block">Tahun Pengabdian Medis</small>
                                </div>
                                <div className="h-10 w-px bg-white/25"></div>
                                <div>
                                    <b className="block text-3xl sm:text-4xl lg:text-5xl font-heading font-black leading-none tracking-tight">300+</b>
                                    <small className="text-xs sm:text-sm font-semibold text-white/80 mt-1 block">Tindakan Klinis per Bulan</small>
                                </div>
                            </div>
                        </div>

                        {/* Kanan: CAROUSEL PROMO AUTO-ROTATE (Menggantikan Foto Dokter Stock Sesuai Instruksi User) */}
                        <div 
                            className="relative mx-auto w-full max-w-xl"
                            onMouseEnter={() => setIsPromoAutoPlaying(false)}
                            onMouseLeave={() => setIsPromoAutoPlaying(true)}
                        >
                            
                            {/* Ambient Glow */}
                            <div className="absolute -inset-2 bg-gradient-to-r from-[#7CD66B]/30 to-[#F2B705]/20 rounded-[3rem] blur-2xl -z-10 pointer-events-none"></div>

                            {/* Container Kartu Promo Utama */}
                            <div className="relative overflow-hidden rounded-[2.5rem] border border-white/40 bg-white/15 backdrop-blur-2xl shadow-[0_25px_60px_-15px_rgba(0,0,0,0.5)] transition-all duration-500">
                                
                                {/* Header Promo Bar */}
                                <div className="p-4 sm:p-5 border-b border-white/20 flex items-center justify-between bg-black/20">
                                    <div className="flex items-center gap-2">
                                        <span className="size-2 rounded-full bg-[#7CD66B] animate-ping" />
                                        <span className="text-[11px] font-black uppercase tracking-wider text-emerald-200">
                                            Info & Promo Klinik
                                        </span>
                                    </div>
                                    <div className="flex items-center gap-1.5">
                                        <span className="text-[10px] font-bold text-white/70">
                                            {activePromoIdx + 1} / {heroPromos.length}
                                        </span>
                                        {/* Navigasi Manual Kiri - Kanan */}
                                        <div className="flex items-center gap-1 ml-2">
                                            <button 
                                                type="button"
                                                onClick={() => setActivePromoIdx((prev) => (prev - 1 + heroPromos.length) % heroPromos.length)}
                                                className="grid size-7 place-items-center rounded-full bg-white/20 hover:bg-white text-white hover:text-[#0A5C36] transition cursor-pointer"
                                                title="Promo Sebelumnya"
                                                aria-label="Promo Sebelumnya"
                                            >
                                                <ChevronLeft className="size-4" />
                                            </button>
                                            <button 
                                                type="button"
                                                onClick={() => setActivePromoIdx((prev) => (prev + 1) % heroPromos.length)}
                                                className="grid size-7 place-items-center rounded-full bg-white/20 hover:bg-white text-white hover:text-[#0A5C36] transition cursor-pointer"
                                                title="Promo Berikutnya"
                                                aria-label="Promo Berikutnya"
                                            >
                                                <ChevronRight className="size-4" />
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {/* Body Promo Slide Aktif */}
                                <div className="relative min-h-[380px] sm:min-h-[420px] flex flex-col justify-end p-6 sm:p-8">
                                    {/* Foto Promo Full Bleed dengan Overlay Gradasi */}
                                    <img 
                                        key={heroPromos[activePromoIdx].id}
                                        src={heroPromos[activePromoIdx].image} 
                                        alt={heroPromos[activePromoIdx].title}
                                        className="absolute inset-0 size-full object-cover transition-transform duration-700 ease-out hover:scale-105"
                                    />
                                    <div className="absolute inset-0 bg-gradient-to-t from-[#06301D] via-[#06301D]/75 to-[#06301D]/30" />

                                    {/* Konten Teks Promo */}
                                    <div className="relative z-10">
                                        <div className="flex flex-wrap items-center gap-2 mb-2.5">
                                            <span className={`inline-block rounded-full px-3 py-1 text-xs font-black shadow-md ${heroPromos[activePromoIdx].badgeColor}`}>
                                                {heroPromos[activePromoIdx].badge}
                                            </span>
                                            <span className="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold bg-white/25 backdrop-blur-md text-white border border-white/30">
                                                <Sparkles className="size-3 text-[#F2B705]" />
                                                {heroPromos[activePromoIdx].tag}
                                            </span>
                                        </div>

                                        <h3 className="text-xl sm:text-2xl lg:text-3xl font-heading font-black text-white tracking-tight leading-snug drop-shadow-md mb-2">
                                            {heroPromos[activePromoIdx].title}
                                        </h3>

                                        <p className="text-xs sm:text-sm text-white/90 leading-relaxed drop-shadow-sm mb-5 line-clamp-3">
                                            {heroPromos[activePromoIdx].desc}
                                        </p>

                                        {/* Aksi Klaim Promo */}
                                        <div className="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-white/20">
                                            <a 
                                                href={`https://wa.me/6282141190600?text=${encodeURIComponent(heroPromos[activePromoIdx].waText)}`}
                                                target="_blank" 
                                                rel="noreferrer"
                                                className="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-xs sm:text-sm font-black text-[#0A4D2E] shadow-lg transition-all duration-300 hover:bg-[#F2B705] hover:text-[#2A2000] hover:scale-105 active:scale-95"
                                            >
                                                <MessageCircle className="size-4 fill-current" />
                                                <span>Klaim via WhatsApp</span>
                                                <ArrowRight className="size-3.5" />
                                            </a>
                                            <span className="text-[11px] font-medium text-emerald-200">
                                                {heroPromos[activePromoIdx].tagline}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {/* Indicator Dots di Bawah */}
                                <div className="p-3 bg-black/25 border-t border-white/10 flex items-center justify-center gap-2">
                                    {heroPromos.map((promo, idx) => (
                                        <button
                                            key={promo.id}
                                            type="button"
                                            onClick={() => setActivePromoIdx(idx)}
                                            className={`h-2 rounded-full transition-all duration-300 cursor-pointer border-0 ${
                                                activePromoIdx === idx 
                                                    ? 'w-7 bg-[#F2B705] shadow-xs' 
                                                    : 'w-2 bg-white/40 hover:bg-white/70'
                                            }`}
                                            aria-label={`Slide Promo ${idx + 1}`}
                                        />
                                    ))}
                                </div>

                            </div>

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
                    ISLAND 6: KALKULATOR KESEHATAN MULTI-TOOL (SARAN BU SULIS)
                    ======================================================== */}
                <section id="kalkulator" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_20px_50px_rgba(10,77,46,0.08)]">
                    
                    {/* Header Section */}
                    <div className="flex flex-wrap items-end justify-between gap-6 mb-10">
                        <div>
                            <span className="inline-flex items-center gap-1.5 rounded-xl bg-white/70 backdrop-blur-md px-3.5 py-1 text-xs font-bold text-[#0F7B45] border border-white/80 shadow-xs">
                                <Calculator className="size-3.5" />
                                Rekomendasi Klinis Mandiri
                            </span>
                            <h2 className="mt-3.5 text-3xl sm:text-4xl lg:text-5xl font-heading font-black tracking-tight text-[#0E1A14]">
                                Kalkulator kesehatan interaktif
                            </h2>
                            <p className="mt-2 text-xs sm:text-sm text-[#5B6B62] max-w-xl">
                                Skrining cepat indikator fisiologis Anda secara mandiri sebelum berkonsultasi langsung dengan dr. David Sajid Muhammad.
                            </p>
                        </div>

                        {/* Switcher Tab 4 Alat */}
                        <div className="inline-flex p-1.5 rounded-2xl bg-white/80 backdrop-blur-xl border border-white/90 shadow-md">
                            {[
                                { id: 'bmi', label: 'BMI / IMT', icon: Scale },
                                { id: 'tensi', label: 'Tekanan Darah', icon: HeartPulse },
                                { id: 'gda', label: 'Gula Darah (GDA)', icon: Droplet },
                                { id: 'kalori', label: 'Kalori Harian', icon: Flame },
                            ].map((tab) => {
                                const Icon = tab.icon;
                                const isActive = calcTab === tab.id;
                                return (
                                    <button
                                        key={tab.id}
                                        type="button"
                                        onClick={() => setCalcTab(tab.id)}
                                        className={`inline-flex items-center gap-1.5 rounded-xl px-3 sm:px-4 py-2 text-xs sm:text-xs font-black transition-all cursor-pointer ${
                                            isActive 
                                                ? 'bg-[#0A5C36] text-white shadow-sm' 
                                                : 'text-[#4A5D52] hover:text-[#0A5C36] hover:bg-white/60'
                                        }`}
                                    >
                                        <Icon className="size-3.5" />
                                        <span>{tab.label}</span>
                                    </button>
                                );
                            })}
                        </div>
                    </div>

                    {/* Content Box Kalkulator Aktif */}
                    <div className="rounded-[2.5rem] bg-white/80 hover:bg-white/95 backdrop-blur-2xl p-7 sm:p-10 border border-white/90 shadow-[0_16px_40px_-8px_rgba(10,77,46,0.12)] transition-all">
                        
                        {/* TAB 1: KALKULATOR BMI */}
                        {calcTab === 'bmi' && (() => {
                            const res = calculateBMI();
                            return (
                                <div className="grid gap-8 lg:grid-cols-2 items-center">
                                    <div className="space-y-5">
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#0F7B45] text-xs font-black uppercase tracking-wider">
                                            <Scale className="size-3.5" />
                                            Indeks Massa Tubuh (Kemenkes RI)
                                        </div>
                                        <h3 className="text-2xl font-heading font-black text-[#0E1A14] tracking-tight">
                                            Hitung Berat Badan Ideal Anda
                                        </h3>
                                        <p className="text-xs sm:text-sm text-[#5B6B62] leading-relaxed">
                                            Ketahui status gizi dan proporsi tubuh untuk mencegah komplikasi kardiovaskular serta sindrom metabolik.
                                        </p>

                                        <div className="grid sm:grid-cols-2 gap-4 pt-2">
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1.5">
                                                    Tinggi Badan (cm)
                                                </label>
                                                <input 
                                                    type="number"
                                                    value={bmiHeight}
                                                    onChange={(e) => setBmiHeight(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-black text-slate-800 focus:border-[#0F7B45] focus:outline-none"
                                                    placeholder="170"
                                                    min="50"
                                                    max="250"
                                                />
                                            </div>
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1.5">
                                                    Berat Badan (kg)
                                                </label>
                                                <input 
                                                    type="number"
                                                    value={bmiWeight}
                                                    onChange={(e) => setBmiWeight(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-black text-slate-800 focus:border-[#0F7B45] focus:outline-none"
                                                    placeholder="65"
                                                    min="20"
                                                    max="250"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {/* Hasil BMI */}
                                    <div className="rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-emerald-50/80 to-white border border-emerald-200/80 shadow-inner flex flex-col justify-between">
                                        <div>
                                            <span className="text-[11px] font-extrabold uppercase tracking-wider text-[#0F7B45]">
                                                Hasil Evaluasi BMI
                                            </span>
                                            <div className="mt-2 flex items-baseline gap-3">
                                                <b className="text-5xl font-mono font-black text-[#0A5C36]">
                                                    {res ? res.val : '--'}
                                                </b>
                                                <span className="text-xs font-bold text-[#5B6B62]">kg/m²</span>
                                            </div>
                                            <div className={`mt-3 inline-block px-3.5 py-1 rounded-full text-xs font-black border ${res ? res.color : 'text-slate-600 bg-slate-100 border-slate-200'}`}>
                                                {res ? res.category : 'Lengkapi data'}
                                            </div>
                                            <p className="mt-4 text-xs sm:text-sm text-slate-700 leading-relaxed border-t border-emerald-900/10 pt-3">
                                                {res ? res.advice : 'Masukkan tinggi dan berat badan Anda untuk melihat rekomendasi.'}
                                            </p>
                                        </div>

                                        <div className="mt-6 pt-4 border-t border-emerald-900/10 flex items-center justify-between">
                                            <span className="text-[11px] font-bold text-[#0F7B45]">Butuh program diet terarah?</span>
                                            <a 
                                                href="https://wa.me/6282141190600?text=Halo%20Dokter%20David,%20saya%20ingin%20konsultasi%20program%20berat%20badan%20ideal"
                                                target="_blank"
                                                rel="noreferrer"
                                                className="inline-flex items-center gap-1 text-xs font-black text-[#0A5C36] hover:underline"
                                            >
                                                <span>Konsultasi Prolanis</span>
                                                <ArrowRight className="size-3.5" />
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            );
                        })()}

                        {/* TAB 2: KALKULATOR TEKANAN DARAH */}
                        {calcTab === 'tensi' && (() => {
                            const res = calculateTensi();
                            return (
                                <div className="grid gap-8 lg:grid-cols-2 items-center">
                                    <div className="space-y-5">
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#0F7B45] text-xs font-black uppercase tracking-wider">
                                            <HeartPulse className="size-3.5" />
                                            Klasifikasi AHA / PERHI 2024
                                        </div>
                                        <h3 className="text-2xl font-heading font-black text-[#0E1A14] tracking-tight">
                                            Evaluasi Tekanan Darah (Tensi)
                                        </h3>
                                        <p className="text-xs sm:text-sm text-[#5B6B62] leading-relaxed">
                                            Pemeriksaan rutin untuk mendeteksi dini hipertensi tanpa gejala ("silent killer") dan melindungi fungsi jantung serta ginjal.
                                        </p>

                                        <div className="grid sm:grid-cols-2 gap-4 pt-2">
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1.5">
                                                    Sistolik (mmHg) — Angka Atas
                                                </label>
                                                <input 
                                                    type="number"
                                                    value={tensiSys}
                                                    onChange={(e) => setTensiSys(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-black text-slate-800 focus:border-[#0F7B45] focus:outline-none"
                                                    placeholder="120"
                                                    min="50"
                                                    max="260"
                                                />
                                            </div>
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1.5">
                                                    Diastolik (mmHg) — Angka Bawah
                                                </label>
                                                <input 
                                                    type="number"
                                                    value={tensiDia}
                                                    onChange={(e) => setTensiDia(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-black text-slate-800 focus:border-[#0F7B45] focus:outline-none"
                                                    placeholder="80"
                                                    min="30"
                                                    max="160"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {/* Hasil Tensi */}
                                    <div className="rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-emerald-50/80 to-white border border-emerald-200/80 shadow-inner flex flex-col justify-between">
                                        <div>
                                            <span className="text-[11px] font-extrabold uppercase tracking-wider text-[#0F7B45]">
                                                Hasil Klasifikasi Tekanan Darah
                                            </span>
                                            <div className="mt-2 flex items-baseline gap-2">
                                                <b className="text-5xl font-mono font-black text-[#0A5C36]">
                                                    {res ? `${res.sys}/${res.dia}` : '--/--'}
                                                </b>
                                                <span className="text-xs font-bold text-[#5B6B62]">mmHg</span>
                                            </div>
                                            <div className={`mt-3 inline-block px-3.5 py-1 rounded-full text-xs font-black border ${res ? res.color : 'text-slate-600 bg-slate-100 border-slate-200'}`}>
                                                {res ? res.category : 'Lengkapi data'}
                                            </div>
                                            <p className="mt-4 text-xs sm:text-sm text-slate-700 leading-relaxed border-t border-emerald-900/10 pt-3">
                                                {res ? res.advice : 'Masukkan hasil tensi Anda.'}
                                            </p>
                                        </div>

                                        <div className="mt-6 pt-4 border-t border-emerald-900/10 flex items-center justify-between">
                                            <span className="text-[11px] font-bold text-[#0F7B45]">Tensi tinggi berulang?</span>
                                            <a 
                                                href="https://wa.me/6282141190600?text=Halo%20Dokter%20David,%20saya%20ingin%20konsultasi%20penanganan%20tekanan%20darah%20tinggi"
                                                target="_blank"
                                                rel="noreferrer"
                                                className="inline-flex items-center gap-1 text-xs font-black text-[#0A5C36] hover:underline"
                                            >
                                                <span>Jadwalkan Pemeriksaan</span>
                                                <ArrowRight className="size-3.5" />
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            );
                        })()}

                        {/* TAB 3: KALKULATOR GULA DARAH ACAK (GDA) */}
                        {calcTab === 'gda' && (() => {
                            const res = calculateGDA();
                            return (
                                <div className="grid gap-8 lg:grid-cols-2 items-center">
                                    <div className="space-y-5">
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#0F7B45] text-xs font-black uppercase tracking-wider">
                                            <Droplet className="size-3.5" />
                                            Standar PERKENI 2021
                                        </div>
                                        <h3 className="text-2xl font-heading font-black text-[#0E1A14] tracking-tight">
                                            Interpretasi Kadar Glukosa Darah
                                        </h3>
                                        <p className="text-xs sm:text-sm text-[#5B6B62] leading-relaxed">
                                            Gunakan untuk membaca hasil tes strip lab instan GDA atau tes gula darah puasa mandiri.
                                        </p>

                                        <div className="space-y-3 pt-2">
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1.5">
                                                    Kondisi Pemeriksaan
                                                </label>
                                                <div className="grid grid-cols-2 gap-2">
                                                    <button
                                                        type="button"
                                                        onClick={() => setGdaCondition('sewaktu')}
                                                        className={`py-2 px-3 rounded-xl text-xs font-black transition cursor-pointer border ${
                                                            gdaCondition === 'sewaktu'
                                                                ? 'bg-[#0A5C36] text-white border-[#0A5C36]'
                                                                : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'
                                                        }`}
                                                    >
                                                        GDA (Sewaktu / Setelah Makan)
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => setGdaCondition('puasa')}
                                                        className={`py-2 px-3 rounded-xl text-xs font-black transition cursor-pointer border ${
                                                            gdaCondition === 'puasa'
                                                                ? 'bg-[#0A5C36] text-white border-[#0A5C36]'
                                                                : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'
                                                        }`}
                                                    >
                                                        GDP (Puasa &gt; 8 Jam)
                                                    </button>
                                                </div>
                                            </div>

                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1.5">
                                                    Nilai Glukosa Darah (mg/dL)
                                                </label>
                                                <input 
                                                    type="number"
                                                    value={gdaVal}
                                                    onChange={(e) => setGdaVal(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-black text-slate-800 focus:border-[#0F7B45] focus:outline-none"
                                                    placeholder="110"
                                                    min="20"
                                                    max="600"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {/* Hasil GDA */}
                                    <div className="rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-emerald-50/80 to-white border border-emerald-200/80 shadow-inner flex flex-col justify-between">
                                        <div>
                                            <span className="text-[11px] font-extrabold uppercase tracking-wider text-[#0F7B45]">
                                                Hasil Analisis Gula Darah
                                            </span>
                                            <div className="mt-2 flex items-baseline gap-2">
                                                <b className="text-5xl font-mono font-black text-[#0A5C36]">
                                                    {res ? res.val : '--'}
                                                </b>
                                                <span className="text-xs font-bold text-[#5B6B62]">mg/dL</span>
                                            </div>
                                            <div className={`mt-3 inline-block px-3.5 py-1 rounded-full text-xs font-black border ${res ? res.color : 'text-slate-600 bg-slate-100 border-slate-200'}`}>
                                                {res ? res.category : 'Lengkapi data'}
                                            </div>
                                            <p className="mt-4 text-xs sm:text-sm text-slate-700 leading-relaxed border-t border-emerald-900/10 pt-3">
                                                {res ? res.advice : 'Masukkan nilai hasil cek glukosa darah.'}
                                            </p>
                                        </div>

                                        <div className="mt-6 pt-4 border-t border-emerald-900/10 flex items-center justify-between">
                                            <span className="text-[11px] font-bold text-[#0F7B45]">Cek Lab Instan 5 Mnt di Klinik?</span>
                                            <a 
                                                href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20saya%20ingin%20jadwalkan%20tes%20gula%20darah%20dan%20asam%20urat"
                                                target="_blank"
                                                rel="noreferrer"
                                                className="inline-flex items-center gap-1 text-xs font-black text-[#0A5C36] hover:underline"
                                            >
                                                <span>Ambil Paket Lab</span>
                                                <ArrowRight className="size-3.5" />
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            );
                        })()}

                        {/* TAB 4: KALKULATOR KEBUTUHAN KALORI (TDEE) */}
                        {calcTab === 'kalori' && (() => {
                            const res = calculateKalori();
                            return (
                                <div className="grid gap-8 lg:grid-cols-2 items-center">
                                    <div className="space-y-4">
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#0F7B45] text-xs font-black uppercase tracking-wider">
                                            <Flame className="size-3.5" />
                                            Rumus Harris-Benedict Revisi
                                        </div>
                                        <h3 className="text-2xl font-heading font-black text-[#0E1A14] tracking-tight">
                                            Kebutuhan Kalori Harian (TDEE)
                                        </h3>

                                        <div className="grid grid-cols-2 gap-3 pt-1">
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1">Jenis Kelamin</label>
                                                <select
                                                    value={kalGender}
                                                    onChange={(e) => setKalGender(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-black text-slate-800"
                                                >
                                                    <option value="pria">Laki-laki</option>
                                                    <option value="wanita">Perempuan</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1">Usia (Tahun)</label>
                                                <input
                                                    type="number"
                                                    value={kalAge}
                                                    onChange={(e) => setKalAge(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-black text-slate-800"
                                                    placeholder="25"
                                                />
                                            </div>
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1">Berat Badan (kg)</label>
                                                <input
                                                    type="number"
                                                    value={kalWeight}
                                                    onChange={(e) => setKalWeight(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-black text-slate-800"
                                                    placeholder="65"
                                                />
                                            </div>
                                            <div>
                                                <label className="block text-xs font-bold text-[#0E1A14] mb-1">Tinggi Badan (cm)</label>
                                                <input
                                                    type="number"
                                                    value={kalHeight}
                                                    onChange={(e) => setKalHeight(e.target.value)}
                                                    className="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-black text-slate-800"
                                                    placeholder="170"
                                                />
                                            </div>
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-[#0E1A14] mb-1">Tingkat Aktivitas Fisik</label>
                                            <select
                                                value={kalActivity}
                                                onChange={(e) => setKalActivity(e.target.value)}
                                                className="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-black text-slate-800"
                                            >
                                                <option value="1.2">Sedentari (Banyak duduk, minim olahraga)</option>
                                                <option value="1.375">Ringan (Olahraga ringan 1-3 hari/minggu)</option>
                                                <option value="1.55">Sedang (Olahraga sedang 3-5 hari/minggu)</option>
                                                <option value="1.725">Aktif (Olahraga berat 6-7 hari/minggu)</option>
                                            </select>
                                        </div>
                                    </div>

                                    {/* Hasil Kalori */}
                                    <div className="rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-emerald-50/80 to-white border border-emerald-200/80 shadow-inner flex flex-col justify-between">
                                        <div>
                                            <span className="text-[11px] font-extrabold uppercase tracking-wider text-[#0F7B45]">
                                                Total Daily Energy Expenditure (TDEE)
                                            </span>
                                            <div className="mt-2 flex items-baseline gap-2">
                                                <b className="text-5xl font-mono font-black text-[#0A5C36]">
                                                    {res ? res.tdee : '----'}
                                                </b>
                                                <span className="text-xs font-bold text-[#5B6B62]">kkal / hari</span>
                                            </div>

                                            <div className="mt-4 grid grid-cols-3 gap-2 text-center">
                                                <div className="p-2.5 rounded-xl bg-white border border-slate-200">
                                                    <span className="text-[10px] font-bold text-slate-500 block">Turun BB (Defisit)</span>
                                                    <b className="text-sm font-mono font-black text-sky-600">{res ? res.cut : '--'} kkal</b>
                                                </div>
                                                <div className="p-2.5 rounded-xl bg-emerald-50 border border-emerald-300">
                                                    <span className="text-[10px] font-bold text-emerald-700 block">Jaga Berat (Ideal)</span>
                                                    <b className="text-sm font-mono font-black text-[#0A5C36]">{res ? res.maintain : '--'} kkal</b>
                                                </div>
                                                <div className="p-2.5 rounded-xl bg-white border border-slate-200">
                                                    <span className="text-[10px] font-bold text-slate-500 block">Naik BB (Surplus)</span>
                                                    <b className="text-sm font-mono font-black text-amber-600">{res ? res.bulk : '--'} kkal</b>
                                                </div>
                                            </div>
                                        </div>

                                        <p className="mt-5 text-[11px] text-slate-600 leading-relaxed border-t border-emerald-900/10 pt-3">
                                            BMR basal Anda: <b>{res ? res.bmr : '--'} kkal</b> (energi minimal tubuh saat istirahat total).
                                        </p>
                                    </div>
                                </div>
                            );
                        })()}

                    </div>
                </section>


                {/* ========================================================
                    ISLAND: STRUKTUR ORGANISASI KLINIK (SUBMENU TENTANG KAMI)
                    ======================================================== */}
                <section id="struktur" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_20px_50px_rgba(10,77,46,0.08)]">
                    
                    <div className="max-w-3xl mb-10">
                        <span className="inline-flex items-center gap-1.5 rounded-xl bg-white/70 backdrop-blur-md px-3.5 py-1 text-xs font-bold text-[#0F7B45] border border-white/80 shadow-xs mb-3">
                            <Users className="size-3.5 text-[#0F7B45]" />
                            Tata Kelola Faskes UNUSA
                        </span>
                        <h2 className="text-3xl sm:text-4xl lg:text-5xl font-heading font-black tracking-tight text-[#0E1A14] leading-[1.15]">
                            Struktur Organisasi & <br className="hidden sm:inline" />
                            <span className="text-[#0A4D2E]">Penanggung Jawab Klinis</span>
                        </h2>
                        <p className="mt-3.5 text-sm sm:text-base text-[#5B6B62] leading-relaxed">
                            Bagan kepemimpinan medis dan manajerial operasional Klinik Pratama UNUSA di bawah koordinasi Yayasan Rumah Sakit Islam Surabaya (YARSIS) & Universitas Nahdlatul Ulama Surabaya.
                        </p>
                    </div>

                    {/* Bagan Hierarki Organisasi Resmi */}
                    <div className="space-y-6">
                        
                        {/* Level 1: Penanggung Jawab Klinis */}
                        <div className="mx-auto max-w-xl rounded-[2.25rem] bg-gradient-to-br from-[#06301D] to-[#0A4D2E] p-6 sm:p-8 text-white shadow-xl border border-emerald-500/30 text-center">
                            <span className="inline-block px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-[#F2B705] text-[#2A2000] mb-3">
                                Penanggung Jawab Klinis (PJ Medis)
                            </span>
                            <h3 className="text-2xl sm:text-3xl font-heading font-black text-white">
                                dr. David Sajid Muhammad
                            </h3>
                            <p className="mt-1 text-xs sm:text-sm text-emerald-100 font-medium">
                                Dokter Penanggung Jawab Teknis Faskes BPJS FKTP 0217B166
                            </p>
                        </div>

                        {/* Garis Penghubung Vertikal */}
                        <div className="mx-auto h-8 w-0.5 bg-[#0F7B45]/40"></div>

                        {/* Level 2: 3 Koordinator Fungsional */}
                        <div className="grid gap-5 md:grid-cols-3">
                            
                            {/* Koordinator 1 */}
                            <div className="rounded-3xl bg-white/85 p-6 border border-white/90 shadow-md flex flex-col justify-between">
                                <div>
                                    <span className="text-[10px] font-black uppercase tracking-wider text-[#0F7B45] bg-emerald-50 px-2.5 py-1 rounded-md mb-3 inline-block">
                                        Poli & Tindakan
                                    </span>
                                    <h4 className="text-base font-black text-[#0E1A14] mb-1">
                                        Pelayanan Medis & Bedah Minor
                                    </h4>
                                    <p className="text-xs text-[#5B6B62] leading-relaxed">
                                        Dokter Jaga Poli Umum, Tindakan Bedah Minor Steril, KIA/KB, dan Rujukan Digital BPJS.
                                    </p>
                                </div>
                                <div className="mt-4 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-500">
                                    Status: Aktif Bertugas
                                </div>
                            </div>

                            {/* Koordinator 2 */}
                            <div className="rounded-3xl bg-white/85 p-6 border border-white/90 shadow-md flex flex-col justify-between">
                                <div>
                                    <span className="text-[10px] font-black uppercase tracking-wider text-[#0F7B45] bg-emerald-50 px-2.5 py-1 rounded-md mb-3 inline-block">
                                        Keperawatan & Triase
                                    </span>
                                    <h4 className="text-base font-black text-[#0E1A14] mb-1">
                                        Tim Asuhan & Observasi
                                    </h4>
                                    <p className="text-xs text-[#5B6B62] leading-relaxed">
                                        Triase Gawat Darurat, Terapi Inhalasi Nebulizer, Penanganan Luka Medis, dan Observasi.
                                    </p>
                                </div>
                                <div className="mt-4 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-500">
                                    Status: Aktif Bertugas
                                </div>
                            </div>

                            {/* Koordinator 3 */}
                            <div className="rounded-3xl bg-white/85 p-6 border border-white/90 shadow-md flex flex-col justify-between">
                                <div>
                                    <span className="text-[10px] font-black uppercase tracking-wider text-[#0F7B45] bg-emerald-50 px-2.5 py-1 rounded-md mb-3 inline-block">
                                        Penunjang & Farmasi
                                    </span>
                                    <h4 className="text-base font-black text-[#0E1A14] mb-1">
                                        Laboratorium & Rekam Medis
                                    </h4>
                                    <p className="text-xs text-[#5B6B62] leading-relaxed">
                                        Instalasi Farmasi, Laboratorium Cepat (GDA/Asam Urat/Kolesterol), dan Administrasi SIM.
                                    </p>
                                </div>
                                <div className="mt-4 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-500">
                                    Status: Terintegrasi SIM
                                </div>
                            </div>

                        </div>

                        {/* Catatan SK Resmi */}
                        <div className="rounded-2xl bg-white/60 p-4 border border-white/80 text-center">
                            <span className="text-xs font-semibold text-[#5B6B62]">
                                📜 Bagan struktur organisasi disahkan berdasarkan SK Rektor Universitas Nahdlatul Ulama Surabaya.
                            </span>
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
                                <a href="#hero" className="hover:text-white transition">Beranda</a>
                                <a href="#profil" className="hover:text-white transition">Tentang Kami (Visi & Misi)</a>
                                <a href="#struktur" className="hover:text-white transition">Struktur Organisasi</a>
                                <a href="#layanan" className="hover:text-white transition">Layanan Klinik</a>
                                <a href="#standar" className="hover:text-white transition">Fasilitas</a>
                                <a href="#kalkulator" className="hover:text-white transition">Kalkulator Medis</a>
                                <a href="#jadwal" className="hover:text-white transition">Jam Pelayanan</a>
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
