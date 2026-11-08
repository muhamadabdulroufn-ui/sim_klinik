import React, { useState } from 'react';
import { 
    User, 
    Lock, 
    Phone, 
    ShieldCheck, 
    ArrowLeft, 
    Eye, 
    EyeOff, 
    CheckCircle2, 
    Building2,
    Stethoscope, 
    LogIn, 
    UserPlus,
    AlertCircle,
    MapPin
} from 'lucide-react';

export default function LoginPage({ onBackToHome, onLoginSuccess, initialTab = 'login' }) {
    const [activeTab, setActiveTab] = useState(initialTab); // 'login' | 'register'
    const [showPassword, setShowPassword] = useState(false);
    const [selectedRoleDemo, setSelectedRoleDemo] = useState(null);

    // Form Login State
    const [loginIdentifier, setLoginIdentifier] = useState('');
    const [loginPassword, setLoginPassword] = useState('');
    const [rememberMe, setRememberMe] = useState(false);
    const [loginLoading, setLoginLoading] = useState(false);
    const [loginError, setLoginError] = useState('');

    // Form Register State
    const [regName, setRegName] = useState('');
    const [regNik, setRegNik] = useState('');
    const [regPhone, setRegPhone] = useState('');
    const [regCategory, setRegCategory] = useState('civitas'); // 'civitas' | 'bpjs' | 'umum'
    const [regNimNidn, setRegNimNidn] = useState('');
    const [regBpjsNo, setRegBpjsNo] = useState('');
    const [regPassword, setRegPassword] = useState('');
    const [regPasswordConfirm, setRegPasswordConfirm] = useState('');
    const [regLoading, setRegLoading] = useState(false);
    const [regSuccess, setRegSuccess] = useState(false);
    const [regError, setRegError] = useState('');

    // Quick Role Demo Selector (Dibuat minimalis & rapi, tidak mencolok)
    const handleQuickRole = (role) => {
        setSelectedRoleDemo(role);
        setLoginError('');
        if (role === 'pasien') {
            setLoginIdentifier('pasien.unusa@example.com');
            setLoginPassword('password123');
        } else if (role === 'dokter') {
            setLoginIdentifier('dr.david@unusa.ac.id');
            setLoginPassword('password123');
        } else if (role === 'admin') {
            setLoginIdentifier('admin.klinik@unusa.ac.id');
            setLoginPassword('password123');
        } else if (role === 'super_admin') {
            setLoginIdentifier('superadmin.klik@unusa.ac.id');
            setLoginPassword('password123');
        }
    };

    const handleLoginSubmit = (e) => {
        e.preventDefault();
        setLoginError('');

        if (!loginIdentifier.trim() || !loginPassword.trim()) {
            setLoginError('Harap isi identitas dan kata sandi Anda.');
            return;
        }

        setLoginLoading(true);
        setTimeout(() => {
            setLoginLoading(false);
            let detectedRole = selectedRoleDemo || 'pasien';
            if (loginIdentifier.includes('dokter') || loginIdentifier.includes('david')) {
                detectedRole = 'dokter';
            } else if (loginIdentifier.includes('super')) {
                detectedRole = 'super_admin';
            } else if (loginIdentifier.includes('admin')) {
                detectedRole = 'admin';
            }

            if (onLoginSuccess) {
                onLoginSuccess({
                    identifier: loginIdentifier,
                    role: detectedRole,
                    name: detectedRole === 'dokter' 
                        ? 'dr. David Sajid Muhammad' 
                        : detectedRole === 'super_admin' 
                        ? 'Super Administrator' 
                        : detectedRole === 'admin' 
                        ? 'Staf Administrasi Klinik' 
                        : 'Pasien Sivitas UNUSA'
                });
            } else {
                alert(`Login berhasil sebagai: ${detectedRole.toUpperCase()}`);
            }
        }, 600);
    };

    const handleRegisterSubmit = (e) => {
        e.preventDefault();
        setRegError('');

        if (!regName.trim() || !regNik.trim() || !regPhone.trim() || !regPassword.trim()) {
            setRegError('Lengkapi seluruh data pendaftaran yang wajib diisi.');
            return;
        }

        if (regPassword !== regPasswordConfirm) {
            setRegError('Konfirmasi kata sandi tidak cocok.');
            return;
        }

        setRegLoading(true);
        setTimeout(() => {
            setRegLoading(false);
            setRegSuccess(true);
            setTimeout(() => {
                setRegSuccess(false);
                setActiveTab('login');
                setLoginIdentifier(regPhone);
                setLoginPassword(regPassword);
            }, 1200);
        }, 800);
    };

    return (
        <div className="relative min-h-screen w-full flex items-center justify-center p-4 sm:p-8 lg:p-12 font-sans antialiased text-white selection:bg-[#F2B705] selection:text-black overflow-x-hidden">
            
            {/* ========================================================
                1. LATAR BELAKANG FULLSCREEN FOTO KLINIK HD DENGAN OVERLAY SINEMATIK
                ======================================================== */}
            <div 
                className="fixed inset-0 bg-cover bg-center bg-no-repeat -z-20 transition-all duration-700 scale-105"
                style={{ backgroundImage: "url('/images.jpeg')" }}
                aria-hidden="true"
            />
            {/* Overlay Gradasi Hijau Medis Transparan HD yang membuat foto tetap terlihat jelas dan kontras tinggi */}
            <div 
                className="fixed inset-0 -z-10 bg-gradient-to-br from-[#02180E]/85 via-[#06301D]/80 to-[#02180E]/90 backdrop-blur-[2px]" 
                aria-hidden="true" 
            />

            {/* Ambient Glow Halus di Sudut Layar */}
            <div className="pointer-events-none fixed inset-0 -z-5 overflow-hidden">
                <div className="absolute top-1/4 -left-20 size-96 rounded-full bg-[#7CD66B]/15 blur-[120px]" />
                <div className="absolute bottom-1/4 -right-20 size-96 rounded-full bg-[#0F7B45]/20 blur-[130px]" />
            </div>

            {/* ========================================================
                SPLIT-SCREEN CARD CONTAINER
                Sisi Kiri: Foto Klinik dengan Overlay
                Sisi Kanan: Kaca Transparan (Frosted Glass)
                ======================================================== */}
            <div className="w-full max-w-5xl rounded-[2rem] sm:rounded-[2.5rem] border border-white/20 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.6)] overflow-hidden grid lg:grid-cols-12 backdrop-blur-2xl my-6">
                
                {/* ========================================================
                    SISI KIRI: KOTAK FOTO KLINIK DENGAN BRANDING RESMI (5 Kolom)
                    ======================================================== */}
                <div 
                    className="relative lg:col-span-5 p-8 sm:p-10 flex flex-col justify-between overflow-hidden bg-cover bg-center text-white"
                    style={{ backgroundImage: "url('/images.jpeg')" }}
                >
                    {/* Lapisan Gradient Hijau Medis pada Kotak Foto Klinik agar tulisan terbaca sempurna */}
                    <div 
                        className="absolute inset-0 bg-gradient-to-b from-[#0A4D2E]/90 via-[#06301D]/85 to-[#02180E]/95 backdrop-blur-[1px]" 
                        aria-hidden="true"
                    />

                    {/* Tombol Kembali ke Beranda */}
                    <div className="relative z-10">
                        <button
                            type="button"
                            onClick={onBackToHome}
                            className="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold bg-white/15 hover:bg-white/25 text-white backdrop-blur-md border border-white/25 transition-all duration-200 hover:-translate-x-0.5 cursor-pointer"
                        >
                            <ArrowLeft className="size-3.5" />
                            <span>Kembali ke Beranda</span>
                        </button>
                    </div>

                    {/* Konten Utama Branding Institusi (Sederhana, Bersih, Tidak AI-Slop) */}
                    <div className="relative z-10 my-8 sm:my-10 space-y-6">
                        
                        {/* Identitas Logo */}
                        <div className="flex items-center gap-3.5">
                            <div className="size-12 rounded-2xl bg-gradient-to-br from-[#1FA45B] to-[#7CD66B] text-white font-black text-2xl flex items-center justify-center shadow-lg shadow-[#06301D]/50 border border-white/20">
                                +
                            </div>
                            <div>
                                <h1 className="text-xl sm:text-2xl font-heading font-black tracking-tight text-white leading-tight">
                                    Klinik Pratama UNUSA
                                </h1>
                                <p className="text-xs font-semibold text-emerald-200">
                                    Universitas Nahdlatul Ulama Surabaya
                                </p>
                            </div>
                        </div>

                        {/* Motto Pelayanan */}
                        <div className="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                            <p className="text-xs font-medium text-emerald-100 italic leading-relaxed">
                                “Profesional, Cepat, Tanggap & Menjunjung Tinggi Integritas”
                            </p>
                        </div>

                        {/* Info Faskes Resmi */}
                        <div className="space-y-3 text-xs text-emerald-100/90 font-medium">
                            <div className="flex items-center gap-2.5">
                                <ShieldCheck className="size-4 text-[#7CD66B] shrink-0" />
                                <span>Faskes BPJS FKTP: <b className="text-white font-mono">0217B166</b></span>
                            </div>
                            <div className="flex items-center gap-2.5">
                                <MapPin className="size-4 text-[#7CD66B] shrink-0" />
                                <span>Jl. SMEA No. 60, Wonokromo, Surabaya</span>
                            </div>
                            <div className="flex items-center gap-2.5">
                                <Stethoscope className="size-4 text-[#7CD66B] shrink-0" />
                                <span>dr. David Sajid Muhammad (PJ Klinis)</span>
                            </div>
                        </div>
                    </div>

                    {/* Footer Info Sisi Kiri */}
                    <div className="relative z-10 pt-4 border-t border-white/15 flex items-center justify-between text-[11px] text-emerald-200/80">
                        <span>WA: +62 821-4119-0600</span>
                        <span>Faskes Tingkat Pertama</span>
                    </div>
                </div>


                {/* ========================================================
                    SISI KANAN: KOTAK FORM TRANSPARAN / FROSTED GLASS (7 Kolom)
                    ======================================================== */}
                <div className="lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-between bg-white/10 backdrop-blur-2xl border-t lg:border-t-0 lg:border-l border-white/20 text-white">
                    
                    <div>
                        {/* Tab Switcher: Sederhana & Elegan */}
                        <div className="flex items-center justify-between gap-4 mb-6 sm:mb-8">
                            <div className="inline-flex p-1 rounded-xl bg-black/25 border border-white/15">
                                <button
                                    type="button"
                                    onClick={() => { setActiveTab('login'); setLoginError(''); }}
                                    className={`inline-flex items-center gap-1.5 rounded-lg px-4 py-2 text-xs font-bold transition-all duration-200 cursor-pointer ${
                                        activeTab === 'login' 
                                            ? 'bg-white/25 text-white shadow-sm border border-white/20' 
                                            : 'text-white/70 hover:text-white'
                                    }`}
                                >
                                    <LogIn className="size-3.5" />
                                    <span>Masuk SIM</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => { setActiveTab('register'); setRegError(''); }}
                                    className={`inline-flex items-center gap-1.5 rounded-lg px-4 py-2 text-xs font-bold transition-all duration-200 cursor-pointer ${
                                        activeTab === 'register' 
                                            ? 'bg-white/25 text-white shadow-sm border border-white/20' 
                                            : 'text-white/70 hover:text-white'
                                    }`}
                                >
                                    <UserPlus className="size-3.5" />
                                    <span>Daftar Pasien</span>
                                </button>
                            </div>

                            <button
                                type="button"
                                onClick={onBackToHome}
                                className="inline-flex items-center gap-1 text-xs font-semibold text-emerald-200 hover:text-white transition-colors cursor-pointer"
                            >
                                <ArrowLeft className="size-3.5" />
                                <span>Beranda</span>
                            </button>
                        </div>

                        {/* ========================================================
                            FORM TAB 1: LOGIN (MASUK)
                            ======================================================== */}
                        {activeTab === 'login' && (
                            <div>
                                <div className="mb-6">
                                    <h2 className="text-2xl sm:text-3xl font-heading font-black text-white tracking-tight">
                                        Masuk ke SIM
                                    </h2>
                                    <p className="mt-1 text-xs sm:text-sm text-emerald-100/80">
                                        Silakan masukkan identitas akun terdaftar Anda.
                                    </p>
                                </div>

                                {/* Pesan Error Login */}
                                {loginError && (
                                    <div className="mb-5 p-3 rounded-xl bg-rose-500/20 border border-rose-400/40 text-rose-100 text-xs font-semibold flex items-center gap-2">
                                        <AlertCircle className="size-4 shrink-0 text-rose-300" />
                                        <span>{loginError}</span>
                                    </div>
                                )}

                                <form onSubmit={handleLoginSubmit} className="space-y-4">
                                    {/* Input Identifier */}
                                    <div>
                                        <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                            Email, NIK, atau Nomor WhatsApp <span className="text-[#F2B705]">*</span>
                                        </label>
                                        <div className="relative">
                                            <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/50">
                                                <User className="size-4" />
                                            </div>
                                            <input
                                                type="text"
                                                value={loginIdentifier}
                                                onChange={(e) => setLoginIdentifier(e.target.value)}
                                                placeholder="Contoh: 082141190600 atau email"
                                                className="w-full rounded-xl pl-10 pr-4 py-3 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B] transition-all"
                                                required
                                            />
                                        </div>
                                    </div>

                                    {/* Input Kata Sandi */}
                                    <div>
                                        <div className="flex items-center justify-between mb-1.5">
                                            <label className="block text-xs font-semibold text-emerald-100 tracking-wide">
                                                Kata Sandi <span className="text-[#F2B705]">*</span>
                                            </label>
                                            <a 
                                                href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20saya%20butuh%20bantuan%20kata%20sandi"
                                                target="_blank"
                                                rel="noreferrer"
                                                className="text-xs font-semibold text-[#F2B705] hover:underline"
                                            >
                                                Lupa Sandi?
                                            </a>
                                        </div>
                                        <div className="relative">
                                            <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/50">
                                                <Lock className="size-4" />
                                            </div>
                                            <input
                                                type={showPassword ? 'text' : 'password'}
                                                value={loginPassword}
                                                onChange={(e) => setLoginPassword(e.target.value)}
                                                placeholder="Masukkan kata sandi akun"
                                                className="w-full rounded-xl pl-10 pr-11 py-3 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B] transition-all"
                                                required
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setShowPassword(!showPassword)}
                                                className="absolute inset-y-0 right-0 pr-3.5 flex items-center text-white/60 hover:text-white cursor-pointer"
                                            >
                                                {showPassword ? <EyeOff className="size-4" /> : <Eye className="size-4" />}
                                            </button>
                                        </div>
                                    </div>

                                    {/* Ingat Sesi */}
                                    <div className="flex items-center justify-between pt-1">
                                        <label className="flex items-center gap-2 cursor-pointer select-none">
                                            <input
                                                type="checkbox"
                                                checked={rememberMe}
                                                onChange={(e) => setRememberMe(e.target.checked)}
                                                className="size-4 rounded border-white/30 bg-white/10 text-[#0F7B45] focus:ring-[#7CD66B]"
                                            />
                                            <span className="text-xs text-emerald-100/90 font-medium">Ingat saya di perangkat ini</span>
                                        </label>
                                    </div>

                                    {/* Tombol Masuk */}
                                    <button
                                        type="submit"
                                        disabled={loginLoading}
                                        className="w-full mt-3 inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-black text-white shadow-xl shadow-[#0F7B45]/30 transition-all duration-300 hover:scale-[1.01] active:scale-[0.98] cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed"
                                        style={{ background: 'linear-gradient(135deg, #0A5C36 0%, #1FA45B 60%, #7CD66B 100%)' }}
                                    >
                                        {loginLoading ? (
                                            <>
                                                <div className="size-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                                                <span>Memverifikasi Akun...</span>
                                            </>
                                        ) : (
                                            <>
                                                <LogIn className="size-4" />
                                                <span>Masuk ke Sistem</span>
                                            </>
                                        )}
                                    </button>
                                </form>

                                {/* Akses Cepat Uji Coba (Rapi & Minimalis di Bawah Form) */}
                                <div className="mt-6 pt-5 border-t border-white/15">
                                    <div className="text-[11px] text-emerald-200/80 mb-2 font-medium">
                                        Pintasan Uji Coba Akun:
                                    </div>
                                    <div className="flex flex-wrap items-center gap-1.5">
                                        {[
                                            { role: 'pasien', label: 'Pasien' },
                                            { role: 'dokter', label: 'Dokter' },
                                            { role: 'admin', label: 'Admin' },
                                            { role: 'super_admin', label: 'Super Admin' },
                                        ].map((item) => (
                                            <button
                                                key={item.role}
                                                type="button"
                                                onClick={() => handleQuickRole(item.role)}
                                                className={`px-3 py-1 rounded-lg text-xs font-semibold transition-all cursor-pointer ${
                                                    selectedRoleDemo === item.role
                                                        ? 'bg-white text-[#0A4D2E] shadow-sm font-bold'
                                                        : 'bg-white/10 hover:bg-white/20 text-white/90 border border-white/15'
                                                }`}
                                            >
                                                {item.label}
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            </div>
                        )}


                        {/* ========================================================
                            FORM TAB 2: REGISTRASI PASIEN BARU
                            ======================================================== */}
                        {activeTab === 'register' && (
                            <div>
                                <div className="mb-6">
                                    <h2 className="text-2xl sm:text-3xl font-heading font-black text-white tracking-tight">
                                        Pendaftaran Pasien
                                    </h2>
                                    <p className="mt-1 text-xs sm:text-sm text-emerald-100/80">
                                        Daftarkan identitas Anda untuk rekam medis terpadu Klinik UNUSA.
                                    </p>
                                </div>

                                {regSuccess && (
                                    <div className="mb-5 p-3.5 rounded-xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-100 text-xs font-semibold flex items-center gap-2.5">
                                        <CheckCircle2 className="size-4 shrink-0 text-[#7CD66B]" />
                                        <span>Pendaftaran berhasil! Mengalihkan ke form masuk...</span>
                                    </div>
                                )}

                                {regError && (
                                    <div className="mb-5 p-3 rounded-xl bg-rose-500/20 border border-rose-400/40 text-rose-100 text-xs font-semibold flex items-center gap-2">
                                        <AlertCircle className="size-4 shrink-0 text-rose-300" />
                                        <span>{regError}</span>
                                    </div>
                                )}

                                <form onSubmit={handleRegisterSubmit} className="space-y-4">
                                    
                                    {/* Pilihan Kategori Pasien (Minimalis 3 Pilihan) */}
                                    <div>
                                        <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                            Kategori Pasien <span className="text-[#F2B705]">*</span>
                                        </label>
                                        <div className="grid grid-cols-3 gap-2">
                                            {[
                                                { id: 'civitas', label: 'Civitas UNUSA' },
                                                { id: 'bpjs', label: 'Peserta BPJS' },
                                                { id: 'umum', label: 'Pasien Umum' },
                                            ].map((cat) => (
                                                <button
                                                    key={cat.id}
                                                    type="button"
                                                    onClick={() => setRegCategory(cat.id)}
                                                    className={`py-2 px-2 rounded-xl text-center text-xs font-bold transition-all cursor-pointer ${
                                                        regCategory === cat.id
                                                            ? 'bg-white text-[#0A4D2E] shadow-sm'
                                                            : 'bg-white/10 text-white/80 border border-white/15 hover:bg-white/15'
                                                    }`}
                                                >
                                                    {cat.label}
                                                </button>
                                            ))}
                                        </div>
                                    </div>

                                    {/* Nama & NIK */}
                                    <div className="grid sm:grid-cols-2 gap-3.5">
                                        <div>
                                            <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                                Nama Lengkap <span className="text-[#F2B705]">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                value={regName}
                                                onChange={(e) => setRegName(e.target.value)}
                                                placeholder="Sesuai KTP"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B]"
                                                required
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                                NIK KTP (16 Digit) <span className="text-[#F2B705]">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                maxLength={16}
                                                value={regNik}
                                                onChange={(e) => setRegNik(e.target.value)}
                                                placeholder="16 digit angka"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B]"
                                                required
                                            />
                                        </div>
                                    </div>

                                    {/* Nomor WhatsApp */}
                                    <div>
                                        <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                            Nomor WhatsApp <span className="text-[#F2B705]">*</span>
                                        </label>
                                        <div className="relative">
                                            <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/50">
                                                <Phone className="size-4" />
                                            </div>
                                            <input
                                                type="tel"
                                                value={regPhone}
                                                onChange={(e) => setRegPhone(e.target.value)}
                                                placeholder="0821-xxxx-xxxx"
                                                className="w-full rounded-xl pl-10 pr-4 py-2.5 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B]"
                                                required
                                            />
                                        </div>
                                    </div>

                                    {/* Input Kondisional Kategori */}
                                    {regCategory === 'civitas' && (
                                        <div>
                                            <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                                NIM Mahasiswa / NIDN Dosen
                                            </label>
                                            <input
                                                type="text"
                                                value={regNimNidn}
                                                onChange={(e) => setRegNimNidn(e.target.value)}
                                                placeholder="Nomor Induk Sivitas UNUSA"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B]"
                                            />
                                        </div>
                                    )}

                                    {regCategory === 'bpjs' && (
                                        <div>
                                            <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                                Nomor Kartu BPJS Kesehatan
                                            </label>
                                            <input
                                                type="text"
                                                value={regBpjsNo}
                                                onChange={(e) => setRegBpjsNo(e.target.value)}
                                                placeholder="13 digit nomor BPJS"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B]"
                                            />
                                        </div>
                                    )}

                                    {/* Kata Sandi & Konfirmasi */}
                                    <div className="grid sm:grid-cols-2 gap-3.5">
                                        <div>
                                            <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                                Kata Sandi <span className="text-[#F2B705]">*</span>
                                            </label>
                                            <input
                                                type="password"
                                                value={regPassword}
                                                onChange={(e) => setRegPassword(e.target.value)}
                                                placeholder="Minimal 6 karakter"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B]"
                                                required
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-xs font-semibold text-emerald-100 mb-1.5 tracking-wide">
                                                Ulangi Kata Sandi <span className="text-[#F2B705]">*</span>
                                            </label>
                                            <input
                                                type="password"
                                                value={regPasswordConfirm}
                                                onChange={(e) => setRegPasswordConfirm(e.target.value)}
                                                placeholder="Ulangi kata sandi"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-[#7CD66B]/50 focus:border-[#7CD66B]"
                                                required
                                            />
                                        </div>
                                    </div>

                                    {/* Tombol Daftar */}
                                    <button
                                        type="submit"
                                        disabled={regLoading}
                                        className="w-full mt-3 inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-black text-white shadow-xl shadow-[#0F7B45]/30 transition-all duration-300 hover:scale-[1.01] active:scale-[0.98] cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed"
                                        style={{ background: 'linear-gradient(135deg, #0A5C36 0%, #1FA45B 60%, #7CD66B 100%)' }}
                                    >
                                        {regLoading ? (
                                            <>
                                                <div className="size-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                                                <span>Mendaftarkan Akun...</span>
                                            </>
                                        ) : (
                                            <>
                                                <UserPlus className="size-4" />
                                                <span>Daftar Pasien Baru</span>
                                            </>
                                        )}
                                    </button>
                                </form>
                            </div>
                        )}
                    </div>

                    {/* Footer Sisi Kanan (Bersih & Rapi) */}
                    <div className="pt-6 mt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-emerald-200/80">
                        <span>© 2026 Klinik Pratama UNUSA</span>
                        <div className="flex items-center gap-3">
                            <a 
                                href="https://wa.me/6282141190600" 
                                target="_blank" 
                                rel="noreferrer" 
                                className="text-[#F2B705] hover:text-white font-semibold transition-colors"
                            >
                                Butuh Bantuan? Hubungi Admin →
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    );
}
