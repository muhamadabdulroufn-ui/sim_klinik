import React, { useState } from 'react';
import { 
    User, 
    Lock, 
    Phone, 
    ShieldCheck, 
    ArrowLeft, 
    Eye, 
    EyeOff, 
    Sparkles, 
    CheckCircle2, 
    Award, 
    HeartPulse, 
    GraduationCap, 
    Stethoscope, 
    LogIn, 
    UserPlus,
    Building2,
    AlertCircle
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

    // Quick Role Demo Selector (Untuk mempermudah pengujian & evaluasi instan)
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
            // Menentukan role simulasi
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
        }, 800);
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
            }, 1500);
        }, 900);
    };

    return (
        <div className="min-h-screen w-full bg-[#F4F7F5] flex items-center justify-center p-3 sm:p-6 lg:p-8 font-sans antialiased text-[#0E1A14]">
            
            {/* Split-Screen Card Container */}
            <div className="w-full max-w-6xl min-h-[720px] rounded-[2.5rem] sm:rounded-[3.5rem] bg-white shadow-[0_25px_70px_rgba(10,77,46,0.12)] border border-slate-200/80 overflow-hidden grid lg:grid-cols-12">
                
                {/* ========================================================
                    SISI KIRI: BRANDING MEDIS INSTITUSI (5 Kolom Desktop)
                    ======================================================== */}
                <div className="relative lg:col-span-5 bg-gradient-to-br from-[#06301D] via-[#0A4D2E] to-[#0F7B45] text-white p-8 sm:p-12 flex flex-col justify-between overflow-hidden">
                    {/* Ambient Glow Orbs */}
                    <div className="pointer-events-none absolute -top-20 -left-20 size-72 rounded-full bg-[#7CD66B]/20 blur-3xl animate-pulse-glow" aria-hidden="true" />
                    <div className="pointer-events-none absolute -bottom-20 -right-20 size-80 rounded-full bg-[#F2B705]/15 blur-3xl" aria-hidden="true" />

                    {/* Logo & Tombol Kembali */}
                    <div className="relative z-10 flex items-center justify-between gap-4">
                        <button
                            type="button"
                            onClick={onBackToHome}
                            className="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold bg-white/15 hover:bg-white/25 text-white backdrop-blur-md border border-white/20 transition-all duration-200 hover:-translate-x-0.5"
                        >
                            <ArrowLeft className="size-3.5" />
                            <span>Kembali ke Beranda</span>
                        </button>
                    </div>

                    {/* Konten Branding Tengah */}
                    <div className="relative z-10 my-8">
                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[#F2B705] text-[11px] font-black uppercase tracking-wider mb-4 shadow-xs">
                            <Sparkles className="size-3.5 fill-current" />
                            Portal Layanan Medis Terpadu
                        </div>

                        <div className="flex items-center gap-3 mb-4">
                            <div className="size-11 rounded-2xl bg-gradient-to-br from-[#1FA45B] to-[#7CD66B] text-white font-black text-xl flex items-center justify-center shadow-md">
                                +
                            </div>
                            <div>
                                <h1 className="text-xl sm:text-2xl font-black tracking-tight text-white leading-tight">
                                    Klinik Pratama UNUSA
                                </h1>
                                <span className="text-xs font-semibold text-emerald-200/90 block">
                                    Universitas Nahdlatul Ulama Surabaya
                                </span>
                            </div>
                        </div>

                        {/* Motto Banner */}
                        <div className="p-5 rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 mb-6 shadow-inner">
                            <span className="text-[10px] uppercase font-black tracking-widest text-[#F2B705] block mb-1.5">
                                Motto Pelayanan
                            </span>
                            <p className="text-sm font-bold text-white leading-relaxed italic">
                                “Profesional, Cepat, Tanggap & Menjunjung Tinggi Integritas”
                            </p>
                        </div>

                        {/* Lencana Legalitas & Faskes */}
                        <div className="space-y-2.5">
                            <div className="flex items-center gap-2.5 text-xs text-emerald-100/90 font-medium">
                                <ShieldCheck className="size-4 text-[#7CD66B] shrink-0" />
                                <span>Kode Faskes BPJS Nasional: <b className="text-white font-mono">0217B166</b></span>
                            </div>
                            <div className="flex items-center gap-2.5 text-xs text-emerald-100/90 font-medium">
                                <Building2 className="size-4 text-[#7CD66B] shrink-0" />
                                <span>Area Kampus A UNUSA, Jl. SMEA No. 60, Surabaya</span>
                            </div>
                            <div className="flex items-center gap-2.5 text-xs text-emerald-100/90 font-medium">
                                <Stethoscope className="size-4 text-[#7CD66B] shrink-0" />
                                <span>Penanggung Jawab: <b className="text-white">dr. David Sajid Muhammad</b></span>
                            </div>
                        </div>
                    </div>

                    {/* Hotline Footer Sisi Kiri */}
                    <div className="relative z-10 pt-4 border-t border-white/15 flex items-center justify-between text-[11px] text-emerald-200/80">
                        <span>Direct WA: 0821-4119-0600</span>
                        <span>Faskes Tingkat Pertama (FKTP)</span>
                    </div>
                </div>


                {/* ========================================================
                    SISI KANAN: FORM LOGIN & REGISTRASI (7 Kolom Desktop)
                    ======================================================== */}
                <div className="lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-between bg-white overflow-y-auto max-h-[850px]">
                    
                    <div>
                        {/* Tab Switcher: Masuk vs Daftar */}
                        <div className="flex items-center justify-between gap-4 mb-8">
                            <div className="inline-flex p-1.5 rounded-2xl bg-slate-100/80 border border-slate-200/80 shadow-xs">
                                <button
                                    type="button"
                                    onClick={() => { setActiveTab('login'); setLoginError(''); }}
                                    className={`inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-xs font-black transition-all duration-200 cursor-pointer ${
                                        activeTab === 'login' 
                                            ? 'bg-[#0A4D2E] text-white shadow-sm' 
                                            : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'
                                    }`}
                                >
                                    <LogIn className="size-3.5" />
                                    <span>Masuk ke Akun</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => { setActiveTab('register'); setRegError(''); }}
                                    className={`inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-xs font-black transition-all duration-200 cursor-pointer ${
                                        activeTab === 'register' 
                                            ? 'bg-[#0A4D2E] text-white shadow-sm' 
                                            : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'
                                    }`}
                                >
                                    <UserPlus className="size-3.5" />
                                    <span>Pendaftaran Pasien Baru</span>
                                </button>
                            </div>

                            <button
                                type="button"
                                onClick={onBackToHome}
                                className="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-slate-500 hover:text-[#0A4D2E] transition-colors"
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
                                    <h2 className="text-2xl sm:text-3xl font-black text-[#0E1A14] tracking-tight">
                                        Selamat Datang Kembali
                                    </h2>
                                    <p className="mt-1 text-xs sm:text-sm text-slate-500">
                                        Masuk untuk melanjutkan antrean, skrining triase mandiri, atau pengelolaan klinik.
                                    </p>
                                </div>

                                {/* QUICK ROLE DEMO SELECTOR (Mempermudah Pengujian Evaluasi) */}
                                <div className="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70 mb-6">
                                    <div className="flex items-center justify-between gap-2 mb-2">
                                        <span className="text-[11px] font-black uppercase tracking-wider text-[#0F7B45] flex items-center gap-1.5">
                                            <Sparkles className="size-3" />
                                            Simulasi Cepat Peran (Demo Mode)
                                        </span>
                                        <span className="text-[10px] text-emerald-700/80 font-medium">Klik untuk auto-fill akun</span>
                                    </div>
                                    <div className="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                        {[
                                            { role: 'pasien', label: 'Pasien', icon: User },
                                            { role: 'dokter', label: 'Dokter', icon: Stethoscope },
                                            { role: 'admin', label: 'Admin', icon: Building2 },
                                            { role: 'super_admin', label: 'Super Admin', icon: Award },
                                        ].map((item) => (
                                            <button
                                                key={item.role}
                                                type="button"
                                                onClick={() => handleQuickRole(item.role)}
                                                className={`flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold transition-all border cursor-pointer ${
                                                    selectedRoleDemo === item.role
                                                        ? 'bg-[#0A4D2E] text-white border-[#0A4D2E] shadow-sm'
                                                        : 'bg-white text-slate-700 border-emerald-200/80 hover:bg-emerald-100/50'
                                                }`}
                                            >
                                                <item.icon className="size-3" />
                                                <span>{item.label}</span>
                                            </button>
                                        ))}
                                    </div>
                                </div>

                                {/* Pesan Error Login */}
                                {loginError && (
                                    <div className="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-2">
                                        <AlertCircle className="size-4 shrink-0 text-rose-500" />
                                        <span>{loginError}</span>
                                    </div>
                                )}

                                <form onSubmit={handleLoginSubmit} className="space-y-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                            Username, NIK, atau Nomor WhatsApp <span className="text-rose-500">*</span>
                                        </label>
                                        <div className="relative">
                                            <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <User className="size-4" />
                                            </div>
                                            <input
                                                type="text"
                                                value={loginIdentifier}
                                                onChange={(e) => setLoginIdentifier(e.target.value)}
                                                placeholder="Contoh: 082141190600 atau NIK KTP"
                                                className="w-full rounded-xl pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45] transition-all"
                                                required
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <div className="flex items-center justify-between mb-1.5">
                                            <label className="block text-xs font-bold text-slate-700">
                                                Kata Sandi <span className="text-rose-500">*</span>
                                            </label>
                                            <a 
                                                href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20saya%20lupa%20kata%20sandi%20akun"
                                                target="_blank"
                                                rel="noreferrer"
                                                className="text-xs font-bold text-[#0F7B45] hover:underline"
                                            >
                                                Lupa Kata Sandi?
                                            </a>
                                        </div>
                                        <div className="relative">
                                            <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <Lock className="size-4" />
                                            </div>
                                            <input
                                                type={showPassword ? 'text' : 'password'}
                                                value={loginPassword}
                                                onChange={(e) => setLoginPassword(e.target.value)}
                                                placeholder="Masukkan kata sandi akun"
                                                className="w-full rounded-xl pl-10 pr-11 py-3 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45] transition-all"
                                                required
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setShowPassword(!showPassword)}
                                                className="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                            >
                                                {showPassword ? <EyeOff className="size-4" /> : <Eye className="size-4" />}
                                            </button>
                                        </div>
                                    </div>

                                    <div className="flex items-center justify-between pt-1">
                                        <label className="flex items-center gap-2 cursor-pointer select-none">
                                            <input
                                                type="checkbox"
                                                checked={rememberMe}
                                                onChange={(e) => setRememberMe(e.target.checked)}
                                                className="size-4 rounded border-slate-300 text-[#0A4D2E] focus:ring-[#0F7B45]"
                                            />
                                            <span className="text-xs font-semibold text-slate-600">Ingat sesi saya</span>
                                        </label>
                                    </div>

                                    {/* Tombol Masuk Sesuai Aturan: Kata Kerja + Kata Benda */}
                                    <button
                                        type="submit"
                                        disabled={loginLoading}
                                        className="w-full mt-2 inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-black text-white shadow-lg shadow-[#0A4D2E]/25 transition-all duration-300 hover:scale-[1.01] active:scale-[0.98] cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed"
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
                            </div>
                        )}


                        {/* ========================================================
                            FORM TAB 2: REGISTRASI PASIEN BARU
                            ======================================================== */}
                        {activeTab === 'register' && (
                            <div>
                                <div className="mb-6">
                                    <h2 className="text-2xl sm:text-3xl font-black text-[#0E1A14] tracking-tight">
                                        Pendaftaran Pasien Baru
                                    </h2>
                                    <p className="mt-1 text-xs sm:text-sm text-slate-500">
                                        Daftarkan identitas Anda sekali untuk kemudahan riwayat medis dan konsultasi WhatsApp.
                                    </p>
                                </div>

                                {regSuccess && (
                                    <div className="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-[#0F7B45] text-xs font-bold flex items-center gap-2.5">
                                        <CheckCircle2 className="size-5 shrink-0 text-[#0F7B45]" />
                                        <span>Pendaftaran berhasil! Mengalihkan ke form masuk...</span>
                                    </div>
                                )}

                                {regError && (
                                    <div className="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-2">
                                        <AlertCircle className="size-4 shrink-0 text-rose-500" />
                                        <span>{regError}</span>
                                    </div>
                                )}

                                <form onSubmit={handleRegisterSubmit} className="space-y-4">
                                    
                                    {/* Pilihan Kategori Pasien */}
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-2">
                                            Status Kepesertaan / Kategori Pasien <span className="text-rose-500">*</span>
                                        </label>
                                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                            {[
                                                { id: 'civitas', label: 'Civitas UNUSA', icon: GraduationCap, hint: 'Mahasiswa / Dosen' },
                                                { id: 'bpjs', label: 'BPJS Kesehatan', icon: ShieldCheck, hint: 'FKTP 0217B166' },
                                                { id: 'umum', label: 'Pasien Umum', icon: User, hint: 'Mandiri / Walk-in' },
                                            ].map((cat) => (
                                                <button
                                                    key={cat.id}
                                                    type="button"
                                                    onClick={() => setRegCategory(cat.id)}
                                                    className={`p-3 rounded-xl border text-left transition-all cursor-pointer ${
                                                        regCategory === cat.id
                                                            ? 'border-[#0F7B45] bg-emerald-50/70 text-[#0E1A14] ring-2 ring-[#0F7B45]/20 shadow-xs'
                                                            : 'border-slate-200 bg-slate-50/50 hover:bg-slate-50 text-slate-600'
                                                    }`}
                                                >
                                                    <cat.icon className={`size-4 mb-1.5 ${regCategory === cat.id ? 'text-[#0F7B45]' : 'text-slate-400'}`} />
                                                    <div className="text-xs font-extrabold">{cat.label}</div>
                                                    <div className="text-[10px] text-slate-500">{cat.hint}</div>
                                                </button>
                                            ))}
                                        </div>
                                    </div>

                                    <div className="grid sm:grid-cols-2 gap-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                                Nama Lengkap (Sesuai KTP) <span className="text-rose-500">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                value={regName}
                                                onChange={(e) => setRegName(e.target.value)}
                                                placeholder="Contoh: Muhammad Farhan"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45]"
                                                required
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                                Nomor Induk Kependudukan (NIK) <span className="text-rose-500">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                maxLength={16}
                                                value={regNik}
                                                onChange={(e) => setRegNik(e.target.value)}
                                                placeholder="16 digit nomor KTP"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45]"
                                                required
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                            Nomor WhatsApp Aktif <span className="text-rose-500">*</span>
                                        </label>
                                        <div className="relative">
                                            <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <Phone className="size-4" />
                                            </div>
                                            <input
                                                type="tel"
                                                value={regPhone}
                                                onChange={(e) => setRegPhone(e.target.value)}
                                                placeholder="0821-xxxx-xxxx (Untuk konfirmasi konsultasi)"
                                                className="w-full rounded-xl pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45]"
                                                required
                                            />
                                        </div>
                                        <p className="mt-1 text-[11px] text-slate-500">
                                            Nomor ini otomatis diintegrasikan dengan sistem Direct WhatsApp dokter.
                                        </p>
                                    </div>

                                    {/* Input Kondisional Berdasarkan Kategori */}
                                    {regCategory === 'civitas' && (
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                                Nomor Induk Mahasiswa (NIM) / NIDN Dosen
                                            </label>
                                            <input
                                                type="text"
                                                value={regNimNidn}
                                                onChange={(e) => setRegNimNidn(e.target.value)}
                                                placeholder="Contoh: 1130022001 (Untuk tarif sivitas)"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45]"
                                            />
                                        </div>
                                    )}

                                    {regCategory === 'bpjs' && (
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                                Nomor Kartu BPJS Kesehatan
                                            </label>
                                            <input
                                                type="text"
                                                value={regBpjsNo}
                                                onChange={(e) => setRegBpjsNo(e.target.value)}
                                                placeholder="13 digit nomor kartu BPJS"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45]"
                                            />
                                        </div>
                                    )}

                                    <div className="grid sm:grid-cols-2 gap-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                                Kata Sandi Baru <span className="text-rose-500">*</span>
                                            </label>
                                            <input
                                                type="password"
                                                value={regPassword}
                                                onChange={(e) => setRegPassword(e.target.value)}
                                                placeholder="Minimal 6 karakter"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45]"
                                                required
                                            />
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 mb-1.5">
                                                Ulangi Kata Sandi <span className="text-rose-500">*</span>
                                            </label>
                                            <input
                                                type="password"
                                                value={regPasswordConfirm}
                                                onChange={(e) => setRegPasswordConfirm(e.target.value)}
                                                placeholder="Ulangi kata sandi"
                                                className="w-full rounded-xl px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F7B45] focus:border-[#0F7B45]"
                                                required
                                            />
                                        </div>
                                    </div>

                                    {/* Tombol Daftar Sesuai Aturan: Kata Kerja + Kata Benda */}
                                    <button
                                        type="submit"
                                        disabled={regLoading}
                                        className="w-full mt-2 inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-black text-white shadow-lg shadow-[#0A4D2E]/25 transition-all duration-300 hover:scale-[1.01] active:scale-[0.98] cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed"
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

                    {/* Footer Sisi Kanan */}
                    <div className="pt-6 mt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                        <span>© 2026 Klinik Pratama UNUSA Surabaya</span>
                        <div className="flex items-center gap-4">
                            <a href="#jadwal" onClick={onBackToHome} className="hover:text-[#0A4D2E] transition-colors">Jadwal Pelayanan</a>
                            <span>•</span>
                            <a href="https://wa.me/6282141190600" target="_blank" rel="noreferrer" className="hover:text-[#0A4D2E] transition-colors font-bold text-[#0F7B45]">Bantuan Admin</a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    );
}
