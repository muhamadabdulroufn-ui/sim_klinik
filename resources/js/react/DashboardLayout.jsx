import React, { useState } from 'react';
import { 
    Home, 
    Stethoscope, 
    MessageSquare, 
    Calendar, 
    Users, 
    Settings, 
    LogOut, 
    Moon, 
    Sun, 
    Globe, 
    ArrowLeft, 
    Clock, 
    ShieldCheck,
    ChevronDown,
    Activity,
    FileSpreadsheet,
    Sparkles,
    User,
    Building2,
    ClipboardList
} from 'lucide-react';

export default function DashboardLayout({ 
    currentUser, 
    activeMenu = 'home', 
    onMenuChange, 
    onLogout, 
    onBackToLanding,
    children 
}) {
    // Dark mode state
    const [darkMode, setDarkMode] = useState(() => {
        if (typeof window !== 'undefined') {
            return localStorage.getItem('theme') === 'dark';
        }
        return false;
    });

    const toggleTheme = () => {
        const next = !darkMode;
        setDarkMode(next);
        if (next) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    };

    // Bahasa state
    const [lang, setLang] = useState(() => {
        if (typeof window !== 'undefined') {
            return localStorage.getItem('lang') || 'id';
        }
        return 'id';
    });

    const toggleLang = () => {
        const next = lang === 'id' ? 'en' : 'id';
        setLang(next);
        localStorage.setItem('lang', next);
    };

    const role = currentUser?.role || 'pasien';

    // Menu Navigasi Berdasarkan Peran
    const menuItems = [
        { 
            id: 'home', 
            label: lang === 'id' ? 'Dashboard' : 'Dashboard', 
            icon: Home, 
            roles: ['pasien', 'dokter', 'admin', 'super_admin'] 
        },
        { 
            id: 'history', 
            label: lang === 'id' ? 'Riwayat Skrining' : 'Screening History', 
            icon: ClipboardList, 
            roles: ['pasien'] 
        },
        { 
            id: 'calendar', 
            label: lang === 'id' ? 'Jadwal Praktik' : 'Clinic Schedule', 
            icon: Calendar, 
            roles: ['dokter'] 
        },
        { 
            id: 'profile', 
            label: lang === 'id' ? 'Profil Pasien' : 'My Profile', 
            icon: User, 
            roles: ['pasien'] 
        },
        { 
            id: 'content', 
            label: lang === 'id' ? 'Kelola Konten & Promo' : 'Content & Promos', 
            icon: Building2, 
            roles: ['admin', 'super_admin'] 
        },
        { 
            id: 'reports', 
            label: lang === 'id' ? 'Laporan & Ekspor' : 'Reports & Export', 
            icon: FileSpreadsheet, 
            roles: ['dokter', 'super_admin'] 
        },
        { 
            id: 'accounts', 
            label: lang === 'id' ? 'Kelola Akun' : 'User Accounts', 
            icon: Users, 
            roles: ['super_admin'] 
        },
        { 
            id: 'settings', 
            label: lang === 'id' ? 'Pengaturan' : 'Settings', 
            icon: Settings, 
            roles: ['pasien', 'dokter', 'admin', 'super_admin'] 
        },
    ].filter(item => item.roles.includes(role));

    // Peran Display Badge
    const roleBadges = {
        pasien: { label: 'PASIEN', color: 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30' },
        dokter: { label: 'DOKTER KLINIS', color: 'bg-teal-500/20 text-teal-300 border-teal-400/30' },
        admin: { label: 'ADMINISTRASI', color: 'bg-amber-500/20 text-amber-300 border-amber-400/30' },
        super_admin: { label: 'SUPER ADMIN', color: 'bg-purple-500/20 text-purple-300 border-purple-400/30' }
    };

    return (
        <div className="relative min-h-screen w-full font-sans antialiased text-white selection:bg-[#F2B705] selection:text-black overflow-x-hidden p-3 sm:p-5 lg:p-7">
            
            {/* ========================================================
                1. LATAR BELAKANG FULLSCREEN ATMOSFERIK SINEMATIK HD
                ======================================================== */}
            {/* Foto Gedung UNUSA Asli dengan Blur Halus */}
            <div 
                className="fixed inset-0 -z-30 w-full h-full bg-cover bg-[center_top] bg-no-repeat filter brightness-[0.92] contrast-[1.12] saturate-[1.25] blur-[8px]"
                style={{ backgroundImage: "url('/background-login-unusa.jpeg')" }}
                aria-hidden="true"
            />

            {/* Dark Scrim & Color Overlay untuk Kontras Aksesibilitas WCAG AA */}
            <div 
                className="fixed inset-0 -z-20 bg-gradient-to-br from-[#02180e]/90 via-[#032415]/80 to-[#02120b]/92 mix-blend-multiply pointer-events-none" 
                aria-hidden="true" 
            />

            {/* Pendaran Cahaya Hijau Emerald di Sudut Layar */}
            <div className="fixed inset-0 -z-10 pointer-events-none overflow-hidden">
                <div className="absolute -top-32 -right-32 size-[650px] rounded-full bg-emerald-500/20 blur-[180px]" />
                <div className="absolute -bottom-32 -left-32 size-[650px] rounded-full bg-[#0A5C36]/30 blur-[180px]" />
            </div>

            {/* ========================================================
                2. FLOATING APP SHELL CONTAINER (LEBAR MAKSIMAL 1760px)
                ======================================================== */}
            <div className="relative mx-auto max-w-[1760px] w-full px-2 sm:px-4 lg:px-6 flex flex-col lg:flex-row gap-5 items-start pb-24 lg:pb-0">
                
                {/* ----------------------------------------------------
                    DUAL FLOATING ISLAND SIDEBAR (DESKTOP ONLY)
                    PERSIS SEPERTI GAMBAR REFERENSI BARU:
                    1. KAPSUL ATAS (MENU UTAMA)
                    2. JARAK RAPAT & PROPORSIONAL (GAP 14px)
                    3. KAPSUL BAWAH (TEMA, BAHASA, LOGOUT)
                    ---------------------------------------------------- */}
                <aside className="hidden lg:flex w-[68px] sticky top-5 shrink-0 flex-col gap-3.5 z-40 select-none">
                    
                    {/* KAPSUL ATAS: BRAND LOGO + MENU UTAMA NAVIGASI */}
                    <div className="rounded-[32px] bg-black/50 hover:bg-black/60 backdrop-blur-2xl border border-white/20 p-2 flex flex-col items-center gap-1.5 shadow-[0_20px_50px_rgba(0,0,0,0.5),inset_0_1px_1px_rgba(255,255,255,0.25)] transition-all">
                        {/* Logo Faskes UNUSA */}
                        <button 
                            type="button"
                            onClick={onBackToLanding}
                            title="Kembali ke Beranda Publik"
                            className="group size-11 rounded-full bg-gradient-to-br from-[#0A5C36] to-[#10B981] p-0.5 flex items-center justify-center shadow-lg transition-transform hover:scale-105 cursor-pointer mb-0.5"
                        >
                            <div className="w-full h-full rounded-full bg-[#032616] flex items-center justify-center">
                                <Activity className="size-5 text-emerald-400 group-hover:scale-110 transition-transform" />
                            </div>
                        </button>

                        <div className="w-6 h-px bg-white/15 my-0.5" />

                        {/* Menu Navigation Icons (Rapat & Rapi di Kapsul Atas) */}
                        <nav className="flex flex-col items-center gap-1.5">
                            {menuItems.map((item) => {
                                const Icon = item.icon;
                                const isActive = activeMenu === item.id;
                                return (
                                    <button
                                        key={item.id}
                                        type="button"
                                        onClick={() => onMenuChange && onMenuChange(item.id)}
                                        title={item.label}
                                        className={`relative group size-11 rounded-full flex items-center justify-center transition-all cursor-pointer ${
                                            isActive 
                                                ? 'bg-black/75 text-emerald-300 border border-emerald-400/60 shadow-[0_0_18px_rgba(16,185,129,0.4)] scale-105' 
                                                : 'text-white/60 hover:text-white hover:bg-white/10 border border-transparent'
                                        }`}
                                    >
                                        <Icon className="size-5 transition-transform group-hover:scale-110" />
                                        
                                        {/* Tooltip Hover Elegan (Desktop) */}
                                        <span className="pointer-events-none absolute left-14 z-50 whitespace-nowrap rounded-xl bg-slate-950/95 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-white shadow-xl border border-white/15 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all">
                                            {item.label}
                                        </span>
                                    </button>
                                );
                            })}
                        </nav>
                    </div>

                    {/* KAPSUL BAWAH: UTILITAS (TEMA GELAP/TERANG, BAHASA, LOGOUT) DENGAN GAP RAPAT */}
                    <div className="rounded-[32px] bg-black/50 hover:bg-black/60 backdrop-blur-2xl border border-white/20 p-2 flex flex-col items-center gap-1.5 shadow-[0_20px_50px_rgba(0,0,0,0.5),inset_0_1px_1px_rgba(255,255,255,0.25)] transition-all">
                        {/* Toggle Dark/Light Mode */}
                        <button
                            type="button"
                            onClick={toggleTheme}
                            title={darkMode ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'}
                            className="size-11 rounded-full bg-white/[0.06] hover:bg-white/[0.16] text-white/75 hover:text-white border border-white/15 flex items-center justify-center transition-all cursor-pointer"
                        >
                            {darkMode ? <Sun className="size-4 text-amber-300" /> : <Moon className="size-4 text-sky-200" />}
                        </button>

                        {/* Toggle Bahasa (ID/EN) */}
                        <button
                            type="button"
                            onClick={toggleLang}
                            title="Ganti Bahasa (ID/EN)"
                            className="size-11 rounded-full bg-white/[0.06] hover:bg-white/[0.16] text-white/75 hover:text-white border border-white/15 flex items-center justify-center text-xs font-bold transition-all cursor-pointer font-mono"
                        >
                            {lang.toUpperCase()}
                        </button>

                        {/* Tombol Logout */}
                        <button
                            type="button"
                            onClick={onLogout}
                            title="Keluar dari Akun"
                            className="size-11 rounded-full bg-rose-500/15 hover:bg-rose-500/30 text-rose-300 border border-rose-400/30 flex items-center justify-center transition-all cursor-pointer"
                        >
                            <LogOut className="size-4" />
                        </button>
                    </div>
                </aside>

                {/* ----------------------------------------------------
                    FLOATING BOTTOM NAVIGATION DOCK (MOBILE ONLY < 1024px)
                    PERSIS SEPERTI GAMBAR REFERENSI BARU
                    ---------------------------------------------------- */}
                <nav className="lg:hidden fixed bottom-3 left-3 right-3 z-50 rounded-[28px] bg-black/80 backdrop-blur-2xl border border-white/20 px-2 py-1.5 flex items-center justify-around shadow-[0_20px_50px_rgba(0,0,0,0.7)]">
                    {menuItems.map((item) => {
                        const Icon = item.icon;
                        const isActive = activeMenu === item.id;
                        return (
                            <button
                                key={item.id}
                                type="button"
                                onClick={() => onMenuChange && onMenuChange(item.id)}
                                className={`flex flex-col items-center justify-center py-1.5 px-3 rounded-2xl transition-all cursor-pointer min-h-[44px] ${
                                    isActive 
                                        ? 'bg-emerald-500/25 text-emerald-300 border border-emerald-400/40 shadow-md scale-105' 
                                        : 'text-white/60 hover:text-white'
                                }`}
                            >
                                <Icon className="size-5" />
                                <span className="text-[9px] font-bold mt-0.5 truncate max-w-[65px]">{item.label}</span>
                            </button>
                        );
                    })}
                    
                    {/* Toggle Dark / Light di Mobile Dock */}
                    <button
                        type="button"
                        onClick={toggleTheme}
                        className="flex flex-col items-center justify-center py-1.5 px-3 rounded-2xl text-white/60 hover:text-white cursor-pointer min-h-[44px]"
                    >
                        {darkMode ? <Sun className="size-5 text-amber-300" /> : <Moon className="size-5 text-sky-200" />}
                        <span className="text-[9px] font-bold mt-0.5">Tema</span>
                    </button>
                </nav>

                {/* ----------------------------------------------------
                    MAIN CANVAS AREA (BENTO GRID WORKSPACE) - SISI KANAN
                    ---------------------------------------------------- */}
                <div className="flex-1 w-full space-y-5">
                    
                    {/* TOPBAR MELAYANG: INFORMASI PENGGUNA & STATUS FASKES */}
                    <header className="rounded-[24px] bg-black/35 hover:bg-black/40 backdrop-blur-2xl border border-white/15 p-4 sm:px-6 flex flex-wrap items-center justify-between gap-4 shadow-[0_15px_40px_rgba(0,0,0,0.4),inset_0_1px_1px_rgba(255,255,255,0.2)]">
                        
                        {/* Kiri: Identitas Klinik & Jam Operasional */}
                        <div className="flex items-center gap-3">
                            <div className="size-10 rounded-2xl bg-emerald-500/20 border border-emerald-400/40 flex items-center justify-center text-emerald-400 shrink-0">
                                <ShieldCheck className="size-5" />
                            </div>
                            <div>
                                <div className="flex items-center gap-2">
                                    <h1 className="text-sm sm:text-base font-extrabold tracking-tight text-white">
                                        SIM & CRM KLIK Pratama UNUSA
                                    </h1>
                                    <span className="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                        <span className="size-1.5 rounded-full bg-emerald-400 animate-pulse" />
                                        <span>Buka Hari Ini</span>
                                    </span>
                                </div>
                                <p className="text-xs text-white/65 flex items-center gap-1.5 mt-0.5">
                                    <Clock className="size-3 text-emerald-400" />
                                    <span>Senin–Jumat: 07.00–16.00 WIB · Sabtu: 08.00–13.00 WIB · Kampus A</span>
                                </p>
                            </div>
                        </div>

                        {/* Kanan: Profil Pengguna & Tombol Kembali ke Landing */}
                        <div className="flex items-center gap-3 ml-auto">
                            <button
                                type="button"
                                onClick={onBackToLanding}
                                className="hidden md:inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-xs font-bold bg-white/[0.08] hover:bg-white/[0.16] text-white border border-white/20 transition-all cursor-pointer shadow-sm"
                            >
                                <ArrowLeft className="size-3.5" />
                                <span>Lihat Website</span>
                            </button>

                            {/* Badge Pengguna */}
                            <div className="flex items-center gap-2.5 pl-3 border-l border-white/15">
                                <div className="size-10 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-400 p-0.5 shadow-md">
                                    <div className="w-full h-full rounded-full bg-slate-900 flex items-center justify-center font-black text-xs text-emerald-300">
                                        {currentUser?.name ? currentUser.name.charAt(0).toUpperCase() : 'U'}
                                    </div>
                                </div>
                                <div className="text-left">
                                    <p className="text-xs sm:text-sm font-extrabold text-white truncate max-w-[150px] sm:max-w-[190px]">
                                        {currentUser?.name || 'Pasien Sivitas UNUSA'}
                                    </p>
                                    <span className={`inline-block px-2 py-0.5 rounded-full text-[10px] font-extrabold border ${roleBadges[role]?.color || roleBadges.pasien.color}`}>
                                        {roleBadges[role]?.label || 'PASIEN'}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </header>

                    {/* KONTEN DINAMIS DASHBOARD */}
                    <main className="w-full">
                        {children}
                    </main>

                </div>
            </div>
        </div>
    );
}

