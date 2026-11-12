import React, { useState } from 'react';
import { 
    Stethoscope, 
    MessageSquare, 
    Calendar, 
    Clock, 
    Send, 
    Bot, 
    User, 
    AlertTriangle, 
    CheckCircle2, 
    Phone, 
    Sparkles, 
    ArrowRight, 
    Star, 
    Activity, 
    Heart, 
    Flame, 
    Droplet, 
    Scale, 
    ShieldCheck, 
    MapPin, 
    Info, 
    ChevronRight,
    HelpCircle,
    X,
    FileText,
    Bell,
    Lock,
    Globe,
    Moon,
    Sun,
    ExternalLink,
    AlertCircle,
    Printer,
    Share2,
    RefreshCw,
    ThumbsUp,
    Copy,
    Mic,
    Paperclip,
    QrCode,
    CreditCard,
    IdCard,
    Building2,
    Check,
    Plus
} from 'lucide-react';

// ========================================================
// MASKOT 3D ROBOT MEDIS DOKTER "NUSA" (PENGGANTI BOLA BIRU)
// PERSIS SEPERTI ROBOT DOKTER DI GAMBAR REFERENSI USER (LAYAR 1)
// ========================================================
function DoctorRobot3D({ className = "size-36" }) {
    return (
        <div className={`relative flex items-center justify-center select-none ${className}`}>
            {/* Pendaran Cahaya Hijau-Toska di Belakang Robot */}
            <div className="absolute inset-0 rounded-full bg-gradient-to-tr from-emerald-500/25 via-teal-400/20 to-cyan-500/25 blur-2xl animate-pulse" />
            
            {/* Karakter Robot 3D Berjas Dokter & Berstetoskop */}
            <svg viewBox="0 0 200 240" fill="none" xmlns="http://www.w3.org/2000/svg" className="w-full h-full drop-shadow-[0_15px_30px_rgba(0,0,0,0.55)] transition-transform duration-500 hover:scale-105">
                {/* Antena Robot dengan Lampu LED Berkedip */}
                <line x1="100" y1="36" x2="100" y2="16" stroke="#94a3b8" strokeWidth="4" strokeLinecap="round" />
                <circle cx="100" cy="14" r="7" fill="#10b981" className="animate-ping origin-center" opacity="0.6" />
                <circle cx="100" cy="14" r="6" fill="#34d399" />
                <circle cx="98" cy="12" r="2" fill="#ffffff" />

                {/* Headlamp / Topi Dokter dengan Palang Medis Hijau */}
                <ellipse cx="100" cy="42" rx="28" ry="10" fill="#0f172a" stroke="#334155" strokeWidth="2" />
                <circle cx="100" cy="42" r="8" fill="#10b981" />
                <path d="M100 37V47M95 42H105" stroke="#ffffff" strokeWidth="2.5" strokeLinecap="round" />

                {/* Gradasi 3D untuk Kepala, Visor & Badan */}
                <defs>
                    <radialGradient id="docHeadGrad" cx="35%" cy="30%" r="65%">
                        <stop offset="0%" stopColor="#ffffff" />
                        <stop offset="50%" stopColor="#f1f5f9" />
                        <stop offset="85%" stopColor="#cbd5e1" />
                        <stop offset="100%" stopColor="#94a3b8" />
                    </radialGradient>
                    <linearGradient id="docVisorGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stopColor="#090d16" />
                        <stop offset="100%" stopColor="#0f172a" />
                    </linearGradient>
                    <linearGradient id="docCoatGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stopColor="#ffffff" />
                        <stop offset="65%" stopColor="#f8fafc" />
                        <stop offset="100%" stopColor="#e2e8f0" />
                    </linearGradient>
                </defs>

                {/* Ear Cups Robot (Toska) */}
                <rect x="36" y="58" width="10" height="26" rx="5" fill="#059669" />
                <rect x="154" y="58" width="10" height="26" rx="5" fill="#059669" />

                {/* Kepala Putih Glossy */}
                <rect x="42" y="38" width="116" height="74" rx="36" fill="url(#docHeadGrad)" stroke="#e2e8f0" strokeWidth="2" />
                
                {/* Visor Layar Gelap Melengkung */}
                <rect x="52" y="48" width="96" height="54" rx="24" fill="url(#docVisorGrad)" stroke="#1e293b" strokeWidth="2" />
                
                {/* Mata Digital Cyan Bersinar Ramah (^ ^) */}
                <path d="M68 76 C 72 68, 80 68, 84 76" stroke="#38bdf8" strokeWidth="5" strokeLinecap="round" className="animate-pulse" />
                <path d="M116 76 C 120 68, 128 68, 132 76" stroke="#38bdf8" strokeWidth="5" strokeLinecap="round" className="animate-pulse" />
                
                {/* Pipi Merona Halus */}
                <circle cx="68" cy="85" r="4" fill="#06b6d4" opacity="0.45" />
                <circle cx="132" cy="85" r="4" fill="#06b6d4" opacity="0.45" />

                {/* Leher Robot */}
                <rect x="88" y="110" width="24" height="12" rx="4" fill="#64748b" />
                
                {/* Selang Stetoskop Hijau Mengalung di Leher */}
                <path d="M64 126 C 64 165, 88 178, 100 178 C 112 178, 136 165, 136 126" stroke="#10b981" strokeWidth="6" strokeLinecap="round" fill="none" />
                {/* Bagian Dada Stetoskop (Chest Piece Perak) */}
                <circle cx="100" cy="182" r="9" fill="#94a3b8" stroke="#f8fafc" strokeWidth="2.5" />
                <circle cx="100" cy="182" r="4" fill="#059669" />

                {/* Jas Dokter Putih */}
                <path d="M54 122 C 54 122, 70 120, 100 120 C 130 120, 146 122, 146 122 L 152 205 C 152 215, 140 220, 100 220 C 60 220, 48 215, 48 205 Z" fill="url(#docCoatGrad)" stroke="#cbd5e1" strokeWidth="2" />
                
                {/* Kerah Jas Dokter */}
                <path d="M78 122 L 94 154 L 82 154 Z" fill="#e2e8f0" stroke="#94a3b8" strokeWidth="1" />
                <path d="M122 122 L 106 154 L 118 154 Z" fill="#e2e8f0" stroke="#94a3b8" strokeWidth="1" />
                <line x1="100" y1="154" x2="100" y2="216" stroke="#cbd5e1" strokeWidth="2" strokeDasharray="3 3" />

                {/* Saku Dada Jas Dokter dengan Logo Palang Medis */}
                <rect x="62" y="158" width="18" height="18" rx="3" fill="#ffffff" stroke="#cbd5e1" strokeWidth="1" />
                <path d="M71 163V171M67 167H75" stroke="#10b981" strokeWidth="2" strokeLinecap="round" />

                {/* Tangan Kiri Melambai Menyapa Pasien (Waving Hand) */}
                <g className="origin-[150px_130px]">
                    <path d="M144 130 C 160 125, 172 105, 175 92" stroke="#ffffff" strokeWidth="12" strokeLinecap="round" />
                    <circle cx="177" cy="88" r="9" fill="#ffffff" stroke="#cbd5e1" strokeWidth="1.5" />
                    <path d="M172 84 C 172 80, 176 78, 179 80" stroke="#cbd5e1" strokeWidth="3" strokeLinecap="round" />
                </g>

                {/* Tangan Kanan di Samping */}
                <path d="M56 130 C 44 140, 38 165, 40 178" stroke="#ffffff" strokeWidth="12" strokeLinecap="round" />
                <circle cx="41" cy="182" r="8" fill="#ffffff" stroke="#cbd5e1" strokeWidth="1.5" />
            </svg>
        </div>
    );
}

// Mini Avatar Robot Dokter untuk Chat Bubble & Header
function MiniDoctorRobotAvatar({ className = "size-8" }) {
    return (
        <div className={`rounded-full bg-slate-900 border border-emerald-400/50 p-0.5 shadow-md shrink-0 flex items-center justify-center ${className}`}>
            <svg viewBox="0 0 200 220" fill="none" className="w-full h-full">
                <circle cx="100" cy="14" r="8" fill="#10b981" />
                <rect x="42" y="38" width="116" height="74" rx="36" fill="#f8fafc" />
                <rect x="52" y="48" width="96" height="54" rx="24" fill="#0f172a" />
                <path d="M68 76 C 72 68, 80 68, 84 76" stroke="#38bdf8" strokeWidth="8" strokeLinecap="round" />
                <path d="M116 76 C 120 68, 128 68, 132 76" stroke="#38bdf8" strokeWidth="8" strokeLinecap="round" />
                <path d="M64 126 C 64 165, 88 178, 100 178 C 112 178, 136 165, 136 126" stroke="#10b981" strokeWidth="8" strokeLinecap="round" fill="none" />
                <circle cx="100" cy="180" r="10" fill="#94a3b8" />
            </svg>
        </div>
    );
}

export default function PatientDashboard({ currentUser, activeTab = 'home', onTabChange }) {
    // ----------------------------------------------------
    // STATE 1: POP-UP MODAL SKRINING KESEHATAN (DIALOG MELAYANG)
    // ----------------------------------------------------
    const [showScreeningModal, setShowScreeningModal] = useState(false);
    const [screeningName, setScreeningName] = useState(currentUser?.name || 'Pasien Sivitas UNUSA');
    const [selectedSymptom, setSelectedSymptom] = useState('Demam / Flu / Batuk');
    const [complaintDetail, setComplaintDetail] = useState('');
    const [screeningDone, setScreeningDone] = useState(false);

    // Kategori Gejala "Apa yang Dirasakan"
    const symptomsList = [
        { id: 'flu', label: 'Demam / Flu / Batuk', level: 'safe' },
        { id: 'chest', label: 'Nyeri Dada / Sesak Napas Akut', level: 'danger' },
        { id: 'head', label: 'Pusing Hebat / Migrain', level: 'safe' },
        { id: 'stomach', label: 'Nyeri Lambung / Mual / Diare', level: 'safe' },
        { id: 'wound', label: 'Rawat Luka / Jahit / Bedah Minor', level: 'safe' },
        { id: 'allergy', label: 'Alergi / Gatal / Ruam Kulit', level: 'safe' },
        { id: 'other', label: 'Keluhan Lainnya', level: 'safe' },
    ];

    // Deteksi Otomatis Risiko Triase
    const isEmergency = selectedSymptom === 'Nyeri Dada / Sesak Napas Akut' || 
                        complaintDetail.toLowerCase().includes('sesak berat') || 
                        complaintDetail.toLowerCase().includes('pingsan') ||
                        complaintDetail.toLowerCase().includes('jantung');

    // Riwayat Skrining Mandiri Pasien (Dinamis & Terarsip)
    const [screeningHistory, setScreeningHistory] = useState([
        {
            id: 'SCR-20261111-01',
            date: '11 Nov 2026 · 08:30 WIB',
            name: currentUser?.name || 'Pasien Sivitas UNUSA',
            symptom: 'Demam / Flu / Batuk',
            detail: 'Demam ringan sejak kemarin malam disertai batuk berdahak dan hidung tersumbat.',
            status: 'safe',
            statusLabel: '🟢 Rawat Jalan Primer Aman',
            recommendation: 'Konsultasi Poli Umum dr. David Sajid Muhammad & resep obat simtomatik.'
        },
        {
            id: 'SCR-20261028-02',
            date: '28 Okt 2026 · 10:15 WIB',
            name: currentUser?.name || 'Pasien Sivitas UNUSA',
            symptom: 'Rawat Luka / Jahit / Bedah Minor',
            detail: 'Luka lecet di lutut pasca kegiatan olahraga kampus, membutuhkan pembersihan steril.',
            status: 'safe',
            statusLabel: '🟢 Tindakan Bedah Minor Ringan',
            recommendation: 'Pembersihan antiseptik modern dan balutan steril di poli tindakan.'
        }
    ]);

    const [historyFilter, setHistoryFilter] = useState('all');

    // Format Pesan WhatsApp Otomatis
    const generateWaMessage = (symptom = selectedSymptom, detail = complaintDetail, emergency = isEmergency) => {
        const timeNow = new Date().toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' });
        const categoryUser = currentUser?.category || 'Civitas Akademika UNUSA';
        const triageStatus = emergency ? '🔴 BUTUH PERHATIAN KHUSUS / IGD' : '🟢 RAWAT JALAN KLINIK PRIMER';

        return `Halo Admin & Dokter Klinik Pratama UNUSA, saya ingin melakukan konsultasi kesehatan:\n\n*DATA PASIEN & HASIL SKRINING*\n• Nama Lengkap: ${screeningName}\n• Kategori: ${categoryUser}\n• Gejala yang Dirasakan: ${symptom}\n• Deskripsi Keluhan: ${detail || 'Belum diisi rinci'}\n\n*KESIMPULAN SKRINING KLINIK:*\n• Status Triase: ${triageStatus}\n• Waktu Skrining: ${timeNow} WIB\n\nMohon arahan dan jadwal konsultasi lebih lanjut. Terima kasih.`;
    };

    // ----------------------------------------------------
    // STATE 2: POP-UP MODAL ULASAN & RATING PASCA-KONSULTASI
    // SESUAI REQUEST USER POIN 5: BUKAN MENU PATEN, TAPI MUNCUL SETELAH SKRINING
    // ----------------------------------------------------
    const [showReviewModal, setShowReviewModal] = useState(false);
    const [ratingStars, setRatingStars] = useState(5);
    const [reviewCategory, setReviewCategory] = useState('Pelayanan Dokter Jaga');
    const [reviewText, setReviewText] = useState('');
    const [reviewSubmitted, setReviewSubmitted] = useState(false);

    const handleSendScreeningToWa = (e) => {
        e.preventDefault();
        setScreeningDone(true);
        
        const newHistoryItem = {
            id: `SCR-${Date.now().toString().slice(-6)}`,
            date: new Date().toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) + ' WIB',
            name: screeningName,
            symptom: selectedSymptom,
            detail: complaintDetail || 'Pemeriksaan rutin mandiri',
            status: isEmergency ? 'danger' : 'safe',
            statusLabel: isEmergency ? '🔴 Indikasi Perhatian Khusus / IGD' : '🟢 Rawat Jalan Primer Aman',
            recommendation: isEmergency 
                ? 'Segera menuju IGD RSI Jemursari atau hubungi hotline 119.' 
                : 'Konsultasi poli umum dr. David Sajid Muhammad di Tower Kampus A.'
        };
        setScreeningHistory(prev => [newHistoryItem, ...prev]);

        const encodedText = encodeURIComponent(generateWaMessage());
        const waUrl = `https://wa.me/6282141190600?text=${encodedText}`;
        window.open(waUrl, '_blank');
        setShowScreeningModal(false);
        
        // Munculkan Pop-up Rating & Ulasan Pasca-Skrining secara halus
        setTimeout(() => {
            setShowReviewModal(true);
        }, 1000);
    };

    const handleReviewSubmit = (e) => {
        e.preventDefault();
        setReviewSubmitted(true);
        setTimeout(() => {
            setReviewSubmitted(false);
            setShowReviewModal(false);
            setReviewText('');
        }, 2200);
    };

    // ----------------------------------------------------
    // STATE 3: CHATBOT AI "NUSA" (ROBOT DOKTER MEDIS)
    // ----------------------------------------------------
    const [chatMessages, setChatMessages] = useState([
        {
            id: 1,
            sender: 'bot',
            text: `Halo ${currentUser?.name || 'Sdr/i'}! Saya **Nusa**, Robot Asisten Dokter Resmi Klinik Pratama UNUSA.\n\nSaya siap membantu memberikan informasi seputar **jadwal dokter, 8 layanan medis primer, lab instan 5 menit, syarat BPJS (0217B166), dan tarif subsidi sivitas**. Ada yang bisa saya bantu?`,
            time: '08:00'
        }
    ]);
    const [inputChat, setInputChat] = useState('');
    const [botTyping, setBotTyping] = useState(false);
    const [copiedIndex, setCopiedIndex] = useState(null);

    // Knowledge Base Terarah Klinik UNUSA (Guardrail Ketat)
    const handleBotReply = (userQuestion) => {
        const q = userQuestion.toLowerCase();
        let reply = '';
        let isMedicalOrOffTopic = false;

        if (q.includes('jadwal') || q.includes('dokter') || q.includes('david') || q.includes('buka') || q.includes('jam')) {
            reply = `🩺 **Jadwal Pelayanan & Dokter Jaga:**\n\n• **dr. David Sajid Muhammad** (Penanggung Jawab Klinis)\n• **Senin – Jumat:** 07.00 – 16.00 WIB\n• **Sabtu:** 08.00 – 13.00 WIB\n• **Minggu / Libur Nasional:** On-Call Siaga Medis\n\nLokasi: Gedung Tower Kampus A UNUSA, Jl. SMEA No. 60, Wonokromo, Surabaya.`;
        } else if (q.includes('bpjs') || q.includes('faskes') || q.includes('rujukan') || q.includes('0217b166')) {
            reply = `📋 **Pelayanan BPJS Kesehatan:**\n\n• **Kode FKTP:** \`0217B166\` (Klinik Pratama UNUSA)\n• **Syarat Berobat:** Tunjukkan KTP atau KIS Digital di aplikasi Mobile JKN.\n• **Rujukan Berjenjang:** Dokter kami dapat menerbitkan rujukan ke RS mitra (RSI Jemursari & RSI A. Yani Surabaya) jika memerlukan spesialisasi lanjutan.`;
        } else if (q.includes('lab') || q.includes('darah') || q.includes('gda') || q.includes('kolesterol') || q.includes('asam urat')) {
            reply = `🩸 **Paket Laboratorium Instan (Hasil 5 Menit):**\n\n• **Glukosa Darah Acak (GDA):** Rp 15.000 (Subsidi Sivitas: Rp 12.000)\n• **Asam Urat:** Rp 20.000\n• **Kolesterol Total:** Rp 25.000\n• **Paket All-in-One (3 Parameter):** Rp 50.000 sudah termasuk interpretasi dokter.`;
        } else if (q.includes('bedah') || q.includes('luka') || q.includes('kuku') || q.includes('jahit')) {
            reply = `🩹 **Tindakan Bedah Minor Medis Steril:**\n\nMeliputi: Ekstraksi kuku rusak/cantengan, eksisi mata ikan/clavus, penjahitan luka robek terbuka (hecting), dan perawatan luka bakar/diabetes dengan teknik steril modern.`;
        } else if (q.includes('tarif') || q.includes('biaya') || q.includes('mahasiswa') || q.includes('subsidi') || q.includes('harga')) {
            reply = `💰 **Ketentuan Tarif & Subsidi Sivitas:**\n\nMahasiswa, Dosen, dan Karyawan UNUSA mendapatkan **subsidi 20% - 35%** dengan menunjukkan KTM/NIDN aktif. Peserta BPJS FKTP UNUSA bebas biaya layanan primer.`;
        } else if (q.includes('obat') && (q.includes('resep') || q.includes('sakit') || q.includes('minum'))) {
            isMedicalOrOffTopic = true;
            reply = `⚠️ **Pemberitahuan Etis Medis:**\n\nSebagai robot asisten klinik, saya tidak berwenang memberikan diagnosis mandiri atau meresepkan obat tanpa pemeriksaan langsung oleh dokter.\n\nSilakan klik tombol di bawah untuk terhubung langsung dengan **dr. David Sajid Muhammad** via WhatsApp.`;
        } else {
            isMedicalOrOffTopic = true;
            reply = `Mohon maaf, saya adalah Asisten Virtual Khusus Informasi **Klinik Pratama UNUSA**.\n\nSaya hanya dapat menjawab seputar layanan klinik, jadwal praktik, fasilitas laboratorium, kepesertaan BPJS, dan tarif berobat.\n\nUntuk keluhan medis spesifik, silakan terhubung langsung dengan dokter kami via WhatsApp.`;
        }

        setTimeout(() => {
            setBotTyping(false);
            setChatMessages(prev => [
                ...prev,
                {
                    id: Date.now(),
                    sender: 'bot',
                    text: reply,
                    time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                    isActionRequired: isMedicalOrOffTopic
                }
            ]);
        }, 500);
    };

    const handleSendChat = (e) => {
        e.preventDefault();
        if (!inputChat.trim()) return;

        const userMsg = {
            id: Date.now(),
            sender: 'user',
            text: inputChat,
            time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
        };

        setChatMessages(prev => [...prev, userMsg]);
        const q = inputChat;
        setInputChat('');
        setBotTyping(true);
        handleBotReply(q);
    };

    const handleCopyText = (text, idx) => {
        navigator.clipboard?.writeText(text);
        setCopiedIndex(idx);
        setTimeout(() => setCopiedIndex(null), 2000);
    };

    const filteredHistory = screeningHistory.filter(item => {
        if (historyFilter === 'all') return true;
        return item.status === historyFilter;
    });

    return (
        <div className="space-y-6 pb-6">

            {/* ========================================================
                POP-UP MODAL 1: SKRINING KESEHATAN MANDIRI (AWAL SESI)
                ======================================================== */}
            {showScreeningModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-md animate-in fade-in duration-200">
                    <div className="relative w-full max-w-lg rounded-[28px] bg-[#0c1813]/95 border border-white/20 p-6 sm:p-7 shadow-[0_25px_60px_rgba(0,0,0,0.7)] text-white max-h-[90vh] overflow-y-auto">
                        
                        <button
                            type="button"
                            onClick={() => setShowScreeningModal(false)}
                            className="absolute top-5 right-5 size-8 rounded-full bg-white/10 hover:bg-white/20 text-white/70 hover:text-white flex items-center justify-center cursor-pointer transition-colors"
                        >
                            <X className="size-4" />
                        </button>

                        <div className="flex items-center gap-3 mb-4">
                            <div className="size-11 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-400/40 flex items-center justify-center shrink-0 shadow-lg">
                                <Stethoscope className="size-5" />
                            </div>
                            <div>
                                <div className="flex items-center gap-2">
                                    <h3 className="text-base sm:text-lg font-black text-white">
                                        Skrining Kesehatan Mandiri
                                    </h3>
                                    <span className="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                        Pop-Up Triase
                                    </span>
                                </div>
                                <p className="text-xs text-white/60">
                                    Hasil skrining otomatis terisi ke WhatsApp klinik tanpa input berulang
                                </p>
                            </div>
                        </div>

                        <form onSubmit={handleSendScreeningToWa} className="space-y-4 text-xs">
                            <div>
                                <label className="block font-bold text-white/85 mb-1">
                                    1. Nama Lengkap Pasien:
                                </label>
                                <input
                                    type="text"
                                    value={screeningName}
                                    onChange={(e) => setScreeningName(e.target.value)}
                                    placeholder="Nama Anda sesuai identitas KTP"
                                    className="w-full rounded-2xl bg-black/40 focus:bg-black/60 border border-white/20 focus:border-emerald-400 px-4 py-2.5 text-xs sm:text-sm text-white placeholder:text-white/40 focus:outline-none transition-all"
                                    required
                                />
                            </div>

                            <div>
                                <label className="block font-bold text-white/85 mb-1.5">
                                    2. Apa yang Sedang Dirasakan? (Pilih Gejala Utama):
                                </label>
                                <div className="flex flex-wrap gap-1.5">
                                    {symptomsList.map((item) => (
                                        <button
                                            key={item.id}
                                            type="button"
                                            onClick={() => setSelectedSymptom(item.label)}
                                            className={`px-3 py-1.5 rounded-full text-[11px] font-bold transition-all cursor-pointer ${
                                                selectedSymptom === item.label
                                                    ? item.level === 'danger'
                                                        ? 'bg-rose-500 text-white shadow-md'
                                                        : 'bg-emerald-500 text-slate-950 font-black shadow-md'
                                                    : 'bg-white/[0.06] hover:bg-white/[0.14] text-white/80 border border-white/15'
                                            }`}
                                        >
                                            {item.label}
                                        </button>
                                    ))}
                                </div>
                            </div>

                            <div>
                                <label className="block font-bold text-white/85 mb-1">
                                    3. Tolong Deskripsikan Keluhan yang Anda Hadapi:
                                </label>
                                <textarea
                                    rows={3}
                                    value={complaintDetail}
                                    onChange={(e) => setComplaintDetail(e.target.value)}
                                    placeholder="Jelaskan berapa lama dirasakan, pemicu, atau riwayat obat..."
                                    className="w-full rounded-2xl bg-black/40 focus:bg-black/60 border border-white/20 focus:border-emerald-400 p-3 text-xs sm:text-sm text-white placeholder:text-white/40 focus:outline-none transition-all"
                                    required
                                />
                            </div>

                            <div className={`rounded-2xl p-3 border transition-all ${
                                isEmergency 
                                    ? 'bg-rose-500/20 border-rose-500/50 text-rose-100' 
                                    : 'bg-emerald-500/15 border-emerald-400/30 text-emerald-100'
                            }`}>
                                <div className="flex items-start gap-2.5">
                                    {isEmergency ? (
                                        <AlertTriangle className="size-4 text-rose-300 shrink-0 mt-0.5" />
                                    ) : (
                                        <CheckCircle2 className="size-4 text-emerald-300 shrink-0 mt-0.5" />
                                    )}
                                    <div>
                                        <strong className="block font-black text-xs">
                                            {isEmergency ? 'Indikasi Perhatian Khusus / Gawat Darurat' : 'Indikasi Rawat Jalan Primer Aman'}
                                        </strong>
                                        <p className="mt-0.5 text-white/70 text-[11px] leading-relaxed">
                                            {isEmergency 
                                                ? 'Keluhan Anda memiliki indikasi darurat. Disarankan langsung menuju IGD terdekat (RSI Jemursari) atau hubungi hotline.' 
                                                : 'Keluhan dapat ditangani dokter kami di poli rawat jalan Klinik Pratama UNUSA. Tekan tombol di bawah untuk kirim ke WA.'}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div className="flex flex-col gap-2 pt-2">
                                <button
                                    type="submit"
                                    className={`w-full rounded-full py-3 px-5 text-xs sm:text-sm font-black flex items-center justify-center gap-2 shadow-xl transition-all cursor-pointer active:scale-[0.98] ${
                                        isEmergency
                                            ? 'bg-rose-500 hover:bg-rose-600 text-white'
                                            : 'bg-gradient-to-r from-emerald-500 to-teal-400 hover:from-emerald-600 hover:to-teal-500 text-slate-950 font-black'
                                    }`}
                                >
                                    <Phone className="size-4" />
                                    <span>Kirim Hasil ke WhatsApp Klinik (+62 821-4119-0600)</span>
                                </button>
                                
                                <button
                                    type="button"
                                    onClick={() => setShowScreeningModal(false)}
                                    className="w-full py-2 text-center text-xs text-white/60 hover:text-white cursor-pointer transition-colors"
                                >
                                    Tutup & Lanjutkan ke Dashboard
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* ========================================================
                POP-UP MODAL 2: ULASAN & RATING PASCA-KONSULTASI
                (SESUAI REQUEST POIN 5: MUNCUL SETELAH KONSULTASI / SKRINING)
                ======================================================== */}
            {showReviewModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-md animate-in fade-in duration-200">
                    <div className="relative w-full max-w-md rounded-[28px] bg-[#0c1813]/95 border border-emerald-400/30 p-6 sm:p-7 shadow-[0_25px_60px_rgba(0,0,0,0.7)] text-white">
                        
                        <button
                            type="button"
                            onClick={() => setShowReviewModal(false)}
                            className="absolute top-5 right-5 size-8 rounded-full bg-white/10 hover:bg-white/20 text-white/70 hover:text-white flex items-center justify-center cursor-pointer transition-colors"
                        >
                            <X className="size-4" />
                        </button>

                        <div className="flex items-center gap-3 mb-4">
                            <div className="size-11 rounded-2xl bg-amber-500/20 text-amber-300 border border-amber-400/40 flex items-center justify-center shrink-0 shadow-lg">
                                <Star className="size-5 fill-amber-300" />
                            </div>
                            <div>
                                <h3 className="text-base font-black text-white">
                                    Ulasan Pelayanan Pasien
                                </h3>
                                <p className="text-xs text-white/60">
                                    Bagaimana kepuasan Anda berkonsultasi hari ini?
                                </p>
                            </div>
                        </div>

                        {reviewSubmitted ? (
                            <div className="p-5 rounded-2xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-100 text-center space-y-1 my-3">
                                <CheckCircle2 className="size-7 text-emerald-300 mx-auto mb-1.5" />
                                <strong className="block text-sm font-black">Terima kasih atas ulasan Anda!</strong>
                                <p className="text-xs text-white/70">Masukan Anda sangat berarti bagi peningkatan mutu faskes UNUSA.</p>
                            </div>
                        ) : (
                            <form onSubmit={handleReviewSubmit} className="space-y-4 text-xs">
                                {/* Bintang Rating */}
                                <div className="text-center py-2 bg-black/30 rounded-2xl border border-white/10">
                                    <span className="text-[11px] text-white/60 block mb-1.5">Pilih Tingkat Kepuasan:</span>
                                    <div className="flex items-center justify-center gap-2.5">
                                        {[1, 2, 3, 4, 5].map((star) => (
                                            <button
                                                key={star}
                                                type="button"
                                                onClick={() => setRatingStars(star)}
                                                className="cursor-pointer transition-transform hover:scale-125 p-1"
                                            >
                                                <Star className={`size-6 ${star <= ratingStars ? 'text-amber-400 fill-amber-400' : 'text-white/20'}`} />
                                            </button>
                                        ))}
                                    </div>
                                    <span className="text-xs font-bold text-amber-300 mt-1 block">
                                        {ratingStars === 5 ? 'Sangat Memuaskan ⭐⭐⭐⭐⭐' : ratingStars === 4 ? 'Memuaskan ⭐⭐⭐⭐' : 'Cukup Baik ⭐⭐⭐'}
                                    </span>
                                </div>

                                {/* Kategori Feedback */}
                                <div>
                                    <label className="block font-bold text-white/80 mb-1">Kategori Pelayanan:</label>
                                    <div className="flex flex-wrap gap-1.5">
                                        {['Pelayanan Dokter Jaga', 'Kecepatan Respon WA', 'Layanan Lab Instan', 'Kemudahan Sistem'].map((cat) => (
                                            <button
                                                key={cat}
                                                type="button"
                                                onClick={() => setReviewCategory(cat)}
                                                className={`px-3 py-1.5 rounded-full text-[11px] font-bold transition-all cursor-pointer ${
                                                    reviewCategory === cat
                                                        ? 'bg-emerald-500 text-slate-950 font-black shadow-md'
                                                        : 'bg-white/[0.06] text-white/75 hover:bg-white/[0.14] border border-white/10'
                                                }`}
                                            >
                                                {cat}
                                            </button>
                                        ))}
                                    </div>
                                </div>

                                {/* Textarea Masukan */}
                                <div>
                                    <label className="block font-bold text-white/80 mb-1">Pesan & Masukan Anda:</label>
                                    <textarea
                                        rows={3}
                                        value={reviewText}
                                        onChange={(e) => setReviewText(e.target.value)}
                                        placeholder="Dokternya ramah, penjelasan obat sangat jelas, pelayanan cepat..."
                                        className="w-full rounded-2xl bg-black/40 border border-white/20 focus:border-emerald-400 p-3 text-xs text-white placeholder:text-white/40 focus:outline-none"
                                        required
                                    />
                                </div>

                                <div className="flex items-center gap-2 pt-1">
                                    <button
                                        type="submit"
                                        className="flex-1 py-2.5 rounded-full bg-gradient-to-r from-emerald-500 to-teal-400 hover:from-emerald-600 hover:to-teal-500 text-slate-950 font-black text-xs shadow-lg transition-all cursor-pointer"
                                    >
                                        Kirim Ulasan Pasien
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setShowReviewModal(false)}
                                        className="px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-bold cursor-pointer"
                                    >
                                        Nanti Saja
                                    </button>
                                </div>
                            </form>
                        )}
                    </div>
                </div>
            )}

            {/* ========================================================
                KONTEN TAB 1: DASHBOARD UTAMA (IKON RUMAH)
                SESUAI REQUEST USER:
                1. KONTEN LEBAR & LEGA (MAX-W 1760px)
                2. HERO + STATUS DOKTER & METRIK VITAL DI ATAS
                3. KALENDER PELAYANAN BERSEBELAHAN DENGAN CHATBOT DI BAWAH
                4. CHATBOT MENGGUNAKAN ROBOT DOKTER 3D (BUKAN BOLA BIRU)
                5. ULASAN TIDAK MENU PATEN (DIJADIKAN POP-UP PASCA-KONSULTASI)
                ======================================================== */}
            {activeTab === 'home' && (
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    
                    {/* ========================================================
                        SISI KIRI & TENGAH: WORKSPACE UTAMA PASIEN
                        - Baris 1: Hero Card Pasien (Kiri) + Kalender Mini Faskes (Kanan Atas, sebelah kiri Chatbot!)
                        - Baris 2: Status Dokter Jaga & Metrik Kesehatan Vital Mandiri
                        - Baris 3: Jadwal Operasional Poli Lengkap & Lokasi Alamat Kampus A
                        ======================================================== */}
                    <div className="lg:col-span-7 xl:col-span-8 space-y-5">
                        
                        {/* BARIS 1: HERO CARD (KIRI) + KALENDER MINI (KANAN ATAS, SEBELAH KIRI CHATBOT) */}
                        <div className="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
                            
                            {/* HERO CARD PASIEN (xl:col-span-7) */}
                            <div className="xl:col-span-7 rounded-[26px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-5 sm:p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-col justify-between relative overflow-hidden">
                                <div className="pointer-events-none absolute -top-px left-10 right-10 h-px bg-gradient-to-r from-transparent via-emerald-400/60 to-transparent" />
                                
                                <div>
                                    <div className="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                                        <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                            <Sparkles className="size-3 text-emerald-400" />
                                            <span>Area Pasien Terpadu</span>
                                        </span>
                                        <span className="text-[11px] font-mono text-white/60">
                                            No. RM: UNUSA-829104
                                        </span>
                                    </div>

                                    <h2 className="text-xl sm:text-2xl font-black text-white tracking-tight">
                                        Selamat Datang, {currentUser?.name || 'Pasien Sivitas'}!
                                    </h2>
                                    <p className="mt-1 text-xs text-white/75 leading-relaxed">
                                        Klinik Pratama UNUSA siap melayani pemeriksaan rawat jalan primer, bedah minor steril, dan laboratorium instan 5 menit.
                                    </p>

                                    {/* Tombol Pemicu Pop-Up Skrining & WhatsApp */}
                                    <div className="mt-4 flex flex-wrap items-center gap-2.5">
                                        <button
                                            type="button"
                                            onClick={() => setShowScreeningModal(true)}
                                            className="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-black bg-gradient-to-r from-emerald-500 to-teal-400 hover:from-emerald-600 hover:to-teal-500 text-slate-950 shadow-lg cursor-pointer transition-transform hover:scale-105 active:scale-95"
                                        >
                                            <Stethoscope className="size-3.5" />
                                            <span>Mulai Skrining Mandiri (Pop-Up)</span>
                                        </button>

                                        <a
                                            href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20saya%20ingin%20tanya%20pendaftaran%20antrean"
                                            target="_blank"
                                            rel="noreferrer"
                                            className="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-full text-xs font-bold bg-white/[0.08] hover:bg-white/[0.18] text-white border border-white/20 transition-all cursor-pointer"
                                        >
                                            <Phone className="size-3.5 text-emerald-400" />
                                            <span>WhatsApp Faskes</span>
                                        </a>
                                    </div>
                                </div>

                                {/* Quick Metric Pills */}
                                <div className="mt-5 pt-4 border-t border-white/10 grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    <div className="rounded-xl bg-black/30 p-2 border border-white/10">
                                        <span className="text-[9px] font-bold text-white/50 uppercase tracking-wider block">BPJS</span>
                                        <span className="text-xs font-mono font-black text-emerald-300">0217B166</span>
                                    </div>
                                    <div className="rounded-xl bg-black/30 p-2 border border-white/10">
                                        <span className="text-[9px] font-bold text-white/50 uppercase tracking-wider block">Dokter Jaga</span>
                                        <span className="text-xs font-extrabold text-white truncate block">dr. David</span>
                                    </div>
                                    <div className="rounded-xl bg-black/30 p-2 border border-white/10">
                                        <span className="text-[9px] font-bold text-white/50 uppercase tracking-wider block">Layanan Lab</span>
                                        <span className="text-xs font-extrabold text-amber-300">Siap 5 Mnt</span>
                                    </div>
                                    <div className="rounded-xl bg-black/30 p-2 border border-white/10">
                                        <span className="text-[9px] font-bold text-white/50 uppercase tracking-wider block">Skrining</span>
                                        <span className="text-xs font-extrabold text-teal-300 truncate block">
                                            {screeningDone ? 'Selesai' : 'Siap Diisi'}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {/* KALENDER MINI FASKES (KECIL & KOMPAK, KANAN ATAS TEPAT DI SEBELAH KIRI CHATBOT) (xl:col-span-5) */}
                            <div className="xl:col-span-5 rounded-[26px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-4 sm:p-5 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-col justify-between">
                                <div>
                                    <div className="flex items-center justify-between pb-2 mb-2.5 border-b border-white/10">
                                        <div className="flex items-center gap-1.5">
                                            <Calendar className="size-4 text-emerald-400" />
                                            <h3 className="text-xs sm:text-sm font-black text-white">Kalender Pelayanan</h3>
                                        </div>
                                        <span className="text-[10px] font-mono font-bold text-emerald-300 px-2 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/30">
                                            {new Date().toLocaleDateString('id-ID', { month: 'short', year: 'numeric' })}
                                        </span>
                                    </div>

                                    {/* Grid Kalender Mini 31 Hari */}
                                    <div className="rounded-xl bg-black/35 p-2 sm:p-2.5 border border-white/10">
                                        <div className="grid grid-cols-7 gap-1 text-[10px] font-bold text-white/50 pb-1.5 border-b border-white/10 mb-1.5 text-center">
                                            <span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span><span className="text-rose-400">M</span>
                                        </div>
                                        <div className="grid grid-cols-7 gap-1 text-center font-mono">
                                            {[...Array(31)].map((_, idx) => {
                                                const day = idx + 1;
                                                const isToday = day === new Date().getDate();
                                                const isSunday = (day + 4) % 7 === 0;
                                                return (
                                                    <div
                                                        key={day}
                                                        className={`h-6 sm:h-7 rounded-lg flex items-center justify-center text-[10px] font-bold transition-all ${
                                                            isToday
                                                                ? 'bg-emerald-500 text-slate-950 font-black shadow-md scale-105 ring-1 ring-white/50'
                                                                : isSunday
                                                                ? 'text-rose-400 bg-rose-500/10 border border-rose-500/20'
                                                                : 'text-white/80 bg-white/[0.04] hover:bg-white/10 border border-white/5'
                                                        }`}
                                                        title={isToday ? 'Hari Ini - Buka 07:00-16:00' : isSunday ? 'Hari Minggu - On Call' : `Tanggal ${day}`}
                                                    >
                                                        {day}
                                                    </div>
                                                );
                                            })}
                                        </div>
                                    </div>
                                </div>

                                <div className="mt-2.5 pt-2 border-t border-white/10 flex items-center justify-between text-[10px] text-white/60">
                                    <span className="flex items-center gap-1.5 text-emerald-300 font-medium">
                                        <span className="size-1.5 rounded-full bg-emerald-400 animate-pulse" />
                                        <span>Buka Hari Ini: 07:00 – 16:00</span>
                                    </span>
                                    <span className="text-[9px] text-white/40">Poli Umum</span>
                                </div>
                            </div>

                        </div>

                        {/* BARIS 2: STATUS DOKTER JAGA & METRIK KESEHATAN VITAL */}
                        <div className="grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch">
                            
                            {/* STATUS DOKTER JAGA HARI INI (md:col-span-6) */}
                            <div className="md:col-span-6 rounded-[26px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-5 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-col justify-between">
                                <div>
                                    <div className="flex items-center justify-between mb-2">
                                        <h3 className="text-xs sm:text-sm font-black text-white flex items-center gap-2">
                                            <Clock className="size-4 text-emerald-400" />
                                            <span>Status Dokter Jaga Hari Ini</span>
                                        </h3>
                                        <span className="text-[9px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                            Praktik
                                        </span>
                                    </div>

                                    <div className="p-3 rounded-2xl bg-black/30 border border-white/10">
                                        <div className="flex items-center justify-between">
                                            <div>
                                                <strong className="block text-xs sm:text-sm font-black text-white">dr. David Sajid Muhammad</strong>
                                                <span className="text-[11px] text-emerald-300 font-semibold block mt-0.5">Penanggung Jawab Klinis</span>
                                                <span className="text-[10px] text-white/60 block mt-0.5">Poli Umum Tower Kampus A</span>
                                            </div>
                                            <div className="text-right">
                                                <span className="text-[10px] text-white/50 block">Jam Buka</span>
                                                <span className="font-mono text-xs font-bold text-white">07:00–16:00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div className="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between text-xs text-white/70">
                                    <span className="flex items-center gap-1.5">
                                        <span className="size-2 rounded-full bg-emerald-400 animate-pulse" />
                                        <span className="text-[11px] font-bold text-teal-300">Antrean: 3 Pasien Menunggu</span>
                                    </span>
                                    <span className="text-[10px] text-white/40">Rawat Jalan Primer</span>
                                </div>
                            </div>

                            {/* INDIKATOR METRIK KESEHATAN VITAL MANDIRI (md:col-span-6) */}
                            <div className="md:col-span-6 rounded-[26px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-5 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-col justify-between">
                                <div>
                                    <div className="flex items-center justify-between mb-2">
                                        <h3 className="text-xs sm:text-sm font-black text-white flex items-center gap-2">
                                            <Activity className="size-4 text-teal-400" />
                                            <span>Indikator Kesehatan Vital Mandiri</span>
                                        </h3>
                                        <span className="text-[9px] font-bold px-2 py-0.5 rounded-full bg-teal-500/20 text-teal-300 border border-teal-400/30">
                                            Tercatat
                                        </span>
                                    </div>

                                    <div className="grid grid-cols-3 gap-2">
                                        <div className="rounded-2xl bg-black/25 p-2.5 border border-white/10 text-center">
                                            <div className="flex items-center justify-center text-white/50 mb-0.5">
                                                <Droplet className="size-3 text-emerald-400" />
                                            </div>
                                            <span className="text-[9px] font-bold text-white/60 block">GDA</span>
                                            <strong className="text-sm font-black font-mono text-white">110</strong>
                                            <span className="text-[8px] text-emerald-300 block">Normal</span>
                                        </div>

                                        <div className="rounded-2xl bg-black/25 p-2.5 border border-white/10 text-center">
                                            <div className="flex items-center justify-center text-white/50 mb-0.5">
                                                <Heart className="size-3 text-teal-400" />
                                            </div>
                                            <span className="text-[9px] font-bold text-white/60 block">Tensi</span>
                                            <strong className="text-sm font-black font-mono text-white">120/80</strong>
                                            <span className="text-[8px] text-teal-300 block">Optimal</span>
                                        </div>

                                        <div className="rounded-2xl bg-black/25 p-2.5 border border-white/10 text-center">
                                            <div className="flex items-center justify-center text-white/50 mb-0.5">
                                                <Scale className="size-3 text-indigo-400" />
                                            </div>
                                            <span className="text-[9px] font-bold text-white/60 block">BMI</span>
                                            <strong className="text-sm font-black font-mono text-white">22.4</strong>
                                            <span className="text-[8px] text-indigo-300 block">Ideal</span>
                                        </div>
                                    </div>
                                </div>

                                <div className="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between text-[10px] text-white/60">
                                    <span>Pembaruan mandiri via skrining triase</span>
                                    <span className="font-mono text-emerald-300 font-bold">Lab 5 Mnt</span>
                                </div>
                            </div>

                        </div>

                        {/* BARIS 3: RINCIAN JADWAL OPERASIONAL & LOKASI KLINIK */}
                        <div className="rounded-[26px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-4 sm:p-5 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)]">
                            <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
                                <div className="p-3 rounded-2xl bg-black/25 border border-white/10">
                                    <div className="flex justify-between items-center mb-0.5">
                                        <strong className="text-white font-bold text-[11px]">Senin – Kamis</strong>
                                        <span className="text-[9px] font-bold px-1.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300">Pagi - Sore</span>
                                    </div>
                                    <span className="text-xs font-mono font-black text-emerald-300">07:00 – 16:00 WIB</span>
                                    <p className="text-[10px] text-white/60 mt-0.5">Poli Umum, Bedah Minor & Lab</p>
                                </div>

                                <div className="p-3 rounded-2xl bg-black/25 border border-white/10">
                                    <div className="flex justify-between items-center mb-0.5">
                                        <strong className="text-white font-bold text-[11px]">Jumat</strong>
                                        <span className="text-[9px] font-bold px-1.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300">Pagi - Sore</span>
                                    </div>
                                    <span className="text-xs font-mono font-black text-emerald-300">07:00 – 16:00 WIB</span>
                                    <p className="text-[10px] text-white/60 mt-0.5">Jeda Shalat 11.30–13.00 WIB</p>
                                </div>

                                <div className="p-3 rounded-2xl bg-black/25 border border-white/10">
                                    <div className="flex justify-between items-center mb-0.5">
                                        <strong className="text-white font-bold text-[11px]">Sabtu</strong>
                                        <span className="text-[9px] font-bold px-1.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300">Pagi - Siang</span>
                                    </div>
                                    <span className="text-xs font-mono font-black text-amber-300">08:00 – 13:00 WIB</span>
                                    <p className="text-[10px] text-white/60 mt-0.5">Poli Umum & Konsultasi</p>
                                </div>
                            </div>

                            <div className="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between text-[11px] text-white/70">
                                <span className="flex items-center gap-2">
                                    <MapPin className="size-3.5 text-emerald-400 shrink-0" />
                                    <span>Gedung Tower Kampus A UNUSA, Jl. SMEA No. 60, Wonokromo, Surabaya</span>
                                </span>
                                <span className="font-mono text-emerald-300 font-bold hidden sm:inline">FKTP 0217B166</span>
                            </div>
                        </div>

                    </div>

                    {/* ========================================================
                        SISI KANAN: CHATBOT AI "NUSA" FULL HEIGHT ALA ANTIGRAVITY IDE
                        - Sticky top setinggi layar (calc(100vh - 140px))
                        - Robot Dokter 3D (jas putih + stetoskop)
                        - Kotak input khas IDE: textarea + tombol '+' skrining + badge 'Nusa Medical Bot' + tombol kirim bulat biru
                        ======================================================== */}
                    <div className="lg:col-span-5 xl:col-span-4 sticky top-5 h-[calc(100vh-140px)] min-h-[640px] flex flex-col rounded-[28px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-2xl border border-white/15 p-4 sm:p-5 shadow-[0_20px_50px_rgba(0,0,0,0.45),inset_0_1px_1px_rgba(255,255,255,0.25)] relative overflow-hidden">
                        
                        {/* Pendaran Cahaya Ambient */}
                        <div className="pointer-events-none absolute -top-16 -right-16 size-60 rounded-full bg-cyan-400/15 blur-[80px]" />
                        <div className="pointer-events-none absolute -bottom-16 -left-16 size-60 rounded-full bg-emerald-500/15 blur-[80px]" />

                        {/* Header Chatbot Nusa ala Top Tab Antigravity IDE */}
                        <div className="flex items-center justify-between pb-3 border-b border-white/10 shrink-0 relative z-10">
                            <div className="flex items-center gap-2.5">
                                <MiniDoctorRobotAvatar className="size-8" />
                                <div>
                                    <h3 className="text-xs sm:text-sm font-black text-white flex items-center gap-1.5">
                                        <span>Nusa AI Copilot</span>
                                        <span className="size-2 rounded-full bg-emerald-400 animate-ping" />
                                    </h3>
                                    <p className="text-[10px] text-white/60">Asisten Medis Klinik Pratama UNUSA</p>
                                </div>
                            </div>

                            <div className="flex items-center gap-1.5">
                                <span className="text-[9px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                    Klinik-Only
                                </span>
                                {chatMessages.length > 1 && (
                                    <button
                                        type="button"
                                        onClick={() => {
                                            setChatMessages([
                                                {
                                                    id: 1,
                                                    sender: 'bot',
                                                    text: `Halo ${currentUser?.name || 'Sdr/i'}! Saya **Nusa**, Robot Asisten Dokter Resmi Klinik Pratama UNUSA.\n\nSaya siap membantu memberikan informasi seputar **jadwal dokter, 8 layanan medis primer, lab instan 5 menit, syarat BPJS (0217B166), dan tarif subsidi sivitas**. Ada yang bisa saya bantu?`,
                                                    time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                                                }
                                            ]);
                                        }}
                                        title="Mulai Percakapan Baru (Reset)"
                                        className="p-1.5 rounded-full bg-white/10 hover:bg-white/20 text-white/70 hover:text-white cursor-pointer transition-colors"
                                    >
                                        <RefreshCw className="size-3" />
                                    </button>
                                )}
                            </div>
                        </div>

                        {/* KONTEN TENGAH CHAT / MESSAGE STREAM (SCROLLABLE) */}
                        <div className="flex-1 overflow-y-auto py-3 space-y-3 pr-1 text-xs relative z-10 min-h-0">
                            {chatMessages.length <= 1 ? (
                                <div className="h-full flex flex-col items-center justify-center text-center px-1">
                                    
                                    {/* MASKOT ROBOT DOKTER 3D DENGAN STETOSKOP & JAS PUTIH */}
                                    <div className="relative my-1 flex items-center justify-center">
                                        <DoctorRobot3D className="size-28 sm:size-32" />
                                    </div>

                                    {/* Sapaan Ramah Asisten Medis */}
                                    <h4 className="mt-2 text-xs font-bold text-white/80">
                                        Halo, {currentUser?.name || 'Sivitas UNUSA'}!
                                    </h4>
                                    <p className="text-sm sm:text-base font-black text-white tracking-tight mt-0.5">
                                        Saya Nusa, Robot Asisten Dokter Anda
                                    </p>
                                    <p className="text-[11px] text-white/60 max-w-xs mt-0.5 leading-tight">
                                        Tanyakan seputar jadwal dr. David, syarat BPJS 0217B166, lab 5 menit, dan tarif tindakan.
                                    </p>

                                    {/* 4 BENTO QUICK ACTION CARDS (2x2 GRID) */}
                                    <div className="grid grid-cols-2 gap-2 w-full mt-4">
                                        {[
                                            { 
                                                title: 'Jadwal Dokter', 
                                                desc: 'Praktik dr. David', 
                                                query: 'Jadwal Dokter David', 
                                                icon: Clock 
                                            },
                                            { 
                                                title: 'Syarat BPJS', 
                                                desc: 'Faskes 0217B166', 
                                                query: 'Syarat Berobat BPJS', 
                                                icon: ShieldCheck 
                                            },
                                            { 
                                                title: 'Lab 5 Menit', 
                                                desc: 'GDA & Asam Urat', 
                                                query: 'Biaya Lab GDA', 
                                                icon: Droplet 
                                            },
                                            { 
                                                title: 'Bedah Minor', 
                                                desc: 'Rawat luka steril', 
                                                query: 'Tindakan Bedah Minor', 
                                                icon: Stethoscope 
                                            },
                                        ].map((card, idx) => {
                                            const Icon = card.icon;
                                            return (
                                                <button
                                                    key={idx}
                                                    type="button"
                                                    onClick={() => {
                                                        const userMsg = {
                                                            id: Date.now(),
                                                            sender: 'user',
                                                            text: card.query,
                                                            time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                                                        };
                                                        setChatMessages(prev => [...prev, userMsg]);
                                                        setBotTyping(true);
                                                        handleBotReply(card.query);
                                                    }}
                                                    className="p-2.5 rounded-2xl bg-white/[0.06] hover:bg-white/[0.14] border border-white/15 text-left transition-all hover:scale-[1.02] active:scale-95 group cursor-pointer flex flex-col justify-between"
                                                >
                                                    <div className="size-6 rounded-lg bg-emerald-500/20 text-emerald-300 flex items-center justify-center mb-1 group-hover:bg-emerald-500 group-hover:text-slate-950 transition-colors">
                                                        <Icon className="size-3" />
                                                    </div>
                                                    <div>
                                                        <strong className="block text-[11px] font-bold text-white group-hover:text-emerald-300 transition-colors">
                                                            {card.title}
                                                        </strong>
                                                        <span className="text-[9px] text-white/50 leading-tight block mt-0.5 truncate">
                                                            {card.desc}
                                                        </span>
                                                    </div>
                                                </button>
                                            );
                                        })}
                                    </div>

                                </div>
                            ) : (
                                /* CONVERSATION FEED */
                                <div className="space-y-3">
                                    {chatMessages.map((msg, index) => (
                                        <div 
                                            key={msg.id}
                                            className={`flex flex-col ${msg.sender === 'user' ? 'items-end' : 'items-start'}`}
                                        >
                                            <div className="flex items-start gap-1.5 max-w-[92%]">
                                                {msg.sender === 'bot' && (
                                                    <MiniDoctorRobotAvatar className="size-7 mt-0.5 shrink-0" />
                                                )}

                                                <div className={`rounded-2xl p-3 shadow-md ${
                                                    msg.sender === 'user'
                                                        ? 'bg-gradient-to-r from-indigo-600 via-purple-600 to-emerald-600 text-white font-medium rounded-tr-sm text-xs'
                                                        : 'bg-black/45 text-white/90 border border-white/15 backdrop-blur-md rounded-tl-sm text-xs'
                                                }`}>
                                                    <p className="whitespace-pre-line leading-relaxed">{msg.text}</p>
                                                    
                                                    {msg.isActionRequired && (
                                                        <div className="mt-2.5 pt-2 border-t border-white/15">
                                                            <a
                                                                href="https://wa.me/6282141190600?text=Halo%20Dokter%20David,%20saya%20ingin%20konsultasi%20keluhan%20medis%20saya"
                                                                target="_blank"
                                                                rel="noreferrer"
                                                                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-black bg-white text-slate-950 hover:bg-slate-200 transition-all shadow-sm"
                                                            >
                                                                <Phone className="size-3 text-emerald-600" />
                                                                <span>WA Dokter David →</span>
                                                            </a>
                                                        </div>
                                                    )}

                                                    {msg.sender === 'bot' && (
                                                        <div className="mt-2 pt-2 border-t border-white/10 flex items-center justify-between text-[9px] text-white/50">
                                                            <div className="flex items-center gap-2">
                                                                <button 
                                                                    type="button" 
                                                                    onClick={() => handleCopyText(msg.text, index)}
                                                                    className="hover:text-emerald-300 flex items-center gap-1 cursor-pointer transition-colors"
                                                                >
                                                                    {copiedIndex === index ? <Check className="size-2.5 text-emerald-400" /> : <Copy className="size-2.5" />}
                                                                    <span>{copiedIndex === index ? 'Disalin' : 'Salin'}</span>
                                                                </button>
                                                                <button 
                                                                    type="button" 
                                                                    className="hover:text-emerald-300 flex items-center gap-1 cursor-pointer transition-colors"
                                                                >
                                                                    <ThumbsUp className="size-2.5" />
                                                                    <span>Bermanfaat</span>
                                                                </button>
                                                            </div>
                                                            <span className="font-mono text-[8px]">{msg.time}</span>
                                                        </div>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                    ))}

                                    {botTyping && (
                                        <div className="flex items-center gap-2 text-xs text-emerald-300 font-bold p-1.5">
                                            <div 
                                                className="size-4 rounded-full animate-spin"
                                                style={{
                                                    background: 'radial-gradient(circle at 30% 30%, #a7f3d0 0%, #38bdf8 50%, #064e3b 100%)'
                                                }}
                                            />
                                            <span className="text-[11px]">Nusa sedang memproses jawaban faskes...</span>
                                        </div>
                                    )}
                                </div>
                            )}
                        </div>

                        {/* ========================================================
                            KOTAK INPUT KHAS ANTIGRAVITY IDE (SESUAI GAMBAR USER):
                            - Container box gelap dengan border elegan
                            - Textarea di atas
                            - Toolbar di bawah:
                              - Tombol '+' (aksi cepat: Skrining Mandiri)
                              - Badge Pill '🩺 Nusa Medical Bot' (ala 'Gemini 3.8 Flash Medium ^')
                              - Tombol bulat biru dengan panah (ArrowRight) di kanan
                            ======================================================== */}
                        <div className="pt-2 border-t border-white/10 shrink-0 relative z-10">
                            <form 
                                onSubmit={handleSendChat} 
                                className="rounded-2xl bg-black/55 border border-white/20 focus-within:border-emerald-400/80 focus-within:ring-1 focus-within:ring-emerald-400/30 p-2.5 transition-all shadow-inner"
                            >
                                <textarea
                                    rows={2}
                                    value={inputChat}
                                    onChange={(e) => setInputChat(e.target.value)}
                                    onKeyDown={(e) => {
                                        if (e.key === 'Enter' && !e.shiftKey) {
                                            e.preventDefault();
                                            handleSendChat(e);
                                        }
                                    }}
                                    placeholder="Tanya jadwal, syarat BPJS, lab 5 menit, tarif..."
                                    className="w-full bg-transparent text-xs text-white placeholder:text-white/40 focus:outline-none resize-none leading-relaxed"
                                />

                                {/* IDE Toolbar Bawah Kotak Input */}
                                <div className="flex items-center justify-between pt-2 border-t border-white/10 mt-1">
                                    <div className="flex items-center gap-1.5">
                                        {/* Tombol '+' Aksi Cepat / Skrining */}
                                        <button
                                            type="button"
                                            onClick={() => setShowScreeningModal(true)}
                                            title="Aksi Cepat: Skrining Mandiri"
                                            className="size-6 rounded-lg bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition-colors cursor-pointer"
                                        >
                                            <Plus className="size-3.5" />
                                        </button>

                                        {/* Model Pill Badge ala Antigravity IDE */}
                                        <div className="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-white/[0.08] text-[10px] font-mono font-medium text-emerald-300 border border-white/10">
                                            <Sparkles className="size-2.5 text-emerald-400" />
                                            <span>Nusa Medical Bot</span>
                                        </div>
                                    </div>

                                    {/* Tombol Kirim Bundar Biru/Cyan Panah Kanan ala Antigravity IDE */}
                                    <button
                                        type="submit"
                                        disabled={!inputChat.trim()}
                                        title="Kirim Pertanyaan"
                                        className="size-7 rounded-full bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 disabled:opacity-40 disabled:cursor-not-allowed text-white flex items-center justify-center transition-all shadow-lg active:scale-95 cursor-pointer"
                                    >
                                        <ArrowRight className="size-3.5" />
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            )}

            {/* ========================================================
                KONTEN TAB 2: RIWAYAT SKRINING MANDIRI (MENGGANTIKAN KALENDER DI NAV)
                ======================================================== */}
            {activeTab === 'history' && (
                <div className="space-y-6">
                    
                    {/* Header Riwayat Skrining */}
                    <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div className="flex items-center gap-2 mb-1.5">
                                <span className="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                    Arsip Triase & Rekam Keluhan
                                </span>
                            </div>
                            <h2 className="text-xl sm:text-2xl font-black text-white tracking-tight">
                                Riwayat Skrining Kesehatan Mandiri
                            </h2>
                            <p className="text-xs sm:text-sm text-white/70 mt-0.5">
                                Catatan asesmen awal sebelum konsultasi medis di Klinik Pratama UNUSA
                            </p>
                        </div>

                        <div className="flex items-center gap-3">
                            {/* Tombol Beri Rating & Ulasan */}
                            <button
                                type="button"
                                onClick={() => setShowReviewModal(true)}
                                className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-bold bg-white/10 hover:bg-white/20 text-amber-300 border border-amber-400/30 shadow-md cursor-pointer transition-all"
                            >
                                <Star className="size-4 fill-amber-300" />
                                <span>Beri Ulasan Pelayanan</span>
                            </button>

                            {/* Tombol Buat Skrining Baru (Pop-Up) */}
                            <button
                                type="button"
                                onClick={() => setShowScreeningModal(true)}
                                className="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-black bg-gradient-to-r from-emerald-500 to-teal-400 hover:from-emerald-600 hover:to-teal-500 text-slate-950 shadow-lg cursor-pointer transition-transform hover:scale-105 active:scale-95"
                            >
                                <Stethoscope className="size-4" />
                                <span>Mulai Skrining Baru (Pop-Up)</span>
                            </button>
                        </div>
                    </div>

                    {/* Filter Status Riwayat */}
                    <div className="flex flex-wrap items-center gap-2 text-xs">
                        <button
                            type="button"
                            onClick={() => setHistoryFilter('all')}
                            className={`px-4 py-2 rounded-full font-bold transition-all cursor-pointer ${
                                historyFilter === 'all'
                                    ? 'bg-emerald-500 text-slate-950 font-black shadow-md'
                                    : 'bg-white/[0.07] hover:bg-white/[0.15] text-white/80 border border-white/15'
                            }`}
                        >
                            Semua Riwayat ({screeningHistory.length})
                        </button>
                        <button
                            type="button"
                            onClick={() => setHistoryFilter('safe')}
                            className={`px-4 py-2 rounded-full font-bold transition-all cursor-pointer ${
                                historyFilter === 'safe'
                                    ? 'bg-emerald-500 text-slate-950 font-black shadow-md'
                                    : 'bg-white/[0.07] hover:bg-white/[0.15] text-white/80 border border-white/15'
                            }`}
                        >
                            🟢 Rawat Jalan Primer
                        </button>
                        <button
                            type="button"
                            onClick={() => setHistoryFilter('danger')}
                            className={`px-4 py-2 rounded-full font-bold transition-all cursor-pointer ${
                                historyFilter === 'danger'
                                    ? 'bg-rose-500 text-white font-black shadow-md'
                                    : 'bg-white/[0.07] hover:bg-white/[0.15] text-white/80 border border-white/15'
                            }`}
                        >
                            🔴 Indikasi Darurat / IGD
                        </button>
                    </div>

                    {/* Daftar Card Riwayat Skrining */}
                    <div className="space-y-4">
                        {filteredHistory.map((item) => (
                            <div 
                                key={item.id}
                                className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-5 sm:p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35)] transition-all"
                            >
                                <div className="flex flex-wrap items-start justify-between gap-3 mb-3">
                                    <div className="flex items-center gap-3">
                                        <div className={`size-10 rounded-2xl flex items-center justify-center shrink-0 ${
                                            item.status === 'danger'
                                                ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40'
                                                : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/40'
                                        }`}>
                                            {item.status === 'danger' ? <AlertTriangle className="size-5" /> : <CheckCircle2 className="size-5" />}
                                        </div>
                                        <div>
                                            <div className="flex items-center gap-2">
                                                <h4 className="text-sm sm:text-base font-black text-white">
                                                    {item.symptom}
                                                </h4>
                                                <span className="font-mono text-[10px] text-white/50">{item.id}</span>
                                            </div>
                                            <span className="text-xs text-white/60 block mt-0.5">{item.date}</span>
                                        </div>
                                    </div>

                                    <span className={`px-3 py-1 rounded-full text-xs font-black border ${
                                        item.status === 'danger'
                                            ? 'bg-rose-500/20 text-rose-200 border-rose-500/40'
                                            : 'bg-emerald-500/20 text-emerald-200 border-emerald-400/40'
                                    }`}>
                                        {item.statusLabel}
                                    </span>
                                </div>

                                <div className="p-3.5 rounded-2xl bg-black/30 border border-white/10 my-3 text-xs space-y-2">
                                    <div>
                                        <span className="text-white/60 text-[11px] block">Deskripsi Keluhan Pasien:</span>
                                        <p className="text-white/90 font-medium mt-0.5 leading-relaxed">{item.detail}</p>
                                    </div>
                                    <div className="pt-2 border-t border-white/10">
                                        <span className="text-white/60 text-[11px] block">Rekomendasi Tindakan Faskes:</span>
                                        <p className="text-emerald-300 font-semibold mt-0.5">{item.recommendation}</p>
                                    </div>
                                </div>

                                <div className="flex flex-wrap items-center justify-between gap-2 pt-2">
                                    <span className="text-[11px] text-white/50">
                                        Pasien: <strong className="text-white">{item.name}</strong>
                                    </span>

                                    <div className="flex items-center gap-2">
                                        <button
                                            type="button"
                                            onClick={() => window.print()}
                                            className="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-bold flex items-center gap-1.5 transition-colors cursor-pointer"
                                        >
                                            <Printer className="size-3.5" />
                                            <span>Cetak Resume</span>
                                        </button>

                                        <a
                                            href={`https://wa.me/6282141190600?text=${encodeURIComponent(generateWaMessage(item.symptom, item.detail, item.status === 'danger'))}`}
                                            target="_blank"
                                            rel="noreferrer"
                                            className="px-3.5 py-1.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-black text-xs flex items-center gap-1.5 transition-all shadow-md cursor-pointer"
                                        >
                                            <Phone className="size-3.5" />
                                            <span>Kirim Ulang ke WA</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>

                </div>
            )}

            {/* ========================================================
                KONTEN TAB 3: PROFIL SAYA (IKON USER / ORANG)
                ======================================================== */}
            {activeTab === 'profile' && (
                <div className="space-y-6">
                    
                    <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-wrap items-center justify-between gap-4">
                        <div className="flex items-center gap-4">
                            <div className="size-16 rounded-3xl bg-gradient-to-tr from-emerald-600 to-teal-400 p-0.5 shadow-xl">
                                <div className="w-full h-full rounded-[22px] bg-slate-900 flex items-center justify-center font-black text-2xl text-emerald-300">
                                    {currentUser?.name ? currentUser.name.charAt(0).toUpperCase() : 'P'}
                                </div>
                            </div>
                            <div>
                                <h2 className="text-xl sm:text-2xl font-black text-white tracking-tight">
                                    {currentUser?.name || 'Pasien Sivitas UNUSA'}
                                </h2>
                                <p className="text-xs text-white/70 mt-0.5">
                                    Akun Pasien Terverifikasi CRM · Faskes Primer 0217B166
                                </p>
                            </div>
                        </div>

                        <span className="px-3.5 py-1.5 rounded-full text-xs font-black bg-emerald-500/20 text-emerald-300 border border-emerald-400/40">
                            Sivitas Aktif UNUSA
                        </span>
                    </div>

                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        
                        {/* KARTU IDENTITAS DIGITAL SIVITAS */}
                        <div className="rounded-[24px] bg-gradient-to-br from-[#042416] via-[#093c26] to-[#041a10] border border-emerald-400/30 p-6 shadow-[0_20px_50px_rgba(0,0,0,0.5)] flex flex-col justify-between relative overflow-hidden min-h-[220px]">
                            <div className="pointer-events-none absolute -top-12 -right-12 size-48 rounded-full bg-emerald-400/20 blur-3xl" />
                            
                            <div>
                                <div className="flex items-center justify-between mb-4">
                                    <div className="flex items-center gap-2">
                                        <div className="size-7 rounded-xl bg-white/10 flex items-center justify-center text-emerald-300">
                                            <IdCard className="size-4" />
                                        </div>
                                        <span className="text-xs font-black tracking-wider uppercase text-emerald-300">KARTU PASIEN DIGITAL</span>
                                    </div>
                                    <span className="font-mono text-xs text-white/60">SIM KLINIK UNUSA</span>
                                </div>

                                <div className="space-y-1">
                                    <span className="text-[10px] text-white/50 uppercase tracking-widest block">Nama Pasien</span>
                                    <h3 className="text-lg font-black text-white tracking-tight">
                                        {currentUser?.name || 'Pasien Sivitas UNUSA'}
                                    </h3>
                                    <span className="text-xs text-emerald-300 font-mono block">No. RM: UNUSA-829104</span>
                                </div>
                            </div>

                            <div className="pt-4 border-t border-white/10 flex items-center justify-between text-xs mt-4">
                                <div>
                                    <span className="text-[10px] text-white/50 block">Kode FKTP BPJS</span>
                                    <span className="font-mono font-black text-white">0217B166</span>
                                </div>
                                <div className="text-right">
                                    <span className="text-[10px] text-white/50 block">Kategori Sivitas</span>
                                    <span className="font-bold text-emerald-300">Fakultas Kedokteran</span>
                                </div>
                            </div>
                        </div>

                        {/* DETAIL BIODATA TERVERIFIKASI */}
                        <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35)]">
                            <h3 className="text-sm font-black text-white flex items-center gap-2 mb-4">
                                <User className="size-4 text-emerald-400" />
                                <span>Informasi Data Diri Terdaftar</span>
                            </h3>

                            <div className="space-y-2.5 text-xs">
                                <div className="p-3 rounded-2xl bg-black/25 border border-white/10 flex justify-between items-center">
                                    <span className="text-white/60">Nomor Induk Kependudukan (NIK)</span>
                                    <span className="font-mono font-bold text-white">3578012903990002</span>
                                </div>
                                <div className="p-3 rounded-2xl bg-black/25 border border-white/10 flex justify-between items-center">
                                    <span className="text-white/60">No. Kartu BPJS Kesehatan</span>
                                    <span className="font-mono font-bold text-emerald-300">000192837465 (FKTP UNUSA)</span>
                                </div>
                                <div className="p-3 rounded-2xl bg-black/25 border border-white/10 flex justify-between items-center">
                                    <span className="text-white/60">WhatsApp Aktif Pasien</span>
                                    <span className="font-mono font-bold text-white">0821-4119-0600</span>
                                </div>
                                <div className="p-3 rounded-2xl bg-black/25 border border-white/10 flex justify-between items-center">
                                    <span className="text-white/60">Kontak Darurat Keluarga</span>
                                    <span className="font-mono font-bold text-amber-300">0812-3456-7890 (Ibu)</span>
                                </div>
                                <div className="p-3 rounded-2xl bg-black/25 border border-white/10 flex justify-between items-center">
                                    <span className="text-white/60">Riwayat Alergi Obat</span>
                                    <span className="font-bold text-teal-300">Tidak Ada Alergi Tercatat</span>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            )}

            {/* ========================================================
                KONTEN TAB 4: PENGATURAN / SETTINGS (IKON GERIGI / GEAR)
                ======================================================== */}
            {activeTab === 'settings' && (
                <div className="space-y-6">
                    
                    <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 sm:p-7 shadow-[0_15px_35px_rgba(0,0,0,0.35),inset_0_1px_1px_rgba(255,255,255,0.25)] flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h2 className="text-xl sm:text-2xl font-black text-white tracking-tight">
                                Pengaturan Akun & Preferensi Faskes
                            </h2>
                            <p className="text-xs sm:text-sm text-white/70 mt-0.5">
                                Sesuaikan notifikasi WhatsApp CRM, saluran darurat medis, dan keamanan akun
                            </p>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-5 text-xs">
                        
                        {/* NOTIFIKASI & KOMUNIKASI WHATSAPP */}
                        <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35)] space-y-3">
                            <h3 className="text-sm font-black text-white flex items-center gap-2 mb-2">
                                <Bell className="size-4 text-emerald-400" />
                                <span>Preferensi Notifikasi WhatsApp CRM</span>
                            </h3>

                            <div className="p-3.5 rounded-2xl bg-black/25 border border-white/10 flex items-center justify-between">
                                <div>
                                    <strong className="block text-white font-bold">Pengingat Jadwal Periksa & Kontrol</strong>
                                    <span className="text-white/60 text-[11px]">Kirimkan notifikasi WhatsApp saat giliran antrean tiba</span>
                                </div>
                                <input type="checkbox" defaultChecked className="size-4 accent-emerald-500 cursor-pointer" />
                            </div>

                            <div className="p-3.5 rounded-2xl bg-black/25 border border-white/10 flex items-center justify-between">
                                <div>
                                    <strong className="block text-white font-bold">Hasil Laboratorium Instan (5 Menit)</strong>
                                    <span className="text-white/60 text-[11px]">Kirimkan rangkuman hasil lab ke WhatsApp Anda</span>
                                </div>
                                <input type="checkbox" defaultChecked className="size-4 accent-emerald-500 cursor-pointer" />
                            </div>

                            <div className="p-3.5 rounded-2xl bg-black/25 border border-white/10 flex items-center justify-between">
                                <div>
                                    <strong className="block text-white font-bold">Broadcast Jadwal Khusus Libur Faskes</strong>
                                    <span className="text-white/60 text-[11px]">Pemberitahuan perubahan jam praktik saat tanggal merah</span>
                                </div>
                                <input type="checkbox" defaultChecked className="size-4 accent-emerald-500 cursor-pointer" />
                            </div>
                        </div>

                        {/* PUSAT BANTUAN & KONTAK DARURAT MEDIS */}
                        <div className="rounded-[24px] bg-white/[0.07] hover:bg-white/[0.09] backdrop-blur-xl border border-white/15 p-6 shadow-[0_15px_35px_rgba(0,0,0,0.35)] space-y-3">
                            <h3 className="text-sm font-black text-white flex items-center gap-2 mb-2">
                                <AlertCircle className="size-4 text-rose-400" />
                                <span>Hotline Darurat Medis & Faskes Mitra</span>
                            </h3>

                            <div className="p-3.5 rounded-2xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-between">
                                <div>
                                    <strong className="block text-rose-200 font-bold">Ambulans & IGD Darurat Nasional</strong>
                                    <span className="text-rose-100/70 text-[11px]">Hubungi saat terjadi henti napas atau pendarahan akut</span>
                                </div>
                                <a 
                                    href="tel:119"
                                    className="px-3.5 py-1.5 rounded-full bg-rose-500 hover:bg-rose-600 text-white font-black text-xs inline-flex items-center gap-1 shadow-md"
                                >
                                    <Phone className="size-3" />
                                    <span>119</span>
                                </a>
                            </div>

                            <div className="p-3.5 rounded-2xl bg-black/25 border border-white/10 flex items-center justify-between">
                                <div>
                                    <strong className="block text-white font-bold">Hotline IGD RSI Jemursari (Mitra Rujukan)</strong>
                                    <span className="text-white/60 text-[11px]">Siaga 24 Jam Rujukan Medis Berjenjang</span>
                                </div>
                                <span className="font-mono font-bold text-emerald-300">(031) 8471877</span>
                            </div>

                            <div className="p-3.5 rounded-2xl bg-black/25 border border-white/10 flex items-center justify-between">
                                <div>
                                    <strong className="block text-white font-bold">Care Center BPJS Kesehatan</strong>
                                    <span className="text-white/60 text-[11px]">Layanan informasi kepesertaan 24 jam</span>
                                </div>
                                <span className="font-mono font-bold text-teal-300">165</span>
                            </div>
                        </div>

                    </div>

                </div>
            )}

        </div>
    );
}
