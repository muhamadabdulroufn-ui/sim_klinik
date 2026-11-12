import React, { useState } from 'react';
import { 
    Users, 
    FileText, 
    Clock, 
    CheckCircle2, 
    AlertTriangle, 
    Download, 
    Printer, 
    Search, 
    Phone, 
    Filter, 
    Calendar, 
    Stethoscope,
    Activity,
    ChevronRight,
    TrendingUp,
    Settings,
    FileSpreadsheet,
    MapPin,
    ShieldCheck
} from 'lucide-react';

export default function DoctorDashboard({ currentUser, activeTab = 'home', onTabChange }) {
    const [filterCategory, setFilterCategory] = useState('Semua');
    const [searchQuery, setSearchQuery] = useState('');

    // Data Demo Antrean Pasien Triase Real-Time
    const initialQueues = [
        {
            id: 'A-01',
            name: 'Ahmad Fauzi (Mhs. Kedokteran UNUSA)',
            nik: '3578012304990001',
            category: 'Civitas UNUSA',
            complaint: 'Demam tinggi 38.5°C sejak 2 hari, batuk kering berdahak tipis.',
            symptom: 'Demam / Flu / Batuk',
            triage: 'safe',
            triageLabel: 'Rawat Jalan',
            status: 'Diperiksa',
            time: '08:15 WIB',
            bpjs: '000182736452'
        },
        {
            id: 'A-02',
            name: 'Siti Nurhaliza',
            nik: '3578094801020003',
            category: 'BPJS Kesehatan',
            complaint: 'Sesak napas mendadak setelah aktivitas berat, riwayat asma kambuh.',
            symptom: 'Nyeri Dada / Sesak Napas Akut',
            triage: 'danger',
            triageLabel: 'Perhatian Khusus',
            status: 'Menunggu',
            time: '08:40 WIB',
            bpjs: '000293847561'
        },
        {
            id: 'A-03',
            name: 'Bambang Sugeng',
            nik: '3578021105780004',
            category: 'Pasien Umum',
            complaint: 'Kontrol rutin luka jahitan kaki pasca ekstraksi kuku 3 hari lalu.',
            symptom: 'Rawat Luka / Jahit / Bedah Minor',
            triage: 'safe',
            triageLabel: 'Rawat Jalan',
            status: 'Menunggu',
            time: '09:00 WIB',
            bpjs: '-'
        },
        {
            id: 'A-04',
            name: 'Dewi Anggraini (Dosen FKM UNUSA)',
            nik: '3578045508820002',
            category: 'Civitas UNUSA',
            complaint: 'Cek profil lab instan rutin (GDA puasa dan kolesterol total).',
            symptom: 'Pemeriksaan Laboratorium',
            triage: 'safe',
            triageLabel: 'Rawat Jalan',
            status: 'Selesai',
            time: '07:45 WIB',
            bpjs: '000384726154'
        }
    ];

    const [queues, setQueues] = useState(initialQueues);

    const filteredQueues = queues.filter((q) => {
        const matchesCategory = filterCategory === 'Semua' || q.category === filterCategory;
        const matchesSearch = q.name.toLowerCase().includes(searchQuery.toLowerCase()) || 
                              q.id.toLowerCase().includes(searchQuery.toLowerCase());
        return matchesCategory && matchesSearch;
    });

    const handleCallNext = (patient) => {
        alert(`Memanggil pasien nomor antrean: ${patient.id} - ${patient.name}`);
        setQueues(prev => prev.map(item => item.id === patient.id ? { ...item, status: 'Diperiksa' } : item));
    };

    const handleExportCSV = () => {
        const csvContent = "data:text/csv;charset=utf-8," 
            + "No Antrean,Nama Pasien,Kategori,Status Triase,Keluhan,Waktu\n"
            + queues.map(e => `"${e.id}","${e.name}","${e.category}","${e.triageLabel}","${e.complaint}","${e.time}"`).join("\n");
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", `Rekap_Pasien_KLIK_UNUSA_${new Date().toISOString().slice(0,10)}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    const handlePrintReport = () => {
        window.print();
    };

    return (
        <div className="space-y-6">

            {/* HEADER MEJA KERJA DOKTER */}
            <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div className="flex items-center gap-2 mb-1.5">
                        <span className="px-3 py-1 rounded-full text-xs font-bold bg-teal-500/20 text-teal-300 border border-teal-400/30">
                            Meja Kerja Klinis Dokter Jaga
                        </span>
                        <span className="text-xs font-mono text-white/60">
                            Faskes BPJS 0217B166
                        </span>
                    </div>
                    <h2 className="text-xl sm:text-2xl font-black text-white tracking-tight">
                        dr. David Sajid Muhammad
                    </h2>
                    <p className="text-xs sm:text-sm text-white/70 mt-0.5">
                        Penanggung Jawab Klinis · Poli Pengobatan Umum & Bedah Minor Steril
                    </p>
                </div>

                <div className="flex items-center gap-2.5">
                    <button
                        type="button"
                        onClick={handleExportCSV}
                        className="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-extrabold bg-emerald-500 hover:bg-emerald-400 text-slate-950 transition-all cursor-pointer shadow-lg active:scale-95"
                    >
                        <Download className="size-4" />
                        <span>Ekspor Rekap (.CSV)</span>
                    </button>
                    <button
                        type="button"
                        onClick={handlePrintReport}
                        className="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-extrabold bg-white/[0.08] hover:bg-white/[0.18] text-white border border-white/20 transition-all cursor-pointer active:scale-95"
                    >
                        <Printer className="size-4" />
                        <span>Cetak Laporan</span>
                    </button>
                </div>
            </div>

            {/* TAB HOME: MEJA KERJA & TABEL ANTREAN */}
            {activeTab === 'home' && (
                <div className="space-y-6">
                    {/* Ringkasan Metrik Antrean */}
                    <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div className="rounded-2xl bg-black/25 p-4 border border-white/10 backdrop-blur-md">
                            <span className="text-[11px] font-bold text-white/60 uppercase tracking-wider block">Total Pasien Hari Ini</span>
                            <span className="text-3xl font-black font-mono text-white mt-1 block">18</span>
                            <span className="text-[10px] text-emerald-400 font-bold block mt-0.5">8 Terlayani</span>
                        </div>
                        <div className="rounded-2xl bg-black/25 p-4 border border-white/10 backdrop-blur-md">
                            <span className="text-[11px] font-bold text-white/60 uppercase tracking-wider block">Menunggu Antrean</span>
                            <span className="text-3xl font-black font-mono text-amber-300 mt-1 block">3</span>
                            <span className="text-[10px] text-white/60 font-bold block mt-0.5">Ruang Tunggu Poli</span>
                        </div>
                        <div className="rounded-2xl bg-black/25 p-4 border border-white/10 backdrop-blur-md">
                            <span className="text-[11px] font-bold text-white/60 uppercase tracking-wider block">Triase Perhatian Khusus</span>
                            <span className="text-3xl font-black font-mono text-rose-400 mt-1 block">1</span>
                            <span className="text-[10px] text-rose-300 font-bold block mt-0.5">Prioritas Penanganan</span>
                        </div>
                        <div className="rounded-2xl bg-black/25 p-4 border border-white/10 backdrop-blur-md">
                            <span className="text-[11px] font-bold text-white/60 uppercase tracking-wider block">Rata-Rata Waktu Layanan</span>
                            <span className="text-3xl font-black font-mono text-teal-300 mt-1 block">8.5</span>
                            <span className="text-[10px] text-teal-300 font-bold block mt-0.5">Menit / Pasien</span>
                        </div>
                    </div>

                    {/* Tabel Antrean Triase Pasien Real-Time */}
                    <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)]">
                        <div className="flex flex-wrap items-center justify-between gap-3 mb-5">
                            <div>
                                <h3 className="text-base font-black text-white flex items-center gap-2">
                                    <Users className="size-4 text-emerald-400" />
                                    <span>Antrean & Rekam Triase Pasien Hari Ini</span>
                                </h3>
                                <p className="text-xs text-white/60">Data sinkron otomatis dari form skrining dan reservasi WA CRM</p>
                            </div>

                            <div className="flex flex-wrap items-center gap-2">
                                <div className="relative">
                                    <Search className="size-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-white/40" />
                                    <input
                                        type="text"
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                        placeholder="Cari nomor antrean / nama..."
                                        className="rounded-full bg-black/30 border border-white/20 pl-8 pr-4 py-1.5 text-xs text-white placeholder:text-white/40 focus:outline-none focus:border-emerald-400"
                                    />
                                </div>

                                <div className="flex items-center gap-1 bg-black/30 p-1 rounded-full border border-white/15 text-[11px] font-bold">
                                    {['Semua', 'Civitas UNUSA', 'BPJS Kesehatan', 'Pasien Umum'].map((cat) => (
                                        <button
                                            key={cat}
                                            type="button"
                                            onClick={() => setFilterCategory(cat)}
                                            className={`px-3 py-1 rounded-full transition-all cursor-pointer ${
                                                filterCategory === cat
                                                    ? 'bg-white text-slate-900 shadow-sm'
                                                    : 'text-white/70 hover:text-white'
                                            }`}
                                        >
                                            {cat}
                                        </button>
                                    ))}
                                </div>
                            </div>
                        </div>

                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr className="border-b border-white/15 text-white/60 uppercase tracking-wider font-mono text-[10px]">
                                        <th className="py-3 px-4 font-bold">No. Antrean</th>
                                        <th className="py-3 px-4 font-bold">Data Pasien & NIK</th>
                                        <th className="py-3 px-4 font-bold">Kategori</th>
                                        <th className="py-3 px-4 font-bold">Status Triase</th>
                                        <th className="py-3 px-4 font-bold">Ringkasan Keluhan</th>
                                        <th className="py-3 px-4 font-bold">Status</th>
                                        <th className="py-3 px-4 font-bold text-center">Panggilan</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-white/10">
                                    {filteredQueues.map((item) => (
                                        <tr key={item.id} className="hover:bg-white/[0.04] transition-colors">
                                            <td className="py-3.5 px-4 font-mono font-black text-sm text-emerald-400">
                                                {item.id}
                                            </td>
                                            <td className="py-3.5 px-4">
                                                <strong className="block text-white font-extrabold">{item.name}</strong>
                                                <span className="font-mono text-[10px] text-white/50">NIK: {item.nik}</span>
                                            </td>
                                            <td className="py-3.5 px-4 font-medium text-white/80">
                                                {item.category}
                                            </td>
                                            <td className="py-3.5 px-4">
                                                <span className={`inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border ${
                                                    item.triage === 'danger'
                                                        ? 'bg-rose-500/20 text-rose-300 border-rose-400/40'
                                                        : 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40'
                                                }`}>
                                                    {item.triage === 'danger' ? <AlertTriangle className="size-3" /> : <CheckCircle2 className="size-3" />}
                                                    <span>{item.triageLabel}</span>
                                                </span>
                                            </td>
                                            <td className="py-3.5 px-4 text-white/70 max-w-[220px] truncate" title={item.complaint}>
                                                {item.complaint}
                                            </td>
                                            <td className="py-3.5 px-4">
                                                <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${
                                                    item.status === 'Selesai'
                                                        ? 'bg-slate-700 text-white/60'
                                                        : item.status === 'Diperiksa'
                                                        ? 'bg-amber-400/20 text-amber-300 border border-amber-400/30'
                                                        : 'bg-teal-400/20 text-teal-300 border border-teal-400/30'
                                                }`}>
                                                    {item.status}
                                                </span>
                                            </td>
                                            <td className="py-3.5 px-4 text-center">
                                                <button
                                                    type="button"
                                                    onClick={() => handleCallNext(item)}
                                                    className="px-3 py-1.5 rounded-full text-[11px] font-black bg-white hover:bg-slate-100 text-slate-950 transition-all cursor-pointer shadow-sm active:scale-95 inline-flex items-center gap-1"
                                                >
                                                    <Phone className="size-3" />
                                                    <span>Panggil</span>
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}

            {/* TAB CALENDAR: JADWAL PRAKTIK DOKTER */}
            {activeTab === 'calendar' && (
                <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35)] space-y-4">
                    <h3 className="text-base font-black text-white flex items-center gap-2">
                        <Calendar className="size-4 text-emerald-400" />
                        <span>Jadwal Mingguan Dokter Jaga (dr. David Sajid Muhammad)</span>
                    </h3>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                        <div className="p-4 rounded-2xl bg-black/30 border border-white/10">
                            <span className="font-bold text-white text-sm block">Senin – Kamis</span>
                            <span className="font-mono font-black text-emerald-300 block mt-1">07:00 – 16:00 WIB</span>
                            <p className="text-white/60 mt-1">Poli Umum & Bedah Minor · Kuota 40 Pasien</p>
                        </div>
                        <div className="p-4 rounded-2xl bg-black/30 border border-white/10">
                            <span className="font-bold text-white text-sm block">Jumat</span>
                            <span className="font-mono font-black text-emerald-300 block mt-1">07:00 – 16:00 WIB</span>
                            <p className="text-white/60 mt-1">Istirahat Shalat Jumat 11.30 – 13.00 WIB</p>
                        </div>
                        <div className="p-4 rounded-2xl bg-black/30 border border-white/10">
                            <span className="font-bold text-white text-sm block">Sabtu</span>
                            <span className="font-mono font-black text-amber-300 block mt-1">08:00 – 13:00 WIB</span>
                            <p className="text-white/60 mt-1">Pelayanan Primer & Tindakan Cito</p>
                        </div>
                    </div>
                </div>
            )}

            {/* TAB REPORTS: EKSPOR LAPORAN REKAP DATA & TRIASE */}
            {activeTab === 'reports' && (
                <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35)] space-y-4">
                    <h3 className="text-base font-black text-white flex items-center gap-2">
                        <FileSpreadsheet className="size-4 text-emerald-400" />
                        <span>Ekspor Laporan Rekap Data & Analisis Medis (UC-13)</span>
                    </h3>
                    <p className="text-xs text-white/70">
                        Unduh data rekap kunjungan pasien dan hasil skrining untuk audit berkala faskes BPJS.
                    </p>
                    <div className="flex flex-wrap gap-3 pt-2">
                        <button
                            type="button"
                            onClick={handleExportCSV}
                            className="px-5 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-xs inline-flex items-center gap-2 shadow-lg"
                        >
                            <Download className="size-4" />
                            <span>Unduh Format CSV / Excel</span>
                        </button>
                        <button
                            type="button"
                            onClick={handlePrintReport}
                            className="px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-xs inline-flex items-center gap-2 border border-white/20"
                        >
                            <Printer className="size-4" />
                            <span>Cetak PDF Laporan Harian</span>
                        </button>
                    </div>
                </div>
            )}

            {/* TAB SETTINGS: PENGATURAN POLI DOKTER */}
            {activeTab === 'settings' && (
                <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35)] space-y-4 text-xs">
                    <h3 className="text-base font-black text-white flex items-center gap-2">
                        <Settings className="size-4 text-teal-400" />
                        <span>Pengaturan Poli Klinis & Notifikasi Dokter</span>
                    </h3>
                    <div className="p-4 rounded-2xl bg-black/30 border border-white/10 space-y-2">
                        <span className="font-bold text-white block">Status Notifikasi Panggilan WhatsApp:</span>
                        <p className="text-white/60">Aktifkan pengiriman otomatis pesan WhatsApp ke nomor pasien saat antrean dipanggil.</p>
                        <input type="checkbox" defaultChecked className="size-4 accent-emerald-500 cursor-pointer" />
                    </div>
                </div>
            )}

        </div>
    );
}
