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
    Flame,
    Syringe,
    Bandage,
    Scissors,
    Building2,
    FileText
} from 'lucide-react';
import LoginPage from './LoginPage';
import DashboardLayout from './DashboardLayout';
import PatientDashboard from './PatientDashboard';
import DoctorDashboard from './DoctorDashboard';
import AdminDashboard from './AdminDashboard';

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

const clinicStaffPhotocards = [
    {
        id: 1,
        name: "Prof. Dr. Ir. Tri Yogi Yuwono",
        degree: "DEA, IPU, ASEAN.Eng.",
        role: "Rektor UNUSA",
        category: "Pimpinan",
        unit: "Rektorat UNUSA",
        tag: "Pimpinan Tertinggi",
        photo: "/staff/rektor.jpg",
        desc: "Pimpinan tertinggi institusi pembina dan pengarah kelembagaan Faskes UNUSA."
    },
    {
        id: 2,
        name: "dr. Paramita Sari",
        degree: "M.Sc",
        role: "Kepala Klinik Pratama",
        category: "Pimpinan",
        unit: "Manajemen Faskes",
        tag: "Kepala Faskes",
        photo: "/staff/kepala_klinik.jpg",
        desc: "Pimpinan faskes penanggung jawab tata kelola mutu klinis dan akreditasi."
    },
    {
        id: 3,
        name: "dr. David Sajid Muhammad",
        degree: "Dokter Penanggung Jawab Teknis",
        role: "PJ Operasional & Dokter",
        category: "Pimpinan",
        unit: "Pelayanan Medis",
        tag: "PJ Operasional",
        photo: "/staff/pj_operasional.jpg",
        desc: "Dokter penanggung jawab teknis operasional BPJS FKTP 0217B166."
    },
    {
        id: 4,
        name: "drg. Umi Hanik",
        degree: "M.Kes.",
        role: "Tim Mutu Faskes",
        category: "Pimpinan",
        unit: "Penjaminan Mutu",
        tag: "Kendali Mutu",
        photo: "/staff/mutu_umi.jpg",
        desc: "Pengendalian mutu klinis dan standarisasi akreditasi paripurna klinik."
    },
    {
        id: 5,
        name: "Imamatul Faizah",
        degree: "S.Kep.Ns., M.Tr.Kep",
        role: "Tim Mutu Faskes",
        category: "Pimpinan",
        unit: "Penjaminan Mutu",
        tag: "Keselamatan Pasien",
        photo: "/staff/mutu_imamatul.jpg",
        desc: "Monitoring evaluasi tata kelola kepatuhan SOP medis dan keselamatan pasien."
    },
    {
        id: 6,
        name: "drg. Dhiya Atika",
        degree: "Dokter Gigi",
        role: "Pelayanan Gigi & Mulut",
        category: "Medis",
        unit: "Poli Gigi",
        tag: "Dokter Gigi",
        photo: "/staff/dokter_dhiya.jpg",
        desc: "Pemeriksaan, penambalan, pembersihan karang gigi (scaling), dan ekstraksi gigi."
    },
    {
        id: 7,
        name: "Dr. Eppy Setiyowati",
        degree: "SPd., S.Kep., M.Kes",
        role: "Perawat Senior",
        category: "Medis",
        unit: "Unit Pelayanan Medis",
        tag: "Perawat",
        photo: "/staff/perawat_eppy.jpg",
        desc: "Asuhan keperawatan primer, perawatan luka modern, dan triase kegawatdaruratan."
    },
    {
        id: 8,
        name: "Arif Rahman Saleh",
        degree: "S.Kep",
        role: "Perawat & PJ Administrasi",
        category: "Medis",
        unit: "Unit Pelayanan Medis",
        tag: "Perawat & Adm",
        photo: "/staff/perawat_arif.jpg",
        desc: "Pelayanan tindakan keperawatan rawat jalan dan koordinasi pendaftaran faskes."
    },
    {
        id: 9,
        name: "Yati Isnaini Safitri",
        degree: "SST., Bdn., M.Kes.",
        role: "Bidan Klinik Pratama",
        category: "Medis",
        unit: "KIA & KB",
        tag: "Bidan",
        photo: "/staff/bidan_yati.jpg",
        desc: "Pelayanan KB injeksi, konsultasi kebidanan, dan kesehatan ibu anak terstandar."
    },
    {
        id: 10,
        name: "Lubna Luk Luk",
        degree: "S.Si, Apt.",
        role: "PJ Unit Farmasi",
        category: "Farmasi",
        unit: "Instalasi Farmasi",
        tag: "Apoteker",
        photo: "/staff/farmasi_lubna.jpg",
        desc: "Penanggung jawab resep obat, formularium nasional BPJS, dan konseling obat."
    },
    {
        id: 11,
        name: "Rista Ria Puspita",
        degree: "A.Md.Far.",
        role: "Tenaga Teknis Farmasi",
        category: "Farmasi",
        unit: "Instalasi Farmasi",
        tag: "Teknisi Farmasi",
        photo: "/staff/farmasi_rista.jpg",
        desc: "Peracikan obat, verifikasi stok sediaan farmasi, dan administrasi obat resep."
    },
    {
        id: 12,
        name: "Akmal Fahrizal",
        degree: "S.Kep., Ners",
        role: "Petugas Rekam Medis",
        category: "Administrasi",
        unit: "Administrasi & RME",
        tag: "Rekam Medis",
        photo: "/staff/rekam_medis_akmal.jpg",
        desc: "Pencatatan rekam medis elektronik (RME) dan validasi berkas kepesertaan pasien."
    },
    {
        id: 13,
        name: "Abu Bakar",
        degree: "S.Kom.",
        role: "IT & SIM Klinik",
        category: "Administrasi",
        unit: "IT & Sistem Informasi",
        tag: "IT & SIM",
        photo: "/staff/it_abubakar.jpg",
        desc: "Pengelolaan sistem informasi manajemen klinik terintegrasi dan bridging BPJS."
    },
    {
        id: 14,
        name: "Rukayati",
        degree: "S.E., M.M",
        role: "PJ Umum & Penunjang",
        category: "Penunjang",
        unit: "Unit Umum",
        tag: "PJ Umum",
        photo: "/staff/umum_rukayati.jpg",
        desc: "Supervisi operasional sarana gedung faskes, logistik, dan kenyamanan lingkungan."
    },
    {
        id: 15,
        name: "Yauwan Tobing Lukiyono",
        degree: "S.S.T., M.T",
        role: "Kesehatan Lingkungan",
        category: "Penunjang",
        unit: "Kesling & K3",
        tag: "Sanitasi & K3",
        photo: "/staff/kesling_yauwan.jpg",
        desc: "Pengelolaan limbah medis B3, baku mutu sterilisasi, dan higiene lingkungan faskes."
    },
    {
        id: 16,
        name: "Tri Atmoko",
        degree: "S.E., M.M",
        role: "Sarana Prasarana",
        category: "Penunjang",
        unit: "Logistik & Sarpras",
        tag: "Sarpras",
        photo: "/staff/sarpras_tri.jpg",
        desc: "Pemeliharaan instrumen medis sterilisasi autoklaf dan inventaris alat klinik."
    },
    {
        id: 17,
        name: "Deny Yuli Purwadi",
        degree: "Regu Pengamanan Faskes",
        role: "Petugas Security",
        category: "Penunjang",
        unit: "Keamanan",
        tag: "Security",
        photo: "/staff/security_deny.jpg",
        desc: "Protokol keamanan faskes 24 jam, ketertiban akses pasien, dan tanggap darurat."
    },
    {
        id: 18,
        name: "Zainal Arifin",
        degree: "Sanitasi Ruang & Faskes",
        role: "Cleaning Service",
        category: "Penunjang",
        unit: "Sanitasi Gedung",
        tag: "Sanitasi",
        photo: "/staff/cleaning_zainal.jpg",
        desc: "Sterilisasi harian ruang tindakan medis, ruang tunggu, dan higienitas fasilitas faskes."
    },
    {
        id: 19,
        name: "Korps Medis Terpadu",
        degree: "Sertifikasi Faskes UNUSA",
        role: "Kolaborasi Dokter & Nakes",
        category: "Medis",
        unit: "Satu Faskes Terpadu",
        tag: "Tim Faskes",
        photo: "/staff/medis_paripurna.jpg",
        desc: "Sinergi 19 tenaga medis & penunjang dalam melayani pasien primer BPJS dan umum."
    }
];

export default function App() {
    const [activeStaffFilter, setActiveStaffFilter] = useState('Semua');
    const [currentView, setCurrentView] = useState('landing'); // 'landing' | 'login' | 'dashboard'
    const [authTab, setAuthTab] = useState('login'); // 'login' | 'register'
    const [currentUser, setCurrentUser] = useState(null);
    const [dashboardMenu, setDashboardMenu] = useState('home');

    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [showTopBar, setShowTopBar] = useState(false);
    const [isScrolled, setIsScrolled] = useState(false);
    const [activeVideoTab, setActiveVideoTab] = useState(0);
    const [videoPlaying, setVideoPlaying] = useState(false);
    const [playingVideoId, setPlayingVideoId] = useState(null);
    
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
            category: 'Paket Laboratorium Instan',
            title: 'Paket Cek Lab Hemat Lengkap',
            tagline: 'Hasil Akurat Hanya 5 Menit Langsung di Tempat',
            badge: 'Hemat 35% Bulan Ini',
            desc: 'Pemeriksaan Glukosa Darah Acak (GDA), Asam Urat, & Kolesterol total dalam 1 kali kunjungan terpadu. Dilengkapi konsultasi dokter langsung untuk deteksi dini sindrom metabolik.',
            image: '/promo-lab.jpg',
            waText: 'Halo Admin Klinik UNUSA, saya ingin klaim Paket Cek Lab Hemat Lengkap',
            tag: 'Paling Diminati Pasien',
            badgeColor: 'bg-[#F2B705] text-[#2A2000]',
            pills: ['Hasil Cepat 5 Menit', 'GDA + Asam Urat + Kolesterol', 'Konsultasi Dokter Langsung']
        },
        {
            id: 'student',
            category: 'Subsidi Khusus Kampus',
            title: 'Diskon Khusus Mahasiswa & Dosen UNUSA',
            tagline: 'Kemudahan Layanan Medis Civitas Akademika',
            badge: 'Diskon 20% Civitas',
            desc: 'Dapatkan pelayanan kesehatan primer, tindakan bedah minor steril, serta surat keterangan sakit resmi terverifikasi dengan tarif subsidi kampus. Cukup tunjukkan KTM atau NIDN aktif Anda.',
            image: '/promo-student.jpg',
            waText: 'Halo Admin Klinik UNUSA, saya mahasiswa/dosen ingin tanya diskon civitas UNUSA',
            tag: 'Prioritas Kampus A & B',
            badgeColor: 'bg-[#7CD66B] text-[#0A4D2E]',
            pills: ['KTM / NIDN Aktif', 'Tarif Subsidi Khusus', 'Surat Sakit Resmi Terverifikasi']
        },
        {
            id: 'telemed',
            category: 'Layanan Cepat Terintegrasi',
            title: 'Konsultasi Digital Terintegrasi WhatsApp CRM',
            tagline: 'Respon Medis Cepat Kurang Dari 5 Menit',
            badge: 'Siaga Online 24/7',
            desc: 'Kirimkan keluhan dan riwayat medis Anda sebelum tiba di faskes agar rekam medis Anda dapat disiapkan lebih dini oleh tim perawat dan dokter jaga tanpa antrean berbelit.',
            image: '/promo-telemed.jpg',
            waText: 'Halo Dokter Klinik UNUSA, saya ingin konsultasi keluhan sebelum datang periksa',
            tag: 'Bebas Antrean Lama',
            badgeColor: 'bg-emerald-400 text-[#06301D]',
            pills: ['Respon Medis < 5 Menit', 'Data Otomatis Terhubung', 'Konsultasi Dokter Langsung']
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
            id: "6i0NBWCYFjI",
            title: "Profil & Fasilitas Klinik Pratama UNUSA",
            url: "https://www.youtube.com/watch?v=6i0NBWCYFjI",
            originalLink: "https://www.youtube.com/watch?v=6i0NBWCYFjI",
            desc: "Pengenalan sarana sterilisasi, IGD primer, dan penanganan faskes terintegrasi.",
            badge: "Fasilitas Medis"
        },
        {
            id: "_WqTZAoy3fI",
            title: "Pelayanan Kesehatan & Pengabdian Medis",
            url: "https://www.youtube.com/watch?v=_WqTZAoy3fI",
            originalLink: "https://www.youtube.com/watch?v=_WqTZAoy3fI",
            desc: "Dedikasi dokter penanggung jawab dan tim medis melayani BPJS sivitas akademika.",
            badge: "Pelayanan Faskes"
        },
        {
            id: "3dwJF5BKYyw",
            title: "Profil Sivitas & Lingkungan Kampus UNUSA",
            url: "https://www.youtube.com/watch?v=3dwJF5BKYyw",
            originalLink: "https://www.youtube.com/watch?v=3dwJF5BKYyw",
            desc: "Dokumentasi keunggulan akademik, sarana prasarana kesehatan modern, dan ekosistem kampus.",
            badge: "Kampus UNUSA"
        },
        {
            id: "eJ3TG0eoRRE",
            title: "Kiprah & Inovasi Kesehatan UNUSA",
            url: "https://www.youtube.com/watch?v=eJ3TG0eoRRE",
            originalLink: "https://www.youtube.com/watch?v=eJ3TG0eoRRE",
            desc: "Transformasi layanan digital dan komitmen mutu pelayanan kesehatan primer bagi masyarakat.",
            badge: "Inovasi Klinik"
        }
    ];

    // 8 FASILITAS KLINIK LENGKAP UNUSA DENGAN FOTO ASLI FASILITAS (3D SOLAR ARC CAROUSEL)
    const clinicFacilities = [
        { 
            id: 1, 
            title: "Ruang Pendaftaran", 
            badge: "Loket Administrasi",
            image: "/gambar1.jpeg",
            desc: "Penerimaan pasien baru, pendaftaran Mobile JKN BPJS, dan validasi berkas civitas UNUSA dengan ramah, rapi, dan cepat." 
        },
        { 
            id: 2, 
            title: "Ruang Tunggu", 
            badge: "Kenyamanan Pasien",
            image: "/gambar2.jpeg",
            desc: "Area tunggu ber-AC dengan sofa empuk ergonomis, pencahayaan ramah pasien, dan suasana tenang minim kebisingan." 
        },
        { 
            id: 3, 
            title: "Ruang Konsultasi Dokter", 
            badge: "Privasi Terjaga",
            image: "/gambar3.jpeg",
            desc: "Ruang konsultasi privat dengan meja dokter pemeriksa, lemari instrumen higienis, serta alat diagnostik primer terstandar." 
        },
        { 
            id: 4, 
            title: "Ruang Tindakan & Bedah Minor", 
            badge: "Sterilisasi Autoklaf",
            image: "/gambar4.jpeg",
            desc: "Bed periksa dengan tirai privasi medis, fasilitas wastafel cuci tangan higienis, lampu sorot tindakan, dan instrumen steril autoklaf." 
        },
        { 
            id: 5, 
            title: "Ruang Laktasi", 
            badge: "Ibu & Balita",
            image: "/gambar5.jpeg",
            desc: "Fasilitas khusus ibu menyusui dilengkapi sofa laktasi ergonomis empuk, wastafel bersih, dan meja ganti popok bayi higienis." 
        },
        { 
            id: 6, 
            title: "Instalasi Farmasi", 
            badge: "Dispensing Obat",
            image: "/gambar6.jpeg",
            desc: "Pelayanan resep obat rasional formularium nasional, peracikan steril, serta edukasi kepatuhan terapi langsung dari apoteker." 
        },
        { 
            id: 7, 
            title: "Laboratorium Sederhana", 
            badge: "Hasil 5 Menit",
            image: "/gambar7.jpeg",
            desc: "Pemeriksaan instan darah kapiler berakurasi tinggi untuk skrining Glukosa Darah Acak (GDA), Asam Urat, dan Kolesterol total." 
        },
        { 
            id: 8, 
            title: "Parkir & Akses Disabilitas", 
            badge: "Aksesibilitas Kampus",
            image: "/gambar8.jpeg",
            desc: "Area parkir luas Kampus A UNUSA dilengkapi jalur ramah kursi roda untuk kenyamanan pasien lansia dan berkebutuhan khusus." 
        },
    ];

    // 8 LAYANAN KLINIS RESMI KLINIK PRATAMA UNUSA (OPSI A: 4 KIRI & 4 KANAN MENGELILINGI JANTUNG 3D)
    const medicalServicesLeft = [
        {
            id: 1,
            title: "Pengobatan Umum",
            badge: "Pemeriksaan Primer",
            icon: Stethoscope,
            desc: "Diagnosis berbasis bukti untuk demam akut, infeksi saluran napas, hipertensi, flu, dan keluhan umum kesehatan sehari-hari.",
            waMsg: "Halo Dokter Klinik UNUSA, saya ingin periksa Pengobatan Umum"
        },
        {
            id: 2,
            title: "KB Injeksi",
            badge: "Kesehatan Ibu & Anak",
            icon: Syringe,
            desc: "Pelayanan keluarga berencana suntik 1 bulan & 3 bulan terstandar aman dengan pendampingan bidan profesional.",
            waMsg: "Halo Admin Klinik UNUSA, saya ingin konsultasi layanan KB Injeksi"
        },
        {
            id: 3,
            title: "Rawat Luka",
            badge: "Perawatan Steril",
            icon: Bandage,
            desc: "Perawatan luka bersih & infeksi, debridement luka diabetes, luka bakar ringan, serta penggantian perban autoklaf.",
            waMsg: "Halo Admin Klinik UNUSA, saya butuh penanganan Rawat Luka steril"
        },
        {
            id: 4,
            title: "Laboratorium Sederhana (GDA, AU, Chol)",
            badge: "Hasil Instan 5 Menit",
            icon: Droplet,
            desc: "Skrining cepat darah kapiler akurat untuk Glukosa Darah Acak (GDA), Asam Urat, dan Kolesterol total langsung di tempat.",
            waMsg: "Halo Admin Klinik UNUSA, saya ingin cek Laboratorium Sederhana (GDA, Asam Urat, Kolesterol)"
        }
    ];

    const medicalServicesRight = [
        {
            id: 5,
            title: "Operasi Kecil",
            badge: "Pembedahan Mata Ikan & Kuku",
            icon: Scissors,
            desc: "Tindakan bedah minor steril rawat jalan untuk pembedahan mata ikan, ekstraksi kuku (clavus), dan hecting luka terbuka.",
            waMsg: "Halo Dokter Klinik UNUSA, saya ingin konsultasi tindakan Operasi Kecil / Ekstraksi Kuku"
        },
        {
            id: 6,
            title: "Pengeluaran Benda Asing",
            badge: "Corpus Alienum",
            icon: Target,
            desc: "Proses ekstraksi aman dan higienis benda asing (corpus alienum) pada rongga telinga, hidung, atau jaringan lunak superfisial.",
            waMsg: "Halo Dokter Klinik UNUSA, saya butuh penanganan Pengeluaran Benda Asing dalam tubuh"
        },
        {
            id: 7,
            title: "Nebulizer",
            badge: "Pelega Napas Cepat",
            icon: Activity,
            desc: "Terapi inhalasi obat pelega bronkodilator untuk penanganan asma akut, batuk sesak, dan bronkospasme dengan saturasi O2.",
            waMsg: "Halo Admin Klinik UNUSA, saya butuh terapi Nebulizer untuk sesak napas"
        },
        {
            id: 8,
            title: "Dan Lain Sebagainya",
            badge: "Layanan Terpadu",
            icon: Sparkles,
            desc: "Pemeriksaan kesehatan terpadu, pembuatan surat keterangan sehat resmi, edukasi gizi, dan rujukan berjenjang Mobile JKN.",
            waMsg: "Halo Admin Klinik UNUSA, saya ingin tanya layanan medis terpadu lainnya"
        }
    ];

    // Otomatis Berputar Sendiri Mengikuti Siklus Busur Matahari (Terbit dari Kiri -> Puncak Tengah -> Tenggelam ke Kanan)
    useEffect(() => {
        if (!isAutoPlaying) return;
        const timer = setInterval(() => {
            setActiveServiceIdx((prev) => (prev - 1 + clinicFacilities.length) % clinicFacilities.length);
        }, 3400);
        return () => clearInterval(timer);
    }, [isAutoPlaying, clinicFacilities.length]);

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
        setActiveServiceIdx((prev) => (prev + 1) % clinicFacilities.length);
    };

    const handleNextService = () => {
        setActiveServiceIdx((prev) => (prev - 1 + clinicFacilities.length) % clinicFacilities.length);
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
                    setCurrentView('dashboard');
                }}
            />
        );
    }

    if (currentView === 'dashboard') {
        const userRole = currentUser?.role || 'pasien';
        return (
            <DashboardLayout
                currentUser={currentUser}
                activeMenu={dashboardMenu}
                onMenuChange={(menuId) => setDashboardMenu(menuId)}
                onLogout={() => {
                    setCurrentUser(null);
                    setCurrentView('landing');
                }}
                onBackToLanding={() => setCurrentView('landing')}
            >
                {userRole === 'dokter' ? (
                    <DoctorDashboard currentUser={currentUser} activeTab={dashboardMenu} onTabChange={setDashboardMenu} />
                ) : userRole === 'admin' || userRole === 'super_admin' ? (
                    <AdminDashboard currentUser={currentUser} activeTab={dashboardMenu} onTabChange={setDashboardMenu} />
                ) : (
                    <PatientDashboard currentUser={currentUser} activeTab={dashboardMenu} onTabChange={setDashboardMenu} />
                )}
            </DashboardLayout>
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

                            <a href="#fasilitas" className={`whitespace-nowrap transition hover:-translate-y-0.5 ${isScrolled ? 'hover:text-[#0F7B45]' : 'hover:text-[#F2B705] drop-shadow-xs'}`}>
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

                            {/* Tombol Login / Dashboard */}
                            <button
                                onClick={() => {
                                    if (currentUser) {
                                        setCurrentView('dashboard');
                                    } else {
                                        setAuthTab('login');
                                        setCurrentView('login');
                                    }
                                }}
                                className={`inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-full text-xs sm:text-xs font-bold whitespace-nowrap transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer ${
                                    isScrolled 
                                        ? 'bg-emerald-50 text-[#0A5C36] border border-[#0A5C36]/25 hover:bg-[#0A5C36] hover:text-white' 
                                        : 'border border-white/40 bg-white/20 text-white hover:bg-white hover:text-[#0A5C36]'
                                }`}
                            >
                                <LogIn className="size-3.5" />
                                <span>{currentUser ? `Dashboard (${currentUser.role})` : 'Login'}</span>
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
                                href="#fasilitas" 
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
                        ISLAND 1: HERO SECTION — FULL-WIDTH PROMO SLIDER BERGERAK (FULL CAROUSEL)
                        ======================================================== */}
                    <section 
                        id="hero" 
                        className="relative w-full overflow-hidden rounded-t-none rounded-b-[3.5rem] sm:rounded-b-[4.5rem] lg:rounded-b-[5rem] text-white shadow-2xl border-b border-white/20 select-none"
                        style={{ minHeight: '660px' }}
                        onMouseEnter={() => setIsPromoAutoPlaying(false)}
                        onMouseLeave={() => setIsPromoAutoPlaying(true)}
                    >
                        {/* Slide Slides Background & Content (Full-Width Cinematic Carousel) */}
                        {heroPromos.map((promo, idx) => {
                            const isCurrent = activePromoIdx === idx;
                            return (
                                <div 
                                    key={promo.id}
                                    className={`absolute inset-0 transition-all duration-700 ease-in-out flex flex-col justify-end lg:justify-center px-6 sm:px-14 lg:px-24 py-16 lg:py-20 ${
                                        isCurrent 
                                            ? 'opacity-100 z-10 pointer-events-auto translate-x-0' 
                                            : 'opacity-0 z-0 pointer-events-none translate-x-8'
                                    }`}
                                >
                                    {/* Foto Promo Full Bleed Sebagai Latar Belakang Penuh */}
                                    <img 
                                        src={promo.image} 
                                        alt={promo.title}
                                        className={`absolute inset-0 size-full object-cover object-center transition-transform duration-1000 ease-out ${
                                            isCurrent ? 'scale-105' : 'scale-100'
                                        }`}
                                    />

                                    {/* Gradasi Zamrud UNUSA Multi-Stop untuk Keterbacaan Teks Maksimal */}
                                    <div className="absolute inset-0 bg-gradient-to-r from-[#06301D]/95 via-[#0A4D2E]/85 to-[#0F7B45]/40" />
                                    <div className="absolute inset-0 bg-gradient-to-t from-[#06301D] via-transparent to-[#06301D]/60" />

                                    {/* Ambient Glow Orbs */}
                                    <div className="pointer-events-none absolute top-12 right-1/4 size-96 rounded-full bg-[#7CD66B]/20 blur-[110px] animate-pulse-glow"></div>
                                    <div className="pointer-events-none absolute bottom-10 left-10 size-80 rounded-full bg-[#06301D]/70 blur-[100px]"></div>

                                    {/* Konten Utama Promo (Minimalist & Editorial) */}
                                    <div className="relative z-10 max-w-3xl pt-8 sm:pt-12">
                                        
                                        {/* Kategori Minimalist (Tanpa Tumpukan Pill Kaca) */}
                                        <div className="flex items-center gap-2 mb-3">
                                            <span className="text-[11px] sm:text-xs font-bold uppercase tracking-widest text-[#7CD66B]">
                                                {promo.category}
                                            </span>
                                            <span className="text-white/40">•</span>
                                            <span className="text-[11px] sm:text-xs font-bold text-amber-300">
                                                {promo.badge}
                                            </span>
                                        </div>

                                        {/* Judul Besar Promo */}
                                        <h1 className="text-3xl sm:text-5xl lg:text-6xl font-heading font-black tracking-tight leading-[1.12] text-white drop-shadow-md mb-3">
                                            {promo.title}
                                        </h1>

                                        {/* Tagline */}
                                        <p className="text-sm sm:text-lg font-bold text-emerald-100 drop-shadow-sm mb-3">
                                            {promo.tagline}
                                        </p>

                                        {/* Deskripsi Lengkap Promo */}
                                        <p className="text-xs sm:text-sm text-white/85 leading-relaxed max-w-xl mb-7">
                                            {promo.desc}
                                        </p>

                                        {/* Tombol Aksi Bersih & Minimalis */}
                                        <div className="flex flex-wrap items-center gap-4">
                                            <a 
                                                href={`https://wa.me/6282141190600?text=${encodeURIComponent(promo.waText)}`}
                                                target="_blank" 
                                                rel="noreferrer"
                                                className="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-xs sm:text-sm font-black text-[#0A4D2E] shadow-xl transition-all duration-200 hover:bg-[#F2B705] hover:text-black hover:scale-[1.02] active:scale-95"
                                            >
                                                <span>Ambil Promo via WhatsApp</span>
                                                <ArrowRight className="size-4" />
                                            </a>

                                            <button 
                                                onClick={() => {
                                                    setAuthTab('register');
                                                    setCurrentView('login');
                                                }}
                                                className="text-xs sm:text-sm font-bold text-white/90 hover:text-white underline underline-offset-4 transition cursor-pointer"
                                            >
                                                Daftar Pasien Baru →
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            );
                        })}

                        {/* Tombol Navigasi Kiri & Kanan Besar di Tepi Layar */}
                        <button
                            type="button"
                            onClick={() => setActivePromoIdx((prev) => (prev - 1 + heroPromos.length) % heroPromos.length)}
                            className="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 grid size-10 sm:size-13 place-items-center rounded-full bg-black/35 hover:bg-white text-white hover:text-[#0A5C36] backdrop-blur-xl border border-white/30 shadow-2xl transition-all duration-300 hover:scale-110 active:scale-95 cursor-pointer"
                            aria-label="Promo Sebelumnya"
                            title="Promo Sebelumnya"
                        >
                            <ChevronLeft className="size-5 sm:size-6" />
                        </button>

                        <button
                            type="button"
                            onClick={() => setActivePromoIdx((prev) => (prev + 1) % heroPromos.length)}
                            className="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 grid size-10 sm:size-13 place-items-center rounded-full bg-black/35 hover:bg-white text-white hover:text-[#0A5C36] backdrop-blur-xl border border-white/30 shadow-2xl transition-all duration-300 hover:scale-110 active:scale-95 cursor-pointer"
                            aria-label="Promo Berikutnya"
                            title="Promo Berikutnya"
                        >
                            <ChevronRight className="size-5 sm:size-6" />
                        </button>

                        {/* Indikator Bar & Dots di Bagian Bawah */}
                        <div className="absolute bottom-6 inset-x-0 z-20 flex items-center justify-center gap-3 pointer-events-auto">
                            <div className="inline-flex items-center gap-2 rounded-full bg-black/45 backdrop-blur-xl px-4 py-2 border border-white/20 shadow-xl">
                                {heroPromos.map((promo, idx) => (
                                    <button
                                        key={promo.id}
                                        type="button"
                                        onClick={() => setActivePromoIdx(idx)}
                                        className={`h-2.5 rounded-full transition-all duration-300 cursor-pointer border-0 ${
                                            activePromoIdx === idx 
                                                ? 'w-10 bg-[#F2B705] shadow-xs' 
                                                : 'w-2.5 bg-white/40 hover:bg-white/70'
                                        }`}
                                        aria-label={`Slide Promo ${idx + 1}`}
                                    />
                                ))}
                                <span className="ml-2 pl-2 border-l border-white/20 text-[11px] font-bold text-white/80">
                                    {activePromoIdx + 1} / {heroPromos.length}
                                </span>
                            </div>
                        </div>

                    </section>


                {/* ========================================================
                    ISLAND: PROFIL INSTITUSI — VISI, MISI, TUJUAN & MOTTO
                    ======================================================== */}
                <section id="profil" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/40 backdrop-blur-3xl border border-white/70 p-8 sm:p-14 lg:p-20 shadow-[0_20px_50px_rgba(10,77,46,0.06)]">
                    
                    {/* Header Section — Tanpa Sub-Header, Typography Bersih */}
                    <div className="max-w-3xl mb-10 sm:mb-12">
                        <h2 className="text-3xl sm:text-4xl lg:text-5xl font-heading font-black tracking-tight text-[#0E1A14] leading-[1.12]">
                            Landasan Visi, Misi &amp; <br className="hidden sm:inline" />
                            <span className="text-[#0A4D2E]">Komitmen Pelayanan Medis</span>
                        </h2>
                        
                    </div>

                    {/* MOTTO BANNER — Bold, Clean, Sedikit Icon Animasi */}
                    <div className="relative overflow-hidden rounded-[2.5rem] p-8 sm:p-12 text-white mb-10 border border-emerald-500/20"
                         style={{ background: 'linear-gradient(135deg, #052617 0%, #0A4D2E 55%, #0F7B45 100%)' }}>
                        {/* Subtle animated glow */}
                        <div className="pointer-events-none absolute -top-20 -right-20 size-56 rounded-full bg-emerald-400/10 blur-3xl animate-pulse-glow"></div>
                        <div className="pointer-events-none absolute -bottom-10 -left-10 size-40 rounded-full bg-emerald-700/20 blur-2xl"></div>
                        
                        <div className="relative z-10 flex items-start gap-6">
                            {/* Icon kecil — satu, animasi pulse */}
                            <div className="hidden sm:flex shrink-0 mt-1">
                                <div className="size-10 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-sm flex items-center justify-center">
                                    <ShieldCheck className="size-5 text-emerald-300 animate-pulse" />
                                </div>
                            </div>
                            <div className="max-w-4xl">
                                <h3 className="text-2xl sm:text-3xl lg:text-[2.1rem] font-heading font-black tracking-tight text-white leading-[1.2] mb-3">
                                    "Profesional, Cepat, Tanggap &amp; Menjunjung Tinggi Integritas"
                                </h3>
                                <p className="text-sm sm:text-[15px] text-emerald-100/85 leading-[1.75]">
                                    Empat pilar nilai operasional setiap dokter, perawat, analis, dan tenaga penunjang medis dalam memberikan asuhan pasien terbaik setiap hari.
                                </p>
                            </div>
                        </div>
                    </div>

                    {/* BENTO GRID: VISI & TUJUAN */}
                    <div className="grid gap-6">
                        
                        <div className="grid gap-6 md:grid-cols-2">
                            
                            {/* Card Visi */}
                            <div className="rounded-3xl bg-gradient-to-br from-white/95 to-emerald-50/40 backdrop-blur-xl p-7 sm:p-9 border border-white/80 shadow-sm hover:shadow-md transition-all">
                                <div className="flex items-center gap-3 mb-4">
                                    <div className="size-8 rounded-xl bg-emerald-100/80 flex items-center justify-center shrink-0">
                                        <Compass className="size-4 text-[#0F7B45]" />
                                    </div>
                                    <h3 className="text-lg sm:text-xl font-heading font-black text-[#0E1A14] tracking-tight">
                                        Visi Klinik Pratama UNUSA
                                    </h3>
                                </div>
                                <div className="pl-4 border-l-2 border-[#0F7B45]/60">
                                    <p className="text-sm sm:text-[15px] font-medium text-[#0E1A14] leading-[1.75] italic">
                                        "Klinik Pratama dengan pelayanan kesehatan berkualitas yang mengedepankan profesionalisme, dan integritas untuk kepuasan pelanggan."
                                    </p>
                                </div>
                            </div>

                            {/* Card Tujuan */}
                            <div className="rounded-3xl bg-gradient-to-br from-white/95 to-emerald-50/40 backdrop-blur-xl p-7 sm:p-9 border border-white/80 shadow-sm hover:shadow-md transition-all">
                                <div className="flex items-center gap-3 mb-4">
                                    <div className="size-8 rounded-xl bg-emerald-100/80 flex items-center justify-center shrink-0">
                                        <Target className="size-4 text-[#0F7B45]" />
                                    </div>
                                    <h3 className="text-lg sm:text-xl font-heading font-black text-[#0E1A14] tracking-tight">
                                        Tujuan Klinik Pratama UNUSA
                                    </h3>
                                </div>
                                <p className="text-sm text-[#5B6B62] leading-[1.75]">
                                    Sebagai pemenuhan peraturan dan perundang-undangan serta upaya peningkatan pelayanan kesehatan dan upaya pemberian Pertolongan Pertama Pada Kecelakaan (P3K) bagi seluruh pekerja yang terlibat dalam kegiatan bisnis di UNUSA.
                                </p>
                            </div>

                        </div>

                        {/* MISI — 4 Pilar */}
                        <div className="rounded-3xl bg-gradient-to-br from-white/95 to-emerald-50/30 backdrop-blur-xl p-8 sm:p-10 border border-white/80 shadow-sm">
                            <h3 className="text-xl sm:text-2xl font-heading font-black text-[#0E1A14] tracking-tight mb-7">
                                Misi Klinik Pratama UNUSA
                            </h3>
                            <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                                {[
                                    { no: '01', title: 'Pelayanan Medis Terbaik', desc: 'Memberikan pelayanan kesehatan terbaik dan dapat dipertanggung jawabkan secara medis profesional.' },
                                    { no: '02', title: 'Kepatuhan Regulasi', desc: 'Pemenuhan peraturan dan perundang-undangan kesehatan yang berlaku.' },
                                    { no: '03', title: 'Kesehatan Lingkungan', desc: 'Perlindungan kesehatan lingkungan di wilayah Klinik Pratama dan kampus.' },
                                    { no: '04', title: 'Mutu Berkesinambungan', desc: 'Pengembangan pelayanan dan mutu Klinik Pratama secara berkesinambungan.' }
                                ].map((misi, i) => (
                                    <div key={i} className="rounded-2xl bg-white/90 p-5 border border-slate-200/50 shadow-xs hover:border-[#0F7B45]/30 hover:shadow-sm transition-all">
                                        <span className="text-2xl font-black text-[#0F7B45] font-mono block mb-2 leading-none">{misi.no}</span>
                                        <h4 className="text-sm font-black text-[#0E1A14] mb-1.5 leading-snug">{misi.title}</h4>
                                        <p className="text-xs text-[#5B6B62] leading-[1.65]">{misi.desc}</p>
                                    </div>
                                ))}
                            </div>
                        </div>

                    </div>
                </section>


                {/* ========================================================
                    ISLAND: VIDEO PROFIL UNUSA — STAGGERED BENTO GRID (2x2 BERSELANG-SELING)
                    ======================================================== */}
                <section id="video" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/40 dark:bg-slate-900/40 backdrop-blur-3xl border border-white/70 dark:border-white/10 p-6 sm:p-12 lg:p-16 shadow-[0_12px_40px_rgba(10,77,46,0.04)]">
                    
                    {/* Header Video Sesuai Judul Sketsa User: "Video profil unusa" */}
                    <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10 pb-5 border-b border-slate-200/60 dark:border-white/10">
                        <div>
                            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-[#0A4D2E]/10 dark:bg-emerald-500/20 text-[#0A4D2E] dark:text-emerald-400 mb-2.5 border border-[#0A4D2E]/20">
                                <Sparkles className="size-3.5" />
                                <span>Galeri Video Resmi</span>
                            </div>
                            <h2 className="text-3xl sm:text-4xl lg:text-5xl font-heading font-black tracking-tight text-[#0E1A14] dark:text-white">
                                Video Profil UNUSA
                            </h2>
                            <p className="mt-1 text-xs sm:text-sm text-[#4A5D52] dark:text-slate-400 max-w-2xl">
                                Mengenal lebih dekat fasilitas rawat jalan, tim dokter, layanan kesehatan sivitas, dan ekosistem kampus terpadu.
                            </p>
                        </div>

                        <div className="flex items-center gap-2 self-start sm:self-end">
                            <span className="text-xs font-mono font-bold text-[#0A4D2E] dark:text-emerald-400 px-3.5 py-1.5 rounded-full bg-emerald-500/10 dark:bg-white/10 border border-emerald-500/20">
                                4 Video Dokumentasi
                            </span>
                        </div>
                    </div>

                    {/* STAGGERED BENTO GRID SESUAI SKETSA USER (BARIS 1: 5-7 | BARIS 2: 7-5) */}
                    <div className="space-y-5">
                        
                        {/* ----------------------------------------------------
                            BARIS 1: KIRI SEDANG (5 Kolom) + KANAN LEBAR (7 Kolom)
                            ---------------------------------------------------- */}
                        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
                            
                            {/* Kotak 1: Video 1 (Kompak / Sedang - 5 Kolom) */}
                            <div className="lg:col-span-5">
                                <div className="relative group overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] bg-black border border-white/20 shadow-[0_15px_35px_rgba(0,0,0,0.2)] aspect-video transition-all duration-300 hover:shadow-2xl hover:border-emerald-500/40">
                                    {playingVideoId === youtubeVideos[0].id ? (
                                        <div className="relative w-full h-full">
                                            <iframe
                                                src={`https://www.youtube.com/embed/${youtubeVideos[0].id}?autoplay=1&rel=0&modestbranding=1`}
                                                title={youtubeVideos[0].title}
                                                className="w-full h-full border-0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                allowFullScreen
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setPlayingVideoId(null)}
                                                title="Tutup Video"
                                                className="absolute top-3 right-3 z-20 size-8 rounded-full bg-black/80 hover:bg-black text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all cursor-pointer shadow-lg active:scale-95"
                                            >
                                                <X className="size-4" />
                                            </button>
                                        </div>
                                    ) : (
                                        <div 
                                            onClick={() => setPlayingVideoId(youtubeVideos[0].id)}
                                            className="relative w-full h-full cursor-pointer overflow-hidden"
                                        >
                                            <img
                                                src={`https://img.youtube.com/vi/${youtubeVideos[0].id}/hqdefault.jpg`}
                                                alt={youtubeVideos[0].title}
                                                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                                loading="lazy"
                                            />
                                            <div className="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-black/20 group-hover:via-black/25 transition-all" />

                                            <div className="absolute top-3.5 left-4 z-10">
                                                <span className="px-3 py-1 rounded-full text-[10px] font-bold bg-white/20 text-white backdrop-blur-md border border-white/25">
                                                    {youtubeVideos[0].badge}
                                                </span>
                                            </div>

                                            <div className="absolute inset-0 flex items-center justify-center z-10">
                                                <div className="size-13 sm:size-14 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-400 group-hover:from-emerald-500 group-hover:to-teal-300 text-white flex items-center justify-center shadow-[0_0_30px_rgba(16,185,129,0.6)] group-hover:scale-110 transition-all duration-300">
                                                    <Play className="size-5 sm:size-6 fill-white translate-x-0.5" />
                                                </div>
                                            </div>

                                            <div className="absolute bottom-0 inset-x-0 p-4 sm:p-5 z-10">
                                                <h3 className="text-sm sm:text-base font-bold text-white line-clamp-1 group-hover:text-emerald-300 transition-colors">
                                                    {youtubeVideos[0].title}
                                                </h3>
                                                <p className="text-[11px] text-white/70 line-clamp-1 mt-0.5">
                                                    {youtubeVideos[0].desc}
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                </div>
                            </div>

                            {/* Kotak 2: Video 2 (Lebar / Utama - 7 Kolom) */}
                            <div className="lg:col-span-7">
                                <div className="relative group overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] bg-black border border-white/20 shadow-[0_15px_35px_rgba(0,0,0,0.2)] aspect-video transition-all duration-300 hover:shadow-2xl hover:border-emerald-500/40">
                                    {playingVideoId === youtubeVideos[1].id ? (
                                        <div className="relative w-full h-full">
                                            <iframe
                                                src={`https://www.youtube.com/embed/${youtubeVideos[1].id}?autoplay=1&rel=0&modestbranding=1`}
                                                title={youtubeVideos[1].title}
                                                className="w-full h-full border-0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                allowFullScreen
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setPlayingVideoId(null)}
                                                title="Tutup Video"
                                                className="absolute top-3 right-3 z-20 size-8 rounded-full bg-black/80 hover:bg-black text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all cursor-pointer shadow-lg active:scale-95"
                                            >
                                                <X className="size-4" />
                                            </button>
                                        </div>
                                    ) : (
                                        <div 
                                            onClick={() => setPlayingVideoId(youtubeVideos[1].id)}
                                            className="relative w-full h-full cursor-pointer overflow-hidden"
                                        >
                                            <img
                                                src={`https://img.youtube.com/vi/${youtubeVideos[1].id}/hqdefault.jpg`}
                                                alt={youtubeVideos[1].title}
                                                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                                loading="lazy"
                                            />
                                            <div className="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-black/20 group-hover:via-black/25 transition-all" />

                                            <div className="absolute top-3.5 left-4 z-10">
                                                <span className="px-3 py-1 rounded-full text-[10px] font-bold bg-white/20 text-white backdrop-blur-md border border-white/25">
                                                    {youtubeVideos[1].badge}
                                                </span>
                                            </div>

                                            <div className="absolute inset-0 flex items-center justify-center z-10">
                                                <div className="size-14 sm:size-16 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-400 group-hover:from-emerald-500 group-hover:to-teal-300 text-white flex items-center justify-center shadow-[0_0_30px_rgba(16,185,129,0.6)] group-hover:scale-110 transition-all duration-300">
                                                    <Play className="size-6 sm:size-7 fill-white translate-x-0.5" />
                                                </div>
                                            </div>

                                            <div className="absolute bottom-0 inset-x-0 p-4 sm:p-5 z-10">
                                                <h3 className="text-sm sm:text-base font-bold text-white line-clamp-1 group-hover:text-emerald-300 transition-colors">
                                                    {youtubeVideos[1].title}
                                                </h3>
                                                <p className="text-[11px] sm:text-xs text-white/70 line-clamp-1 mt-0.5">
                                                    {youtubeVideos[1].desc}
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                </div>
                            </div>

                        </div>

                        {/* ----------------------------------------------------
                            BARIS 2: KIRI LEBAR (7 Kolom) + KANAN SEDANG (5 Kolom)
                            (POLA BERSELANG-SELING PERSIS GAMBAR USER)
                            ---------------------------------------------------- */}
                        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
                            
                            {/* Kotak 3: Video 3 (Lebar / Utama - 7 Kolom) */}
                            <div className="lg:col-span-7">
                                <div className="relative group overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] bg-black border border-white/20 shadow-[0_15px_35px_rgba(0,0,0,0.2)] aspect-video transition-all duration-300 hover:shadow-2xl hover:border-emerald-500/40">
                                    {playingVideoId === youtubeVideos[2].id ? (
                                        <div className="relative w-full h-full">
                                            <iframe
                                                src={`https://www.youtube.com/embed/${youtubeVideos[2].id}?autoplay=1&rel=0&modestbranding=1`}
                                                title={youtubeVideos[2].title}
                                                className="w-full h-full border-0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                allowFullScreen
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setPlayingVideoId(null)}
                                                title="Tutup Video"
                                                className="absolute top-3 right-3 z-20 size-8 rounded-full bg-black/80 hover:bg-black text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all cursor-pointer shadow-lg active:scale-95"
                                            >
                                                <X className="size-4" />
                                            </button>
                                        </div>
                                    ) : (
                                        <div 
                                            onClick={() => setPlayingVideoId(youtubeVideos[2].id)}
                                            className="relative w-full h-full cursor-pointer overflow-hidden"
                                        >
                                            <img
                                                src={`https://img.youtube.com/vi/${youtubeVideos[2].id}/hqdefault.jpg`}
                                                alt={youtubeVideos[2].title}
                                                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                                loading="lazy"
                                            />
                                            <div className="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-black/20 group-hover:via-black/25 transition-all" />

                                            <div className="absolute top-3.5 left-4 z-10">
                                                <span className="px-3 py-1 rounded-full text-[10px] font-bold bg-white/20 text-white backdrop-blur-md border border-white/25">
                                                    {youtubeVideos[2].badge}
                                                </span>
                                            </div>

                                            <div className="absolute inset-0 flex items-center justify-center z-10">
                                                <div className="size-14 sm:size-16 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-400 group-hover:from-emerald-500 group-hover:to-teal-300 text-white flex items-center justify-center shadow-[0_0_30px_rgba(16,185,129,0.6)] group-hover:scale-110 transition-all duration-300">
                                                    <Play className="size-6 sm:size-7 fill-white translate-x-0.5" />
                                                </div>
                                            </div>

                                            <div className="absolute bottom-0 inset-x-0 p-4 sm:p-5 z-10">
                                                <h3 className="text-sm sm:text-base font-bold text-white line-clamp-1 group-hover:text-emerald-300 transition-colors">
                                                    {youtubeVideos[2].title}
                                                </h3>
                                                <p className="text-[11px] sm:text-xs text-white/70 line-clamp-1 mt-0.5">
                                                    {youtubeVideos[2].desc}
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                </div>
                            </div>

                            {/* Kotak 4: Video 4 (Kompak / Sedang - 5 Kolom) */}
                            <div className="lg:col-span-5">
                                <div className="relative group overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] bg-black border border-white/20 shadow-[0_15px_35px_rgba(0,0,0,0.2)] aspect-video transition-all duration-300 hover:shadow-2xl hover:border-emerald-500/40">
                                    {playingVideoId === youtubeVideos[3].id ? (
                                        <div className="relative w-full h-full">
                                            <iframe
                                                src={`https://www.youtube.com/embed/${youtubeVideos[3].id}?autoplay=1&rel=0&modestbranding=1`}
                                                title={youtubeVideos[3].title}
                                                className="w-full h-full border-0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                allowFullScreen
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setPlayingVideoId(null)}
                                                title="Tutup Video"
                                                className="absolute top-3 right-3 z-20 size-8 rounded-full bg-black/80 hover:bg-black text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all cursor-pointer shadow-lg active:scale-95"
                                            >
                                                <X className="size-4" />
                                            </button>
                                        </div>
                                    ) : (
                                        <div 
                                            onClick={() => setPlayingVideoId(youtubeVideos[3].id)}
                                            className="relative w-full h-full cursor-pointer overflow-hidden"
                                        >
                                            <img
                                                src={`https://img.youtube.com/vi/${youtubeVideos[3].id}/hqdefault.jpg`}
                                                alt={youtubeVideos[3].title}
                                                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                                loading="lazy"
                                            />
                                            <div className="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-black/20 group-hover:via-black/25 transition-all" />

                                            <div className="absolute top-3.5 left-4 z-10">
                                                <span className="px-3 py-1 rounded-full text-[10px] font-bold bg-white/20 text-white backdrop-blur-md border border-white/25">
                                                    {youtubeVideos[3].badge}
                                                </span>
                                            </div>

                                            <div className="absolute inset-0 flex items-center justify-center z-10">
                                                <div className="size-13 sm:size-14 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-400 group-hover:from-emerald-500 group-hover:to-teal-300 text-white flex items-center justify-center shadow-[0_0_30px_rgba(16,185,129,0.6)] group-hover:scale-110 transition-all duration-300">
                                                    <Play className="size-5 sm:size-6 fill-white translate-x-0.5" />
                                                </div>
                                            </div>

                                            <div className="absolute bottom-0 inset-x-0 p-4 sm:p-5 z-10">
                                                <h3 className="text-sm sm:text-base font-bold text-white line-clamp-1 group-hover:text-emerald-300 transition-colors">
                                                    {youtubeVideos[3].title}
                                                </h3>
                                                <p className="text-[11px] text-white/70 line-clamp-1 mt-0.5">
                                                    {youtubeVideos[3].desc}
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                </div>
                            </div>

                        </div>

                    </div>
                </section>


                {/* ========================================================
                    ISLAND: STRUKTUR ORGANISASI RESMI SK REKTOR (TENTANG KAMI) — 3D MODERN & JELAS
                    ======================================================== */}
                <section id="struktur" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/40 backdrop-blur-3xl border border-white/70 p-8 sm:p-12 lg:p-16 shadow-[0_20px_50px_rgba(10,77,46,0.06)]">
                    
                    {/* Header Struktur Organisasi (Clean & Minimalist Tanpa Sub-Header & Tanpa Paragraf) */}
                    <div className="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 pb-6 border-b border-slate-200/70">
                        <div className="max-w-2xl">
                            <h2 className="text-3xl sm:text-4xl lg:text-5xl font-heading font-black tracking-tight text-[#0E1A14] leading-[1.12]">
                                Struktur Organisasi &amp; <br className="hidden sm:inline" />
                                <span className="text-[#0A4D2E]">Kepemimpinan Medis</span>
                            </h2>
                        </div>

                        {/* Filter Tabs / Kategori Unit */}
                        <div className="flex flex-wrap items-center gap-2">
                            {['Semua', 'Pimpinan', 'Medis', 'Farmasi', 'Administrasi', 'Penunjang'].map((cat) => {
                                const isSelected = activeStaffFilter === cat;
                                return (
                                    <button
                                        key={cat}
                                        type="button"
                                        onClick={() => setActiveStaffFilter(cat)}
                                        className={`px-4 py-1.5 rounded-full text-xs font-bold transition-all duration-200 cursor-pointer ${
                                            isSelected
                                                ? 'bg-[#0A4D2E] text-white shadow-md scale-105'
                                                : 'bg-white/70 text-slate-600 hover:bg-white hover:text-[#0A4D2E] border border-white/80 backdrop-blur-md'
                                        }`}
                                    >
                                        {cat === 'Semua' ? 'Semua (19)' : cat}
                                    </button>
                                );
                            })}
                        </div>
                    </div>

                    {/* GALERI PHOTOCARD ELEGAN (EFEK KACA + GRADASI WARNA STUDIO + BAYANGAN NYATA DI FOTO) */}
                    <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 sm:gap-5">
                        {clinicStaffPhotocards
                            .filter((staff) => activeStaffFilter === 'Semua' || staff.category === activeStaffFilter)
                            .map((staff) => {
                                // Gradasi Studio Kustom Berdasarkan Kategori
                                const studioGradients = {
                                    'Pimpinan': 'from-[#042113] via-[#0A4D2E] to-[#127042]',
                                    'Medis': 'from-[#063025] via-[#0D5C46] to-[#148365]',
                                    'Farmasi': 'from-[#12213D] via-[#1E3A6D] to-[#2B5499]',
                                    'Administrasi': 'from-[#102B3F] via-[#184B6E] to-[#256B99]',
                                    'Penunjang': 'from-[#261E14] via-[#4D3A24] to-[#735737]'
                                };
                                const bgGrad = studioGradients[staff.category] || 'from-[#0A4D2E] to-[#06301D]';

                                return (
                                    <div
                                        key={staff.id}
                                        className="group relative rounded-[26px] bg-white/70 backdrop-blur-2xl p-3 border border-white/80 shadow-[0_12px_32px_rgba(10,77,46,0.08)] hover:shadow-[0_24px_50px_rgba(10,77,46,0.22)] hover:-translate-y-2.5 hover:border-emerald-300/80 transition-all duration-300 flex flex-col justify-between overflow-hidden"
                                    >
                                        {/* Shimmer Efek Kaca di Atas Kartu */}
                                        <div className="pointer-events-none absolute inset-x-0 top-0 h-20 bg-gradient-to-b from-white/60 to-transparent"></div>

                                        {/* Wadah Foto Portrait dengan Bayangan Tebal & Gradasi Warna Studio */}
                                        <div 
                                            className={`relative w-full overflow-hidden rounded-[20px] bg-gradient-to-br ${bgGrad} shadow-[0_12px_24px_rgba(0,0,0,0.32)] border border-white/40`} 
                                            style={{ aspectRatio: '3/4' }}
                                        >
                                            <img
                                                src={staff.photo}
                                                alt={staff.name}
                                                className="w-full h-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-108 contrast-[1.05] brightness-[1.02]"
                                                onError={(e) => {
                                                    e.target.onerror = null;
                                                    e.target.src = '/doctor-male.png';
                                                }}
                                            />
                                            
                                            {/* Bayangan Vignette Dalam di Foto */}
                                            <div className="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent pointer-events-none"></div>

                                            {/* Floating Pill Kaca di Atas Foto */}
                                            <div className="absolute top-2 left-2 z-10">
                                                <span className="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-black/40 backdrop-blur-md text-emerald-200 border border-white/30 shadow-md">
                                                    {staff.tag}
                                                </span>
                                            </div>

                                            {/* Label Unit di Bawah Foto */}
                                            <div className="absolute bottom-2 left-2.5 right-2.5 z-10">
                                                <span className="inline-block text-[10px] font-bold text-white drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)] truncate w-full">
                                                    {staff.unit}
                                                </span>
                                            </div>
                                        </div>

                                        {/* Informasi Profil di Bawah Foto */}
                                        <div className="pt-3 pb-1 px-1 flex flex-col justify-between flex-1 relative z-10">
                                            <div>
                                                <h4 className="font-heading font-black text-xs sm:text-[13px] text-[#0E1A14] leading-snug tracking-tight group-hover:text-[#0A4D2E] transition-colors line-clamp-1">
                                                    {staff.name}
                                                </h4>
                                                <div className="text-[10px] font-semibold text-[#0F7B45] truncate mt-0.5">
                                                    {staff.role}
                                                </div>
                                            </div>
                                            <div className="text-[9px] text-slate-500 line-clamp-2 mt-1.5 leading-relaxed font-medium">
                                                {staff.desc}
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                    </div>

                    {/* Footer Legal SK Rektor */}
                    <div className="mt-8 pt-4 border-t border-slate-200/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#5B6B62]">
                        <span className="font-medium text-center sm:text-left">
                            Bagan kepengurusan resmi berdasarkan Surat Keputusan (SK) Rektor Universitas Nahdlatul Ulama Surabaya.
                        </span>
                        <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-[#0A4D2E] text-[11px] font-bold border border-emerald-200/60 shrink-0">
                            <span className="size-1.5 rounded-full bg-[#0F7B45]"></span>
                            <span>19 Personel Resmi</span>
                        </div>
                    </div>

                </section>


                {/* ========================================================
                    ISLAND: LAYANAN KLINIK — JANTUNG 3D DENGAN 8 LAYANAN MEDIS (OPSI A: 4 KIRI & 4 KANAN)
                    ======================================================== */}
                <section id="layanan" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_12px_40px_rgba(10,77,46,0.04)]">
                    
                    {/* Header Layanan — Minimalist & Bersih Tanpa Paragraf & Tanpa Sub-Header */}
                    <div className="mb-6 max-w-3xl">
                        <h2 className="text-3xl sm:text-4xl lg:text-5xl font-heading font-black tracking-tight text-[#0E1A14] leading-[1.12]">
                            Layanan Klinik Terpadu <br className="hidden sm:inline" />
                            <span className="text-[#0A4D2E]">&amp; Berstandar Akreditasi</span>
                        </h2>
                    </div>

                    {/* TAMPILAN DESKTOP: FULL 360 DEGREE RADIAL ORBIT RING (BUKAN 4 KIRI 4 KANAN KAKU) */}
                    <div className="hidden lg:block relative w-full select-none" style={{ height: '760px' }}>
                        
                        {/* Lingkaran Orbit Konsentris */}
                        <div className="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <div className="size-[640px] rounded-full border border-dashed border-[#0F7B45]/20 animate-spin-slow"></div>
                            <div className="absolute size-[480px] rounded-full border border-emerald-800/10"></div>
                            <div className="absolute size-[340px] rounded-full bg-emerald-400/5 blur-3xl"></div>
                        </div>

                        {/* PUSAT ORBIT: JANTUNG 3D BERPUTAR & BERDETAK TRANSPARAN */}
                        <div className="absolute z-20" style={{ left: '50%', top: '50%', transform: 'translate(-50%, -50%)' }}>
                            <div className="relative pointer-events-none">
                                <div className="absolute inset-0 size-[280px] rounded-full bg-[#7CD66B]/25 blur-3xl pointer-events-none"></div>
                                <TransparentHeartbeat />
                            </div>
                        </div>

                        {/* 8 LAYANAN MELINGKAR PENUH 360 DERAJAT (JAM 12, 1:30, 3, 4:30, 6, 7:30, 9, 10:30) */}

                        {/* 1. JAM 12 (ATAS MURNI) — Kapsul Horizontal Lebar Melayang di Atas Jantung */}
                        <div className="absolute z-30 group" style={{ top: '15px', left: '50%', transform: 'translateX(-50%)', width: '420px' }}>
                            <div className="rounded-full bg-white/90 backdrop-blur-2xl px-6 py-3.5 border border-white shadow-[0_12px_32px_rgba(10,77,46,0.08)] hover:shadow-[0_20px_42px_rgba(10,77,46,0.18)] hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300 flex items-center justify-between gap-4">
                                <div className="flex items-center gap-3">
                                    <span className="font-mono text-xs font-black text-[#0A5C36] bg-emerald-100/80 px-2.5 py-1 rounded-full">01</span>
                                    <div>
                                        <h3 className="text-sm font-black text-[#0E1A14] group-hover:text-[#0A4D2E] transition-colors leading-tight">Pengobatan Umum</h3>
                                        <p className="text-[11px] text-[#5B6B62] line-clamp-1">Demam, infeksi saluran napas, hipertensi & flu.</p>
                                    </div>
                                </div>
                                <a href="https://wa.me/6282141190600?text=Halo%20Dokter%2C%20saya%20ingin%20Pengobatan%20Umum" target="_blank" rel="noreferrer" className="shrink-0 size-8 rounded-full bg-emerald-50 group-hover:bg-[#0A4D2E] text-[#0A4D2E] group-hover:text-white flex items-center justify-center transition-all shadow-xs">
                                    <ArrowRight className="size-4" />
                                </a>
                            </div>
                        </div>

                        {/* 2. JAM 1:30 (KANAN ATAS) — Kartu Organik Asimetris Lembut */}
                        <div className="absolute z-30 group" style={{ top: '110px', right: '3%', width: '270px' }}>
                            <div className="rounded-[32px] rounded-tl-lg bg-gradient-to-br from-white/95 to-emerald-50/50 backdrop-blur-2xl p-5 border border-white shadow-[0_12px_30px_rgba(10,77,46,0.07)] hover:shadow-[0_20px_40px_rgba(10,77,46,0.16)] hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300">
                                <div className="flex items-center justify-between mb-2">
                                    <span className="font-mono text-xs font-black text-[#0A5C36]/50">02</span>
                                    <span className="text-[10px] font-bold uppercase text-[#0A5C36] bg-emerald-100/80 px-2 py-0.5 rounded-full">Keluarga Berencana</span>
                                </div>
                                <h3 className="text-sm font-black text-[#0E1A14] group-hover:text-[#0A4D2E] transition-colors mb-1">KB Injeksi</h3>
                                <p className="text-[11px] text-[#5B6B62] leading-relaxed mb-2.5">KB suntik 1 & 3 bulan aman dengan bidan profesional.</p>
                                <a href="https://wa.me/6282141190600?text=Halo%2C%20konsultasi%20KB%20Injeksi" target="_blank" rel="noreferrer" className="inline-flex items-center gap-1 text-[11px] font-bold text-[#0F7B45] group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span><ArrowRight className="size-3" />
                                </a>
                            </div>
                        </div>

                        {/* 3. JAM 3 (KANAN MURNI) — Kartu Organik Lengkung Sisi Kanan */}
                        <div className="absolute z-30 group" style={{ top: '50%', right: '0%', transform: 'translateY(-50%)', width: '275px' }}>
                            <div className="rounded-[28px] rounded-bl-[36px] bg-white/95 backdrop-blur-2xl p-5 border border-white shadow-[0_12px_30px_rgba(10,77,46,0.07)] hover:shadow-[0_20px_40px_rgba(10,77,46,0.16)] hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300">
                                <div className="flex items-center justify-between mb-2">
                                    <span className="font-mono text-xs font-black text-[#0A5C36]/50">03</span>
                                    <span className="text-[10px] font-bold uppercase text-[#0A5C36] bg-emerald-100/80 px-2 py-0.5 rounded-full">Tindakan Steril</span>
                                </div>
                                <h3 className="text-sm font-black text-[#0E1A14] group-hover:text-[#0A4D2E] transition-colors mb-1">Rawat Luka</h3>
                                <p className="text-[11px] text-[#5B6B62] leading-relaxed mb-2.5">Perawatan luka diabetes, luka bakar & perban autoklaf.</p>
                                <a href="https://wa.me/6282141190600?text=Halo%2C%20butuh%20Rawat%20Luka" target="_blank" rel="noreferrer" className="inline-flex items-center gap-1 text-[11px] font-bold text-[#0F7B45] group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span><ArrowRight className="size-3" />
                                </a>
                            </div>
                        </div>

                        {/* 4. JAM 4:30 (KANAN BAWAH) — Kartu Organik Asimetris Bawah */}
                        <div className="absolute z-30 group" style={{ bottom: '105px', right: '3%', width: '270px' }}>
                            <div className="rounded-[34px] rounded-tr-[38px] bg-gradient-to-br from-white/95 to-emerald-50/50 backdrop-blur-2xl p-5 border border-white shadow-[0_12px_30px_rgba(10,77,46,0.07)] hover:shadow-[0_20px_40px_rgba(10,77,46,0.16)] hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300">
                                <div className="flex items-center justify-between mb-2">
                                    <span className="font-mono text-xs font-black text-[#0A5C36]/50">04</span>
                                    <span className="text-[10px] font-bold uppercase text-[#0A5C36] bg-emerald-100/80 px-2 py-0.5 rounded-full">Hasil 5 Menit</span>
                                </div>
                                <h3 className="text-sm font-black text-[#0E1A14] group-hover:text-[#0A4D2E] transition-colors mb-1">Laboratorium Sederhana</h3>
                                <p className="text-[11px] text-[#5B6B62] leading-relaxed mb-2.5">Cek cepat GDA, Asam Urat, dan Kolesterol instan.</p>
                                <a href="https://wa.me/6282141190600?text=Halo%2C%20cek%20Laboratorium" target="_blank" rel="noreferrer" className="inline-flex items-center gap-1 text-[11px] font-bold text-[#0F7B45] group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span><ArrowRight className="size-3" />
                                </a>
                            </div>
                        </div>

                        {/* 5. JAM 6 (BAWAH MURNI) — Kapsul Horizontal Lebar Melayang di Bawah Jantung */}
                        <div className="absolute z-30 group" style={{ bottom: '15px', left: '50%', transform: 'translateX(-50%)', width: '420px' }}>
                            <div className="rounded-full bg-white/90 backdrop-blur-2xl px-6 py-3.5 border border-white shadow-[0_12px_32px_rgba(10,77,46,0.08)] hover:shadow-[0_20px_42px_rgba(10,77,46,0.18)] hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300 flex items-center justify-between gap-4">
                                <div className="flex items-center gap-3">
                                    <span className="font-mono text-xs font-black text-[#0A5C36] bg-emerald-100/80 px-2.5 py-1 rounded-full">05</span>
                                    <div>
                                        <h3 className="text-sm font-black text-[#0E1A14] group-hover:text-[#0A4D2E] transition-colors leading-tight">Operasi Kecil (Bedah Minor)</h3>
                                        <p className="text-[11px] text-[#5B6B62] line-clamp-1">Pembedahan mata ikan, ekstraksi kuku & rawat luka bedah.</p>
                                    </div>
                                </div>
                                <a href="https://wa.me/6282141190600?text=Halo%20Dokter%2C%20saya%20ingin%20Operasi%20Kecil" target="_blank" rel="noreferrer" className="shrink-0 size-8 rounded-full bg-emerald-50 group-hover:bg-[#0A4D2E] text-[#0A4D2E] group-hover:text-white flex items-center justify-center transition-all shadow-xs">
                                    <ArrowRight className="size-4" />
                                </a>
                            </div>
                        </div>

                        {/* 6. JAM 7:30 (KIRI BAWAH) — Kartu Organik Asimetris Bawah Kiri */}
                        <div className="absolute z-30 group" style={{ bottom: '105px', left: '3%', width: '270px' }}>
                            <div className="rounded-[34px] rounded-tl-[38px] bg-gradient-to-br from-white/95 to-emerald-50/50 backdrop-blur-2xl p-5 border border-white shadow-[0_12px_30px_rgba(10,77,46,0.07)] hover:shadow-[0_20px_40px_rgba(10,77,46,0.16)] hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300">
                                <div className="flex items-center justify-between mb-2">
                                    <span className="font-mono text-xs font-black text-[#0A5C36]/50">06</span>
                                    <span className="text-[10px] font-bold uppercase text-[#0A5C36] bg-emerald-100/80 px-2 py-0.5 rounded-full">Corpus Alienum</span>
                                </div>
                                <h3 className="text-sm font-black text-[#0E1A14] group-hover:text-[#0A4D2E] transition-colors mb-1">Pengeluaran Benda Asing</h3>
                                <p className="text-[11px] text-[#5B6B62] leading-relaxed mb-2.5">Ekstraksi higienis benda asing di telinga atau hidung.</p>
                                <a href="https://wa.me/6282141190600?text=Halo%2C%20bantuan%20Pengeluaran%20Benda%20Asing" target="_blank" rel="noreferrer" className="inline-flex items-center gap-1 text-[11px] font-bold text-[#0F7B45] group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span><ArrowRight className="size-3" />
                                </a>
                            </div>
                        </div>

                        {/* 7. JAM 9 (KIRI MURNI) — Kartu Organik Lengkung Sisi Kiri */}
                        <div className="absolute z-30 group" style={{ top: '50%', left: '0%', transform: 'translateY(-50%)', width: '275px' }}>
                            <div className="rounded-[28px] rounded-br-[36px] bg-white/95 backdrop-blur-2xl p-5 border border-white shadow-[0_12px_30px_rgba(10,77,46,0.07)] hover:shadow-[0_20px_40px_rgba(10,77,46,0.16)] hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300">
                                <div className="flex items-center justify-between mb-2">
                                    <span className="font-mono text-xs font-black text-[#0A5C36]/50">07</span>
                                    <span className="text-[10px] font-bold uppercase text-[#0A5C36] bg-emerald-100/80 px-2 py-0.5 rounded-full">Inhalasi O2</span>
                                </div>
                                <h3 className="text-sm font-black text-[#0E1A14] group-hover:text-[#0A4D2E] transition-colors mb-1">Nebulizer</h3>
                                <p className="text-[11px] text-[#5B6B62] leading-relaxed mb-2.5">Terapi bronkodilator untuk asma akut & batuk sesak.</p>
                                <a href="https://wa.me/6282141190600?text=Halo%2C%20penanganan%20Nebulizer" target="_blank" rel="noreferrer" className="inline-flex items-center gap-1 text-[11px] font-bold text-[#0F7B45] group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span><ArrowRight className="size-3" />
                                </a>
                            </div>
                        </div>

                        {/* 8. JAM 10:30 (KIRI ATAS) — Kartu Organik Asimetris Kiri Atas */}
                        <div className="absolute z-30 group" style={{ top: '110px', left: '3%', width: '270px' }}>
                            <div className="rounded-[32px] rounded-tr-lg bg-gradient-to-br from-white/95 to-emerald-50/50 backdrop-blur-2xl p-5 border border-white shadow-[0_12px_30px_rgba(10,77,46,0.07)] hover:shadow-[0_20px_40px_rgba(10,77,46,0.16)] hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300">
                                <div className="flex items-center justify-between mb-2">
                                    <span className="font-mono text-xs font-black text-[#0A5C36]/50">08</span>
                                    <span className="text-[10px] font-bold uppercase text-[#0A5C36] bg-emerald-100/80 px-2 py-0.5 rounded-full">Faskes Primer</span>
                                </div>
                                <h3 className="text-sm font-black text-[#0E1A14] group-hover:text-[#0A4D2E] transition-colors mb-1">Dan Lain Sebagainya</h3>
                                <p className="text-[11px] text-[#5B6B62] leading-relaxed mb-2.5">Surat sehat, edukasi gizi & rujukan BPJS terpadu.</p>
                                <a href="https://wa.me/6282141190600?text=Halo%2C%20layanan%20klinik%20lainnya" target="_blank" rel="noreferrer" className="inline-flex items-center gap-1 text-[11px] font-bold text-[#0F7B45] group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span><ArrowRight className="size-3" />
                                </a>
                            </div>
                        </div>

                    </div>

                    {/* TAMPILAN MOBILE: KARTU-KARTU ORGANIK RESPONSIVE */}
                    <div className="lg:hidden grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-4">
                        {[
                            { no: '01', title: 'Pengobatan Umum', badge: 'Pemeriksaan Primer', desc: 'Demam akut, infeksi pernapasan, hipertensi & flu harian.' },
                            { no: '02', title: 'KB Injeksi', badge: 'Keluarga Berencana', desc: 'Suntik KB 1 & 3 bulan aman dengan bidan profesional.' },
                            { no: '03', title: 'Rawat Luka', badge: 'Tindakan Steril', desc: 'Perawatan luka diabetes, luka bakar & balut autoklaf.' },
                            { no: '04', title: 'Laboratorium Sederhana', badge: 'Hasil 5 Menit', desc: 'Skrining cepat GDA, Asam Urat, dan Kolesterol instan.' },
                            { no: '05', title: 'Operasi Kecil', badge: 'Bedah Minor', desc: 'Pembedahan mata ikan, ekstraksi kuku & hecting luka.' },
                            { no: '06', title: 'Pengeluaran Benda Asing', badge: 'Corpus Alienum', desc: 'Ekstraksi aman benda asing di telinga dan hidung.' },
                            { no: '07', title: 'Nebulizer', badge: 'Inhalasi O2', desc: 'Terapi bronkodilator untuk asma akut & batuk sesak.' },
                            { no: '08', title: 'Dan Lain Sebagainya', badge: 'Faskes Primer', desc: 'Surat sehat resmi, edukasi gizi & rujukan BPJS.' },
                        ].map((svc, i) => (
                            <div key={i} className="rounded-2xl bg-white/90 backdrop-blur-md p-4 border border-white/80 shadow-xs">
                                <div className="flex items-center justify-between mb-1.5">
                                    <span className="font-mono text-xs font-black text-[#0A5C36]/50">0{i+1}</span>
                                    <span className="text-[10px] font-bold uppercase text-[#0A5C36] bg-emerald-100/70 px-2 py-0.5 rounded-full">{svc.badge}</span>
                                </div>
                                <h4 className="text-sm font-black text-[#0E1A14] mb-1">{svc.title}</h4>
                                <p className="text-[11px] text-[#5B6B62] leading-relaxed">{svc.desc}</p>
                            </div>
                        ))}
                    </div>

                </section>


                {/* ========================================================
                    ISLAND: FASILITAS KLINIK — CAROUSEL BUSUR 3D SOLAR ARC
                    ======================================================== */}
                <section id="fasilitas" className="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-white/30 backdrop-blur-3xl border border-white/60 p-8 sm:p-14 lg:p-20 shadow-[0_12px_40px_rgba(10,77,46,0.04)]">
                    
                    {/* Header Fasilitas Bersih & Berwibawa */}
                    <div className="mb-8 sm:mb-10 pb-6 border-b border-[#0A4D2E]/10">

                        <h2 className="text-3xl sm:text-4xl lg:text-[2.75rem] font-black tracking-tight text-[#0E1A14] leading-[1.15]">
                            Sarana & Fasilitas Medis <br className="hidden sm:inline" />
                            <span className="text-[#0A4D2E]">Lengkap & Terstandar</span>
                        </h2>
                        
                    </div>

                    {/* 3D SOLAR ARC CAROUSEL (LENGKUNGAN BUSUR MATAHARI DENGAN 8 FASILITAS ASLI) */}
                    <div 
                        className="relative overflow-hidden py-12 select-none" 
                        style={{ height: '760px', margin: '0 -20px' }}
                    >
                        {clinicFacilities.map((facility, idx) => {
                            const N = clinicFacilities.length;
                            let offset = ((idx - activeServiceIdx + N) % N);
                            if (offset > N / 2) offset -= N;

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
                                    key={facility.id}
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
                                    {/* Bayangan Bawah Realistis */}
                                    <div className="absolute -bottom-7 inset-x-8 h-20 rounded-[44px] bg-black/45 blur-2xl -z-10 opacity-75 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500 pointer-events-none"></div>
                                    <div className="absolute -bottom-3 inset-x-12 h-14 rounded-[40px] bg-[#0A4D2E]/35 blur-xl -z-10 opacity-60 pointer-events-none"></div>

                                    {/* Wadah Kartu Dalam */}
                                    <div 
                                        className="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/40 transition-transform duration-500 group-hover:scale-[1.02]"
                                        style={{
                                            boxShadow: '0 28px 56px -14px rgba(0, 0, 0, 0.45), 0 14px 28px -10px rgba(10, 77, 46, 0.3), inset 0 0 0 1px rgba(255, 255, 255, 0.35)',
                                        }}
                                    >
                                        {/* Foto Full Bleed */}
                                        <img 
                                            src={facility.image} 
                                            alt={facility.title}
                                            className="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 contrast-[1.08] brightness-[1.02] saturate-[1.12]"
                                        />

                                        {/* Gradasi Zamrud UNUSA */}
                                        <div className="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/92 via-[#0F7B45]/45 to-transparent pointer-events-none transition-opacity duration-300 group-hover:opacity-85"></div>

                                        {/* Shimmer Glass Top */}
                                        <div className="absolute top-0 left-0 right-0 h-1/3 bg-gradient-to-b from-white/30 to-transparent pointer-events-none"></div>

                                        {/* Floating Top Badge */}
                                        <div className="relative z-10 flex items-start justify-between gap-2">
                                            <span className="inline-block rounded-full bg-white/30 backdrop-blur-xl px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-white border border-white/50 shadow-md">
                                                {facility.badge}
                                            </span>
                                            <span className="grid size-10 place-items-center rounded-full bg-white/95 backdrop-blur-md text-[#0A4D2E] shadow-xl transition-all duration-300 group-hover:scale-110 group-hover:bg-white">
                                                <ArrowUpRight className="size-4 stroke-[3]" />
                                            </span>
                                        </div>

                                        {/* Bottom Text: Judul & Deskripsi */}
                                        <div className="absolute bottom-9 left-7 right-7 z-10">
                                            <h3 className="text-2xl font-black leading-snug tracking-tight text-white drop-shadow-md mb-2.5">
                                                {facility.title}
                                            </h3>
                                            <p className="text-xs sm:text-sm leading-relaxed text-white/95 font-medium line-clamp-3 drop-shadow-sm border-t border-white/25 pt-3">
                                                {facility.desc}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>

                    {/* PAGINATION DOTS (8 FASILITAS) */}
                    <div className="mt-2 flex items-center justify-center gap-2">
                        {clinicFacilities.map((_, i) => (
                            <button
                                key={i}
                                onClick={() => setActiveServiceIdx(i)}
                                className={`h-2 rounded-full transition-all duration-300 cursor-pointer border-0 ${
                                    activeServiceIdx === i 
                                        ? 'w-8 bg-[#0F7B45] shadow-sm' 
                                        : 'w-2 bg-slate-300 hover:bg-slate-400'
                                }`}
                                aria-label={`Pilih Fasilitas ${i + 1}`}
                            />
                        ))}
                    </div>

                    {/* Mobile fallback */}
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:hidden mt-4">
                        {clinicFacilities.map((facility) => (
                            <div 
                                key={facility.id} 
                                className="relative block rounded-3xl p-6 text-white shadow-xl overflow-hidden min-h-[260px] flex flex-col justify-end"
                            >
                                <img src={facility.image} alt={facility.title} className="absolute inset-0 h-full w-full object-cover" />
                                <div className="absolute inset-0 bg-gradient-to-t from-[#06301d] via-[#0A4D2E]/80 to-transparent"></div>
                                <div className="relative z-10">
                                    <span className="inline-block rounded-full bg-white/20 backdrop-blur-md px-3 py-1 text-[10px] font-black uppercase tracking-wider text-[#F2B705] mb-2 border border-white/20">
                                        {facility.badge}
                                    </span>
                                    <h3 className="text-lg font-bold mb-1.5">{facility.title}</h3>
                                    <p className="text-xs text-white/85 leading-relaxed">{facility.desc}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </section>


                {/* ========================================================
                    ISLAND 6: KALKULATOR KESEHATAN MULTI-TOOL (SARAN BU SULIS)
                    ======================================================== */}
                <section id="kalkulator" className="relative w-full overflow-hidden rounded-[2.5rem] sm:rounded-[3rem] bg-white/50 backdrop-blur-3xl border border-white/80 p-6 sm:p-8 lg:p-10 shadow-[0_20px_50px_rgba(10,77,46,0.06)]">
                    
                    {/* Header Section — Bersih, Kompak & Terpadu */}
                    <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-8 pb-5 border-b border-slate-200/80">
                        <div>
                            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-[#0A5C36] text-[11px] font-bold border border-emerald-200/60 shadow-2xs mb-2">
                                <Sparkles className="size-3 text-[#F2B705]" />
                                Skrining Mandiri Digital
                            </div>
                            <h2 className="text-2xl sm:text-3xl lg:text-4xl font-heading font-black tracking-tight text-[#0E1A14]">
                                Kalkulator Kesehatan <span className="text-[#0A4D2E]">Interaktif</span>
                            </h2>
                        </div>

                        {/* Switcher Tab 4 Alat — Modern Glassmorphism Pill */}
                        <div className="inline-flex flex-wrap p-1.5 rounded-2xl bg-white/80 backdrop-blur-xl border border-white/90 shadow-sm">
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
                                        className={`inline-flex items-center gap-2 rounded-xl px-3 sm:px-4 py-2 text-xs font-bold transition-all duration-300 cursor-pointer ${
                                            isActive 
                                                ? 'bg-[#0A4D2E] text-white shadow-md scale-[1.02]' 
                                                : 'text-[#4A5D52] hover:text-[#0A4D2E] hover:bg-white/70'
                                        }`}
                                    >
                                        <Icon className="size-3.5" />
                                        <span>{tab.label}</span>
                                    </button>
                                );
                            })}
                        </div>
                    </div>

                    {/* KONTEN KALKULATOR UTAMA DENGAN DUA KOLOM PADAT & SEIMBANG */}
                    {(() => {
                        // 1. HITUNG HASIL BERDASARKAN TAB AKTIF
                        let valDisplay = '0';
                        let unit = '';
                        let title = '';
                        let standardTag = '';
                        let statusText = 'Normal';
                        let statusColor = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
                        let gaugePercent = 50;
                        let advice = '';
                        let targetRange = '';
                        let riskLevel = 'Rendah (Aman)';
                        let clinicalGuide = '';

                        if (calcTab === 'bmi') {
                            title = 'Indeks Massa Tubuh (BMI / IMT)';
                            standardTag = 'Standar WHO & Kemenkes RI';
                            unit = 'kg/m²';
                            clinicalGuide = 'Klasifikasi Kemenkes RI: <18.5 (Underweight) • 18.5–24.9 (Normal/Ideal) • 25.0–29.9 (Kelebihan BB) • ≥30.0 (Obesitas). Pengukuran akurat rasio lingkar perut & komposisi lemak tubuh dapat dikonfirmasi di ruang periksa faskes.';
                            const bmi = calculateBMI();
                            if (bmi) {
                                valDisplay = bmi.value;
                                statusText = bmi.category;
                                targetRange = 'Rentang Ideal Normal: 18.5 – 24.9';
                                if (bmi.value < 18.5) {
                                    gaugePercent = Math.max(10, (bmi.value / 18.5) * 25);
                                    statusColor = 'text-sky-700 bg-sky-100/90 border-sky-300';
                                    riskLevel = 'Perlu Nutrisi Tambahan';
                                    advice = 'Tingkatkan asupan kalori bernutrisi seimbang & perbanyak protein.';
                                } else if (bmi.value <= 24.9) {
                                    gaugePercent = 25 + ((bmi.value - 18.5) / 6.4) * 35;
                                    statusColor = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
                                    riskLevel = 'Sangat Sehat (Ideal)';
                                    advice = 'Pertahankan pola makan seimbang dan olahraga teratur 150 menit/minggu.';
                                } else if (bmi.value <= 29.9) {
                                    gaugePercent = 60 + ((bmi.value - 25) / 4.9) * 25;
                                    statusColor = 'text-amber-700 bg-amber-100/90 border-amber-300';
                                    riskLevel = 'Waspada (Pre-Obesitas)';
                                    advice = 'Batasi konsumsi gula, karbohidrat olahan, dan tingkatkan kardio harian.';
                                } else {
                                    gaugePercent = Math.min(100, 85 + ((bmi.value - 30) / 10) * 15);
                                    statusColor = 'text-rose-700 bg-rose-100/90 border-rose-300';
                                    riskLevel = 'Risiko Tinggi (Obesitas)';
                                    advice = 'Sangat disarankan konsultasi panduan nutrisi medis dengan dokter faskes.';
                                }
                            }
                        } else if (calcTab === 'tensi') {
                            title = 'Interpretasi Tekanan Darah Klinis';
                            standardTag = 'Panduan JNC-8 & AHA';
                            unit = 'mmHg';
                            clinicalGuide = 'Panduan JNC-8: Normal (<120/<80) • Pre-Hipertensi (120–129/<80) • Hipertensi Tk 1 (130–139/80–89) • Hipertensi Tk 2 (≥140/≥90). Sebelum tensi dianjurkan duduk rileks 5 menit dan hindari kopi/rokok 30 menit sebelumnya.';
                            const tensi = calculateTensi();
                            if (tensi) {
                                valDisplay = `${tensiSys}/${tensiDia}`;
                                statusText = tensi.category;
                                targetRange = 'Target Normal: <120 / <80 mmHg';
                                const s = parseInt(tensiSys) || 120;
                                gaugePercent = Math.min(100, Math.max(10, ((s - 90) / 90) * 100));
                                if (s < 120) {
                                    statusColor = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
                                    riskLevel = 'Optimal Sehat';
                                    advice = 'Pertahankan tekanan darah stabil dengan mengurangi asupan natrium/garam.';
                                } else if (s <= 129) {
                                    statusColor = 'text-amber-700 bg-amber-100/90 border-amber-300';
                                    riskLevel = 'Pre-Hipertensi';
                                    advice = 'Batasi garam < 1 sendok teh/hari dan kelola stres dengan relaksasi.';
                                } else {
                                    statusColor = 'text-rose-700 bg-rose-100/90 border-rose-300';
                                    riskLevel = 'Hipertensi Klinis';
                                    advice = 'Segera periksakan tensi berkala ke ruang periksa Klinik UNUSA.';
                                }
                            }
                        } else if (calcTab === 'gda') {
                            title = 'Interpretasi Kadar Glukosa Darah';
                            standardTag = 'Standar PERKENI 2021';
                            unit = 'mg/dL';
                            clinicalGuide = 'Standar PERKENI 2021: Puasa >8 Jam (Normal: 70–99, Pre-Diabetes: 100–125, Diabetes: ≥126). Sewaktu / 2 Jam Pasca Makan (Normal: <140, Pre-Diabetes: 140–199, Diabetes: ≥200). Hasil abnormal dikonfirmasi uji lab instan faskes.';
                            const gda = calculateGDA();
                            if (gda) {
                                valDisplay = gdaVal;
                                statusText = gda.category;
                                const val = parseInt(gdaVal) || 110;
                                targetRange = gdaCondition === 'puasa' ? 'Target Puasa: 70 – 99 mg/dL' : 'Target Sewaktu: < 140 mg/dL';
                                gaugePercent = Math.min(100, Math.max(10, ((val - 60) / 200) * 100));
                                if (val < 140) {
                                    statusColor = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
                                    riskLevel = 'Normal Terkendali';
                                    advice = 'Kadar gula dalam batas aman. Pertahankan pola makan serat tinggi.';
                                } else if (val <= 199) {
                                    statusColor = 'text-amber-700 bg-amber-100/90 border-amber-300';
                                    riskLevel = 'Waspada (Pre-Diabetes)';
                                    advice = 'Kurangi minuman manis, camilan olahan, dan jadwalkan cek GDA berkala.';
                                } else {
                                    statusColor = 'text-rose-700 bg-rose-100/90 border-rose-300';
                                    riskLevel = 'Risiko Tinggi (Diabetes)';
                                    advice = 'Lakukan skrining konfirmasi laboratorium lengkap 5 menit di Klinik UNUSA.';
                                }
                            }
                        } else if (calcTab === 'kalori') {
                            title = 'Kebutuhan Kalori Harian (TDEE & BMR)';
                            standardTag = 'Formula Mifflin-St Jeor';
                            unit = 'kkal/hari';
                            clinicalGuide = 'Formula Mifflin-St Jeor: BMR (Basal Metabolic Rate) adalah kebutuhan energi minimal saat istirahat total. TDEE (Total Daily Energy Expenditure) adalah kebutuhan energi riil harian berdasarkan tingkat aktivitas fisik Anda.';
                            const kal = calculateKalori();
                            if (kal) {
                                valDisplay = kal.tdee;
                                statusText = `BMR: ${kal.bmr} kkal`;
                                targetRange = `Pemeliharaan: ${kal.tdee} kkal/hari`;
                                gaugePercent = Math.min(100, Math.max(15, (parseInt(kal.tdee) / 3200) * 100));
                                statusColor = 'text-emerald-700 bg-emerald-100/90 border-emerald-300';
                                riskLevel = 'Kebutuhan Metabolisme';
                                advice = `Defisit 400 kkal (${kal.tdee - 400} kkal) untuk turun BB, atau surplus 400 kkal untuk naik BB.`;
                            }
                        }

                        // Konversi gaugePercent (0-100%) ke rotasi jarum (-90 derajat ke +90 derajat)
                        const needleRotation = -90 + (gaugePercent / 100) * 180;

                        let activeZone = 1;
                        if (gaugePercent < 25) activeZone = 0;
                        else if (gaugePercent <= 58) activeZone = 1;
                        else if (gaugePercent <= 82) activeZone = 2;
                        else activeZone = 3;

                        const zoneLabels = {
                            bmi: [
                                { label: 'Underweight', sub: '< 18.5', color: 'bg-sky-500' },
                                { label: 'Normal / Ideal', sub: '18.5 - 24.9', color: 'bg-emerald-500' },
                                { label: 'Pre-Obesitas', sub: '25.0 - 29.9', color: 'bg-amber-500' },
                                { label: 'Obesitas', sub: '≥ 30.0', color: 'bg-rose-500' }
                            ],
                            tensi: [
                                { label: 'Hipotensi', sub: '< 90/60', color: 'bg-sky-500' },
                                { label: 'Optimal Normal', sub: '< 120/80', color: 'bg-emerald-500' },
                                { label: 'Pre-Hipertensi', sub: '120-129', color: 'bg-amber-500' },
                                { label: 'Hipertensi', sub: '≥ 130/80', color: 'bg-rose-500' }
                            ],
                            gda: [
                                { label: 'Rendah', sub: '< 70 mg/dL', color: 'bg-sky-500' },
                                { label: 'Normal Faskes', sub: gdaCondition === 'puasa' ? '70-99' : '< 140', color: 'bg-emerald-500' },
                                { label: 'Pre-Diabetes', sub: gdaCondition === 'puasa' ? '100-125' : '140-199', color: 'bg-amber-500' },
                                { label: 'Diabetes', sub: gdaCondition === 'puasa' ? '≥ 126' : '≥ 200', color: 'bg-rose-500' }
                            ],
                            kalori: [
                                { label: 'Defisit Ketat', sub: '-500 kkal', color: 'bg-sky-500' },
                                { label: 'Defisit Sehat', sub: '-300 kkal', color: 'bg-emerald-500' },
                                { label: 'Maintenance', sub: 'TDEE Pas', color: 'bg-amber-500' },
                                { label: 'Surplus Bulking', sub: '+350 kkal', color: 'bg-purple-500' }
                            ]
                        }[calcTab] || [];

                        return (
                            <div className="grid lg:grid-cols-12 gap-6 items-stretch">
                                
                                {/* KOLOM KIRI: PANEL PARAMETER KLINIS (PADAT, RAPI, LENGKAP) */}
                                <div className="lg:col-span-7 rounded-3xl bg-white/90 backdrop-blur-xl p-6 sm:p-7 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                                    
                                    {/* Header Panel Kiri */}
                                    <div>
                                        <div className="flex items-center justify-between pb-3 border-b border-slate-100">
                                            <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-[#0A5C36] text-[11px] font-bold border border-emerald-200/60 shadow-2xs">
                                                <Sparkles className="size-3 text-[#F2B705]" />
                                                {standardTag}
                                            </span>
                                            <span className="text-xs font-semibold text-slate-400">Parameter Pasien</span>
                                        </div>
                                        <h3 className="mt-3 text-xl sm:text-2xl font-heading font-black text-[#0E1A14] tracking-tight">
                                            {title}
                                        </h3>
                                    </div>

                                    {/* Form Kontrol Sesuai Tab */}
                                    <div className="space-y-4">
                                        {calcTab === 'bmi' && (
                                            <>
                                                <div className="grid sm:grid-cols-2 gap-4">
                                                    <div className="rounded-2xl bg-slate-50/80 p-4 border border-slate-200/60">
                                                        <div className="flex justify-between items-center mb-2">
                                                            <label className="text-xs font-bold text-slate-700">Tinggi Badan</label>
                                                            <span className="text-sm font-black text-[#0F7B45] font-mono bg-white px-2.5 py-0.5 rounded-lg border border-slate-200 shadow-2xs">{bmiHeight} cm</span>
                                                        </div>
                                                        <input 
                                                            type="range" 
                                                            min="120" 
                                                            max="220" 
                                                            value={bmiHeight} 
                                                            onChange={(e) => setBmiHeight(e.target.value)} 
                                                            className="w-full accent-[#0A5C36] cursor-pointer"
                                                        />
                                                    </div>

                                                    <div className="rounded-2xl bg-slate-50/80 p-4 border border-slate-200/60">
                                                        <div className="flex justify-between items-center mb-2">
                                                            <label className="text-xs font-bold text-slate-700">Berat Badan</label>
                                                            <span className="text-sm font-black text-[#0F7B45] font-mono bg-white px-2.5 py-0.5 rounded-lg border border-slate-200 shadow-2xs">{bmiWeight} kg</span>
                                                        </div>
                                                        <input 
                                                            type="range" 
                                                            min="30" 
                                                            max="160" 
                                                            value={bmiWeight} 
                                                            onChange={(e) => setBmiWeight(e.target.value)} 
                                                            className="w-full accent-[#0A5C36] cursor-pointer"
                                                        />
                                                    </div>
                                                </div>

                                                {/* Simulasi Cepat Preset Chips */}
                                                <div className="flex flex-wrap items-center gap-1.5 pt-1">
                                                    <span className="text-[11px] font-bold text-slate-500 mr-1 flex items-center gap-1">
                                                        <Sparkles className="size-3 text-[#F2B705]" /> Preset Cepat:
                                                    </span>
                                                    {[
                                                        { label: 'Underweight (45kg)', h: '165', w: '45' },
                                                        { label: 'Ideal (58kg)', h: '165', w: '58' },
                                                        { label: 'Pre-Obesitas (74kg)', h: '165', w: '74' },
                                                        { label: 'Obesitas (92kg)', h: '165', w: '92' },
                                                    ].map((preset, idx) => (
                                                        <button
                                                            key={idx}
                                                            type="button"
                                                            onClick={() => { setBmiHeight(preset.h); setBmiWeight(preset.w); }}
                                                            className="text-[11px] px-2.5 py-1 rounded-lg bg-emerald-50/90 hover:bg-emerald-100 text-[#0A5C36] font-bold border border-emerald-200/70 transition-all cursor-pointer hover:scale-105 active:scale-95 shadow-2xs"
                                                        >
                                                            {preset.label}
                                                        </button>
                                                    ))}
                                                </div>
                                            </>
                                        )}

                                        {calcTab === 'tensi' && (
                                            <>
                                                <div className="grid sm:grid-cols-2 gap-4">
                                                    <div className="rounded-2xl bg-slate-50/80 p-4 border border-slate-200/60">
                                                        <div className="flex justify-between items-center mb-2">
                                                            <label className="text-xs font-bold text-slate-700">Sistolik (Atas)</label>
                                                            <span className="text-sm font-black text-[#0F7B45] font-mono bg-white px-2.5 py-0.5 rounded-lg border border-slate-200 shadow-2xs">{tensiSys} mmHg</span>
                                                        </div>
                                                        <input 
                                                            type="range" 
                                                            min="80" 
                                                            max="220" 
                                                            value={tensiSys} 
                                                            onChange={(e) => setTensiSys(e.target.value)} 
                                                            className="w-full accent-[#0A5C36] cursor-pointer"
                                                        />
                                                    </div>

                                                    <div className="rounded-2xl bg-slate-50/80 p-4 border border-slate-200/60">
                                                        <div className="flex justify-between items-center mb-2">
                                                            <label className="text-xs font-bold text-slate-700">Diastolik (Bawah)</label>
                                                            <span className="text-sm font-black text-[#0F7B45] font-mono bg-white px-2.5 py-0.5 rounded-lg border border-slate-200 shadow-2xs">{tensiDia} mmHg</span>
                                                        </div>
                                                        <input 
                                                            type="range" 
                                                            min="50" 
                                                            max="140" 
                                                            value={tensiDia} 
                                                            onChange={(e) => setTensiDia(e.target.value)} 
                                                            className="w-full accent-[#0A5C36] cursor-pointer"
                                                        />
                                                    </div>
                                                </div>

                                                {/* Simulasi Cepat Preset Chips */}
                                                <div className="flex flex-wrap items-center gap-1.5 pt-1">
                                                    <span className="text-[11px] font-bold text-slate-500 mr-1 flex items-center gap-1">
                                                        <Sparkles className="size-3 text-[#F2B705]" /> Preset Cepat:
                                                    </span>
                                                    {[
                                                        { label: 'Optimal (115/75)', s: '115', d: '75' },
                                                        { label: 'Normal (120/80)', s: '120', d: '80' },
                                                        { label: 'Pre-Hipertensi (128/84)', s: '128', d: '84' },
                                                        { label: 'Hipertensi (145/95)', s: '145', d: '95' },
                                                    ].map((preset, idx) => (
                                                        <button
                                                            key={idx}
                                                            type="button"
                                                            onClick={() => { setTensiSys(preset.s); setTensiDia(preset.d); }}
                                                            className="text-[11px] px-2.5 py-1 rounded-lg bg-emerald-50/90 hover:bg-emerald-100 text-[#0A5C36] font-bold border border-emerald-200/70 transition-all cursor-pointer hover:scale-105 active:scale-95 shadow-2xs"
                                                        >
                                                            {preset.label}
                                                        </button>
                                                    ))}
                                                </div>
                                            </>
                                        )}

                                        {calcTab === 'gda' && (
                                            <>
                                                <div className="flex gap-2">
                                                    <button 
                                                        type="button" 
                                                        onClick={() => setGdaCondition('sewaktu')}
                                                        className={`flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer ${
                                                            gdaCondition === 'sewaktu' 
                                                                ? 'bg-[#0A4D2E] text-white border-[#0A4D2E] shadow-sm' 
                                                                : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                                                        }`}
                                                    >
                                                        GDA (Sewaktu / 2 Jam Makan)
                                                    </button>
                                                    <button 
                                                        type="button" 
                                                        onClick={() => setGdaCondition('puasa')}
                                                        className={`flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer ${
                                                            gdaCondition === 'puasa' 
                                                                ? 'bg-[#0A4D2E] text-white border-[#0A4D2E] shadow-sm' 
                                                                : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                                                        }`}
                                                    >
                                                        GDP (Puasa &gt; 8 Jam)
                                                    </button>
                                                </div>

                                                <div className="rounded-2xl bg-slate-50/80 p-4 border border-slate-200/60">
                                                    <div className="flex justify-between items-center mb-2">
                                                        <label className="text-xs font-bold text-slate-700">Nilai Glukosa Darah</label>
                                                        <span className="text-sm font-black text-[#0F7B45] font-mono bg-white px-2.5 py-0.5 rounded-lg border border-slate-200 shadow-2xs">{gdaVal} mg/dL</span>
                                                    </div>
                                                    <input 
                                                        type="range" 
                                                        min="50" 
                                                        max="350" 
                                                        value={gdaVal} 
                                                        onChange={(e) => setGdaVal(e.target.value)} 
                                                        className="w-full accent-[#0A5C36] cursor-pointer"
                                                    />
                                                </div>

                                                {/* Simulasi Cepat Preset Chips */}
                                                <div className="flex flex-wrap items-center gap-1.5 pt-1">
                                                    <span className="text-[11px] font-bold text-slate-500 mr-1 flex items-center gap-1">
                                                        <Sparkles className="size-3 text-[#F2B705]" /> Preset Cepat:
                                                    </span>
                                                    {[
                                                        { label: 'Normal Puasa (85)', cond: 'puasa', val: '85' },
                                                        { label: 'Normal Sewaktu (115)', cond: 'sewaktu', val: '115' },
                                                        { label: 'Pre-Diabetes (160)', cond: 'sewaktu', val: '160' },
                                                        { label: 'Diabetes (230)', cond: 'sewaktu', val: '230' },
                                                    ].map((preset, idx) => (
                                                        <button
                                                            key={idx}
                                                            type="button"
                                                            onClick={() => { setGdaCondition(preset.cond); setGdaVal(preset.val); }}
                                                            className="text-[11px] px-2.5 py-1 rounded-lg bg-emerald-50/90 hover:bg-emerald-100 text-[#0A5C36] font-bold border border-emerald-200/70 transition-all cursor-pointer hover:scale-105 active:scale-95 shadow-2xs"
                                                        >
                                                            {preset.label}
                                                        </button>
                                                    ))}
                                                </div>
                                            </>
                                        )}

                                        {calcTab === 'kalori' && (
                                            <>
                                                <div className="grid grid-cols-2 gap-3">
                                                    <div className="rounded-2xl bg-slate-50/80 p-3.5 border border-slate-200/60">
                                                        <label className="text-[11px] font-bold text-slate-600 block mb-1">Usia Pasien</label>
                                                        <input 
                                                            type="number" 
                                                            value={kalAge} 
                                                            onChange={(e) => setKalAge(e.target.value)}
                                                            className="w-full text-sm font-black text-[#0F7B45] font-mono outline-none bg-white p-1 rounded-md border border-slate-200"
                                                        />
                                                    </div>
                                                    <div className="rounded-2xl bg-slate-50/80 p-3.5 border border-slate-200/60">
                                                        <label className="text-[11px] font-bold text-slate-600 block mb-1">Jenis Kelamin</label>
                                                        <div className="flex gap-1.5">
                                                            <button 
                                                                type="button" 
                                                                onClick={() => setKalGender('pria')}
                                                                className={`flex-1 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer ${kalGender === 'pria' ? 'bg-[#0A4D2E] text-white shadow-2xs' : 'bg-white text-slate-600 border border-slate-200'}`}
                                                            >
                                                                Pria
                                                            </button>
                                                            <button 
                                                                type="button" 
                                                                onClick={() => setKalGender('wanita')}
                                                                className={`flex-1 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer ${kalGender === 'wanita' ? 'bg-[#0A4D2E] text-white shadow-2xs' : 'bg-white text-slate-600 border border-slate-200'}`}
                                                            >
                                                                Wanita
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div className="rounded-2xl bg-slate-50/80 p-3.5 border border-slate-200/60">
                                                    <label className="text-xs font-bold text-slate-700 block mb-1">Aktivitas Fisik Rutin</label>
                                                    <select 
                                                        value={kalActivity} 
                                                        onChange={(e) => setKalActivity(e.target.value)}
                                                        className="w-full text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg p-2 outline-none cursor-pointer"
                                                    >
                                                        <option value="1.2">Sedentary (Jarang / Tidak Berolahraga)</option>
                                                        <option value="1.375">Ringan (Olahraga 1–3 hari/minggu)</option>
                                                        <option value="1.55">Moderat (Olahraga 3–5 hari/minggu)</option>
                                                        <option value="1.725">Sangat Aktif (Latihan berat 6-7 hari/minggu)</option>
                                                    </select>
                                                </div>

                                                {/* Simulasi Cepat Preset Chips */}
                                                <div className="flex flex-wrap items-center gap-1.5 pt-1">
                                                    <span className="text-[11px] font-bold text-slate-500 mr-1 flex items-center gap-1">
                                                        <Sparkles className="size-3 text-[#F2B705]" /> Preset Cepat:
                                                    </span>
                                                    {[
                                                        { label: 'Santai / Duduk', act: '1.2' },
                                                        { label: 'Olahraga 2x', act: '1.375' },
                                                        { label: 'Gym / 4x', act: '1.55' },
                                                        { label: 'Atlet Harian', act: '1.725' },
                                                    ].map((preset, idx) => (
                                                        <button
                                                            key={idx}
                                                            type="button"
                                                            onClick={() => setKalActivity(preset.act)}
                                                            className="text-[11px] px-2.5 py-1 rounded-lg bg-emerald-50/90 hover:bg-emerald-100 text-[#0A5C36] font-bold border border-emerald-200/70 transition-all cursor-pointer hover:scale-105 active:scale-95 shadow-2xs"
                                                        >
                                                            {preset.label}
                                                        </button>
                                                    ))}
                                                </div>
                                            </>
                                        )}
                                    </div>

                                    {/* Box Edukasi Klinis Bawah (Mengisi Ruang agar Padat & Berbobot) */}
                                    <div className="rounded-2xl bg-emerald-50/70 border border-emerald-200/60 p-3.5 text-xs text-slate-600 leading-relaxed">
                                        <div className="flex items-center gap-1.5 text-emerald-800 font-bold mb-1">
                                            <ShieldCheck className="size-3.5 text-[#0F7B45]" />
                                            <span>Rujukan Klinis Resmi</span>
                                        </div>
                                        <p className="text-[11px] text-slate-600 font-medium">
                                            {clinicalGuide}
                                        </p>
                                    </div>

                                </div>

                                {/* KOLOM KANAN: PANEL SPEEDOMETER & HASIL ANALISIS (KOMPAK & MODERN) */}
                                <div className="lg:col-span-5 rounded-3xl bg-gradient-to-b from-white via-white to-emerald-50/50 backdrop-blur-xl p-6 sm:p-7 border border-emerald-500/20 shadow-md flex flex-col items-center justify-between text-center space-y-4">
                                    
                                    {/* Top Live Status Indicator */}
                                    <div className="w-full flex items-center justify-between pb-3 border-b border-slate-100">
                                        <div className="flex items-center gap-2">
                                            <span className="relative flex h-2 w-2">
                                                <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                                <span className="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                            </span>
                                            <span className="text-[11px] font-black text-slate-600 tracking-wide uppercase">Hasil Skrining Realtime</span>
                                        </div>
                                        <span className="text-[10px] font-mono font-bold text-emerald-800 bg-emerald-100/80 px-2.5 py-0.5 rounded-full border border-emerald-300/60">
                                            Aktif
                                        </span>
                                    </div>

                                    {/* SPEEDOMETER / RADIAL GAUGE (SVG HALUS ANIMASI) */}
                                    <div className="relative w-full max-w-[270px] h-[155px] flex items-end justify-center overflow-hidden">
                                        
                                        {/* SVG Semi-Circle Arc Meteran */}
                                        <svg viewBox="0 0 200 110" className="w-full h-full drop-shadow-sm">
                                            <defs>
                                                <linearGradient id="gaugeGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stopColor="#38BDF8" />
                                                    <stop offset="35%" stopColor="#10B981" />
                                                    <stop offset="70%" stopColor="#F59E0B" />
                                                    <stop offset="100%" stopColor="#EF4444" />
                                                </linearGradient>
                                            </defs>
                                            
                                            {/* Background Arc Abu-abu */}
                                            <path 
                                                d="M 20 100 A 80 80 0 0 1 180 100" 
                                                fill="none" 
                                                stroke="#E2E8F0" 
                                                strokeWidth="16" 
                                                strokeLinecap="round" 
                                            />

                                            {/* Gradient Arc Berwarna */}
                                            <path 
                                                d="M 20 100 A 80 80 0 0 1 180 100" 
                                                fill="none" 
                                                stroke="url(#gaugeGradient)" 
                                                strokeWidth="16" 
                                                strokeLinecap="round" 
                                                strokeDasharray="251.3"
                                                strokeDashoffset="0"
                                                opacity="0.95"
                                            />

                                            {/* Arc Ticks Micro Marks */}
                                            <line x1="20" y1="100" x2="12" y2="100" stroke="#94A3B8" strokeWidth="2" strokeLinecap="round" />
                                            <line x1="60" y1="36" x2="54" y2="28" stroke="#94A3B8" strokeWidth="2" strokeLinecap="round" />
                                            <line x1="100" y1="20" x2="100" y2="12" stroke="#94A3B8" strokeWidth="2.5" strokeLinecap="round" />
                                            <line x1="140" y1="36" x2="146" y2="28" stroke="#94A3B8" strokeWidth="2" strokeLinecap="round" />
                                            <line x1="180" y1="100" x2="188" y2="100" stroke="#94A3B8" strokeWidth="2" strokeLinecap="round" />
                                        </svg>

                                        {/* Mini Label Bawah Arc */}
                                        <div className="absolute bottom-1 left-2 text-[9px] font-bold text-sky-600 font-mono">Min</div>
                                        <div className="absolute top-1 left-1/2 -translate-x-1/2 text-[9px] font-black text-emerald-700 font-mono">Ideal</div>
                                        <div className="absolute bottom-1 right-2 text-[9px] font-bold text-rose-600 font-mono">Maks</div>

                                        {/* JARUM SPEEDOMETER ANIMASI DENGAN ROTASI HALUS */}
                                        <div 
                                            className="absolute bottom-[10px] left-1/2 w-1.5 h-[78px] bg-gradient-to-t from-slate-900 to-[#0A4D2E] rounded-full origin-bottom shadow-lg transition-transform duration-700 ease-out z-10"
                                            style={{ transform: `translateX(-50%) rotate(${needleRotation}deg)` }}
                                        >
                                            <div className="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 size-3.5 rounded-full bg-[#0F7B45] border-2 border-white shadow-xs"></div>
                                        </div>

                                        {/* Pivot Poros Jarum Tengah dengan Pulse Ring */}
                                        <div className="absolute bottom-[2px] left-1/2 -translate-x-1/2 size-5 rounded-full bg-[#0E1A14] border-2 border-white shadow-md z-20 flex items-center justify-center">
                                            <div className="size-1.5 rounded-full bg-emerald-400"></div>
                                        </div>
                                        <div className="absolute bottom-[-2px] left-1/2 -translate-x-1/2 size-7 rounded-full bg-emerald-400/30 animate-ping pointer-events-none z-10"></div>
                                    </div>

                                    {/* ANGKA HASIL BESAR */}
                                    <div>
                                        <div className="flex items-baseline justify-center gap-1.5">
                                            <span className="text-4xl sm:text-5xl font-heading font-black tracking-tight text-[#0E1A14]">
                                                {valDisplay}
                                            </span>
                                            <span className="text-xs sm:text-sm font-bold text-slate-500 font-mono">
                                                {unit}
                                            </span>
                                        </div>
                                        
                                        {/* STATUS BADGE DINAMIS */}
                                        <div className="mt-1.5">
                                            <span className={`inline-block px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider border shadow-2xs transition-all duration-300 ${statusColor}`}>
                                                {statusText}
                                            </span>
                                        </div>
                                    </div>

                                    {/* 4-ZONE CLINICAL SPECTRUM METER */}
                                    <div className="w-full pt-2">
                                        <div className="grid grid-cols-4 gap-1.5">
                                            {zoneLabels.map((zone, idx) => (
                                                <div 
                                                    key={idx} 
                                                    className={`relative rounded-xl py-1.5 px-1 text-center transition-all duration-300 border ${
                                                        activeZone === idx 
                                                            ? `${zone.color} text-white shadow-md scale-105 border-white ring-2 ring-emerald-600/30` 
                                                            : 'bg-white/80 text-slate-500 border-slate-100 hover:bg-slate-100/80'
                                                    }`}
                                                >
                                                    <div className="text-[9px] font-black uppercase tracking-tight truncate">{zone.label}</div>
                                                    <div className={`text-[8px] font-mono font-medium ${activeZone === idx ? 'text-white/90' : 'text-slate-400'}`}>{zone.sub}</div>
                                                </div>
                                            ))}
                                        </div>
                                    </div>

                                    {/* RENTANG RUJUKAN RESMI & INSIGHT KESEHATAN */}
                                    <div className="w-full space-y-2 text-left pt-2 border-t border-slate-100">
                                        <div className="flex items-center justify-between text-xs">
                                            <span className="font-semibold text-slate-500">Tingkat Risiko:</span>
                                            <span className="font-black text-[#0E1A14]">{riskLevel}</span>
                                        </div>
                                        <div className="text-[11px] text-slate-600 leading-relaxed font-medium bg-emerald-50/50 p-2.5 rounded-xl border border-emerald-100/70">
                                            💡 <strong className="text-slate-800">Saran Medis:</strong> {advice}
                                        </div>
                                        <div className="text-[10px] text-emerald-800 font-bold flex items-center justify-between pt-0.5">
                                            <span>{targetRange}</span>
                                            <span className="text-slate-400 font-normal">Faskes BPJS UNUSA</span>
                                        </div>
                                    </div>

                                    {/* TOMBOL QUICK ACTION RESERVASI LAB / KONSULTASI */}
                                    <a 
                                        href={`https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20UNUSA,%20saya%20sudah%20hitung%20kalkulator%20${calcTab}%20hasilnya%20${valDisplay}%20${unit},%20saya%20ingin%20konsultasi%20langsung`}
                                        target="_blank" 
                                        rel="noreferrer"
                                        className="w-full py-2.5 rounded-xl bg-[#0A4D2E] hover:bg-[#073822] text-white text-xs font-bold transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 group cursor-pointer"
                                    >
                                        <span>Konsultasikan Hasil ke Dokter</span>
                                        <ArrowRight className="size-3.5 transition-transform group-hover:translate-x-1" />
                                    </a>

                                </div>

                            </div>
                        );
                    })()}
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
                                <a href="#fasilitas" className="hover:text-white transition">Fasilitas Klinik</a>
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
