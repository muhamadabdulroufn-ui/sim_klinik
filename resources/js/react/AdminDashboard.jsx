import React, { useState, useEffect } from 'react';
import { 
    Building2, 
    Megaphone, 
    Video, 
    Clock, 
    Users, 
    Settings, 
    Plus, 
    Edit, 
    Trash2, 
    Save, 
    CheckCircle2, 
    ShieldCheck, 
    Key, 
    Bot, 
    Phone, 
    Search,
    Activity,
    FileText
} from 'lucide-react';

export default function AdminDashboard({ currentUser, activeTab = 'home', onTabChange }) {
    const isSuperAdmin = currentUser?.role === 'super_admin';
    const [adminTab, setAdminTab] = useState(activeTab === 'home' ? 'home' : activeTab);
    const [savedSuccess, setSavedSuccess] = useState(false);

    useEffect(() => {
        if (activeTab) {
            setAdminTab(activeTab);
        }
    }, [activeTab]);

    // State Konfigurasi Sistem Super Admin
    const [waNumber, setWaNumber] = useState('6282141190600');
    const [bpjsCode, setBpjsCode] = useState('0217B166');
    const [clinicAddress, setClinicAddress] = useState('Gedung Tower Kampus A UNUSA, Jl. SMEA No. 60, Wonokromo, Surabaya');
    const [aiBotEnabled, setAiBotEnabled] = useState(true);

    // State Banner Promo
    const [promos, setPromos] = useState([
        { id: 1, title: 'Paket Cek Lab Hemat Lengkap', disc: 'Hemat 35%', status: 'Aktif' },
        { id: 2, title: 'Diskon Khusus Civitas Mahasiswa & Dosen', disc: 'Diskon 20%', status: 'Aktif' },
        { id: 3, title: 'Konsultasi Digital Terintegrasi WhatsApp CRM', disc: 'Siaga 24/7', status: 'Aktif' }
    ]);

    // State Akun Pengguna
    const [usersList, setUsersList] = useState([
        { id: 1, name: 'dr. David Sajid Muhammad', email: 'dr.david@unusa.ac.id', role: 'dokter', status: 'Aktif' },
        { id: 2, name: 'Staf Administrasi Klinik', email: 'admin.klinik@unusa.ac.id', role: 'admin', status: 'Aktif' },
        { id: 3, name: 'Super Administrator', email: 'superadmin.klik@unusa.ac.id', role: 'super_admin', status: 'Aktif' },
        { id: 4, name: 'Pasien Sivitas UNUSA', email: 'pasien.unusa@example.com', role: 'pasien', status: 'Aktif' },
    ]);

    const handleSaveConfig = (e) => {
        e.preventDefault();
        setSavedSuccess(true);
        setTimeout(() => setSavedSuccess(false), 2500);
    };

    return (
        <div className="space-y-6">

            {/* HEADER ADMIN DASHBOARD */}
            <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div className="flex items-center gap-2 mb-1.5">
                        <span className="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-400/30">
                            {isSuperAdmin ? 'Panel Eksekutif Super Admin' : 'Panel Administrasi Operasional'}
                        </span>
                        <span className="text-xs font-mono text-white/60">
                            SIM & CRM Versi 2.4
                        </span>
                    </div>
                    <h2 className="text-xl sm:text-2xl font-black text-white tracking-tight">
                        {isSuperAdmin ? 'Pusat Kontrol Sistem & Hak Akses' : 'Kelola Konten & Layanan Publik'}
                    </h2>
                    <p className="text-xs sm:text-sm text-white/70 mt-0.5">
                        Faskes Tingkat Pertama (FKTP) BPJS Kesehatan Klinik Pratama UNUSA
                    </p>
                </div>

                {/* Sub-Tab Navigasi Admin */}
                <div className="flex items-center gap-1.5 bg-black/35 p-1.5 rounded-full border border-white/15 text-xs font-bold">
                    <button
                        type="button"
                        onClick={() => { setAdminTab('home'); onTabChange && onTabChange('home'); }}
                        className={`px-3.5 py-1.5 rounded-full transition-all cursor-pointer ${
                            adminTab === 'home'
                                ? 'bg-white text-slate-900 shadow-md font-black'
                                : 'text-white/75 hover:text-white'
                        }`}
                    >
                        Ringkasan
                    </button>
                    <button
                        type="button"
                        onClick={() => { setAdminTab('content'); onTabChange && onTabChange('content'); }}
                        className={`px-3.5 py-1.5 rounded-full transition-all cursor-pointer ${
                            adminTab === 'content'
                                ? 'bg-white text-slate-900 shadow-md font-black'
                                : 'text-white/75 hover:text-white'
                        }`}
                    >
                        Konten & Promo
                    </button>
                    {isSuperAdmin && (
                        <>
                            <button
                                type="button"
                                onClick={() => { setAdminTab('accounts'); onTabChange && onTabChange('accounts'); }}
                                className={`px-3.5 py-1.5 rounded-full transition-all cursor-pointer ${
                                    adminTab === 'accounts'
                                        ? 'bg-white text-slate-900 shadow-md font-black'
                                        : 'text-white/75 hover:text-white'
                                }`}
                            >
                                Akun & Role
                            </button>
                            <button
                                type="button"
                                onClick={() => { setAdminTab('settings'); onTabChange && onTabChange('settings'); }}
                                className={`px-3.5 py-1.5 rounded-full transition-all cursor-pointer ${
                                    adminTab === 'settings'
                                        ? 'bg-white text-slate-900 shadow-md font-black'
                                        : 'text-white/75 hover:text-white'
                                }`}
                            >
                                Konfigurasi Global
                            </button>
                        </>
                    )}
                </div>
            </div>

            {/* TAB HOME: RINGKASAN ADMIN */}
            {adminTab === 'home' && (
                <div className="space-y-6">
                    <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div className="rounded-2xl bg-black/25 p-4 border border-white/10 backdrop-blur-md">
                            <span className="text-[11px] font-bold text-white/60 uppercase tracking-wider block">Total Pengguna Terdaftar</span>
                            <span className="text-3xl font-black font-mono text-white mt-1 block">142</span>
                            <span className="text-[10px] text-emerald-400 font-bold block mt-0.5">Sivitas & Pasien BPJS</span>
                        </div>
                        <div className="rounded-2xl bg-black/25 p-4 border border-white/10 backdrop-blur-md">
                            <span className="text-[11px] font-bold text-white/60 uppercase tracking-wider block">Banner Promo Aktif</span>
                            <span className="text-3xl font-black font-mono text-amber-300 mt-1 block">3</span>
                            <span className="text-[10px] text-white/60 font-bold block mt-0.5">Hero Slider Carousel</span>
                        </div>
                        <div className="rounded-2xl bg-black/25 p-4 border border-white/10 backdrop-blur-md">
                            <span className="text-[11px] font-bold text-white/60 uppercase tracking-wider block">Respon WhatsApp CRM</span>
                            <span className="text-3xl font-black font-mono text-teal-300 mt-1 block">&lt; 3 mnt</span>
                            <span className="text-[10px] text-teal-300 font-bold block mt-0.5">Terkoneksi Otomatis</span>
                        </div>
                        <div className="rounded-2xl bg-black/25 p-4 border border-white/10 backdrop-blur-md">
                            <span className="text-[11px] font-bold text-white/60 uppercase tracking-wider block">Status Chatbot AI</span>
                            <span className="text-3xl font-black font-mono text-emerald-300 mt-1 block">Online</span>
                            <span className="text-[10px] text-emerald-300 font-bold block mt-0.5">Siaga 24/7 Faskes</span>
                        </div>
                    </div>

                    <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35)] flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div>
                            <strong className="block text-white font-extrabold text-base">Butuh mengubah promo atau mengatur akun staf?</strong>
                            <p className="text-xs text-white/70 mt-0.5">Pilih sub-tab di atas atau menu ikon sebelah kiri untuk mulai mengelola sistem.</p>
                        </div>
                        <div className="flex gap-2">
                            <button
                                type="button"
                                onClick={() => setAdminTab('content')}
                                className="px-4 py-2 rounded-full text-xs font-black bg-emerald-500 hover:bg-emerald-400 text-slate-950 transition-all cursor-pointer shadow-md"
                            >
                                Kelola Promo & Konten
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {/* TAB KONTEN & PROMO */}
            {adminTab === 'content' && (
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    {/* Kelola Banner Promo */}
                    <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)]">
                        <div className="flex items-center justify-between mb-4">
                            <h3 className="text-sm font-black text-white flex items-center gap-2">
                                <Megaphone className="size-4 text-emerald-400" />
                                <span>Banner Promo Hero Carousel</span>
                            </h3>
                            <button
                                type="button"
                                onClick={() => alert('Modal Tambah Promo')}
                                className="px-3 py-1 rounded-full text-xs font-black bg-emerald-500 hover:bg-emerald-400 text-slate-950 flex items-center gap-1 shadow-sm cursor-pointer"
                            >
                                <Plus className="size-3" />
                                <span>Tambah Promo</span>
                            </button>
                        </div>

                        <div className="space-y-3">
                            {promos.map((p) => (
                                <div key={p.id} className="p-3.5 rounded-2xl bg-black/25 border border-white/10 flex items-center justify-between gap-3">
                                    <div>
                                        <strong className="block text-xs sm:text-sm font-extrabold text-white">{p.title}</strong>
                                        <span className="text-[11px] text-emerald-300 font-bold">{p.disc}</span>
                                    </div>
                                    <div className="flex items-center gap-1.5">
                                        <button className="size-7 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white cursor-pointer">
                                            <Edit className="size-3.5" />
                                        </button>
                                        <button className="size-7 rounded-xl bg-rose-500/20 hover:bg-rose-500/40 text-rose-300 flex items-center justify-center cursor-pointer">
                                            <Trash2 className="size-3.5" />
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Informasi Jam Pelayanan & Kontak */}
                    <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)]">
                        <h3 className="text-sm font-black text-white flex items-center gap-2 mb-4">
                            <Clock className="size-4 text-teal-400" />
                            <span>Jadwal Operasional Faskes</span>
                        </h3>

                        <div className="space-y-3 text-xs">
                            <div className="p-3 rounded-2xl bg-black/25 border border-white/10 flex justify-between items-center">
                                <span className="font-bold text-white/80">Senin – Jumat</span>
                                <span className="font-mono font-black text-emerald-300">07:00 – 16:00 WIB</span>
                            </div>
                            <div className="p-3 rounded-2xl bg-black/25 border border-white/10 flex justify-between items-center">
                                <span className="font-bold text-white/80">Sabtu</span>
                                <span className="font-mono font-black text-amber-300">08:00 – 13:00 WIB</span>
                            </div>
                            <div className="p-3 rounded-2xl bg-black/25 border border-white/10 flex justify-between items-center">
                                <span className="font-bold text-white/80">Minggu / Libur Nasional</span>
                                <span className="font-bold text-rose-300">Siaga On-Call (+62 821-4119-0600)</span>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* TAB AKUN & ROLE (SUPER ADMIN) */}
            {adminTab === 'accounts' && isSuperAdmin && (
                <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)]">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-base font-black text-white flex items-center gap-2">
                            <Users className="size-4 text-purple-400" />
                            <span>Manajemen Pengguna & Role Based Access Control</span>
                        </h3>
                        <button
                            type="button"
                            onClick={() => alert('Modal Tambah User Baru')}
                            className="px-3.5 py-1.5 rounded-full text-xs font-black bg-emerald-500 hover:bg-emerald-400 text-slate-950 flex items-center gap-1.5 shadow-sm cursor-pointer"
                        >
                            <Plus className="size-3.5" />
                            <span>Tambah Akun Baru</span>
                        </button>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr className="border-b border-white/15 text-white/60 font-mono text-[10px] uppercase">
                                    <th className="py-3 px-4">Nama Pengguna</th>
                                    <th className="py-3 px-4">Email / Identitas</th>
                                    <th className="py-3 px-4">Role Akses</th>
                                    <th className="py-3 px-4">Status</th>
                                    <th className="py-3 px-4 text-center">Kelola</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/10">
                                {usersList.map((u) => (
                                    <tr key={u.id} className="hover:bg-white/[0.04]">
                                        <td className="py-3 px-4 font-bold text-white">{u.name}</td>
                                        <td className="py-3 px-4 font-mono text-white/70">{u.email}</td>
                                        <td className="py-3 px-4">
                                            <span className="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-white/10 text-emerald-300 border border-white/15">
                                                {u.role}
                                            </span>
                                        </td>
                                        <td className="py-3 px-4 text-emerald-400 font-bold">{u.status}</td>
                                        <td className="py-3 px-4 text-center">
                                            <div className="flex items-center justify-center gap-1.5">
                                                <button className="px-2 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white text-[10px] font-bold">Edit Role</button>
                                                <button className="px-2 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 text-[10px] font-bold">Reset Pwd</button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            )}

            {/* TAB KONFIGURASI GLOBAL (SUPER ADMIN) */}
            {adminTab === 'settings' && isSuperAdmin && (
                <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)]">
                    <div className="flex items-center gap-2 mb-4">
                        <Settings className="size-5 text-emerald-400" />
                        <div>
                            <h3 className="text-base font-black text-white">Konfigurasi Faskes & Integrasi WhatsApp CRM</h3>
                            <p className="text-xs text-white/60">Pengaturan kode faskes BPJS, nomor tujuan WhatsApp, dan Chatbot AI</p>
                        </div>
                    </div>

                    {savedSuccess && (
                        <div className="mb-4 p-3 rounded-2xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-100 text-xs flex items-center gap-2">
                            <CheckCircle2 className="size-4 text-emerald-300" />
                            <span>Konfigurasi sistem berhasil disimpan ke basis data!</span>
                        </div>
                    )}

                    <form onSubmit={handleSaveConfig} className="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label className="block font-bold text-white/80 mb-1">Nomor WhatsApp Resmi Faskes (wa.me):</label>
                            <input
                                type="text"
                                value={waNumber}
                                onChange={(e) => setWaNumber(e.target.value)}
                                className="w-full rounded-2xl bg-black/30 border border-white/20 p-2.5 text-white font-mono"
                                required
                            />
                        </div>

                        <div>
                            <label className="block font-bold text-white/80 mb-1">Kode FKTP BPJS Kesehatan:</label>
                            <input
                                type="text"
                                value={bpjsCode}
                                onChange={(e) => setBpjsCode(e.target.value)}
                                className="w-full rounded-2xl bg-black/30 border border-white/20 p-2.5 text-white font-mono"
                                required
                            />
                        </div>

                        <div className="md:col-span-2">
                            <label className="block font-bold text-white/80 mb-1">Alamat Faskes Resmi:</label>
                            <input
                                type="text"
                                value={clinicAddress}
                                onChange={(e) => setClinicAddress(e.target.value)}
                                className="w-full rounded-2xl bg-black/30 border border-white/20 p-2.5 text-white"
                                required
                            />
                        </div>

                        <div className="md:col-span-2 flex items-center justify-between p-3 rounded-2xl bg-black/25 border border-white/10">
                            <div>
                                <strong className="block text-white font-bold">Status Chatbot AI Nusa (Klinik-Only):</strong>
                                <span className="text-white/60 text-[11px]">Aktifkan bot untuk merespons pertanyaan faskes 24/7</span>
                            </div>
                            <input
                                type="checkbox"
                                checked={aiBotEnabled}
                                onChange={(e) => setAiBotEnabled(e.target.checked)}
                                className="size-4 accent-emerald-500 cursor-pointer"
                            />
                        </div>

                        <div className="md:col-span-2 pt-2">
                            <button
                                type="submit"
                                className="px-6 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-xs inline-flex items-center gap-2 shadow-lg cursor-pointer"
                            >
                                <Save className="size-4" />
                                <span>Simpan Konfigurasi</span>
                            </button>
                        </div>
                    </form>
                </div>
            )}

        </div>
    );
}
