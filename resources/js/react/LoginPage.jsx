import React, { useState } from 'react';
import { 
    User, 
    Lock, 
    Phone, 
    ArrowLeft, 
    Eye, 
    EyeOff, 
    CheckCircle2, 
    AlertCircle,
    ShieldCheck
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

    // Quick Role Demo Selector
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
            setLoginError('Harap isi username dan password Anda.');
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
        }, 500);
    };

    const handleRegisterSubmit = (e) => {
        e.preventDefault();
        setRegError('');

        if (!regName.trim() || !regNik.trim() || !regPhone.trim() || !regPassword.trim()) {
            setRegError('Lengkapi seluruh data pendaftaran yang wajib diisi.');
            return;
        }

        if (regPassword !== regPasswordConfirm) {
            setRegError('Konfirmasi password tidak cocok.');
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
        <div className="relative min-h-screen w-full flex items-center justify-center p-4 sm:p-6 font-sans antialiased text-white selection:bg-[#F2B705] selection:text-black overflow-hidden">
            
            {/* ========================================================
                1. LATAR BELAKANG FULLSCREEN FOTO GEDUNG UNUSA HD + EFEK HIJAU EMERALD INTENS
                ======================================================== */}
            {/* Layer 1: Foto Asli Full HD dengan Ketajaman Maksimal */}
            <div 
                className="fixed inset-0 -z-30 w-full h-full bg-cover bg-[center_top] bg-no-repeat filter brightness-[1.0] contrast-[1.15] saturate-[1.3]"
                style={{ backgroundImage: "url('/background-login-unusa.jpeg')" }}
                aria-hidden="true"
            />

            {/* Layer 2: Color Grade Hijau Emerald Menyeluruh (Mengubah Rona Bangunan & Langit ke Hijau UNUSA) */}
            <div 
                className="fixed inset-0 -z-20 bg-gradient-to-br from-[#022e19]/80 via-[#075c34]/65 to-[#0d8249]/55 mix-blend-color pointer-events-none" 
                aria-hidden="true" 
            />

            {/* Layer 3: Multiply Hijau Medis Pekat untuk Kontras HD yang Mewah & Sinematik */}
            <div 
                className="fixed inset-0 -z-15 bg-gradient-to-b from-[#022414]/65 via-[#064225]/40 to-[#01170d]/80 mix-blend-multiply pointer-events-none" 
                aria-hidden="true" 
            />

            {/* Layer 4: Aura Hijau Emerald Terang di Tengah (Pendaran Belakang Kartu Kaca) */}
            <div 
                className="fixed inset-0 -z-10 bg-[radial-gradient(ellipse_at_center,_rgba(16,185,129,0.30)_0%,_rgba(5,150,105,0.18)_45%,_transparent_75%)] pointer-events-none" 
                aria-hidden="true" 
            />

            {/* Ambient Pendaran Hijau Sudut Layar */}
            <div className="fixed inset-0 -z-5 pointer-events-none overflow-hidden">
                <div className="absolute top-1/4 -right-20 size-[600px] rounded-full bg-emerald-500/25 blur-[160px]" />
                <div className="absolute bottom-1/4 -left-20 size-[600px] rounded-full bg-[#0A5C36]/40 blur-[160px]" />
            </div>

            {/* Tombol Melayang "Kembali ke Beranda" di Pojok Kiri Atas */}
            <div className="fixed top-5 left-5 z-30">
                <button
                    type="button"
                    onClick={onBackToHome}
                    className="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold bg-black/40 hover:bg-black/60 text-white backdrop-blur-md border border-white/20 transition-all duration-200 hover:-translate-x-0.5 cursor-pointer shadow-lg"
                >
                    <ArrowLeft className="size-3.5" />
                    <span>Kembali ke Beranda</span>
                </button>
            </div>

            {/* Badge Identitas Klinik Melayang di Pojok Kanan Atas */}
            <div className="fixed top-5 right-5 z-30 hidden sm:flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-bold bg-black/40 text-white/95 backdrop-blur-md border border-white/20 shadow-lg">
                <ShieldCheck className="size-3.5 text-emerald-400" />
                <span>SIM & CRM Klinik Pratama UNUSA</span>
            </div>

            {/* ========================================================
                2. KARTU LOGIN KACA BENING KRISTAL (CRYSTAL CLEAR GLASSMORPHISM)
                ======================================================== */}
            <div className="relative z-10 w-full max-w-[390px] rounded-[32px] bg-white/[0.06] hover:bg-white/[0.08] backdrop-blur-[6px] border border-white/35 p-7 sm:p-9 shadow-[0_25px_60px_rgba(0,0,0,0.45),inset_0_1px_2px_rgba(255,255,255,0.45)] my-6 transition-all duration-300">
                
                {/* Garis Kilau Halus di Tepi Atas Kaca */}
                <div className="pointer-events-none absolute -top-px left-10 right-10 h-px bg-gradient-to-r from-transparent via-white/80 to-transparent" />

                {/* ========================================================
                    KONTEN MODE: LOGIN
                    ======================================================== */}
                {activeTab === 'login' && (
                    <div>
                        {/* Judul Login Sesuai Referensi */}
                        <h1 className="text-3xl sm:text-4xl font-heading font-black text-center text-white tracking-wide mb-6 drop-shadow-[0_2px_10px_rgba(0,0,0,0.7)]">
                            login
                        </h1>

                        {/* Pesan Error Login */}
                        {loginError && (
                            <div className="mb-4 p-3 rounded-2xl bg-rose-500/30 border border-rose-400/60 text-rose-100 text-xs font-semibold flex items-center gap-2 backdrop-blur-md shadow-md">
                                <AlertCircle className="size-4 shrink-0 text-rose-300" />
                                <span>{loginError}</span>
                            </div>
                        )}

                        <form onSubmit={handleLoginSubmit} className="space-y-4">
                            {/* Input Username (Bentuk Kapsul Kaca Bening Tembus Pandang) */}
                            <div className="relative">
                                <input
                                    type="text"
                                    value={loginIdentifier}
                                    onChange={(e) => setLoginIdentifier(e.target.value)}
                                    placeholder="username"
                                    className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-3 text-sm text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)] drop-shadow-sm"
                                    required
                                />
                            </div>

                            {/* Input Password (Bentuk Kapsul Kaca Bening Tembus Pandang) */}
                            <div className="relative">
                                <input
                                    type={showPassword ? 'text' : 'password'}
                                    value={loginPassword}
                                    onChange={(e) => setLoginPassword(e.target.value)}
                                    placeholder="password"
                                    className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 pr-11 py-3 text-sm text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)] drop-shadow-sm"
                                    required
                                />
                                <button
                                    type="button"
                                    onClick={() => setShowPassword(!showPassword)}
                                    className="absolute inset-y-0 right-0 pr-4 flex items-center text-white/70 hover:text-white cursor-pointer"
                                    tabIndex={-1}
                                >
                                    {showPassword ? <EyeOff className="size-4" /> : <Eye className="size-4" />}
                                </button>
                            </div>

                            {/* Baris Checkbox Remember Me & Forget Password Sesuai Referensi */}
                            <div className="flex items-center justify-between px-2 pt-1 text-xs text-white drop-shadow-[0_1px_3px_rgba(0,0,0,0.8)]">
                                <label className="flex items-center gap-2 cursor-pointer select-none">
                                    <input
                                        type="checkbox"
                                        checked={rememberMe}
                                        onChange={(e) => setRememberMe(e.target.checked)}
                                        className="size-3.5 rounded border border-white/50 bg-white/20 text-slate-900 focus:ring-white accent-white cursor-pointer"
                                    />
                                    <span className="font-medium text-white/95">remember me</span>
                                </label>

                                <a 
                                    href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20saya%20lupa%20kata%20sandi%20SIM"
                                    target="_blank"
                                    rel="noreferrer"
                                    className="font-medium text-white/95 hover:text-white hover:underline transition-colors"
                                >
                                    forget password
                                </a>
                            </div>

                            {/* Tombol Login Putih Solid Kapsul Sesuai Referensi */}
                            <button
                                type="submit"
                                disabled={loginLoading}
                                className="w-full mt-2 rounded-full bg-white hover:bg-slate-100 text-slate-950 font-black py-3 px-6 text-sm shadow-[0_12px_28px_rgba(0,0,0,0.45)] hover:shadow-[0_16px_36px_rgba(0,0,0,0.55)] transition-all duration-200 active:scale-[0.98] cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                            >
                                {loginLoading ? (
                                    <>
                                        <div className="size-4 border-2 border-slate-900/30 border-t-slate-900 rounded-full animate-spin" />
                                        <span>verifying...</span>
                                    </>
                                ) : (
                                    <span>login</span>
                                )}
                            </button>
                        </form>

                        {/* Footer: Don't have an account register Sesuai Referensi */}
                        <div className="mt-6 text-center text-xs text-white drop-shadow-[0_1px_3px_rgba(0,0,0,0.8)]">
                            <span className="text-white/90">Dont have an account? </span>
                            <button
                                type="button"
                                onClick={() => { setActiveTab('register'); setRegError(''); }}
                                className="font-bold text-white underline hover:text-emerald-300 transition-colors cursor-pointer"
                            >
                                register
                            </button>
                        </div>

                        {/* Pintasan Akses Demo Akun Minimalis Kaca Bening */}
                        <div className="mt-6 pt-4 border-t border-white/20">
                            <div className="text-[10px] text-white/80 text-center mb-2 font-medium tracking-wide uppercase drop-shadow-sm">
                                Pintasan Demo:
                            </div>
                            <div className="grid grid-cols-4 gap-1.5">
                                {[
                                    { role: 'pasien', label: 'Pasien' },
                                    { role: 'dokter', label: 'Dokter' },
                                    { role: 'admin', label: 'Admin' },
                                    { role: 'super_admin', label: 'Super' },
                                ].map((item) => (
                                    <button
                                        key={item.role}
                                        type="button"
                                        onClick={() => handleQuickRole(item.role)}
                                        className={`py-1 rounded-full text-[10px] font-bold transition-all cursor-pointer truncate ${
                                            selectedRoleDemo === item.role
                                                ? 'bg-white text-slate-900 shadow-md font-black'
                                                : 'bg-white/[0.06] hover:bg-white/[0.14] text-white border border-white/30 backdrop-blur-sm'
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
                    KONTEN MODE: REGISTER (PENDAFTARAN PASIEN BARU)
                    ======================================================== */}
                {activeTab === 'register' && (
                    <div>
                        <h1 className="text-2xl sm:text-3xl font-heading font-black text-center text-white tracking-wide mb-5 drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]">
                            register
                        </h1>

                        {regSuccess && (
                            <div className="mb-4 p-3 rounded-2xl bg-emerald-500/30 border border-emerald-400/60 text-emerald-100 text-xs font-semibold flex items-center gap-2 backdrop-blur-md">
                                <CheckCircle2 className="size-4 shrink-0 text-emerald-300" />
                                <span>Pendaftaran berhasil! Mengalihkan ke login...</span>
                            </div>
                        )}

                        {regError && (
                            <div className="mb-4 p-3 rounded-2xl bg-rose-500/30 border border-rose-400/60 text-rose-100 text-xs font-semibold flex items-center gap-2 backdrop-blur-md">
                                <AlertCircle className="size-4 shrink-0 text-rose-300" />
                                <span>{regError}</span>
                            </div>
                        )}

                        <form onSubmit={handleRegisterSubmit} className="space-y-3 max-h-[60vh] overflow-y-auto pr-1">
                            {/* Kategori Pasien */}
                            <div className="grid grid-cols-3 gap-1.5 pb-1">
                                {[
                                    { id: 'civitas', label: 'Civitas' },
                                    { id: 'bpjs', label: 'BPJS' },
                                    { id: 'umum', label: 'Umum' },
                                ].map((cat) => (
                                    <button
                                        key={cat.id}
                                        type="button"
                                        onClick={() => setRegCategory(cat.id)}
                                        className={`py-1.5 px-2 rounded-full text-center text-xs font-bold transition-all cursor-pointer ${
                                            regCategory === cat.id
                                                ? 'bg-white text-slate-900 shadow-sm font-black'
                                                : 'bg-white/[0.06] text-white border border-white/30 hover:bg-white/[0.14]'
                                        }`}
                                    >
                                        {cat.label}
                                    </button>
                                ))}
                            </div>

                            <input
                                type="text"
                                value={regName}
                                onChange={(e) => setRegName(e.target.value)}
                                placeholder="nama lengkap (sesuai KTP)"
                                className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-xs text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                                required
                            />

                            <input
                                type="text"
                                maxLength={16}
                                value={regNik}
                                onChange={(e) => setRegNik(e.target.value)}
                                placeholder="NIK KTP (16 digit)"
                                className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-xs text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                                required
                            />

                            <input
                                type="tel"
                                value={regPhone}
                                onChange={(e) => setRegPhone(e.target.value)}
                                placeholder="nomor WhatsApp (0821xxxx)"
                                className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-xs text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                                required
                            />

                            {regCategory === 'civitas' && (
                                <input
                                    type="text"
                                    value={regNimNidn}
                                    onChange={(e) => setRegNimNidn(e.target.value)}
                                    placeholder="NIM Mahasiswa / NIDN Dosen UNUSA"
                                    className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-xs text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                                />
                            )}

                            {regCategory === 'bpjs' && (
                                <input
                                    type="text"
                                    value={regBpjsNo}
                                    onChange={(e) => setRegBpjsNo(e.target.value)}
                                    placeholder="nomor kartu BPJS Kesehatan"
                                    className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-xs text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                                />
                            )}

                            <input
                                type="password"
                                value={regPassword}
                                onChange={(e) => setRegPassword(e.target.value)}
                                placeholder="buat password (min. 6 karakter)"
                                className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-xs text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                                required
                            />

                            <input
                                type="password"
                                value={regPasswordConfirm}
                                onChange={(e) => setRegPasswordConfirm(e.target.value)}
                                placeholder="ulangi password"
                                className="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-xs text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                                required
                            />

                            <button
                                type="submit"
                                disabled={regLoading}
                                className="w-full mt-2 rounded-full bg-white hover:bg-slate-100 text-slate-950 font-black py-2.5 px-6 text-xs shadow-xl transition-all duration-200 active:scale-[0.98] cursor-pointer disabled:opacity-75"
                            >
                                {regLoading ? 'mendaftarkan...' : 'submit register'}
                            </button>
                        </form>

                        <div className="mt-5 text-center text-xs text-white drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">
                            <span className="text-white/90">Already have an account? </span>
                            <button
                                type="button"
                                onClick={() => { setActiveTab('login'); setLoginError(''); }}
                                className="font-bold text-white underline hover:text-emerald-300 transition-colors cursor-pointer"
                            >
                                login
                            </button>
                        </div>
                    </div>
                )}

            </div>

        </div>
    );
}
