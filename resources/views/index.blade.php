@php
    $isEn = app()->getLocale() === 'en';
    $storageUrl = fn (?string $path, string $fallback) => filled($path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($path)
        : asset($fallback);

    $rawWa = isset($settings) ? preg_replace('/\D+/', '', (string) $settings->get('whatsapp_number', '')) : '';
    $waNumber = ($rawWa !== '' && $rawWa !== '6281234567890') ? $rawWa : '6282141190600';
    $rawPhone = isset($settings) ? trim((string) $settings->get('phone', '')) : '';
    $clinicPhone = ($rawPhone !== '' && $rawPhone !== '+62 31 8472 800') ? $rawPhone : '(031) 8291920';

    $heroBgUrl = $storageUrl($settings?->get('hero_bg_path'), 'images/background-konten-utama.jpeg');
    $profileBgUrl = $storageUrl($settings?->get('profile_bg_path'), 'images/background-login-unusa.jpeg');
    $hoursBgUrl = $storageUrl($settings?->get('hours_bg_path'), 'images/doctor-corridor-bg.jpg');

    $defaultHeroTitle = $isEn ? 'Comprehensive Healthcare for Campus & Public' : 'Kesehatan Paripurna Sivitas & Masyarakat';
    $rawHeroTitle = isset($settings) ? ($isEn && filled($settings->get('hero_title_en')) ? $settings->get('hero_title_en') : $settings->get('hero_title')) : null;
    $displayHeroTitle = filled($rawHeroTitle) ? $rawHeroTitle : $defaultHeroTitle;

    $defaultHeroDesc = $isEn ? 'Featured Primary Healthcare Facility Program' : 'Program Unggulan Faskes Tingkat Pertama';
    $rawHeroDesc = isset($settings) ? ($isEn && filled($settings->get('hero_description_en')) ? $settings->get('hero_description_en') : $settings->get('hero_description')) : null;
    $displayHeroDesc = filled($rawHeroDesc) ? $rawHeroDesc : $defaultHeroDesc;

    $defaultMotto = 'Profesional, Cepat, Tanggap & Integritas';
    $rawMotto = isset($settings) ? ($isEn && filled($settings->get('motto_en')) ? $settings->get('motto_en') : $settings->get('motto')) : null;
    $displayMotto = (filled($rawMotto) && $rawMotto !== 'Melayani dengan ilmu, merawat dengan hati.') ? $rawMotto : $defaultMotto;

    $defaultVision = 'Klinik Pratama dengan pelayanan kesehatan berkualitas yang mengedepankan profesionalisme, dan integritas untuk kepuasan pelanggan.';
    $rawVision = isset($settings) ? ($isEn && filled($settings->get('vision_en')) ? $settings->get('vision_en') : $settings->get('vision')) : null;
    $displayVision = (filled($rawVision) && ! str_contains((string) $rawVision, 'berlandaskan nilai-nilai Islam')) ? $rawVision : $defaultVision;

    $defaultMissions = [
        'Memberikan pelayanan kesehatan terbaik dan dapat dipertanggungjawabkan klinis profesional.',
        'Kepatuhan penuh terhadap standar mutu, regulasi, dan akreditasi faskes nasional.',
        'Pencegahan penyakit dan perlindungan kesehatan lingkungan kampus sivitas.',
        'Pengembangan sarana prasarana modern & kepuasan pasien berkelanjutan.',
    ];
    $rawMission = isset($settings) ? ($isEn && filled($settings->get('mission_en')) ? $settings->get('mission_en') : $settings->get('mission')) : null;
    $missionItems = filled($rawMission)
        ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $rawMission))))
        : $defaultMissions;
    if (count($missionItems) === 0) {
        $missionItems = $defaultMissions;
    }

    $defaultPurposeDesc = 'Terletak strategis di Gedung Tower Kampus A Wonokromo, Klinik Pratama UNUSA hadir memberikan kepastian asuhan medis primer yang ramah, higienis, dan terintegrasi rekam medis digital.';
    $rawPurposeDesc = isset($settings) ? ($isEn && filled($settings->get('purpose_description_en')) ? $settings->get('purpose_description_en') : $settings->get('purpose_description')) : null;
    $displayPurposeDesc = (filled($rawPurposeDesc) && $rawPurposeDesc !== 'Pelayanan yang tulus, mudah diakses, dan didukung tenaga kesehatan profesional.') ? $rawPurposeDesc : $defaultPurposeDesc;

    $customVideoPath = $settings?->get('hero_video_path');
    $customVideoUrl = $settings?->get('hero_video_url');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Klinik Pratama UNUSA — Pelayanan Medis Sivitas &amp; Masyarakat</title>
    
    <!-- Google Fonts: Plus Jakarta Sans, Inter, Instrument Serif -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800;900&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/doctor-3d.js'])

    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('klik-theme');
                if (savedTheme === 'light') {
                    document.documentElement.classList.remove('dark');
                } else {
                    document.documentElement.classList.add('dark');
                }
            } catch (_) {}
        })();

        function toggleTheme() {
            try {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('klik-theme', isDark ? 'dark' : 'light');
                updateThemeIcons();
            } catch (_) {}
        }

        function updateThemeIcons() {
            try {
                const isDark = document.documentElement.classList.contains('dark');
                document.querySelectorAll('.theme-icon-sun').forEach(el => el.classList.toggle('hidden', !isDark));
                document.querySelectorAll('.theme-icon-moon').forEach(el => el.classList.toggle('hidden', isDark));
            } catch (_) {}
        }
        document.addEventListener('DOMContentLoaded', updateThemeIcons);
    </script>

    @if(app()->getLocale() === 'en')
    <script>
        // High-Performance Landing Page Bilingual Translator for English Locale
        document.addEventListener('DOMContentLoaded', () => {
            const dict = {
                "Program Unggulan Faskes Tingkat Pertama": "Featured Primary Healthcare Facility Program",
                "Resmi Sivitas UNUSA": "Official UNUSA Community",
                "Kesehatan Paripurna": "Comprehensive Healthcare",
                "Sivitas & Masyarakat": "Campus Community & Public",
                "INSTAN 5 MENIT": "INSTANT 5 MINS",
                "Skrining GDA & Asam Urat": "Blood Glucose & Uric Acid Screening",
                "Poli Rawat Jalan": "Outpatient Clinic",
                "GRATIS BPJS": "FREE BPJS",
                "Perawatan Luka & Jahitan": "Wound Care & Stitches",
                "STERIL & HIGIENIS": "STERILE & HYGIENIC",
                "Surat Keterangan Sehat": "Medical Health Certificate",
                "SYARAT KERJA & KULIAH": "WORK & STUDY",
                "Telekonsultasi Dokter": "Doctor Teleconsultation",
                "Siaga Online": "Online On-Call",
                "Landasan Nilai & Komitmen Pelayanan": "Value Foundation & Service Commitment",
                "Visi, Misi & Komitmen Faskes": "Vision, Mission & Facility Commitment",
                "Visi Faskes Primer": "Primary Facility Vision",
                "Pusat Pelayanan Kesehatan Paripurna": "Comprehensive Healthcare Service Center",
                "4 Pilar Misi Faskes": "4 Mission Pillars",
                "Memberikan pelayanan kesehatan terbaik dan dapat dipertanggungjawabkan klinis profesional.": "Providing the best healthcare with professional clinical accountability.",
                "Kepatuhan penuh terhadap standar mutu, regulasi, dan akreditasi faskes nasional.": "Full compliance with national healthcare quality standards, regulations, and accreditation.",
                "Pencegahan penyakit dan perlindungan kesehatan lingkungan kampus sivitas.": "Disease prevention and environmental health protection for the campus community.",
                "Pengembangan sarana prasarana modern & kepuasan pasien berkelanjutan.": "Modern infrastructure development & sustainable patient satisfaction.",
                "DEDIKASI PELAYANAN MEDIS KAMPUS": "CAMPUS MEDICAL SERVICE DEDICATION",
                "Melayani Sivitas Akademika & Warga Surabaya Sejak Hari Pertama": "Serving Academia & Surabaya Citizens From Day One",
                "Kunjungi Faskes Kami": "Visit Our Facility",
                "Video Profil": "Profile Video",
                "Dokumentasi & Visualisasi Pelayanan": "Service Documentation & Visualization",
                "Profil & Fasilitas Klinik Pratama UNUSA": "Profile & Facilities of UNUSA Primary Clinic",
                "Pelayanan Kesehatan & Pengabdian Medis": "Healthcare Services & Medical Devotion",
                "Profil Sivitas & Lingkungan Kampus UNUSA": "Campus Community & UNUSA Environment",
                "Kiprah & Inovasi Kesehatan UNUSA": "Healthcare Milestones & Innovations",
                "Struktur Organisasi &": "Organizational Structure &",
                "Tata Kelola Klinik": "Clinic Governance",
                "Layanan Klinik Terpadu": "Integrated Clinic Services",
                "Pengobatan Umum": "General Practice",
                "KB Injeksi": "Contraceptive Injections",
                "Rawat Luka": "Wound Dressing",
                "Laboratorium Sederhana": "Basic Laboratory",
                "Operasi Kecil (Bedah Minor)": "Minor Surgery",
                "Pengeluaran Benda Asing": "Foreign Body Extraction",
                "Dan Lain Sebagainya": "And More Services",
                "Sarana & Fasilitas Medis": "Medical Facilities & Amenities",
                "Ruang Pendaftaran": "Registration Desk",
                "Ruang Tunggu": "Waiting Lounge",
                "Ruang Konsultasi Dokter": "Doctor Consultation Room",
                "Ruang Tindakan & Bedah Minor": "Treatment & Minor Surgery Room",
                "Ruang Laktasi": "Lactation Room",
                "Kalkulator Kesehatan": "Health Calculators",
                "Kalkulator Indeks Massa Tubuh (BMI)": "Body Mass Index (BMI) Calculator",
                "Kalkulator Kebutuhan Kalori Harian (BMR)": "Daily Calorie Needs Calculator (BMR)",
                "Jam Operasional & Pelayanan": "Operational & Service Hours",
                "Senin - Jumat": "Monday - Friday",
                "Sabtu": "Saturday",
                "Minggu & Hari Libur Nasional": "Sunday & National Holidays",
                "Tutup": "Closed",
                "Buka": "Open",
                "Darurat 24 Jam": "24/7 Emergency",
                "Tentang Kami": "About Us",
                "Hubungi Kami": "Contact Us",
                "Navigasi": "Navigation",
                "Hak Cipta Dilindungi": "All Rights Reserved",
                "Klinik Pratama Universitas Nahdlatul Ulama Surabaya": "Nahdlatul Ulama Surabaya University Primary Clinic",
                "Daftar Pasien & Terbitkan Nomor RM": "Register Patient & Issue Medical Record No.",
                "Masuk ke Akun Anda": "Sign In to Your Account",
                "Pilih Jenis Kelamin": "Select Gender",
                "Laki-laki": "Male",
                "Perempuan": "Female",
                "Sudah memiliki akun?": "Already have an account?",
                "Belum memiliki akun rekam medis?": "Don't have a medical record account?",
                "Alamat Email": "Email Address",
                "Kata Sandi": "Password",
                "Nama Lengkap": "Full Name",
                "Nomor WhatsApp": "WhatsApp Number"
            };

            const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
            let node;
            while(node = walker.nextNode()) {
                const trimmed = node.nodeValue.trim();
                if (dict[trimmed]) {
                    node.nodeValue = node.nodeValue.replace(trimmed, dict[trimmed]);
                } else {
                    for (const [key, val] of Object.entries(dict)) {
                        if (key.length > 7 && node.nodeValue.includes(key)) {
                            node.nodeValue = node.nodeValue.replace(new RegExp(key, 'g'), val);
                        }
                    }
                }
            }
        });
    </script>
    @endif

    <style>
        body {
            background-color: #122314;
            color: #f2f5eb;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* ═══════════════════════════════════════════════════════════
           LIGHT THEME POLARITY INVERSION (MEMBALIK PALET ASLI:
           FOREST #122314 ↔ BONE #f2f5eb, CARD GELAP ↔ CARD PUTIH)
           ═══════════════════════════════════════════════════════════ */
        html:not(.dark) body {
            background-color: #f2f5eb !important;
            color: #122314 !important;
        }

        /* 1. Topbar & Mobile Menu (Bone #f2f5eb + Garis Hijau + Forest text) */
        html:not(.dark) header nav {
            background-color: rgba(242, 245, 235, 0.94) !important;
            border: 1.5px solid rgba(38, 162, 0, 0.45) !important;
            box-shadow: 0 8px 30px rgba(38, 162, 0, 0.12) !important;
        }
        html:not(.dark) header nav,
        html:not(.dark) header nav a,
        html:not(.dark) header nav button {
            color: #273f2b !important;
        }
        html:not(.dark) header nav a:hover,
        html:not(.dark) header nav button:hover {
            color: #122314 !important;
        }
        html:not(.dark) header nav .text-white {
            color: #122314 !important;
        }
        html:not(.dark) header nav .text-fern {
            color: #505643 !important;
        }
        html:not(.dark) header nav .theme-toggle-btn,
        html:not(.dark) header nav a[href*="lang"] {
            background-color: rgba(18, 35, 20, 0.06) !important;
            border-color: rgba(18, 35, 20, 0.16) !important;
            color: #122314 !important;
        }
        html:not(.dark) header nav a[href*="login"],
        html:not(.dark) header nav a[href*="masuk"] {
            border-color: rgba(18, 35, 20, 0.25) !important;
            color: #122314 !important;
        }
        html:not(.dark) header nav a[href*="daftar"],
        html:not(.dark) header nav a[href*="register"] {
            background-color: #122314 !important;
            color: #68ef3f !important;
            box-shadow: 0 4px 18px rgba(18, 35, 20, 0.22) !important;
        }
        html:not(.dark) header nav .bg-\[\#1a2d1d\]\/95 {
            background-color: rgba(255, 255, 255, 0.96) !important;
            border-color: rgba(18, 35, 20, 0.14) !important;
        }
        html:not(.dark) .mobile-panel {
            background-color: rgba(242, 245, 235, 0.98) !important;
            border-color: rgba(18, 35, 20, 0.15) !important;
            color: #122314 !important;
        }
        html:not(.dark) .mobile-panel a,
        html:not(.dark) .mobile-panel button {
            color: #122314 !important;
        }
        html:not(.dark) .mobile-panel a[href*="daftar"],
        html:not(.dark) .mobile-panel a[href*="register"] {
            background-color: #122314 !important;
            color: #68ef3f !important;
        }

        /* 2. Seksi #promo (Dark Forest → Light Bone #f2f5eb) */
        html:not(.dark) #promo {
            background-color: #f2f5eb !important;
        }
        html:not(.dark) #promo .bg-gradient-to-b {
            background: linear-gradient(to bottom, rgba(242, 245, 235, 0.72) 0%, rgba(242, 245, 235, 0.86) 55%, #f2f5eb 100%) !important;
        }
        html:not(.dark) #promo h1 {
            color: #122314 !important;
        }
        html:not(.dark) #promo .text-sprout {
            color: #0f8a7e !important;
        }
        html:not(.dark) #promo .bg-forest\/80 {
            background-color: rgba(255, 255, 255, 0.9) !important;
            color: #122314 !important;
            border-color: rgba(18, 35, 20, 0.16) !important;
        }
        html:not(.dark) #promo .text-bone\/90 {
            color: #122314 !important;
        }

        /* 3. Seksi #profil (Light Bone → Dark Forest #122314) */
        html:not(.dark) #profil {
            background-color: #122314 !important;
            color: #f2f5eb !important;
        }
        html:not(.dark) #profil h2,
        html:not(.dark) #profil h3,
        html:not(.dark) #profil .text-onyx {
            color: #f2f5eb !important;
        }
        html:not(.dark) #profil .text-onyx\/85 {
            color: #d9deca !important;
        }
        html:not(.dark) #profil .text-sage {
            color: #d9deca !important;
        }
        html:not(.dark) #profil .text-verdant {
            color: #68ef3f !important;
        }
        html:not(.dark) #profil .border-onyx\/10 {
            border-color: rgba(183, 189, 165, 0.2) !important;
        }
        html:not(.dark) #profil .bg-white {
            background-color: #1a2d1d !important;
            border-color: rgba(183, 189, 165, 0.22) !important;
        }
        html:not(.dark) #profil .bg-bone {
            background-color: #142617 !important;
        }
        html:not(.dark) #profil .bg-sproutWash {
            background-color: rgba(104, 239, 63, 0.15) !important;
            color: #68ef3f !important;
        }

        /* 4. Seksi #video (Dark Forest → Light Bone #f2f5eb) */
        html:not(.dark) #video {
            background-color: #f2f5eb !important;
            color: #122314 !important;
        }
        html:not(.dark) #video h2,
        html:not(.dark) #video .text-white {
            color: #122314 !important;
        }
        html:not(.dark) #video .text-fern,
        html:not(.dark) #video p.text-fern {
            color: #505643 !important;
        }
        html:not(.dark) #video .text-sprout {
            color: #0f8a7e !important;
        }
        html:not(.dark) #video .bg-moss\/70 {
            background-color: #ffffff !important;
            border-color: rgba(38, 162, 0, 0.35) !important;
            color: #0f8a7e !important;
        }
        html:not(.dark) #video .deck-selector-pill {
            background-color: #ffffff !important;
            border: 1.5px solid rgba(38, 162, 0, 0.32) !important;
            box-shadow: 0 4px 16px rgba(18, 35, 20, 0.04) !important;
        }
        html:not(.dark) #video .deck-selector-pill.active {
            background-color: #f3fcef !important;
            border: 2px solid #0f8a7e !important;
            box-shadow: 0 8px 25px rgba(38, 162, 0, 0.14) !important;
        }
        html:not(.dark) #video .deck-selector-pill h4,
        html:not(.dark) #video .deck-selector-pill .text-white,
        html:not(.dark) #video .deck-selector-pill .text-white\/90 {
            color: #122314 !important;
        }
        html:not(.dark) #video .deck-selector-pill:hover h4 {
            color: #0f8a7e !important;
        }
        html:not(.dark) #video .deck-selector-pill .deck-pill-num {
            background-color: #e7f9dd !important;
            color: #122314 !important;
        }
        html:not(.dark) #video .deck-selector-pill.active .deck-pill-num {
            background-color: #0f8a7e !important;
            color: #ffffff !important;
        }
        html:not(.dark) #video .border-fern\/20 {
            border-color: rgba(18, 35, 20, 0.14) !important;
        }
        html:not(.dark) #video .fan-card h3,
        html:not(.dark) #video .fan-card .text-white {
            color: #ffffff !important;
        }

        /* 5. Seksi #struktur (Light White/Mint → Dark Forest #122314) */
        html:not(.dark) #struktur {
            background: linear-gradient(to bottom, #122314 0%, #172e1b 50%, #122314 100%) !important;
            color: #f2f5eb !important;
        }
        html:not(.dark) #struktur h2,
        html:not(.dark) #struktur h3,
        html:not(.dark) #struktur h4,
        html:not(.dark) #struktur .text-onyx {
            color: #f2f5eb !important;
        }
        html:not(.dark) #struktur .text-sage,
        html:not(.dark) #struktur .text-onyx\/75 {
            color: #d9deca !important;
        }
        html:not(.dark) #struktur .border-onyx\/10 {
            border-color: rgba(183, 189, 165, 0.2) !important;
        }
        html:not(.dark) #struktur .bg-white,
        html:not(.dark) #struktur .bg-white\/90,
        html:not(.dark) #struktur .bg-white\/95 {
            background-color: rgba(26, 45, 29, 0.92) !important;
            border-color: rgba(183, 189, 165, 0.24) !important;
            color: #f2f5eb !important;
        }

        /* 6. Seksi #layanan (Dark Forest → Light Bone #f2f5eb) */
        html:not(.dark) #layanan {
            background-color: #f2f5eb !important;
            color: #122314 !important;
        }
        html:not(.dark) #layanan .bg-\[\#1a2d1d\]\/85 {
            background-color: rgba(255, 255, 255, 0.85) !important;
            border-color: #d9deca !important;
            box-shadow: 0 25px 60px rgba(18, 35, 20, 0.08) !important;
        }
        html:not(.dark) #layanan .bg-\[\#1a2d1d\],
        html:not(.dark) #layanan .bg-\[\#1a2d1d\]\/90,
        html:not(.dark) #layanan .bg-\[\#142617\],
        html:not(.dark) #layanan .bg-moss\/40,
        html:not(.dark) #layanan .bg-moss\/50,
        html:not(.dark) #layanan .bg-forest {
            background-color: #ffffff !important;
            border-color: #d9deca !important;
            box-shadow: 0 10px 28px rgba(18, 35, 20, 0.07) !important;
        }
        html:not(.dark) #layanan .bg-moss {
            background-color: #e7f9dd !important;
            color: #0f8a7e !important;
            border-color: rgba(38, 162, 0, 0.28) !important;
        }
        html:not(.dark) #layanan h2,
        html:not(.dark) #layanan h3,
        html:not(.dark) #layanan h4,
        html:not(.dark) #layanan .text-white {
            color: #122314 !important;
        }
        html:not(.dark) #layanan .text-fern,
        html:not(.dark) #layanan p {
            color: #505643 !important;
        }
        html:not(.dark) #layanan .text-sprout,
        html:not(.dark) #layanan .text-sprout\/60 {
            color: #0f8a7e !important;
        }

        /* 7. Seksi #fasilitas (Light Bone → Dark Forest #122314) */
        html:not(.dark) #fasilitas {
            background-color: #122314 !important;
            color: #f2f5eb !important;
        }
        html:not(.dark) #fasilitas h2,
        html:not(.dark) #fasilitas .text-onyx {
            color: #f2f5eb !important;
        }
        html:not(.dark) #fasilitas .text-sage {
            color: #d9deca !important;
        }
        html:not(.dark) #fasilitas .text-verdant {
            color: #68ef3f !important;
        }
        html:not(.dark) #fasilitas .bg-emerald-50 {
            background-color: #1a2d1d !important;
            border-color: rgba(104, 239, 63, 0.3) !important;
            color: #68ef3f !important;
        }
        html:not(.dark) #fasilitas .border-onyx\/10 {
            border-color: rgba(183, 189, 165, 0.2) !important;
        }

        /* 8. Seksi #kalkulator (Dark Obsidian #142617 → Light Bone #f2f5eb + Aksen Hijau) */
        html:not(.dark) #kalkulator {
            background-color: #f2f5eb !important;
            color: #122314 !important;
        }
        html:not(.dark) #kalkulator .bg-\[\#0f1411\] {
            background-color: #ffffff !important;
            border: 1.5px solid rgba(38, 162, 0, 0.28) !important;
            box-shadow: 0 25px 60px rgba(38, 162, 0, 0.08) !important;
        }
        html:not(.dark) #kalkulator .border-white\/10 {
            border-color: rgba(38, 162, 0, 0.2) !important;
        }
        html:not(.dark) #kalkulator .bg-\[\#080c09\] {
            background-color: #f0f7ec !important;
            border-color: rgba(38, 162, 0, 0.25) !important;
        }
        html:not(.dark) #kalkulator .bg-\[\#121713\],
        html:not(.dark) #kalkulator .bg-\[\#141a15\],
        html:not(.dark) #kalkulator .bg-gradient-to-b {
            background: #f9fcf7 !important;
            border-color: rgba(38, 162, 0, 0.22) !important;
            color: #122314 !important;
            box-shadow: 0 8px 24px rgba(18, 35, 20, 0.05) !important;
        }
        html:not(.dark) #kalkulator .bg-\[\#0a0f0c\],
        html:not(.dark) #kalkulator .bg-white\/5 {
            background-color: #ffffff !important;
            border-color: rgba(38, 162, 0, 0.22) !important;
            color: #122314 !important;
        }
        html:not(.dark) #kalkulator #bmiHeightVal,
        html:not(.dark) #kalkulator #bmiWeightVal,
        html:not(.dark) #kalkulator #tensiSysVal,
        html:not(.dark) #kalkulator #tensiDiaVal,
        html:not(.dark) #kalkulator [id$="Val"] {
            background-color: #e7f9dd !important;
            border-color: rgba(38, 162, 0, 0.3) !important;
            color: #122314 !important;
        }
        html:not(.dark) #kalkulator h2,
        html:not(.dark) #kalkulator h3,
        html:not(.dark) #kalkulator .text-white {
            color: #122314 !important;
        }
        html:not(.dark) #kalkulator label,
        html:not(.dark) #kalkulator p,
        html:not(.dark) #kalkulator .text-fern,
        html:not(.dark) #kalkulator .text-sage {
            color: #505643 !important;
        }
        html:not(.dark) #kalkulator .text-sprout {
            color: #0f8a7e !important;
        }
        html:not(.dark) #kalkulator .calc-tab-btn.active {
            background-color: #122314 !important;
            color: #68ef3f !important;
        }
        html:not(.dark) #kalkulator input,
        html:not(.dark) #kalkulator select {
            background-color: #f2f5eb !important;
            border-color: rgba(38, 162, 0, 0.25) !important;
            color: #122314 !important;
        }

        /* 9. Seksi #jam-layanan (Light Bone + Mint Tint + Aksen Hijau Kartu) */
        html:not(.dark) #jam-layanan {
            background-color: #f2f5eb !important;
            color: #122314 !important;
        }
        html:not(.dark) #jam-layanan .bg-gradient-to-b {
            background: linear-gradient(to bottom, #f2f5eb 0%, rgba(231, 249, 221, 0.72) 45%, #f2f5eb 100%) !important;
        }
        html:not(.dark) #jam-layanan h2,
        html:not(.dark) #jam-layanan h3,
        html:not(.dark) #jam-layanan .text-white {
            color: #122314 !important;
        }
        html:not(.dark) #jam-layanan p,
        html:not(.dark) #jam-layanan .text-fern,
        html:not(.dark) #jam-layanan .text-bone {
            color: #30322a !important;
        }
        html:not(.dark) #jam-layanan .bg-forest\/80,
        html:not(.dark) #jam-layanan .bg-\[\#142617\]\/90 {
            background-color: rgba(255, 255, 255, 0.94) !important;
            border-color: rgba(38, 162, 0, 0.3) !important;
            color: #0f8a7e !important;
        }
        html:not(.dark) #jam-layanan .bg-\[\#f7f8f3\]\/95 {
            background-color: rgba(255, 255, 255, 0.95) !important;
            border: 1px solid rgba(38, 162, 0, 0.22) !important;
            border-top: 4px solid #0f8a7e !important;
        }

        /* Pembatas Gradasi Hijau Antar Konten Bawah (Khusus Tema Terang) */
        html:not(.dark) .light-only-gradient-green {
            display: block !important;
            background: linear-gradient(to bottom, #f2f5eb 0%, #cce6c4 50%, #f2f5eb 100%);
        }
        html:not(.dark) .light-only-gradient-to-footer {
            display: block !important;
            background: linear-gradient(to bottom, #f2f5eb 0%, #c5d4b5 25%, #7a9e6e 55%, #273f2b 80%, #122314 100%);
        }

        /* 10. Footer Opsi A (Tetap Hijau Gelap Penutup yang Kokoh di Tema Terang) */
        html:not(.dark) footer {
            background: linear-gradient(to bottom, #1a2d1d 0%, #122314 100%) !important;
            color: #f2f5eb !important;
            border-top: 1px solid rgba(104, 239, 63, 0.22) !important;
        }
        html:not(.dark) footer h3,
        html:not(.dark) footer h4,
        html:not(.dark) footer .text-white {
            color: #ffffff !important;
        }
        html:not(.dark) footer p,
        html:not(.dark) footer a:not([href*="wa.me"]),
        html:not(.dark) footer span:not(.bg-moss) {
            color: #d9deca !important;
        }
        html:not(.dark) footer .bg-moss {
            background-color: #273f2b !important;
            color: #68ef3f !important;
            border-color: rgba(104, 239, 63, 0.35) !important;
        }
        html:not(.dark) footer a[href*="wa.me"] {
            background-color: #68ef3f !important;
            color: #122314 !important;
        }

        .display-tight {
            line-height: 0.88;
            letter-spacing: -0.028em;
        }
        .display-tight-sm {
            line-height: 0.94;
            letter-spacing: -0.02em;
        }

        .hairline-dark {
            border: 1px solid rgba(183, 189, 165, 0.22);
        }
        .hairline-light {
            border: 1px solid rgba(48, 50, 42, 0.14);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Animasi Jantung 3D Berdetak Mantap */
        @keyframes heartPulse {
            0%, 100% { transform: scale(1); }
            14% { transform: scale(1.08); }
            28% { transform: scale(1); }
            42% { transform: scale(1.05); }
            70% { transform: scale(1); }
        }
        .heart-beating {
            animation: heartPulse 1.15s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spinSlow 38s linear infinite;
        }

        /* Transisi Halus Kartu 3D Solar Arc */
        .solar-card-transition {
            transition: transform 0.85s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.85s ease, z-index 0.85s ease;
        }

        /* ── 3D PROMO CAROUSEL (REFERENCE MATCH) ── */
        .promo-3d-wrapper {
            width: 100%;
            position: relative;
            margin: 1.5rem 0 1rem;
        }
        .promo-cards-track {
            position: relative;
            height: 380px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1100px;
        }
        .promo-3d-card {
            position: absolute;
            width: 260px;
            height: 350px;
            border-radius: 24px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.65s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 20px 50px rgba(0,0,0,0.65);
            border: 1px solid rgba(255,255,255,0.18);
            background: #142617;
            display: flex;
            flex-direction: column;
            user-select: none;
        }
        .promo-3d-card .promo-card-img-wrap {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        .promo-3d-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .promo-3d-card:hover img {
            transform: scale(1.08);
        }
        .promo-3d-card .promo-card-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 3rem 1.25rem 1.25rem;
            background: linear-gradient(to top, rgba(10,31,21,0.98) 0%, rgba(10,31,21,0.85) 55%, rgba(10,31,21,0.3) 85%, transparent 100%);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .promo-card-tag {
            font-size: 0.68rem;
            font-weight: 700;
            color: #68ef3f;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }
        .promo-card-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: white;
            line-height: 1.25;
            margin-bottom: 0.35rem;
        }
        .promo-card-price {
            font-size: 0.88rem;
            font-weight: 800;
            color: #68ef3f;
        }

        /* Posisi Kartu 3D */
        .promo-3d-card[data-pos="-2"] {
            transform: translateX(-370px) rotateY(36deg) scale(0.68);
            filter: brightness(0.35) blur(1.5px);
            z-index: 1;
        }
        .promo-3d-card[data-pos="-1"] {
            transform: translateX(-210px) rotateY(20deg) scale(0.85);
            filter: brightness(0.6);
            z-index: 2;
        }
        .promo-3d-card[data-pos="0"] {
            transform: translateX(0) rotateY(0) scale(1.08);
            filter: brightness(1);
            z-index: 5;
            border-color: rgba(104,239,63,0.55);
            box-shadow: 0 25px 60px rgba(0,0,0,0.85);
        }
        .promo-3d-card[data-pos="1"] {
            transform: translateX(210px) rotateY(-20deg) scale(0.85);
            filter: brightness(0.6);
            z-index: 2;
        }
        .promo-3d-card[data-pos="2"] {
            transform: translateX(370px) rotateY(-36deg) scale(0.68);
            filter: brightness(0.35) blur(1.5px);
            z-index: 1;
        }
        .promo-3d-card[data-pos="99"] {
            opacity: 0;
            pointer-events: none;
            transform: scale(0.5);
        }

        @media (max-width: 768px) {
            .promo-cards-track { height: 320px; }
            .promo-3d-card { width: 200px; height: 290px; }
            .promo-3d-card[data-pos="-2"] { transform: translateX(-240px) rotateY(36deg) scale(0.62); }
            .promo-3d-card[data-pos="-1"] { transform: translateX(-130px) rotateY(20deg) scale(0.8); }
            .promo-3d-card[data-pos="0"]  { transform: translateX(0) rotateY(0) scale(1.04); }
            .promo-3d-card[data-pos="1"]  { transform: translateX(130px) rotateY(-20deg) scale(0.8); }
            .promo-3d-card[data-pos="2"]  { transform: translateX(240px) rotateY(-36deg) scale(0.62); }
        }
        @media (max-width: 480px) {
            .promo-cards-track { height: 290px; }
            .promo-3d-card { width: 175px; height: 260px; }
            .promo-3d-card[data-pos="-2"] { transform: translateX(-170px) rotateY(36deg) scale(0.55); }
            .promo-3d-card[data-pos="-1"] { transform: translateX(-95px) rotateY(20deg) scale(0.75); }
            .promo-3d-card[data-pos="0"]  { transform: translateX(0) rotateY(0) scale(1.02); }
            .promo-3d-card[data-pos="1"]  { transform: translateX(95px) rotateY(-20deg) scale(0.75); }
            .promo-3d-card[data-pos="2"]  { transform: translateX(170px) rotateY(-36deg) scale(0.55); }
        }

        .promo-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.25rem;
            margin-top: 1.5rem;
        }
        .promo-nav-btn {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(18, 35, 20, 0.75);
            color: white;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(12px);
        }
        .promo-nav-btn:hover {
            background: rgba(104,239,63,0.2);
            border-color: rgba(104,239,63,0.6);
            color: #68ef3f;
            transform: scale(1.1);
        }
        .promo-dots {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .promo-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: rgba(255,255,255,0.25);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .promo-dot.on {
            background: #68ef3f;
            width: 26px;
        }

        @keyframes slowZoom {
            from { transform: scale(1.03); }
            to { transform: scale(1.12); }
        }
        .animate-slow-zoom {
            animation: slowZoom 22s ease-in-out infinite alternate;
        }
    </style>
</head>
<body class="selection:bg-sprout selection:text-forest">


    <!-- ========================================================
         NAVBAR FLOATING PILL (28px RADIUS) + DROPDOWN + MOBILE MENU
         ======================================================== -->
    <style>
        /* Dropdown animation */
        .nav-dropdown { opacity: 0; visibility: hidden; transform: translateY(-8px); transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .nav-dropdown-trigger:hover .nav-dropdown,
        .nav-dropdown-trigger:focus-within .nav-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
        .nav-dropdown-trigger:hover .nav-chevron { transform: rotate(180deg); }
        .nav-chevron { transition: transform 0.25s ease; }
        /* Mobile menu */
        .mobile-panel { max-height: 0; overflow: hidden; transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1); }
        .mobile-panel.is-open { max-height: 600px; }
        .mobile-sub { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .mobile-sub.is-open { max-height: 200px; }
    </style>
    <header class="absolute top-0 left-0 right-0 z-50 max-w-[1240px] mx-auto px-4 pt-5">
        <nav class="w-full rounded-[28px] bg-[#1a2d1d]/90 border border-fern/25 backdrop-blur-2xl px-5 sm:px-6 py-3.5 flex items-center justify-between shadow-[0_8px_32px_rgba(0,0,0,0.35)]">
            
            <!-- Logo Brand + Pill Code -->
            <a href="#promo" class="flex items-center gap-3 group">
                <div class="size-8 rounded-full bg-sprout text-forest flex items-center justify-center font-bold text-sm transition-colors">
                    +
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-display font-bold text-white text-base tracking-tight">KLINIK UNUSA</span>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-sprout text-forest font-semibold">
                        BPJS 0217B166
                    </span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden lg:flex items-center gap-5 text-xs font-medium text-sage">
                <a href="#promo" class="hover:text-white transition-colors">{{ __('Promo') }}</a>
                
                <!-- Dropdown: Tentang Kami -->
                <div class="nav-dropdown-trigger relative">
                    <button type="button" class="flex items-center gap-1 hover:text-white transition-colors cursor-pointer">
                        <span>{{ __('Tentang Kami') }}</span>
                        <svg class="nav-chevron size-3 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="nav-dropdown absolute top-full left-1/2 -translate-x-1/2 pt-3 w-48">
                        <div class="rounded-2xl bg-[#1a2d1d] border border-fern/30 shadow-[0_12px_32px_rgba(0,0,0,0.5)] backdrop-blur-2xl overflow-hidden py-1.5">
                            <a href="#profil" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-sage hover:text-white hover:bg-white/5 transition-colors">
                                <span class="size-1.5 rounded-full bg-sprout/50"></span>
                                {{ __('Visi & Misi') }}
                            </a>
                            <a href="#video" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-sage hover:text-white hover:bg-white/5 transition-colors">
                                <span class="size-1.5 rounded-full bg-sprout/50"></span>
                                {{ __('Video Profil') }}
                            </a>
                            <a href="#struktur" class="flex items-center gap-2.5 px-4 py-2.5 text-xs text-sage hover:text-white hover:bg-white/5 transition-colors">
                                <span class="size-1.5 rounded-full bg-sprout/50"></span>
                                {{ __('Organisasi') }}
                            </a>
                        </div>
                    </div>
                </div>

                <a href="#layanan" class="hover:text-white transition-colors">{{ __('Layanan') }}</a>
                <a href="#fasilitas" class="hover:text-white transition-colors">{{ __('Fasilitas') }}</a>
                <a href="#kalkulator" class="hover:text-white transition-colors">{{ __('Kalkulator') }}</a>
                <a href="#jam-layanan" class="hover:text-white transition-colors">{{ __('Jam Pelayanan') }}</a>
            </div>

            <!-- Action Buttons + Theme & Language Toggles + Hamburger -->
            <div class="flex items-center gap-2">
                {{-- Language Toggle --}}
                <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}" 
                   class="h-9 px-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/25 hover:border-white/40 inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-white transition-colors shadow-xs cursor-pointer select-none" 
                   title="{{ app()->getLocale() === 'id' ? 'Switch to English' : 'Ganti ke Bahasa Indonesia' }}">
                    <span>{{ app()->getLocale() === 'id' ? 'ID' : 'EN' }}</span>
                </a>

                {{-- Theme Toggle (Dark / Light) --}}
                <button type="button" 
                   onclick="toggleTheme()" 
                   class="theme-toggle-btn h-9 w-9 rounded-full bg-white/10 hover:bg-white/20 border border-white/25 hover:border-white/40 flex items-center justify-center text-white transition-colors cursor-pointer shadow-xs select-none" 
                   aria-label="Toggle Theme" 
                   title="{{ __('Ubah Tema') }}">
                    <svg class="theme-icon-sun size-4.5 hidden text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                    <svg class="theme-icon-moon size-4.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>

                @auth
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin')
                        <a href="{{ route('admin.dashboard') }}" class="h-9 px-4 rounded-full text-xs font-semibold bg-moss hover:bg-sprout hover:text-forest text-bone inline-flex items-center justify-center transition-colors border border-fern/30 shadow-xs">
                            Dashboard Admin &rarr;
                        </a>
                    @elseif(auth()->user()->role === 'dokter')
                        <a href="{{ route('doctor.dashboard') }}" class="h-9 px-4 rounded-full text-xs font-semibold bg-moss hover:bg-sprout hover:text-forest text-bone inline-flex items-center justify-center transition-colors border border-fern/30 shadow-xs">
                            Dashboard Dokter &rarr;
                        </a>
                    @else
                        <a href="{{ route('member.dashboard') }}" class="h-9 px-4 rounded-full text-xs font-semibold bg-moss hover:bg-sprout hover:text-forest text-bone inline-flex items-center justify-center transition-colors border border-fern/30 shadow-xs">
                            Dashboard Pasien &rarr;
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex h-9 px-4 rounded-full border border-white/30 hover:border-white text-xs font-semibold text-white/90 hover:text-white items-center justify-center transition-colors">
                        {{ __('Masuk') }}
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex h-9 px-5 rounded-full bg-sprout hover:bg-[#5ae630] text-forest text-xs font-bold items-center justify-center transition-colors active:scale-95 shadow-sm">
                        {{ __('Daftar Pasien') }}
                    </a>
                @endauth

                <!-- Hamburger (Mobile) -->
                <button type="button" id="mobileMenuToggle" class="lg:hidden size-9 rounded-full bg-moss/50 border border-fern/30 flex items-center justify-center text-white hover:bg-moss transition-colors cursor-pointer" aria-label="Toggle Menu">
                    <svg id="hamburgerIcon" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="closeIcon" class="size-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Panel -->
        <div id="mobileMenuPanel" class="mobile-panel lg:hidden mt-2 rounded-[20px] bg-[#1a2d1d]/95 border border-fern/25 backdrop-blur-2xl shadow-[0_12px_40px_rgba(0,0,0,0.5)] px-5 py-0">
            <div class="py-4 space-y-1 border-b border-fern/20">
                <a href="#promo" class="block px-3 py-2.5 text-sm font-semibold text-sage hover:text-white rounded-xl hover:bg-white/5 transition-colors" onclick="closeMobileMenu()">{{ __('Promo') }}</a>
                
                <!-- Mobile Dropdown: Tentang Kami -->
                <div>
                    <button type="button" onclick="toggleMobileSub(this)" class="w-full flex items-center justify-between px-3 py-2.5 text-sm font-semibold text-sage hover:text-white rounded-xl hover:bg-white/5 transition-colors cursor-pointer">
                        <span>{{ __('Tentang Kami') }}</span>
                        <svg class="nav-chevron size-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="mobile-sub pl-4">
                        <a href="#profil" class="block px-3 py-2 text-xs font-medium text-fern hover:text-sprout transition-colors" onclick="closeMobileMenu()">{{ __('Visi & Misi') }}</a>
                        <a href="#video" class="block px-3 py-2 text-xs font-medium text-fern hover:text-sprout transition-colors" onclick="closeMobileMenu()">{{ __('Video Profil') }}</a>
                        <a href="#struktur" class="block px-3 py-2 text-xs font-medium text-fern hover:text-sprout transition-colors" onclick="closeMobileMenu()">{{ __('Organisasi') }}</a>
                    </div>
                </div>

                <a href="#layanan" class="block px-3 py-2.5 text-sm font-semibold text-sage hover:text-white rounded-xl hover:bg-white/5 transition-colors" onclick="closeMobileMenu()">{{ __('Layanan') }}</a>
                <a href="#fasilitas" class="block px-3 py-2.5 text-sm font-semibold text-sage hover:text-white rounded-xl hover:bg-white/5 transition-colors" onclick="closeMobileMenu()">{{ __('Fasilitas') }}</a>
                <a href="#kalkulator" class="block px-3 py-2.5 text-sm font-semibold text-sage hover:text-white rounded-xl hover:bg-white/5 transition-colors" onclick="closeMobileMenu()">{{ __('Kalkulator') }}</a>
                <a href="#jam-layanan" class="block px-3 py-2.5 text-sm font-semibold text-sage hover:text-white rounded-xl hover:bg-white/5 transition-colors" onclick="closeMobileMenu()">{{ __('Jam Pelayanan') }}</a>
            </div>
            @guest
            <div class="py-4 flex flex-col gap-3">
                <div class="flex items-center gap-2">
                    {{-- Mobile Language Toggle --}}
                    <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}" class="flex-1 h-10 rounded-xl bg-white/10 text-center text-xs font-bold text-white border border-fern/30 flex items-center justify-center gap-1.5">
                        <span>{{ app()->getLocale() === 'id' ? '🇮🇩 Bahasa Indonesia' : '🇬🇧 English' }}</span>
                    </a>
                    {{-- Mobile Theme Toggle --}}
                    <button type="button" onclick="toggleTheme()" class="h-10 px-4 rounded-xl bg-white/10 text-xs font-bold text-white border border-fern/30 flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="theme-icon-sun size-4.5 hidden text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                        <svg class="theme-icon-moon size-4.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="flex-1 h-10 flex items-center justify-center text-center text-xs font-bold text-white/90 hover:text-white px-3.5 rounded-full border border-white/30 hover:border-white transition-colors">
                        {{ __('Masuk') }}
                    </a>
                    <a href="{{ route('register') }}" class="flex-1 h-10 flex items-center justify-center text-center text-xs font-bold bg-sprout hover:bg-sprout/90 text-forest px-4 rounded-full transition-colors shadow-sm">
                        {{ __('Daftar Pasien') }}
                    </a>
                </div>
            </div>
            @endguest
        </div>
    </header>

    <script>
        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileMenuToggle');
        const mobilePanel = document.getElementById('mobileMenuPanel');
        const hamburgerIcon = document.getElementById('hamburgerIcon');
        const closeIcon = document.getElementById('closeIcon');
        
        mobileToggle?.addEventListener('click', () => {
            const isOpen = mobilePanel.classList.toggle('is-open');
            hamburgerIcon.classList.toggle('hidden', isOpen);
            closeIcon.classList.toggle('hidden', !isOpen);
        });

        function closeMobileMenu() {
            mobilePanel?.classList.remove('is-open');
            hamburgerIcon?.classList.remove('hidden');
            closeIcon?.classList.add('hidden');
        }

        function toggleMobileSub(btn) {
            const sub = btn.nextElementSibling;
            const chevron = btn.querySelector('.nav-chevron');
            sub.classList.toggle('is-open');
            chevron.style.transform = sub.classList.contains('is-open') ? 'rotate(180deg)' : '';
        }
    </script>

    <main>

        <!-- ========================================================
             SEKSI 1 [DARK]: KONTEN PROMO (HERO 3D CAROUSEL PERSPECTIVE SLIDER)
             ======================================================== -->
        <section id="promo" class="relative w-full overflow-hidden pt-28 sm:pt-36 pb-24">
            
            <!-- Background Foto Gedung Klinik Pratama UNUSA dengan Slow Zoom & Overlay Gelap -->
            <div class="absolute inset-0 z-0 bg-cover bg-center transition-transform duration-1000 scale-105 animate-slow-zoom pointer-events-none" style="background-image: url('{{ $heroBgUrl }}');"></div>
            <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#142617]/70 via-[#142617]/85 to-[#122314] pointer-events-none"></div>

            <div class="relative z-10 max-w-[1240px] mx-auto px-4">
                
                <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10">
                    <div class="inline-flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 rounded-2xl sm:rounded-full border border-fern/30 bg-forest/80 text-[11px] sm:text-xs text-bone/90 mb-4 sm:mb-5 backdrop-blur-md shadow-lg">
                        <span class="size-2 rounded-full bg-sprout shrink-0"></span>
                        <span class="leading-snug">{{ $displayHeroDesc }}</span>
                        <span class="text-sprout font-semibold text-[11px] sm:text-xs shrink-0">Resmi Sivitas UNUSA</span>
                    </div>
                    
                    <h1 class="text-2xl sm:text-5xl lg:text-7xl font-display font-black text-white display-tight tracking-tight drop-shadow-md">
                        {{ $displayHeroTitle }}
                    </h1>
                </div>

                <!-- 3D CAROUSEL PREVIEW (REFERENCE LAYOUT & ANIMATION) -->
                <div class="promo-3d-wrapper">
                    <div class="promo-cards-track" id="promoCardsTrack">
                        @php
                            $promoList = isset($promos) && $promos->isNotEmpty() ? $promos->values() : collect();
                            $promoTotal = $promoList->count();
                        @endphp
                        @forelse ($promoList as $idx => $promoItem)
                            @php
                                $pos = $idx;
                                if ($promoTotal >= 3 && $idx > floor($promoTotal / 2)) {
                                    $pos = $idx - $promoTotal;
                                }
                                $promoTitle = $isEn && filled($promoItem->title_en) ? $promoItem->title_en : $promoItem->title;
                                $promoDesc = $isEn && filled($promoItem->description_en) ? $promoItem->description_en : $promoItem->description;
                                $promoParts = explode('—', (string) $promoDesc, 2);
                                $promoMeta = count($promoParts) === 2 ? trim($promoParts[0]) : 'PROMO KLINIK';
                                $promoSubParts = explode('•', $promoMeta, 2);
                                $promoTag = trim($promoSubParts[0] ?? 'PROMO KLINIK');
                                $promoPrice = isset($promoSubParts[1]) ? trim($promoSubParts[1]) : 'Info Klinik';
                                $promoImg = $storageUrl($promoItem->banner_path, 'images/promos/promo-screening.jpg');
                            @endphp
                            <div class="promo-3d-card" data-pos="{{ $pos }}" data-link="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Admin, saya ingin info promo: ' . $promoTitle) }}">
                                <div class="promo-card-img-wrap">
                                    <img src="{{ $promoImg }}" alt="{{ $promoTitle }}" loading="lazy">
                                    <div class="promo-card-info">
                                        <span class="promo-card-tag">{{ $promoTag }}</span>
                                        <h3 class="promo-card-name">{{ $promoTitle }}</h3>
                                        <span class="promo-card-price">{{ $promoPrice }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="promo-3d-card" data-pos="0" data-link="https://wa.me/{{ $waNumber }}?text=Halo%20Admin,%20saya%20ingin%20info%20promo%20klinik">
                                <div class="promo-card-img-wrap">
                                    <img src="{{ asset('images/promos/promo-screening.jpg') }}" alt="Skrining GDA &amp; Asam Urat" loading="lazy">
                                    <div class="promo-card-info">
                                        <span class="promo-card-tag">INSTAN 5 MENIT</span>
                                        <h3 class="promo-card-name">Skrining GDA &amp; Asam Urat</h3>
                                        <span class="promo-card-price">Rp 25.000</span>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    
                    <!-- Navigasi Panah Bulat & Titik Kapsul Indikator -->
                    <div class="promo-nav">
                        <button class="promo-nav-btn" id="promoPrevBtn" aria-label="Promo Sebelumnya">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <div class="promo-dots" id="promoDotsContainer"></div>
                        <button class="promo-nav-btn" id="promoNextBtn" aria-label="Promo Berikutnya">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

            </div>
        </section>

        <!-- Gradient: dark → bone -->
        <div class="section-gradient gradient-forest-to-bone"></div>

        <!-- ========================================================
             SEKSI 2 [LIGHT]: VISI, MISI, MOTTO & FOTO AKTIVITAS KLINIK (EDITORIAL)
             ======================================================== -->
        <section id="profil" class="py-24 bg-bone text-onyx">
            <div class="max-w-[1240px] mx-auto px-4">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 pb-6 border-b border-onyx/10">
                    <div>
                        <span class="text-xs font-mono font-semibold text-verdant block mb-1">
                            Landasan Nilai &amp; Komitmen Pelayanan
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx display-tight-sm">
                            Visi, Misi &amp; Komitmen Faskes
                        </h2>
                    </div>
                    <span class="font-serif italic text-xl text-sage">
                        "{{ $displayMotto }}"
                    </span>
                </div>

                <!-- Bento Grid: Visi & Misi Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    
                    <!-- Card Visi -->
                    <div class="p-8 sm:p-10 rounded-[28px] bg-white border hairline-light shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sproutWash text-forest text-xs font-bold mb-5">
                                <span>Visi Faskes Primer</span>
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-display font-black text-onyx mb-4">
                                Pusat Pelayanan Kesehatan Paripurna
                            </h3>
                            <p class="text-sm sm:text-base text-onyx/85 leading-relaxed italic border-l-2 border-verdant pl-4 mt-4">
                                &ldquo;{{ $displayVision }}&rdquo;
                            </p>
                        </div>
                        <div class="mt-8 pt-4 border-t border-onyx/10 text-xs text-sage font-mono">
                            Terintegrasi Sivitas UNUSA &bull; Terdaftar di Kemenkes RI
                        </div>
                    </div>

                    <!-- Card Misi -->
                    <div class="p-8 sm:p-10 rounded-[28px] bg-white border hairline-light shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sproutWash text-forest text-xs font-bold mb-5">
                                <span>4 Pilar Misi Faskes</span>
                            </div>
                            <ul class="space-y-3.5 text-sm text-onyx/85">
                                @foreach ($missionItems as $idx => $missionLine)
                                    <li class="flex items-start gap-3">
                                        <span class="size-6 rounded-full bg-bone text-verdant font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <span>{{ $missionLine }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-8 pt-4 border-t border-onyx/10 text-xs text-sage font-mono">
                            Standar Pelayanan Primer &bull; ISO &amp; FKTP Terpadu
                        </div>
                    </div>

                </div>

                <!-- Kartu Editorial dengan Foto Nyata -->
                <div class="relative overflow-hidden rounded-[28px] bg-forest text-white border border-fern/30 shadow-[0_20px_50px_rgba(18,35,20,0.18)]">
                    <div class="absolute inset-0 z-0">
                        <img src="{{ $profileBgUrl }}" alt="Gedung & Pelayanan Klinik UNUSA" class="w-full h-full object-cover object-center filter brightness-[0.45] contrast-105 scale-105 hover:scale-100 transition-transform duration-1000">
                        <div class="absolute inset-0 bg-gradient-to-r from-forest via-forest/80 to-transparent"></div>
                    </div>

                    <div class="relative z-10 p-8 sm:p-12 lg:p-16 max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sprout text-forest text-xs font-bold font-mono mb-4">
                            <span>DEDIKASI PELAYANAN MEDIS KAMPUS</span>
                        </div>
                        
                        <h3 class="text-2xl sm:text-4xl font-display font-black text-white display-tight-sm mb-4">
                            Melayani Sivitas Akademika &amp; Warga Surabaya Sejak Hari Pertama
                        </h3>
                        
                        <p class="text-xs sm:text-sm text-fern leading-relaxed mb-6">
                            {{ $displayPurposeDesc }}
                        </p>

                        <div class="flex flex-wrap items-center gap-4">
                            <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Admin,%20saya%20ingin%20berkunjung%20ke%20Klinik%20UNUSA" target="_blank" class="px-5 py-2.5 rounded-[28px] bg-sprout hover:bg-sprout/90 text-forest font-bold text-xs transition-transform hover:scale-105 shadow-[0_0_25px_rgba(104,239,63,0.35)]">
                                Kunjungi Faskes Kami &rarr;
                            </a>
                            <span class="text-xs text-bone/80 font-mono">
                                Jl. SMEA No. 57, Wonokromo, Surabaya
                            </span>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- Gradient: bone → dark -->
        <div class="section-gradient gradient-bone-to-forest"></div>

        <!-- ========================================================
             SEKSI 3 [DARK]: VIDEO PROFIL UNUSA — 3D FAN-OUT DECK SHOWCASE (OPSI B)
             Interactive Asymmetric 3D Perspective Fan-Out Video Deck
             ======================================================== -->
        <section id="video" class="py-24 bg-forest text-bone relative overflow-hidden">
            
            <!-- Ambient Lighting Glow Orbs -->
            <div class="pointer-events-none absolute -top-24 -left-24 size-[500px] rounded-full bg-sprout/10 blur-[140px]"></div>
            <div class="pointer-events-none absolute bottom-0 right-0 size-[550px] rounded-full bg-emerald-500/10 blur-[150px]"></div>

            <div class="max-w-[1440px] mx-auto px-4 sm:px-6">
                
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10 pb-6 border-b border-fern/20">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-moss text-sprout border border-sprout/30 mb-3">
                            <span class="size-2 rounded-full bg-sprout animate-pulse"></span>
                            Klinik Pratama UNUSA
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-display font-black text-white tracking-tight display-tight-sm">
                            Video Profil
                        </h2>
                    </div>

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-moss/70 border border-fern/30 text-xs font-bold text-sprout self-start sm:self-end shadow-sm">
                        <span>4 Video Dokumentasi</span>
                    </div>
                </div>

                <!-- 3D FAN-OUT DECK STAGE (INTERACTIVE ASYMMETRIC PERSPECTIVE) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    
                    <!-- KOLOM KIRI: 4 Interactive Video Selector Capsules -->
                    <div class="lg:col-span-5 space-y-3.5">
                        <span class="text-xs font-bold text-sage uppercase tracking-wider block mb-3">
                            Daftar Tayangan
                        </span>

                        <!-- Video 1 Pill -->
                        <div onclick="selectDeckVideo(0)" class="deck-selector-pill active group flex items-center justify-between p-4 rounded-2xl bg-[#1a2d1d] border border-sprout/50 shadow-[0_0_25px_rgba(104,239,63,0.15)] cursor-pointer transition-all duration-300 hover:scale-[1.02]" data-index="0">
                            <div class="flex items-center gap-3.5">
                                <span class="deck-pill-num text-xs font-black size-8 rounded-full bg-sprout text-forest flex items-center justify-center shrink-0">01</span>
                                <div>
                                    <span class="text-[10px] font-bold text-sprout uppercase tracking-wider block mb-0.5">Fasilitas Medis</span>
                                    <h4 class="text-sm font-bold text-white group-hover:text-sprout transition-colors leading-snug">Profil &amp; Fasilitas Klinik UNUSA</h4>
                                </div>
                            </div>
                            <span class="deck-pill-arrow text-sprout font-bold text-base transition-transform group-hover:translate-x-1">&rarr;</span>
                        </div>

                        <!-- Video 2 Pill -->
                        <div onclick="selectDeckVideo(1)" class="deck-selector-pill group flex items-center justify-between p-4 rounded-2xl bg-[#142316]/80 border border-fern/20 hover:border-sprout/40 hover:bg-[#1a2d1d] cursor-pointer transition-all duration-300 hover:scale-[1.02]" data-index="1">
                            <div class="flex items-center gap-3.5">
                                <span class="deck-pill-num text-xs font-bold size-8 rounded-full bg-forest text-fern border border-fern/30 flex items-center justify-center shrink-0 group-hover:bg-sprout group-hover:text-forest transition-colors">02</span>
                                <div>
                                    <span class="text-[10px] font-bold text-fern/80 uppercase tracking-wider block mb-0.5">Pelayanan Faskes</span>
                                    <h4 class="text-sm font-bold text-white/90 group-hover:text-sprout transition-colors leading-snug">Pelayanan Kesehatan &amp; Pengabdian Medis</h4>
                                </div>
                            </div>
                            <span class="deck-pill-arrow text-fern/60 group-hover:text-sprout font-bold text-base transition-transform group-hover:translate-x-1">&rarr;</span>
                        </div>

                        <!-- Video 3 Pill -->
                        <div onclick="selectDeckVideo(2)" class="deck-selector-pill group flex items-center justify-between p-4 rounded-2xl bg-[#142316]/80 border border-fern/20 hover:border-sprout/40 hover:bg-[#1a2d1d] cursor-pointer transition-all duration-300 hover:scale-[1.02]" data-index="2">
                            <div class="flex items-center gap-3.5">
                                <span class="deck-pill-num text-xs font-bold size-8 rounded-full bg-forest text-fern border border-fern/30 flex items-center justify-center shrink-0 group-hover:bg-sprout group-hover:text-forest transition-colors">03</span>
                                <div>
                                    <span class="text-[10px] font-bold text-fern/80 uppercase tracking-wider block mb-0.5">Kampus UNUSA</span>
                                    <h4 class="text-sm font-bold text-white/90 group-hover:text-sprout transition-colors leading-snug">Profil Sivitas &amp; Lingkungan Kampus</h4>
                                </div>
                            </div>
                            <span class="deck-pill-arrow text-fern/60 group-hover:text-sprout font-bold text-base transition-transform group-hover:translate-x-1">&rarr;</span>
                        </div>

                        <!-- Video 4 Pill -->
                        <div onclick="selectDeckVideo(3)" class="deck-selector-pill group flex items-center justify-between p-4 rounded-2xl bg-[#142316]/80 border border-fern/20 hover:border-sprout/40 hover:bg-[#1a2d1d] cursor-pointer transition-all duration-300 hover:scale-[1.02]" data-index="3">
                            <div class="flex items-center gap-3.5">
                                <span class="deck-pill-num text-xs font-bold size-8 rounded-full bg-forest text-fern border border-fern/30 flex items-center justify-center shrink-0 group-hover:bg-sprout group-hover:text-forest transition-colors">04</span>
                                <div>
                                    <span class="text-[10px] font-bold text-fern/80 uppercase tracking-wider block mb-0.5">Inovasi Klinik</span>
                                    <h4 class="text-sm font-bold text-white/90 group-hover:text-sprout transition-colors leading-snug">Kiprah &amp; Inovasi Kesehatan UNUSA</h4>
                                </div>
                            </div>
                            <span class="deck-pill-arrow text-fern/60 group-hover:text-sprout font-bold text-base transition-transform group-hover:translate-x-1">&rarr;</span>
                        </div>
                    </div>

                    <!-- KOLOM KANAN: 3D Asymmetric Fan-Out Card Deck Stage -->
                    <div class="lg:col-span-7 relative h-[420px] sm:h-[480px] lg:h-[520px] flex items-center justify-center" id="fanDeckContainer" style="perspective: 1400px;">
                        
                        <!-- Card 0: Fasilitas / Video Profil Utama (terhubung Admin CMS) -->
                        <div class="fan-card absolute w-[88%] sm:w-[84%] lg:w-[82%] h-[340px] sm:h-[400px] lg:h-[430px] rounded-[32px] overflow-hidden border border-fern/40 shadow-[0_25px_60px_rgba(0,0,0,0.7)] cursor-pointer transition-all duration-700 ease-out group select-none" data-card="0" onclick="selectDeckVideo(0)" style="left: 6%; top: 30px;">
                            @if (filled($customVideoPath))
                                <video src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($customVideoPath) }}" controls class="absolute inset-0 w-full h-full object-cover" onclick="event.stopPropagation()"></video>
                            @else
                                @php
                                    $ytHref = filled($customVideoUrl) ? $customVideoUrl : 'https://www.youtube.com/watch?v=6i0NBWCYFjI';
                                    $ytThumb = 'https://img.youtube.com/vi/6i0NBWCYFjI/hqdefault.jpg';
                                    if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', (string) $ytHref, $ytMatch)) {
                                        $ytThumb = 'https://img.youtube.com/vi/' . $ytMatch[1] . '/hqdefault.jpg';
                                    }
                                @endphp
                                <img src="{{ $ytThumb }}" alt="Profil Fasilitas" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-forest/95 via-forest/40 to-black/25"></div>
                                
                                <div class="absolute top-5 left-5 z-10 flex items-center gap-2">
                                    <span class="px-3.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-forest/80 backdrop-blur-md text-sprout border border-sprout/40 shadow-sm">
                                        01 &bull; Fasilitas Medis
                                    </span>
                                </div>

                                <div class="absolute inset-0 flex items-center justify-center z-20">
                                    <a href="{{ $ytHref }}" target="_blank" class="size-18 sm:size-20 rounded-full bg-sprout text-forest flex items-center justify-center shadow-[0_0_50px_rgba(104,239,63,0.5)] group-hover:scale-115 transition-all duration-300 font-bold text-lg" onclick="event.stopPropagation()">
                                        ▶
                                    </a>
                                </div>

                                <div class="absolute bottom-6 inset-x-6 z-10">
                                    <h3 class="text-xl sm:text-2xl font-black text-white group-hover:text-sprout transition-colors leading-tight">Profil &amp; Fasilitas Klinik Pratama UNUSA</h3>
                                </div>
                            @endif
                        </div>

                        <!-- Card 1: Pelayanan -->
                        <div class="fan-card absolute w-[88%] sm:w-[84%] lg:w-[82%] h-[340px] sm:h-[400px] lg:h-[430px] rounded-[32px] overflow-hidden border border-fern/40 shadow-[0_25px_60px_rgba(0,0,0,0.7)] cursor-pointer transition-all duration-700 ease-out group select-none" data-card="1" onclick="selectDeckVideo(1)" style="left: 6%; top: 30px;">
                            <img src="https://img.youtube.com/vi/_WqTZAoy3fI/hqdefault.jpg" alt="Pelayanan Faskes" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-forest/95 via-forest/40 to-black/25"></div>
                            
                            <div class="absolute top-5 left-5 z-10 flex items-center gap-2">
                                <span class="px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-forest/80 backdrop-blur-md text-sprout border border-sprout/40 shadow-sm">
                                    02 &bull; Pelayanan Faskes
                                </span>
                            </div>

                            <div class="absolute inset-0 flex items-center justify-center z-20">
                                <a href="https://www.youtube.com/watch?v=_WqTZAoy3fI" target="_blank" class="size-18 sm:size-20 rounded-full bg-sprout text-forest flex items-center justify-center shadow-[0_0_50px_rgba(104,239,63,0.5)] group-hover:scale-115 transition-all duration-300 font-bold text-lg" onclick="event.stopPropagation()">
                                    ▶
                                </a>
                            </div>

                            <div class="absolute bottom-6 inset-x-6 z-10">
                                <h3 class="text-xl sm:text-2xl font-black text-white group-hover:text-sprout transition-colors leading-tight">Pelayanan Kesehatan &amp; Pengabdian Medis</h3>
                            </div>
                        </div>

                        <!-- Card 2: Kampus -->
                        <div class="fan-card absolute w-[88%] sm:w-[84%] lg:w-[82%] h-[340px] sm:h-[400px] lg:h-[430px] rounded-[32px] overflow-hidden border border-fern/40 shadow-[0_25px_60px_rgba(0,0,0,0.7)] cursor-pointer transition-all duration-700 ease-out group select-none" data-card="2" onclick="selectDeckVideo(2)" style="left: 6%; top: 30px;">
                            <img src="https://img.youtube.com/vi/3dwJF5BKYyw/hqdefault.jpg" alt="Kampus UNUSA" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-forest/95 via-forest/40 to-black/25"></div>
                            
                            <div class="absolute top-5 left-5 z-10 flex items-center gap-2">
                                <span class="px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-forest/80 backdrop-blur-md text-sprout border border-sprout/40 shadow-sm">
                                    03 &bull; Kampus UNUSA
                                </span>
                            </div>

                            <div class="absolute inset-0 flex items-center justify-center z-20">
                                <a href="https://www.youtube.com/watch?v=3dwJF5BKYyw" target="_blank" class="size-18 sm:size-20 rounded-full bg-sprout text-forest flex items-center justify-center shadow-[0_0_50px_rgba(104,239,63,0.5)] group-hover:scale-115 transition-all duration-300 font-bold text-lg" onclick="event.stopPropagation()">
                                    ▶
                                </a>
                            </div>

                            <div class="absolute bottom-6 inset-x-6 z-10">
                                <h3 class="text-xl sm:text-2xl font-black text-white group-hover:text-sprout transition-colors leading-tight">Profil Sivitas &amp; Lingkungan Kampus UNUSA</h3>
                            </div>
                        </div>

                        <!-- Card 3: Inovasi -->
                        <div class="fan-card absolute w-[88%] sm:w-[84%] lg:w-[82%] h-[340px] sm:h-[400px] lg:h-[430px] rounded-[32px] overflow-hidden border border-fern/40 shadow-[0_25px_60px_rgba(0,0,0,0.7)] cursor-pointer transition-all duration-700 ease-out group select-none" data-card="3" onclick="selectDeckVideo(3)" style="left: 6%; top: 30px;">
                            <img src="https://img.youtube.com/vi/eJ3TG0eoRRE/hqdefault.jpg" alt="Inovasi Klinik" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-forest/95 via-forest/40 to-black/25"></div>
                            
                            <div class="absolute top-5 left-5 z-10 flex items-center gap-2">
                                <span class="px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-forest/80 backdrop-blur-md text-sprout border border-sprout/40 shadow-sm">
                                    04 &bull; Inovasi Klinik
                                </span>
                            </div>

                            <div class="absolute inset-0 flex items-center justify-center z-20">
                                <a href="https://www.youtube.com/watch?v=eJ3TG0eoRRE" target="_blank" class="size-18 sm:size-20 rounded-full bg-sprout text-forest flex items-center justify-center shadow-[0_0_50px_rgba(104,239,63,0.5)] group-hover:scale-115 transition-all duration-300 font-bold text-lg" onclick="event.stopPropagation()">
                                    ▶
                                </a>
                            </div>

                            <div class="absolute bottom-6 inset-x-6 z-10">
                                <h3 class="text-xl sm:text-2xl font-black text-white group-hover:text-sprout transition-colors leading-tight">Kiprah &amp; Inovasi Kesehatan UNUSA</h3>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>

        <!-- Script 3D Fan-Out Deck Controller -->
        <script>
        let currentDeckIndex = 0;
        const deckCardCount = 4;

        function updateFanDeck(hovering = false) {
            const cards = document.querySelectorAll('.fan-card');
            const pills = document.querySelectorAll('.deck-selector-pill');

            pills.forEach((p, idx) => {
                if (idx === currentDeckIndex) {
                    p.className = 'deck-selector-pill active group flex items-center justify-between p-4 rounded-2xl bg-[#1a2d1d] border border-sprout/50 shadow-[0_0_25px_rgba(104,239,63,0.15)] cursor-pointer transition-all duration-300 hover:scale-[1.02]';
                    const num = p.querySelector('.deck-pill-num');
                    if (num) num.className = 'deck-pill-num font-mono text-xs font-black size-8 rounded-full bg-sprout text-forest flex items-center justify-center shrink-0';
                    const arr = p.querySelector('.deck-pill-arrow');
                    if (arr) arr.className = 'deck-pill-arrow text-sprout font-bold text-base transition-transform group-hover:translate-x-1';
                } else {
                    p.className = 'deck-selector-pill group flex items-center justify-between p-4 rounded-2xl bg-[#142316]/80 border border-fern/20 hover:border-sprout/40 hover:bg-[#1a2d1d] cursor-pointer transition-all duration-300 hover:scale-[1.02]';
                    const num = p.querySelector('.deck-pill-num');
                    if (num) num.className = 'deck-pill-num font-mono text-xs font-bold size-8 rounded-full bg-forest text-fern border border-fern/30 flex items-center justify-center shrink-0 group-hover:bg-sprout group-hover:text-forest transition-colors';
                    const arr = p.querySelector('.deck-pill-arrow');
                    if (arr) arr.className = 'deck-pill-arrow text-fern/60 group-hover:text-sprout font-bold text-base transition-transform group-hover:translate-x-1';
                }
            });

            cards.forEach((card, idx) => {
                const offset = (idx - currentDeckIndex + deckCardCount) % deckCardCount;
                
                let rot = 0;
                let transX = 0;
                let transY = 0;
                let transZ = 0;
                let scale = 1;
                let zIndex = 10;
                let opacity = 1;

                if (offset === 0) {
                    // Active front card
                    rot = 0;
                    transX = 0;
                    transY = 0;
                    transZ = 60;
                    scale = 1;
                    zIndex = 30;
                    opacity = 1;
                } else if (offset === 1) {
                    rot = hovering ? 9 : 5.5;
                    transX = hovering ? 58 : 38;
                    transY = hovering ? -20 : -14;
                    transZ = 30;
                    scale = 0.96;
                    zIndex = 20;
                    opacity = 0.9;
                } else if (offset === 2) {
                    rot = hovering ? 16 : 10.5;
                    transX = hovering ? 112 : 74;
                    transY = hovering ? -38 : -26;
                    transZ = 0;
                    scale = 0.92;
                    zIndex = 10;
                    opacity = 0.72;
                } else {
                    rot = hovering ? 22 : 15;
                    transX = hovering ? 160 : 108;
                    transY = hovering ? -52 : -36;
                    transZ = -30;
                    scale = 0.88;
                    zIndex = 5;
                    opacity = 0.5;
                }

                card.style.zIndex = zIndex;
                card.style.opacity = opacity;
                card.style.transform = `translate3d(${transX}px, ${transY}px, ${transZ}px) rotate(${rot}deg) scale(${scale})`;
            });
        }

        function selectDeckVideo(idx) {
            currentDeckIndex = idx;
            updateFanDeck();
        }

        document.addEventListener('DOMContentLoaded', () => {
            const deck = document.getElementById('fanDeckContainer');
            if (deck) {
                deck.addEventListener('mouseenter', () => updateFanDeck(true));
                deck.addEventListener('mouseleave', () => updateFanDeck(false));
            }
            updateFanDeck();
        });
        </script>

        <!-- Gradient: dark → white -->
        <div class="section-gradient gradient-forest-to-white"></div>

        <!-- ========================================================
             SEKSI 4: STRUKTUR ORGANISASI — 3D HIERARCHY INTERACTIVE
             Background: Gradient Hijau Pucat Mewah + 3D Plexus + 3D Tilt Cards
             ======================================================== -->
        <section id="struktur" class="py-24 bg-gradient-to-b from-[#f2f5eb] via-[#e5f0e6] to-[#f2f5eb] text-onyx relative overflow-hidden" style="perspective: 1200px;">
            
            <!-- Ambient 3D Glow Orbs -->
            <div class="pointer-events-none absolute left-1/2 top-1/4 -translate-x-1/2 -translate-y-1/2 size-[700px] rounded-full bg-emerald-300/25 blur-[150px] -z-0"></div>
            <div class="pointer-events-none absolute right-10 bottom-1/3 size-[500px] rounded-full bg-sprout/20 blur-[130px] -z-0"></div>
            <div class="pointer-events-none absolute left-10 bottom-10 size-[450px] rounded-full bg-emerald-400/15 blur-[120px] -z-0"></div>

            <!-- Canvas Particle Network Background 3D -->
            <canvas id="orgParticleCanvas" class="absolute inset-0 w-full h-full pointer-events-none opacity-85" style="z-index: 1;"></canvas>

            <div class="relative z-10 w-full max-w-[1680px] mx-auto px-2 sm:px-4">
                
                <!-- Header -->
                <div class="mb-16 pb-6 border-b border-onyx/10 flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-mono font-bold text-verdant uppercase tracking-wider block mb-1">
                            Legitimasi &amp; Penanggung Jawab Medis
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx display-tight-sm">
                            Struktur Organisasi &amp; <br class="hidden sm:inline" />
                            <span class="text-verdant">Kepemimpinan Medis</span>
                        </h2>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/80 backdrop-blur-md border border-emerald-200/80 shadow-sm text-xs font-mono font-bold text-[#0A4D2E]">
                        <span class="size-2 rounded-full bg-verdant animate-ping"></span>
                        <span>Interactive 3D Organization Matrix</span>
                    </div>
                </div>

                <!-- ═══ TIER 1: PIMPINAN TERTINGGI ═══ -->
                <div class="org-tier flex flex-col items-center mb-6">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#0A4D2E] to-[#127042] text-white text-[10px] font-black uppercase tracking-wider shadow-[0_6px_20px_rgba(10,77,46,0.25)] border border-emerald-400/30 mb-5 transform hover:scale-105 transition-all">
                        <span class="size-2 rounded-full bg-sprout animate-ping"></span>
                        Pimpinan Faskes
                    </span>
                    <div class="flex flex-wrap justify-center gap-6">
                        <!-- Rektor -->
                        <div class="staff-card org-card group relative w-[230px] sm:w-[270px] rounded-[30px] bg-white/90 backdrop-blur-xl p-5 shadow-[0_15px_40px_rgba(10,77,46,0.08),0_2px_8px_rgba(0,0,0,0.04)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_25px_60px_rgba(10,77,46,0.22),0_0_30px_rgba(104,239,63,0.35)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Pimpinan" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(20px);">
                                <div class="relative mb-3.5">
                                    <div class="size-22 sm:size-26 rounded-full overflow-hidden border-[3px] border-emerald-400/40 shadow-[0_0_25px_rgba(38,162,0,0.3)] ring-4 ring-emerald-500/20 group-hover:ring-emerald-500/50 group-hover:scale-105 transition-all duration-500">
                                        <img src="/staff/rektor_unusa.jpg" alt="Prof. Dr. Ir. Tri Yogi Yuwono" class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-110" onerror="this.src='/images/doctors/doctor-male.png'">
                                    </div>
                                    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full bg-gradient-to-r from-emerald-600 to-[#0A4D2E] text-white text-[8px] font-black uppercase whitespace-nowrap shadow-md border border-white/30">Pimpinan Tertinggi</span>
                                </div>
                                <h4 class="font-bold text-xs sm:text-sm text-onyx leading-snug group-hover:text-verdant transition-colors w-full">Prof. Dr. Ir. Tri Yogi Yuwono, DEA, IPU, ASEAN.Eng.</h4>
                                <div class="text-[10px] font-bold text-verdant truncate mt-0.5">Rektor UNUSA</div>
                                <div class="text-[9px] text-sage mt-1.5 leading-relaxed line-clamp-2">Pimpinan tertinggi institusi pembina dan pengarah faskes.</div>
                            </div>
                        </div>
                        <!-- Kepala Klinik -->
                        <div class="staff-card org-card group relative w-[230px] sm:w-[270px] rounded-[30px] bg-white/90 backdrop-blur-xl p-5 shadow-[0_15px_40px_rgba(10,77,46,0.08),0_2px_8px_rgba(0,0,0,0.04)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_25px_60px_rgba(10,77,46,0.22),0_0_30px_rgba(104,239,63,0.35)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Pimpinan" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(20px);">
                                <div class="relative mb-3.5">
                                    <div class="size-22 sm:size-26 rounded-full overflow-hidden border-[3px] border-emerald-400/40 shadow-[0_0_25px_rgba(38,162,0,0.3)] ring-4 ring-emerald-500/20 group-hover:ring-emerald-500/50 group-hover:scale-105 transition-all duration-500">
                                        <img src="/staff/kepala_klinik.jpg" alt="dr. Paramita Sari" class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-110" onerror="this.src='/images/doctors/doctor-cutout.png'">
                                    </div>
                                    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full bg-gradient-to-r from-emerald-600 to-[#0A4D2E] text-white text-[8px] font-black uppercase whitespace-nowrap shadow-md border border-white/30">Kepala Faskes</span>
                                </div>
                                <h4 class="font-bold text-xs sm:text-sm text-onyx leading-snug group-hover:text-verdant transition-colors truncate w-full">dr. Paramita Sari., M.Sc</h4>
                                <div class="text-[10px] font-bold text-verdant truncate mt-0.5">Kepala Klinik Pratama</div>
                                <div class="text-[9px] text-sage mt-1.5 leading-relaxed line-clamp-2">Penanggung jawab tata kelola mutu klinis dan akreditasi faskes.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3D Connector Line -->
                <div class="hidden lg:flex justify-center my-3"><div class="w-0.5 h-10 bg-gradient-to-b from-verdant to-emerald-400 shadow-[0_0_10px_rgba(38,162,0,0.5)]"></div></div>

                <!-- ═══ TIER 2: MANAJEMEN & OPERASIONAL ═══ -->
                <div class="org-tier flex flex-col items-center mb-6">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#0E6038] to-[#178550] text-white text-[10px] font-black uppercase tracking-wider shadow-[0_6px_20px_rgba(14,96,56,0.25)] border border-emerald-400/30 mb-5 transform hover:scale-105 transition-all">
                        <span class="size-2 rounded-full bg-sprout animate-pulse"></span>
                        Manajemen &amp; Operasional
                    </span>
                    <div class="flex flex-wrap justify-center gap-5">
                        <!-- PJ Pelayanan -->
                        <div class="staff-card org-card group relative w-[190px] sm:w-[215px] rounded-[26px] bg-white/90 backdrop-blur-xl p-4.5 shadow-[0_12px_32px_rgba(10,77,46,0.06)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_20px_50px_rgba(10,77,46,0.18),0_0_25px_rgba(104,239,63,0.3)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Pimpinan" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(16px);">
                                <div class="size-18 sm:size-20 rounded-full overflow-hidden border-2 border-emerald-300 shadow-[0_0_18px_rgba(38,162,0,0.25)] ring-2 ring-emerald-500/20 mb-2.5 group-hover:scale-105 transition-all">
                                    <img src="/staff/kepala_klinik.jpg" alt="dr. Paramita Sari" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout.png'">
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#0A4D2E] text-[8px] font-black border border-emerald-200 mb-1.5 shadow-2xs">PJ Pelayanan</span>
                                <h4 class="font-bold text-[11px] text-onyx leading-snug truncate w-full group-hover:text-verdant transition-colors">dr. Paramita Sari., M.Sc</h4>
                                <div class="text-[9px] text-sage mt-1 line-clamp-2">Penanggung jawab pelayanan medis klinik pratama.</div>
                            </div>
                        </div>
                        <!-- PJ Operasional -->
                        <div class="staff-card org-card group relative w-[190px] sm:w-[215px] rounded-[26px] bg-white/90 backdrop-blur-xl p-4.5 shadow-[0_12px_32px_rgba(10,77,46,0.06)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_20px_50px_rgba(10,77,46,0.18),0_0_25px_rgba(104,239,63,0.3)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Pimpinan" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(16px);">
                                <div class="size-18 sm:size-20 rounded-full overflow-hidden border-2 border-emerald-300 shadow-[0_0_18px_rgba(38,162,0,0.25)] ring-2 ring-emerald-500/20 mb-2.5 group-hover:scale-105 transition-all">
                                    <img src="/staff/pj_operasional.jpg" alt="dr. David Sajid Muhammad" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male.png'">
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#0A4D2E] text-[8px] font-black border border-emerald-200 mb-1.5 shadow-2xs">PJ Operasional</span>
                                <h4 class="font-bold text-[11px] text-onyx leading-snug truncate w-full group-hover:text-verdant transition-colors">dr. David Sajid Muhammad</h4>
                                <div class="text-[9px] text-sage mt-1 line-clamp-2">Dokter PJ teknis operasional BPJS FKTP.</div>
                            </div>
                        </div>
                        <!-- Tim Mutu -->
                        <div class="staff-card org-card group relative w-[190px] sm:w-[215px] rounded-[26px] bg-white/90 backdrop-blur-xl p-4.5 shadow-[0_12px_32px_rgba(10,77,46,0.06)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_20px_50px_rgba(10,77,46,0.18),0_0_25px_rgba(104,239,63,0.3)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Pimpinan" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(16px);">
                                <div class="size-18 sm:size-20 rounded-full overflow-hidden border-2 border-emerald-300 shadow-[0_0_18px_rgba(38,162,0,0.25)] ring-2 ring-emerald-500/20 mb-2.5 group-hover:scale-105 transition-all">
                                    <img src="/staff/mutu_umi.jpg" alt="Tim Mutu" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout.png'">
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#0A4D2E] text-[8px] font-black border border-emerald-200 mb-1.5 shadow-2xs">Tim Mutu</span>
                                <h4 class="font-bold text-[11px] text-onyx leading-snug w-full group-hover:text-verdant transition-colors">drg. Umi Hanik, M.Kes. &amp; Imamatul Faizah, M.Tr.Kep</h4>
                                <div class="text-[9px] text-sage mt-1 line-clamp-2">Kendali mutu klinis &amp; keselamatan pasien.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3D Connector Line -->
                <div class="hidden lg:flex justify-center my-3"><div class="w-0.5 h-10 bg-gradient-to-b from-emerald-400 to-emerald-300 shadow-[0_0_10px_rgba(38,162,0,0.4)]"></div></div>

                <!-- ═══ TIER 3: KEPALA UNIT ═══ -->
                <div class="org-tier flex flex-col items-center mb-6">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#127042] to-[#1e965b] text-white text-[10px] font-black uppercase tracking-wider shadow-[0_6px_20px_rgba(18,112,66,0.25)] border border-emerald-400/30 mb-5 transform hover:scale-105 transition-all">
                        <span class="size-2 rounded-full bg-sprout"></span>
                        Kepala Unit
                    </span>
                    <div class="flex flex-wrap justify-center gap-4">
                        <!-- Unit Pelayan Medis -->
                        <div class="staff-card org-card group relative w-[165px] sm:w-[190px] rounded-[24px] bg-white/90 backdrop-blur-xl p-4 shadow-[0_10px_28px_rgba(10,77,46,0.05)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_18px_45px_rgba(10,77,46,0.16)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Medis" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(14px);">
                                <div class="size-15 sm:size-16 rounded-full overflow-hidden border-2 border-emerald-200 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/pj_operasional.jpg" alt="dr. David Sajid Muhammad" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#0A4D2E] text-[8px] font-bold border border-emerald-200 mb-1">Unit Medis</span>
                                <h4 class="font-bold text-[11px] text-onyx truncate w-full group-hover:text-verdant transition-colors">dr. David Sajid Muhammad</h4>
                                <div class="text-[9px] text-sage mt-0.5">Kepala Unit Pelayan Medis</div>
                            </div>
                        </div>
                        <!-- Unit Farmasi -->
                        <div class="staff-card org-card group relative w-[165px] sm:w-[190px] rounded-[24px] bg-white/90 backdrop-blur-xl p-4 shadow-[0_10px_28px_rgba(10,77,46,0.05)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_18px_45px_rgba(10,77,46,0.16)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Farmasi" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(14px);">
                                <div class="size-15 sm:size-16 rounded-full overflow-hidden border-2 border-emerald-200 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/farmasi_lubna.jpg" alt="Lubna Luk Luk" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout-2.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#0A4D2E] text-[8px] font-bold border border-emerald-200 mb-1">Unit Farmasi</span>
                                <h4 class="font-bold text-[11px] text-onyx truncate w-full group-hover:text-verdant transition-colors">Lubna Luk Luk S.Si, Apt.</h4>
                                <div class="text-[9px] text-sage mt-0.5">Kepala Unit Farmasi</div>
                            </div>
                        </div>
                        <!-- Unit Adm & Pendaftaran -->
                        <div class="staff-card org-card group relative w-[165px] sm:w-[190px] rounded-[24px] bg-white/90 backdrop-blur-xl p-4 shadow-[0_10px_28px_rgba(10,77,46,0.05)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_18px_45px_rgba(10,77,46,0.16)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Administrasi" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(14px);">
                                <div class="size-15 sm:size-16 rounded-full overflow-hidden border-2 border-emerald-200 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/perawat_arif.jpg" alt="Arif Rahman Saleh" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male-2.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#0A4D2E] text-[8px] font-bold border border-emerald-200 mb-1">Unit Adm</span>
                                <h4 class="font-bold text-[11px] text-onyx truncate w-full group-hover:text-verdant transition-colors">Arif Rahman Saleh, S.Kep</h4>
                                <div class="text-[9px] text-sage mt-0.5">Kepala Unit Adm &amp; Pendaftaran</div>
                            </div>
                        </div>
                        <!-- Unit Umum -->
                        <div class="staff-card org-card group relative w-[165px] sm:w-[190px] rounded-[24px] bg-white/90 backdrop-blur-xl p-4 shadow-[0_10px_28px_rgba(10,77,46,0.05)] border border-white/90 hover:border-emerald-400 hover:shadow-[0_18px_45px_rgba(10,77,46,0.16)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Penunjang" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(14px);">
                                <div class="size-15 sm:size-16 rounded-full overflow-hidden border-2 border-emerald-200 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/umum_rukayati.jpg" alt="Rukayani" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#0A4D2E] text-[8px] font-bold border border-emerald-200 mb-1">Unit Umum</span>
                                <h4 class="font-bold text-[11px] text-onyx truncate w-full group-hover:text-verdant transition-colors">Rukayani, S.E., M.M</h4>
                                <div class="text-[9px] text-sage mt-0.5">Kepala Unit Umum</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3D Connector Line -->
                <div class="hidden lg:flex justify-center my-3"><div class="w-0.5 h-10 bg-gradient-to-b from-emerald-300 to-transparent"></div></div>

                <!-- ═══ TIER 4: TENAGA KESEHATAN ═══ -->
                <div class="org-tier flex flex-col items-center mb-6">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#178550] to-[#25a567] text-white text-[10px] font-black uppercase tracking-wider shadow-[0_6px_20px_rgba(23,133,80,0.25)] border border-emerald-400/30 mb-5 transform hover:scale-105 transition-all">
                        <span class="size-2 rounded-full bg-sprout"></span>
                        Tenaga Kesehatan
                    </span>
                    <div class="flex flex-wrap justify-center gap-3.5 sm:gap-4">
                        <!-- Dokter Umum 1 -->
                        <div class="staff-card org-card group relative w-[155px] sm:w-[175px] rounded-[22px] bg-white/90 backdrop-blur-xl p-3.5 shadow-[0_8px_24px_rgba(10,77,46,0.04)] border border-white/90 hover:border-green-400 hover:shadow-[0_15px_35px_rgba(10,77,46,0.14)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Medis" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(12px);">
                                <div class="size-13 rounded-full overflow-hidden border-2 border-green-300 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/kepala_klinik.jpg" alt="dr. Paramita Sari" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[7px] font-bold border border-green-200 mb-1">Dokter Umum</span>
                                <h4 class="font-bold text-[10px] text-onyx truncate w-full">dr. Paramita Sari., M.Sc</h4>
                            </div>
                        </div>
                        <!-- Dokter Umum 2 -->
                        <div class="staff-card org-card group relative w-[155px] sm:w-[175px] rounded-[22px] bg-white/90 backdrop-blur-xl p-3.5 shadow-[0_8px_24px_rgba(10,77,46,0.04)] border border-white/90 hover:border-green-400 hover:shadow-[0_15px_35px_rgba(10,77,46,0.14)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Medis" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(12px);">
                                <div class="size-13 rounded-full overflow-hidden border-2 border-green-300 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/pj_operasional.jpg" alt="dr. David Sajid" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[7px] font-bold border border-green-200 mb-1">Dokter Umum</span>
                                <h4 class="font-bold text-[10px] text-onyx truncate w-full">dr. David Sajid Muhammad</h4>
                            </div>
                        </div>
                        <!-- Dokter Gigi -->
                        <div class="staff-card org-card group relative w-[155px] sm:w-[175px] rounded-[22px] bg-white/90 backdrop-blur-xl p-3.5 shadow-[0_8px_24px_rgba(10,77,46,0.04)] border border-white/90 hover:border-green-400 hover:shadow-[0_15px_35px_rgba(10,77,46,0.14)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Medis" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(12px);">
                                <div class="size-13 rounded-full overflow-hidden border-2 border-green-300 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/dokter_dhiya.jpg" alt="drg. Dhiya Atika" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[7px] font-bold border border-green-200 mb-1">Dokter Gigi</span>
                                <h4 class="font-bold text-[10px] text-onyx truncate w-full">drg. Dhiya Atika</h4>
                            </div>
                        </div>
                        <!-- Perawat 1 -->
                        <div class="staff-card org-card group relative w-[155px] sm:w-[175px] rounded-[22px] bg-white/90 backdrop-blur-xl p-3.5 shadow-[0_8px_24px_rgba(10,77,46,0.04)] border border-white/90 hover:border-green-400 hover:shadow-[0_15px_35px_rgba(10,77,46,0.14)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Medis" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(12px);">
                                <div class="size-13 rounded-full overflow-hidden border-2 border-green-300 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/perawat_eppy.jpg" alt="Dr. Eppy Setiyowati" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout-2.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[7px] font-bold border border-green-200 mb-1">Perawat</span>
                                <h4 class="font-bold text-[10px] text-onyx truncate w-full">Dr. Eppy Setiyowati, SPd., S.Kep</h4>
                            </div>
                        </div>
                        <!-- Perawat 2 -->
                        <div class="staff-card org-card group relative w-[155px] sm:w-[175px] rounded-[22px] bg-white/90 backdrop-blur-xl p-3.5 shadow-[0_8px_24px_rgba(10,77,46,0.04)] border border-white/90 hover:border-green-400 hover:shadow-[0_15px_35px_rgba(10,77,46,0.14)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Medis" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(12px);">
                                <div class="size-13 rounded-full overflow-hidden border-2 border-green-300 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/perawat_arif.jpg" alt="Arif Rahman Saleh" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male-2.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[7px] font-bold border border-green-200 mb-1">Perawat</span>
                                <h4 class="font-bold text-[10px] text-onyx truncate w-full">Arif Rahman Saleh, S.Kep</h4>
                            </div>
                        </div>
                        <!-- Bidan -->
                        <div class="staff-card org-card group relative w-[155px] sm:w-[175px] rounded-[22px] bg-white/90 backdrop-blur-xl p-3.5 shadow-[0_8px_24px_rgba(10,77,46,0.04)] border border-white/90 hover:border-green-400 hover:shadow-[0_15px_35px_rgba(10,77,46,0.14)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Medis" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(12px);">
                                <div class="size-13 rounded-full overflow-hidden border-2 border-green-300 shadow-sm mb-2 group-hover:scale-105 transition-transform">
                                    <img src="/staff/bidan_yati.jpg" alt="Yati Isnaini Safitri" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[7px] font-bold border border-green-200 mb-1">Bidan</span>
                                <h4 class="font-bold text-[10px] text-onyx truncate w-full">Yati Isnaini Safitri, M.Kes.</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3D Connector Line -->
                <div class="hidden lg:flex justify-center my-3"><div class="w-0.5 h-10 bg-gradient-to-b from-emerald-200 to-transparent"></div></div>

                <!-- ═══ TIER 5: TENAGA TEKNIS & PENUNJANG ═══ -->
                <div class="org-tier flex flex-col items-center mb-8">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#7a5b1e] to-[#997327] text-white text-[10px] font-black uppercase tracking-wider shadow-[0_6px_20px_rgba(122,91,30,0.25)] border border-amber-400/30 mb-5 transform hover:scale-105 transition-all">
                        <span class="size-2 rounded-full bg-amber-300"></span>
                        Tenaga Teknis &amp; Penunjang
                    </span>
                    <div class="flex flex-wrap justify-center gap-3">
                        <!-- TTK Farmasi -->
                        <div class="staff-card org-card group relative w-[135px] sm:w-[155px] rounded-[20px] bg-white/90 backdrop-blur-xl p-3 shadow-[0_6px_20px_rgba(10,77,46,0.04)] border border-white/90 hover:border-sky-400 hover:shadow-[0_12px_28px_rgba(14,165,233,0.18)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Farmasi" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(10px);">
                                <div class="size-11 rounded-full overflow-hidden border-2 border-sky-300 shadow-sm mb-1.5 group-hover:scale-105 transition-transform">
                                    <img src="/staff/farmasi_rista.jpg" alt="Rista Ria Puspita" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-cutout.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 text-[7px] font-bold border border-sky-200 mb-1">TTK</span>
                                <h4 class="font-bold text-[9px] text-onyx truncate w-full">Rista Ria Puspita, A.Md.Far</h4>
                            </div>
                        </div>
                        <!-- Rekam Medis -->
                        <div class="staff-card org-card group relative w-[135px] sm:w-[155px] rounded-[20px] bg-white/90 backdrop-blur-xl p-3 shadow-[0_6px_20px_rgba(10,77,46,0.04)] border border-white/90 hover:border-cyan-400 hover:shadow-[0_12px_28px_rgba(6,182,212,0.18)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Administrasi" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(10px);">
                                <div class="size-11 rounded-full overflow-hidden border-2 border-cyan-300 shadow-sm mb-1.5 group-hover:scale-105 transition-transform">
                                    <img src="/staff/rekam_medis_akmal.jpg" alt="Akmal Fahrizal" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male-3.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-cyan-50 text-cyan-700 text-[7px] font-bold border border-cyan-200 mb-1">Rekam Medis</span>
                                <h4 class="font-bold text-[9px] text-onyx truncate w-full">Akmal Fahrizal., S.Kep</h4>
                            </div>
                        </div>
                        <!-- IT & SIM -->
                        <div class="staff-card org-card group relative w-[135px] sm:w-[155px] rounded-[20px] bg-white/90 backdrop-blur-xl p-3 shadow-[0_6px_20px_rgba(10,77,46,0.04)] border border-white/90 hover:border-cyan-400 hover:shadow-[0_12px_28px_rgba(6,182,212,0.18)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Administrasi" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(10px);">
                                <div class="size-11 rounded-full overflow-hidden border-2 border-cyan-300 shadow-sm mb-1.5 group-hover:scale-105 transition-transform">
                                    <img src="/staff/it_abubakar.jpg" alt="Abu Bakar" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male-4.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-cyan-50 text-cyan-700 text-[7px] font-bold border border-cyan-200 mb-1">IT &amp; SIM</span>
                                <h4 class="font-bold text-[9px] text-onyx truncate w-full">Abu Bakar, S.Kom.</h4>
                            </div>
                        </div>
                        <!-- Kesling -->
                        <div class="staff-card org-card group relative w-[135px] sm:w-[155px] rounded-[20px] bg-white/90 backdrop-blur-xl p-3 shadow-[0_6px_20px_rgba(10,77,46,0.04)] border border-white/90 hover:border-amber-400 hover:shadow-[0_12px_28px_rgba(245,158,11,0.18)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Penunjang" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(10px);">
                                <div class="size-11 rounded-full overflow-hidden border-2 border-amber-300 shadow-sm mb-1.5 group-hover:scale-105 transition-transform">
                                    <img src="/staff/kesling_yauwan.jpg" alt="Yauwan Tobing" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[7px] font-bold border border-amber-200 mb-1">Kesling</span>
                                <h4 class="font-bold text-[9px] text-onyx truncate w-full">Yauwan Tobing, M.T</h4>
                            </div>
                        </div>
                        <!-- Sarpras -->
                        <div class="staff-card org-card group relative w-[135px] sm:w-[155px] rounded-[20px] bg-white/90 backdrop-blur-xl p-3 shadow-[0_6px_20px_rgba(10,77,46,0.04)] border border-white/90 hover:border-amber-400 hover:shadow-[0_12px_28px_rgba(245,158,11,0.18)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Penunjang" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(10px);">
                                <div class="size-11 rounded-full overflow-hidden border-2 border-amber-300 shadow-sm mb-1.5 group-hover:scale-105 transition-transform">
                                    <img src="/staff/sarpras_tri.jpg" alt="Tri Atmoko" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male-2.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[7px] font-bold border border-amber-200 mb-1">Sarpras</span>
                                <h4 class="font-bold text-[9px] text-onyx truncate w-full">Tri Atmoko, S.E., M.M</h4>
                            </div>
                        </div>
                        <!-- Security -->
                        <div class="staff-card org-card group relative w-[135px] sm:w-[155px] rounded-[20px] bg-white/90 backdrop-blur-xl p-3 shadow-[0_6px_20px_rgba(10,77,46,0.04)] border border-white/90 hover:border-amber-400 hover:shadow-[0_12px_28px_rgba(245,158,11,0.18)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Penunjang" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(10px);">
                                <div class="size-11 rounded-full overflow-hidden border-2 border-amber-300 shadow-sm mb-1.5 group-hover:scale-105 transition-transform">
                                    <img src="/staff/security_deny.jpg" alt="Deny Yuli Purwadi" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male-3.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[7px] font-bold border border-amber-200 mb-1">Security</span>
                                <h4 class="font-bold text-[9px] text-onyx truncate w-full">Deny Yuli Purwadi</h4>
                            </div>
                        </div>
                        <!-- Cleaning Service -->
                        <div class="staff-card org-card group relative w-[135px] sm:w-[155px] rounded-[20px] bg-white/90 backdrop-blur-xl p-3 shadow-[0_6px_20px_rgba(10,77,46,0.04)] border border-white/90 hover:border-amber-400 hover:shadow-[0_12px_28px_rgba(245,158,11,0.18)] transition-all duration-300 transform-gpu cursor-pointer overflow-hidden" data-category="Penunjang" style="transform-style: preserve-3d;">
                            <div class="card-glare pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 z-30"></div>
                            <div class="flex flex-col items-center text-center relative z-20" style="transform: translateZ(10px);">
                                <div class="size-11 rounded-full overflow-hidden border-2 border-amber-300 shadow-sm mb-1.5 group-hover:scale-105 transition-transform">
                                    <img src="/staff/cleaning_zainal.jpg" alt="Zainal Arifin" class="w-full h-full object-cover object-top" onerror="this.src='/images/doctors/doctor-male-4.png'">
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[7px] font-bold border border-amber-200 mb-1">Cleaning</span>
                                <h4 class="font-bold text-[9px] text-onyx truncate w-full">Zainal Arifin</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Legal SK Rektor -->
                <div class="mt-8 pt-4 border-t border-onyx/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-sage font-mono">
                    <span>Bagan kepengurusan resmi berdasarkan Surat Keputusan (SK) Rektor Universitas Nahdlatul Ulama Surabaya.</span>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-[#0A4D2E] text-[11px] font-bold border border-emerald-200">
                        <span class="size-1.5 rounded-full bg-verdant"></span>
                        <span id="staffCountDisplay">19 Personel Resmi</span>
                    </div>
                </div>

            </div>
        </section>

        <!-- Org Chart: 3D Tilt + 3D Particle Plexus Canvas + GSAP ScrollTrigger Animation -->
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            // ═══ 1. 3D CARD PERSPECTIVE TILT & SPECULAR GLARE ═══
            const cards = document.querySelectorAll('.org-card');
            cards.forEach(card => {
                const glare = card.querySelector('.card-glare');
                
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const cx = rect.width / 2;
                    const cy = rect.height / 2;
                    
                    // Sudut rotasi 3D dinamis
                    const rotX = ((y - cy) / cy) * -14;
                    const rotY = ((x - cx) / cx) * 14;
                    
                    card.style.transform = `perspective(1000px) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) translateZ(12px) translateY(-8px)`;
                    
                    // Pantulan kilau cahaya (Specular Glare)
                    if (glare) {
                        glare.style.opacity = '1';
                        glare.style.background = `radial-gradient(circle 180px at ${x}px ${y}px, rgba(255,255,255,0.75) 0%, rgba(255,255,255,0.2) 40%, rgba(255,255,255,0) 80%)`;
                    }
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px) translateY(0px)';
                    if (glare) {
                        glare.style.opacity = '0';
                    }
                });
            });

            // ═══ 2. 3D PARTICLE NETWORK PLEXUS CANVAS (DENGAN KEDALAMAN Z-AXIS & MOUSE ATTRACTION) ═══
            const canvas = document.getElementById('orgParticleCanvas');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                let particles = [];
                const PARTICLE_COUNT = 90;
                const CONNECTION_DIST = 175;
                const FOV = 400;
                let mouse = { x: -9999, y: -9999, active: false };

                function resizeCanvas() {
                    const sec = canvas.closest('section');
                    canvas.width = sec.offsetWidth;
                    canvas.height = sec.offsetHeight;
                }

                function createParticles() {
                    particles = [];
                    for (let i = 0; i < PARTICLE_COUNT; i++) {
                        particles.push({
                            x: Math.random() * canvas.width,
                            y: Math.random() * canvas.height,
                            z: Math.random() * 500, // Kedalaman 3D
                            vx: (Math.random() - 0.5) * 0.45,
                            vy: (Math.random() - 0.5) * 0.45,
                            vz: (Math.random() - 0.5) * 0.35,
                            baseR: Math.random() * 2.5 + 1.2,
                        });
                    }
                }

                const orgSec = document.getElementById('struktur');
                if (orgSec) {
                    orgSec.addEventListener('mousemove', (e) => {
                        const r = orgSec.getBoundingClientRect();
                        mouse.x = e.clientX - r.left;
                        mouse.y = e.clientY - r.top;
                        mouse.active = true;
                    });
                    orgSec.addEventListener('mouseleave', () => {
                        mouse.active = false;
                        mouse.x = -9999;
                        mouse.y = -9999;
                    });
                }

                function drawParticles() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    // Proyeksi 3D & Update Posisi
                    particles.forEach(p => {
                        p.x += p.vx;
                        p.y += p.vy;
                        p.z += p.vz;

                        if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
                        if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
                        if (p.z < 0 || p.z > 500) p.vz *= -1;

                        // Pengaruh gravitasi mouse 3D
                        if (mouse.active) {
                            const dx = mouse.x - p.x;
                            const dy = mouse.y - p.y;
                            const d = Math.sqrt(dx * dx + dy * dy);
                            if (d < 180 && d > 1) {
                                const force = (180 - d) / 180;
                                p.x += (dx / d) * force * 1.2;
                                p.y += (dy / d) * force * 1.2;
                            }
                        }

                        // Skala perspektif 3D
                        const scale = FOV / (FOV + p.z);
                        p.projX = p.x;
                        p.projY = p.y;
                        p.projR = p.baseR * scale;
                        p.alpha = Math.min(1, Math.max(0.15, scale * 0.85));
                    });

                    // Garis koneksi plexus dengan gradasi kedalaman
                    const isLightMode = !document.documentElement.classList.contains('dark');
                    const orgRGB = isLightMode ? '104, 239, 63' : '38, 162, 0';

                    for (let i = 0; i < particles.length; i++) {
                        for (let j = i + 1; j < particles.length; j++) {
                            const p1 = particles[i];
                            const p2 = particles[j];
                            const dx = p1.projX - p2.projX;
                            const dy = p1.projY - p2.projY;
                            const dist = Math.sqrt(dx * dx + dy * dy);

                            if (dist < CONNECTION_DIST) {
                                const lineAlpha = (1 - dist / CONNECTION_DIST) * 0.22 * Math.min(p1.alpha, p2.alpha);
                                ctx.beginPath();
                                ctx.strokeStyle = `rgba(${orgRGB}, ${lineAlpha})`;
                                ctx.lineWidth = (1 - dist / CONNECTION_DIST) * 1.1;
                                ctx.moveTo(p1.projX, p1.projY);
                                ctx.lineTo(p2.projX, p2.projY);
                                ctx.stroke();
                            }
                        }
                    }

                    // Gambar partikel bercahaya
                    particles.forEach(p => {
                        ctx.beginPath();
                        ctx.arc(p.projX, p.projY, p.projR, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(${orgRGB}, ${p.alpha * 0.4})`;
                        ctx.fill();

                        // Inti titik partikel terang
                        ctx.beginPath();
                        ctx.arc(p.projX, p.projY, p.projR * 0.4, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(104, 239, 63, ${p.alpha * 0.85})`;
                        ctx.fill();
                    });

                    requestAnimationFrame(drawParticles);
                }

                resizeCanvas();
                createParticles();
                drawParticles();
                window.addEventListener('resize', () => { resizeCanvas(); createParticles(); });
            }

            // ═══ 3. GSAP SCROLLTRIGGER REVEAL ANIMATION ═══
            function initGsapAnimations() {
                if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
                gsap.registerPlugin(ScrollTrigger);

                document.querySelectorAll('.org-tier').forEach((tier) => {
                    const tierCards = tier.querySelectorAll('.org-card');
                    gsap.set(tierCards, { y: 40, opacity: 0, scale: 0.94 });
                    gsap.to(tierCards, {
                        y: 0, opacity: 1, scale: 1,
                        duration: 0.65, stagger: 0.08, ease: 'power2.out',
                        scrollTrigger: { trigger: tier, start: 'top 88%', toggleActions: 'play none none none' }
                    });
                });
            }

            initGsapAnimations();
            if (typeof gsap === 'undefined') {
                document.querySelectorAll('.org-card').forEach(c => { c.style.opacity = '1'; });
            }
        });
        </script>

        <!-- GSAP CDN (if not loaded) -->
        <script>
        if (typeof gsap === 'undefined') {
            const s1 = document.createElement('script');
            s1.src = 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js';
            s1.onload = () => {
                const s2 = document.createElement('script');
                s2.src = 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js';
                s2.onload = () => {
                    gsap.registerPlugin(ScrollTrigger);
                    // Reset cards to visible first, then animate
                    document.querySelectorAll('.org-tier').forEach((tier) => {
                        const cards = tier.querySelectorAll('.org-card');
                        gsap.set(cards, { y: 50, opacity: 0, scale: 0.92 });
                        gsap.to(cards, {
                            y: 0, opacity: 1, scale: 1,
                            duration: 0.6, stagger: 0.08, ease: 'power2.out',
                            scrollTrigger: { trigger: tier, start: 'top 88%', toggleActions: 'play none none none' }
                        });
                    });
                };
                document.head.appendChild(s2);
            };
            document.head.appendChild(s1);
        }
        </script>


        <!-- Gradient: bone → dark -->
        <div class="section-gradient gradient-bone-to-forest"></div>

        <!-- ========================================================
             SEKSI 5 [DARK]: LAYANAN KLINIK TERPADU — 360 DEGREE RADIAL ORBIT
             Latar: Forest Green (#122314) + Glassmorphism Hijau Gelap
             Pusat: Jantung 3D Berdetak Transparan (Luma-Key Tanpa Kotak Hitam)
             8 Kartu Layanan Melingkar Sesuai Jam (12, 1:30, 3, 4:30, 6, 7:30, 9, 10:30)
             ======================================================== -->
        <section id="layanan" class="py-24 bg-forest text-bone relative overflow-hidden">
            
            <!-- Ambient Botanical Glow -->
            <div class="pointer-events-none absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 size-[720px] rounded-full bg-sprout/15 blur-[160px] -z-10"></div>

            <div class="w-full max-w-[1680px] mx-auto px-2 sm:px-3">
                
                <div class="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-[#1a2d1d]/85 backdrop-blur-2xl border border-fern/30 p-8 sm:p-14 lg:p-16 shadow-[0_25px_60px_rgba(0,0,0,0.5)]">
                    
                    <!-- Header Layanan Bersih & Berwibawa -->
                    <div class="mb-4 max-w-3xl">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-moss text-sprout border border-sprout/30 mb-3">
                            Spesialisasi &amp; Tindakan Klinis
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-white display-tight-sm">
                            Layanan Klinik Terpadu <br class="hidden sm:inline" />
                            <span class="text-sprout">&amp; Berstandar Akreditasi</span>
                        </h2>
                    </div>

                    <!-- TAMPILAN DESKTOP: FULL 360 RADIAL ORBIT RING (KONTEN LEBIH BESAR & LEGA) -->
                    <div class="hidden lg:block relative w-full select-none" style="height: 860px;">
                        
                        <!-- Lingkaran Orbit Konsentris -->
                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <div class="size-[720px] rounded-full border border-dashed border-sprout/20 animate-spin-slow"></div>
                            <div class="absolute size-[540px] rounded-full border border-fern/20"></div>
                            <div class="absolute size-[380px] rounded-full bg-sprout/15 blur-3xl"></div>
                        </div>

                        <!-- PUSAT ORBIT: JANTUNG 3D BERPUTAR & BERDETAK TRANSPARAN (DIPERBESAR) -->
                        <div class="absolute z-20" style="left: 50%; top: 50%; transform: translate(-50%, -50%);">
                            <div class="relative pointer-events-none flex flex-col items-center justify-center">
                                <div class="absolute inset-0 size-[340px] rounded-full bg-sprout/20 blur-3xl pointer-events-none"></div>
                                
                                <!-- Video Asli (Hidden untuk diekstrak ke Canvas) -->
                                <video id="heartVideoSource" src="/videos/gemini_generated_video_c00aa5e8.mp4" autoplay loop muted playsinline crossorigin="anonymous" class="hidden"></video>
                                
                                <!-- Canvas Luma-Key Transparan: 100% Bebas Background Hitam! -->
                                <canvas id="heartCanvas" width="540" height="600" class="heart-beating object-contain filter drop-shadow-[0_0_60px_rgba(104,239,63,0.65)] drop-shadow-[0_25px_40px_rgba(0,0,0,0.4)] w-full max-w-[300px] sm:max-w-[420px] lg:max-w-[520px] h-auto lg:scale-x-[1.28]"></canvas>
                            </div>
                        </div>

                        <!-- 8 LAYANAN MELINGKAR PENUH 360 DERAJAT (TERHUBUNG KE DATABASE) -->
                        @php
                            $orbitServices = isset($services) && $services->isNotEmpty() ? $services->take(8)->values() : collect();
                            $orbitSlots = [
                                ['type' => 'pill', 'style' => 'top: 15px; left: 50%; transform: translateX(-50%); width: 440px;', 'badge' => 'Pemeriksaan Primer'],
                                ['type' => 'card', 'style' => 'top: 110px; right: 2%; width: 280px;', 'radius' => 'rounded-[32px] rounded-tl-lg', 'badge' => 'Keluarga Berencana'],
                                ['type' => 'card', 'style' => 'top: 50%; right: 0%; transform: translateY(-50%); width: 285px;', 'radius' => 'rounded-[28px] rounded-bl-[36px]', 'badge' => 'Tindakan Steril'],
                                ['type' => 'card', 'style' => 'bottom: 120px; right: 2%; width: 280px;', 'radius' => 'rounded-[34px] rounded-tr-[38px]', 'badge' => 'Hasil 5 Menit'],
                                ['type' => 'pill', 'style' => 'bottom: 15px; left: 50%; transform: translateX(-50%); width: 440px;', 'badge' => 'Bedah Minor'],
                                ['type' => 'card', 'style' => 'bottom: 120px; left: 2%; width: 280px;', 'radius' => 'rounded-[34px] rounded-tl-[38px]', 'badge' => 'Corpus Alienum'],
                                ['type' => 'card', 'style' => 'top: 50%; left: 0%; transform: translateY(-50%); width: 285px;', 'radius' => 'rounded-[28px] rounded-br-[36px]', 'badge' => 'Inhalasi O2'],
                                ['type' => 'card', 'style' => 'top: 110px; left: 2%; width: 280px;', 'radius' => 'rounded-[32px] rounded-tr-lg', 'badge' => 'Faskes Primer'],
                            ];
                        @endphp

                        @foreach ($orbitServices as $idx => $svc)
                            @php
                                $slot = $orbitSlots[$idx];
                                $svcTitle = $isEn && filled($svc->title_en) ? $svc->title_en : $svc->title;
                                $svcDesc = $isEn && filled($svc->description_en) ? $svc->description_en : $svc->description;
                                $svcNum = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            @endphp
                            @if ($slot['type'] === 'pill')
                                <div class="absolute z-30 group" style="{{ $slot['style'] }}">
                                    <div class="rounded-full bg-[#1a2d1d]/90 backdrop-blur-2xl px-6 py-4 border border-fern/30 shadow-[0_12px_32px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300 flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            @if (filled($svc->image_path))
                                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($svc->image_path) }}" alt="{{ $svcTitle }}" class="size-9 rounded-full object-cover border border-sprout/50 shrink-0">
                                            @else
                                                <span class="font-mono text-xs font-black text-forest bg-sprout px-2.5 py-1 rounded-full">{{ $svcNum }}</span>
                                            @endif
                                            <div>
                                                <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors leading-tight">{{ $svcTitle }}</h3>
                                                <p class="text-[11px] text-fern line-clamp-1">{{ $svcDesc }}</p>
                                            </div>
                                        </div>
                                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Dokter, saya ingin ' . $svcTitle) }}" target="_blank" class="shrink-0 size-8 rounded-full bg-moss group-hover:bg-sprout text-sprout group-hover:text-forest flex items-center justify-center transition-all shadow-xs font-bold">
                                            &rarr;
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="absolute z-30 group" style="{{ $slot['style'] }}">
                                    <div class="{{ $slot['radius'] }} bg-[#1a2d1d]/90 backdrop-blur-2xl p-5 border border-fern/30 shadow-[0_12px_30px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="font-mono text-xs font-black text-sprout/60">{{ $svcNum }}</span>
                                            @if (filled($svc->image_path))
                                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($svc->image_path) }}" alt="{{ $svcTitle }}" class="size-7 rounded-full object-cover border border-sprout/40">
                                            @else
                                                <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">{{ $slot['badge'] }}</span>
                                            @endif
                                        </div>
                                        <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors mb-1">{{ $svcTitle }}</h3>
                                        <p class="text-[11px] text-fern leading-relaxed mb-2.5 line-clamp-2">{{ $svcDesc }}</p>
                                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo, konsultasi ' . $svcTitle) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-sprout group-hover:gap-2 transition-all">
                                            <span>Konsultasi</span> &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                    </div>



                    <!-- TAMPILAN MOBILE: JANTUNG 3D BERDETAK + KARTU GRID RESPONSIVE -->
                    <div class="lg:hidden flex flex-col items-center justify-center my-4 relative">
                        <div class="relative pointer-events-none flex items-center justify-center">
                            <div class="absolute inset-0 size-52 rounded-full bg-sprout/20 blur-3xl pointer-events-none m-auto"></div>
                            <canvas id="heartCanvasMobile" width="540" height="600" class="heart-beating object-contain filter drop-shadow-[0_0_40px_rgba(104,239,63,0.55)] drop-shadow-[0_15px_25px_rgba(0,0,0,0.35)] scale-x-[1.2] w-60 h-68"></canvas>
                        </div>
                    </div>

                    <div class="lg:hidden grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-4">
                        @foreach ($services ?? [] as $idx => $svc)
                            @php
                                $svcTitle = $isEn && filled($svc->title_en) ? $svc->title_en : $svc->title;
                                $svcDesc = $isEn && filled($svc->description_en) ? $svc->description_en : $svc->description;
                                $svcNum = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            @endphp
                            <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                                <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">{{ $svcNum }} &bull; Layanan Klinis</span>
                                <h4 class="text-sm font-black text-white mt-2 mb-1">{{ $svcTitle }}</h4>
                                <p class="text-[11px] text-fern">{{ $svcDesc }}</p>
                            </div>
                        @endforeach
                    </div>

                </div>

            </div>
        </section>

        <!-- Gradient: dark → bone -->
        <div class="section-gradient gradient-forest-to-bone"></div>

        <!-- ========================================================
             SEKSI 6 [DARK]: FASILITAS KLINIK — 3D SOLAR ARC CAROUSEL
             Latar: Forest Green (#122314) + Glassmorphism Lebar Kanan-Kiri
             ======================================================== -->
        <section id="fasilitas" class="py-24 bg-bone text-onyx relative overflow-hidden">
            
            <div class="w-full max-w-[1680px] mx-auto px-2 sm:px-3">
                
                <div class="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-transparent p-6 sm:p-10 lg:p-12">
                    
                    <!-- Header Fasilitas -->
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 pb-6 border-b border-onyx/10">
                        <div>
                            <span class="text-xs font-mono font-bold text-verdant uppercase tracking-wider block mb-1">
                                Sarana &amp; Prasarana Medis
                            </span>
                            <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx display-tight-sm">
                                Sarana &amp; Fasilitas Medis <br class="hidden sm:inline" />
                                <span class="text-verdant">Lengkap &amp; Terstandar</span>
                            </h2>
                        </div>

                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-mono font-bold text-[#0A4D2E]">
                            <span class="size-2 rounded-full bg-verdant animate-pulse"></span>
                            <span>{{ ($facilities ?? collect())->count() ?: 8 }} Ruang &amp; Layanan Medis Terstandar</span>
                        </div>
                    </div>

                    <!-- 3D SOLAR ARC VIEWPORT CAROUSEL (TERHUBUNG KE DATABASE) -->
                    <div id="solarArcContainer" class="hidden md:block relative overflow-hidden py-6 select-none w-full" style="height: 760px; -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.85) 7%, black 14%, black 86%, rgba(0,0,0,0.85) 93%, transparent 100%); mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.85) 7%, black 14%, black 86%, rgba(0,0,0,0.85) 93%, transparent 100%);">
                        @foreach ($facilities ?? [] as $idx => $facility)
                            @php
                                $facName = $isEn && filled($facility->name_en) ? $facility->name_en : $facility->name;
                                $facImg = $storageUrl($facility->image_path, 'images/facilities/gambar' . (($idx % 8) + 1) . '.jpeg');
                            @endphp
                            <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="{{ $idx }}" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                                <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                    <img src="{{ $facImg }}" alt="{{ $facName }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                    <div class="relative z-10 flex items-start justify-between gap-2">
                                        <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                            Fasilitas {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="grid size-10 place-items-center rounded-full bg-white/95 text-forest shadow-xl group-hover:scale-110 group-hover:bg-sprout transition-all font-bold">
                                            &nearr;
                                        </span>
                                    </div>
                                    <div class="absolute bottom-8 left-7 right-7 z-10">
                                        <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">{{ $facName }}</h3>
                                        <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                            Sarana medis terstandar Klinik Pratama UNUSA untuk kenyamanan &amp; keselamatan pasien.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- PAGINATION DOTS -->
                    <div id="solarArcDots" class="hidden md:flex mt-4 items-center justify-center gap-2">
                        <!-- Populated via JS -->
                    </div>

                    <!-- Tampilan Mobile Fallback -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:hidden mt-4">
                        @foreach ($facilities ?? [] as $idx => $facility)
                            @php
                                $facName = $isEn && filled($facility->name_en) ? $facility->name_en : $facility->name;
                                $facImg = $storageUrl($facility->image_path, 'images/facilities/gambar' . (($idx % 8) + 1) . '.jpeg');
                            @endphp
                            <div class="relative rounded-3xl p-6 text-white shadow-xl overflow-hidden min-h-[260px] flex flex-col justify-end">
                                <img src="{{ $facImg }}" alt="{{ $facName }}" class="absolute inset-0 h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#06301d] via-[#0A4D2E]/80 to-transparent"></div>
                                <div class="relative z-10">
                                    <span class="inline-block rounded-full bg-moss border border-sprout/40 px-3 py-1 text-[10px] font-bold text-sprout mb-2">Fasilitas {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <h3 class="text-lg font-bold mb-1">{{ $facName }}</h3>
                                    <p class="text-xs text-fern">Sarana medis terstandar Klinik Pratama UNUSA.</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>

            </div>
        </section>

        <!-- Gradient: bone → dark obsidian -->
        <div class="section-gradient gradient-bone-to-dark"></div>

        <!-- ========================================================
             SEKSI 7 [DARK OBSIDIAN]: KALKULATOR KESEHATAN DIGITAL
             Latar: Deep Obsidian (#142617) + Glassmorphism Mewah & Modern
             Lebar Kanan-Kiri Diperbesar & Tampilan Serasi dengan Video Profil
             ======================================================== -->
        <section id="kalkulator" class="py-24 bg-[#142617] text-bone relative overflow-hidden">
            
            <div class="w-full max-w-[1680px] mx-auto px-2 sm:px-3">
                
                <div class="relative w-full overflow-hidden rounded-[2.5rem] sm:rounded-[3rem] bg-[#0f1411] border border-white/10 p-6 sm:p-10 lg:p-12 shadow-[0_25px_60px_rgba(0,0,0,0.6)]">
                    
                    <!-- Header Kalkulator + 4 Tabs Switcher -->
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-8 pb-5 border-b border-white/10">
                        <div>
                            <h2 class="text-2xl sm:text-4xl font-display font-black tracking-tight text-white">
                                Kalkulator Kesehatan
                            </h2>
                        </div>

                        <!-- Switcher Tab 4 Alat (Minimalis & Tanpa Ikon Berlebih) -->
                        <div class="inline-flex flex-wrap p-1.5 rounded-2xl bg-[#080c09] border border-white/10 shadow-md" id="calcTabContainer">
                            <button type="button" onclick="setCalcTab('bmi', this)" class="calc-tab-btn active inline-flex items-center rounded-xl px-4 py-2 text-xs font-bold transition-all duration-300 bg-sprout text-forest shadow-md scale-[1.02] cursor-pointer">
                                <span>BMI / IMT</span>
                            </button>
                            <button type="button" onclick="setCalcTab('tensi', this)" class="calc-tab-btn inline-flex items-center rounded-xl px-4 py-2 text-xs font-bold transition-all duration-300 text-sage hover:text-white hover:bg-white/5 cursor-pointer">
                                <span>Tekanan Darah</span>
                            </button>
                            <button type="button" onclick="setCalcTab('gda', this)" class="calc-tab-btn inline-flex items-center rounded-xl px-4 py-2 text-xs font-bold transition-all duration-300 text-sage hover:text-white hover:bg-white/5 cursor-pointer">
                                <span>Gula Darah</span>
                            </button>
                            <button type="button" onclick="setCalcTab('kalori', this)" class="calc-tab-btn inline-flex items-center rounded-xl px-4 py-2 text-xs font-bold transition-all duration-300 text-sage hover:text-white hover:bg-white/5 cursor-pointer">
                                <span>Kebutuhan Kalori</span>
                            </button>
                        </div>
                    </div>

                    <!-- KONTEN 2 KOLOM KALKULATOR (MINIMALIS & INFORMATIF) -->
                    <div class="grid lg:grid-cols-12 gap-8 items-stretch">
                        
                        <!-- KOLOM KIRI: PANEL PARAMETER FORM & PRESET -->
                        <div class="lg:col-span-7 rounded-3xl bg-[#141a15] p-6 sm:p-8 border border-white/10 shadow-md flex flex-col justify-between space-y-6 text-white">
                            
                            <div>
                                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                                    <span id="calcStandardTag" class="text-xs font-bold text-sprout">
                                        Standar WHO &amp; Kemenkes RI
                                    </span>
                                    <span class="text-xs font-semibold text-sage">Parameter Pasien</span>
                                </div>
                                <h3 id="calcTitle" class="mt-3 text-xl sm:text-2xl font-display font-black text-white tracking-tight">
                                    Indeks Massa Tubuh (BMI / IMT)
                                </h3>

                                <!-- Row Status Kategori Klinis Interaktif & Estimasi Rekomendasi (Mengisi Kekosongan Secara Elegan) -->
                                <div class="mt-3.5 space-y-2.5">
                                    <div id="calcCategoryChips" class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                        <span id="chipCat1" class="calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-white/5 text-sage border-white/10">Underweight (&lt;18.5)</span>
                                        <span id="chipCat2" class="calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-sprout/20 text-sprout border-sprout/40 shadow-xs">Normal (18.5–24.9)</span>
                                        <span id="chipCat3" class="calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-white/5 text-sage border-white/10">Pre-Obesitas (25–29.9)</span>
                                        <span id="chipCat4" class="calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-white/5 text-sage border-white/10">Obesitas (&ge;30)</span>
                                    </div>
                                    <div class="flex items-center justify-between px-3.5 py-2 rounded-xl bg-[#0a0f0c] border border-white/10 text-xs">
                                        <span class="text-sage font-medium flex items-center gap-1.5">
                                            <span class="size-1.5 rounded-full bg-sprout animate-pulse"></span>
                                            <span id="calcInsightLabel">Rentang BB Ideal Rekomendasi:</span>
                                        </span>
                                        <span id="calcInsightValue" class="font-bold text-sprout">50.4 &ndash; 67.8 kg</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Kontrol: TAB 1 (BMI) -->
                            <div id="formBMI" class="calc-form-panel space-y-4">
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div class="rounded-2xl bg-[#0a0f0c] p-4 border border-white/10">
                                        <div class="flex justify-between items-center mb-2">
                                            <label class="text-xs font-bold text-sage uppercase">Tinggi Badan</label>
                                            <span id="bmiHeightVal" class="text-sm font-black text-sprout bg-[#141a15] px-2.5 py-0.5 rounded-lg border border-white/10">165 cm</span>
                                        </div>
                                        <input type="range" id="bmiHeight" min="120" max="220" value="165" oninput="updateCalculators()" class="w-full accent-[#68ef3f] cursor-pointer">
                                    </div>
                                    <div class="rounded-2xl bg-[#0a0f0c] p-4 border border-white/10">
                                        <div class="flex justify-between items-center mb-2">
                                            <label class="text-xs font-bold text-sage uppercase">Berat Badan</label>
                                            <span id="bmiWeightVal" class="text-sm font-black text-sprout bg-[#141a15] px-2.5 py-0.5 rounded-lg border border-white/10">58 kg</span>
                                        </div>
                                        <input type="range" id="bmiWeight" min="30" max="160" value="58" oninput="updateCalculators()" class="w-full accent-[#68ef3f] cursor-pointer">
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                    <span class="text-[11px] font-bold text-sage mr-1">Preset:</span>
                                    <button type="button" onclick="setBmiPreset(165, 45)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Underweight (45kg)</button>
                                    <button type="button" onclick="setBmiPreset(165, 58)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Ideal (58kg)</button>
                                    <button type="button" onclick="setBmiPreset(165, 74)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Pre-Obesitas (74kg)</button>
                                    <button type="button" onclick="setBmiPreset(165, 92)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Obesitas (92kg)</button>
                                </div>
                            </div>

                            <!-- Form Kontrol: TAB 2 (TENSI) -->
                            <div id="formTensi" class="calc-form-panel space-y-4 hidden">
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div class="rounded-2xl bg-[#0a0f0c] p-4 border border-white/10">
                                        <div class="flex justify-between items-center mb-2">
                                            <label class="text-xs font-bold text-sage uppercase">Sistolik (Atas)</label>
                                            <span id="tensiSysVal" class="text-sm font-black text-sprout bg-[#141a15] px-2.5 py-0.5 rounded-lg border border-white/10">120 mmHg</span>
                                        </div>
                                        <input type="range" id="tensiSys" min="80" max="220" value="120" oninput="updateCalculators()" class="w-full accent-[#68ef3f] cursor-pointer">
                                    </div>
                                    <div class="rounded-2xl bg-[#0a0f0c] p-4 border border-white/10">
                                        <div class="flex justify-between items-center mb-2">
                                            <label class="text-xs font-bold text-sage uppercase">Diastolik (Bawah)</label>
                                            <span id="tensiDiaVal" class="text-sm font-black text-sprout bg-[#141a15] px-2.5 py-0.5 rounded-lg border border-white/10">80 mmHg</span>
                                        </div>
                                        <input type="range" id="tensiDia" min="50" max="140" value="80" oninput="updateCalculators()" class="w-full accent-[#68ef3f] cursor-pointer">
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                    <span class="text-[11px] font-bold text-sage mr-1">Preset:</span>
                                    <button type="button" onclick="setTensiPreset(115, 75)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Optimal (115/75)</button>
                                    <button type="button" onclick="setTensiPreset(120, 80)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Normal (120/80)</button>
                                    <button type="button" onclick="setTensiPreset(128, 84)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Pre-Hipertensi (128/84)</button>
                                    <button type="button" onclick="setTensiPreset(145, 95)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Hipertensi (145/95)</button>
                                </div>
                            </div>

                            <!-- Form Kontrol: TAB 3 (GDA) -->
                            <div id="formGDA" class="calc-form-panel space-y-4 hidden">
                                <div class="flex gap-2">
                                    <button type="button" id="gdaBtnSewaktu" onclick="setGdaCondition('sewaktu')" class="flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-[#0a0f0c] text-sage border-white/10">
                                        GDA (Sewaktu / 2 Jam Makan)
                                    </button>
                                    <button type="button" id="gdaBtnPuasa" onclick="setGdaCondition('puasa')" class="flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-sprout text-forest border-sprout shadow-sm">
                                        GDP (Puasa &gt; 8 Jam)
                                    </button>
                                </div>
                                <div class="rounded-2xl bg-[#0a0f0c] p-4 border border-white/10">
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="text-xs font-bold text-sage uppercase">Nilai Glukosa Darah</label>
                                        <span id="gdaValDisplay" class="text-sm font-black text-sprout bg-[#141a15] px-2.5 py-0.5 rounded-lg border border-white/10">110 mg/dL</span>
                                    </div>
                                    <input type="range" id="gdaRange" min="50" max="350" value="110" oninput="updateCalculators()" class="w-full accent-[#68ef3f] cursor-pointer">
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                    <span class="text-[11px] font-bold text-sage mr-1">Preset:</span>
                                    <button type="button" onclick="setGdaPreset('puasa', 85)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Normal Puasa (85)</button>
                                    <button type="button" onclick="setGdaPreset('sewaktu', 115)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Normal Sewaktu (115)</button>
                                    <button type="button" onclick="setGdaPreset('sewaktu', 160)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Pre-Diabetes (160)</button>
                                    <button type="button" onclick="setGdaPreset('sewaktu', 230)" class="text-[11px] px-2.5 py-1 rounded-lg bg-[#0a0f0c] hover:bg-sprout hover:text-forest text-sprout font-bold border border-white/10 transition-all cursor-pointer">Diabetes (230)</button>
                                </div>
                            </div>

                            <!-- Form Kontrol: TAB 4 (KALORI) -->
                            <div id="formKalori" class="calc-form-panel space-y-4 hidden">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="rounded-2xl bg-[#0a0f0c] p-3.5 border border-white/10">
                                        <label class="text-[11px] font-bold text-sage block mb-1">Usia (Tahun)</label>
                                        <input type="number" id="kalAge" value="25" min="15" max="99" oninput="updateCalculators()" class="w-full text-sm font-black text-sprout outline-none bg-[#141a15] p-1.5 rounded-md border border-white/10">
                                    </div>
                                    <div class="rounded-2xl bg-[#0a0f0c] p-3.5 border border-white/10">
                                        <label class="text-[11px] font-bold text-sage block mb-1">Jenis Kelamin</label>
                                        <div class="flex gap-1.5">
                                            <button type="button" id="genderPria" onclick="setGender('pria')" class="flex-1 py-1.5 rounded-lg text-xs font-bold bg-sprout text-forest cursor-pointer">Pria</button>
                                            <button type="button" id="genderWanita" onclick="setGender('wanita')" class="flex-1 py-1.5 rounded-lg text-xs font-bold bg-[#0a0f0c] text-sage border border-white/10 cursor-pointer">Wanita</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="rounded-2xl bg-[#0a0f0c] p-3.5 border border-white/10">
                                    <label class="text-xs font-bold text-sage block mb-1">Aktivitas Fisik Rutin</label>
                                    <select id="kalActivity" onchange="updateCalculators()" class="w-full text-xs font-semibold text-white bg-[#0a0f0c] border border-white/10 rounded-lg p-2 outline-none cursor-pointer">
                                        <option value="1.2">Sedentary (Jarang Berolahraga)</option>
                                        <option value="1.375">Ringan (Olahraga 1–3 hari/minggu)</option>
                                        <option value="1.55" selected>Moderat (Olahraga 3–5 hari/minggu)</option>
                                        <option value="1.725">Sangat Aktif (Olahraga 6-7 hari/minggu)</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                        <!-- KOLOM KANAN: PANEL HASIL METRIK DIGITAL ELEGAN & MINIMALIS -->
                        <div class="lg:col-span-5 rounded-3xl bg-gradient-to-b from-[#161d18] to-[#0c100d] p-6 sm:p-8 border border-sprout/25 shadow-[0_0_40px_rgba(104,239,63,0.08)] flex flex-col justify-between space-y-6 text-white text-center">
                            
                            <div class="w-full flex items-center justify-between pb-3 border-b border-white/10">
                                <span class="text-xs font-bold text-sage uppercase tracking-wider">Hasil Analisis Klinis</span>
                                <span class="text-[11px] font-bold text-sprout bg-sprout/15 px-2.5 py-0.5 rounded-full border border-sprout/30">Realtime</span>
                            </div>

                            <!-- Nilai Skor Digital Besar & Bersih (Minimalis & Modern) -->
                            <div class="py-4 space-y-3">
                                <div class="flex items-baseline justify-center gap-1.5">
                                    <span id="calcValDisplay" class="text-5xl sm:text-6xl font-display font-black text-white tracking-tight">21.3</span>
                                    <span id="calcUnit" class="text-sm font-bold text-sprout">kg/m²</span>
                                </div>
                                <div>
                                    <span id="calcStatusBadge" class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider text-sprout bg-moss border border-sprout/40 shadow-xs">
                                        Berat Badan Normal / Ideal
                                    </span>
                                </div>

                                <!-- Horizontal Progress Indicator Minimalis -->
                                <div class="w-full pt-4">
                                    <div class="h-2 w-full rounded-full bg-[#0a0f0c] border border-white/10 overflow-hidden">
                                        <div id="calcProgressBar" class="h-full bg-gradient-to-r from-emerald-500 via-sprout to-sproutWash rounded-full transition-all duration-500" style="width: 50%;"></div>
                                    </div>
                                    <div class="flex justify-between text-[10px] text-sage font-medium mt-1.5 px-0.5">
                                        <span id="calcMinLabel">Rendah</span>
                                        <span id="calcIdealLabel" class="text-sprout font-bold">Optimal</span>
                                        <span id="calcMaxLabel">Tinggi</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Ringkasan Acuan Klinis Minimalis -->
                            <div class="w-full grid grid-cols-2 gap-3 text-left">
                                <div class="rounded-2xl bg-[#0a0f0c] p-3.5 border border-white/10">
                                    <span class="text-[10px] text-sage block uppercase tracking-wider">Tingkat Risiko</span>
                                    <span id="calcRiskLevel" class="text-xs font-bold text-sprout block mt-0.5">Optimal</span>
                                </div>
                                <div class="rounded-2xl bg-[#0a0f0c] p-3.5 border border-white/10">
                                    <span class="text-[10px] text-sage block uppercase tracking-wider">Target Acuan</span>
                                    <span id="calcTargetRange" class="text-xs font-bold text-white block mt-0.5">18.5 – 24.9</span>
                                </div>
                            </div>

                            <!-- Tombol WhatsApp Konsultasi Hasil -->
                            <a id="calcWaBtn" href="https://wa.me/6282141190600?text=Halo%20Dokter%20David,%20saya%20sudah%20cek%20BMI%20saya%20dan%20ingin%20konsultasi" target="_blank" class="w-full py-3.5 px-5 rounded-2xl bg-sprout hover:bg-sproutWash text-forest font-bold text-xs flex items-center justify-center gap-2 transition-transform hover:scale-[1.02] shadow-lg">
                                <span>Konsultasikan Hasil ke Dokter</span>
                                <span>&rarr;</span>
                            </a>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        <!-- Pembatas Gradasi Hijau Antar Konten (Khusus Tema Terang) -->
        <div class="section-gradient light-only-gradient-green hidden"></div>

        <!-- ========================================================
             SEKSI 8: JAM LAYANAN OPERASIONAL FASKES (DOKTER DI LORONG RS)
             Transisi Lembut: Atas dari Kalkulator (#142617) → Bawah ke Footer Hijau (#122314)
             ======================================================== -->
        <section id="jam-layanan" class="relative py-28 overflow-hidden bg-forest">
            <!-- Background Dokter Berjalan di Lorong RS Jelas & Sinematik -->
            <div class="absolute inset-0 z-0 bg-cover bg-center transition-transform duration-1000 scale-105 animate-slow-zoom pointer-events-none opacity-85" style="background-image: url('{{ $hoursBgUrl }}');"></div>
            <!-- Vignette Halus & Transisi Gradasi: Hitam di atas, Melebur ke Hijau Forest di bawah -->
            <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#142617] via-black/40 to-forest pointer-events-none"></div>

            <div class="relative z-10 max-w-[1240px] mx-auto px-4">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 pb-6 border-b border-white/15">
                    <div>
                        <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-white display-tight-sm drop-shadow-md">
                            Jam Layanan Operasional
                        </h2>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-forest/80 backdrop-blur-md text-sprout text-xs font-bold border border-sprout/40 shadow-sm">
                        <span class="size-2 rounded-full bg-sprout animate-pulse"></span>
                        <span>Faskes Buka Hari Ini</span>
                    </div>
                </div>

                @php
                    $hoursByDay = isset($openingHours) ? $openingHours->keyBy('day_of_week') : collect();
                    $fmtHours = function ($row, string $fallback) {
                        if (! $row) return $fallback;
                        if ($row->is_closed) return 'Tutup';
                        return substr((string) $row->opens_at, 0, 5) . ' – ' . substr((string) $row->closes_at, 0, 5);
                    };
                    $monThu = $hoursByDay->get(1);
                    $fri = $hoursByDay->get(5);
                    $sat = $hoursByDay->get(6);
                    $sun = $hoursByDay->get(0);
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- Hari Senin - Kamis -->
                    <div class="p-8 rounded-[28px] bg-[#f7f8f3]/95 backdrop-blur-xl border border-white/40 shadow-xl flex flex-col justify-between hover:shadow-2xl transition-all">
                        <div>
                            <span class="text-xs font-bold text-verdant uppercase tracking-wider block mb-2">Hari Kerja Reguler</span>
                            <h3 class="text-2xl font-display font-black text-onyx mb-6">Senin &ndash; Kamis</h3>
                            
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Jam Operasional</span>
                                    <span class="font-bold text-onyx">{{ $fmtHours($monThu, '08:00 – 20:00') }}</span>
                                </div>
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Status</span>
                                    <span class="font-bold text-verdant">{{ $monThu && $monThu->is_closed ? 'Tutup' : 'Buka' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 pt-4 border-t border-onyx/10 text-xs text-sage">
                            Dokter Jaga: dr. David Sajid Muhammad
                        </div>
                    </div>

                    <!-- Hari Jumat -->
                    <div class="p-8 rounded-[28px] bg-[#f7f8f3]/95 backdrop-blur-xl border border-white/40 shadow-xl flex flex-col justify-between hover:shadow-2xl transition-all">
                        <div>
                            <span class="text-xs font-bold text-verdant uppercase tracking-wider block mb-2">Hari Kerja Khusus</span>
                            <h3 class="text-2xl font-display font-black text-onyx mb-6">Jumat Berkah</h3>
                            
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Jam Operasional</span>
                                    <span class="font-bold text-onyx">{{ $fmtHours($fri, '08:00 – 20:00') }}</span>
                                </div>
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Status</span>
                                    <span class="font-bold text-verdant">{{ $fri && $fri->is_closed ? 'Tutup' : 'Buka' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 pt-4 border-t border-onyx/10 text-xs text-sage">
                            Instalasi Farmasi &amp; Lab Standby
                        </div>
                    </div>

                    <!-- Hari Sabtu & Tanggal Merah -->
                    <div class="p-8 rounded-[28px] bg-[#f7f8f3]/95 backdrop-blur-xl border border-white/40 shadow-xl flex flex-col justify-between hover:shadow-2xl transition-all">
                        <div>
                            <span class="text-xs font-bold text-verdant uppercase tracking-wider block mb-2">Akhir Pekan</span>
                            <h3 class="text-2xl font-display font-black text-onyx mb-6">Sabtu &amp; Minggu</h3>
                            
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Sabtu</span>
                                    <span class="font-bold text-onyx">{{ $fmtHours($sat, '08:00 – 14:00') }}</span>
                                </div>
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10 text-sage">
                                    <span>Minggu / Libur</span>
                                    <span class="{{ (!$sun || $sun->is_closed) ? 'text-red-500' : 'text-onyx' }} font-bold">{{ $fmtHours($sun, 'Tutup') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 pt-4 border-t border-onyx/10 text-xs text-sage">
                            Emergency dirujuk ke IGD RS Islam Surabaya
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- Pembatas Gradasi Hijau Menuju Footer Opsi A (Khusus Tema Terang) -->
        <div class="section-gradient light-only-gradient-to-footer hidden"></div>

        <!-- ========================================================
             SEKSI 9 [DARK GREEN FOREST]: KONTAK, FOOTER & LOKASI FASKES
             ======================================================== -->
        <footer id="kontak" class="py-20 bg-forest text-bone border-t border-fern/20">
            <div class="max-w-[1240px] mx-auto px-4">
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-fern/15">
                    
                    <div class="md:col-span-5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="size-8 rounded-full bg-sprout text-forest flex items-center justify-center font-black text-sm">
                                +
                            </div>
                            <span class="font-display font-black text-white text-xl tracking-tight">KLINIK PRATAMA UNUSA</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-bold text-sprout px-3 py-1 rounded-full bg-moss border border-fern/30">
                                Faskes BPJS 0217B166
                            </span>
                            @foreach ([
                                'social_instagram' => 'Instagram',
                                'social_youtube' => 'YouTube',
                                'social_facebook' => 'Facebook',
                                'social_tiktok' => 'TikTok',
                            ] as $socKey => $socLabel)
                                @if (filled($settings?->get($socKey)))
                                    <a href="{{ $settings->get($socKey) }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-bone/90 hover:text-sprout px-3 py-1 rounded-full bg-moss/70 border border-fern/25 transition-colors">
                                        {{ $socLabel }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="md:col-span-4">
                        <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-3">
                            Lokasi Praktik
                        </h4>
                        <address class="not-italic text-xs text-fern space-y-1.5 leading-relaxed">
                            <p class="font-bold text-white">Gedung Tower Kampus A UNUSA</p>
                            <p>Jl. SMEA No. 57, Wonokromo, Surabaya</p>
                            <p class="text-sage pt-1">Call Center: {{ $clinicPhone }}</p>
                        </address>
                    </div>

                    <div class="md:col-span-3 flex flex-col justify-between">
                        <div>
                            <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-3">
                                Layanan Pasien
                            </h4>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Admin%20Klinik%20Pratama%20UNUSA,%20saya%20ingin%20bertanya%20informasi%20layanan" target="_blank" class="w-full py-3 px-5 rounded-2xl bg-sprout hover:bg-sproutWash text-forest font-bold text-xs flex items-center justify-center gap-2 transition-transform hover:scale-[1.02] shadow-md">
                            <span>Hubungi via WhatsApp</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                </div>

                <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-sage">
                    <p>&copy; {{ date('Y') }} Klinik Pratama UNUSA. Hak Cipta Dilindungi Undang-Undang.</p>
                    <p>Sistem Informasi Manajemen &amp; CRM Faskes Terpadu</p>
                </div>

            </div>
        </footer>

    </main>

    <!-- ========================================================
         FREESTANDING 3D DOCTOR MASCOT (ROAMING & JALAN-JALAN)
         ======================================================== -->
    <div 
        id="doctorRoamWrapper"
        class="fixed bottom-0 right-2 sm:right-10 z-50 pointer-events-auto select-none cursor-pointer will-change-transform scale-75 sm:scale-100 origin-bottom-right"
        style="transform: translate3d(0, 0, 0);"
        onclick="window.toggleDoctorChat(true)"
        title="Klik dr. Nusa untuk Tanya Jawab AI"
    >
        <!-- Floating Pixel Speech Bubble (Tema Minecraft / 8-Bit Pixel Art Sesuai Gambar Referensi) -->
        <div 
            id="doctorSpeechBubble"
            class="group/bubble absolute -top-16 left-1/2 -translate-x-1/2 z-50 transition-all duration-300 hover:scale-105 active:scale-95 filter drop-shadow-[0_8px_16px_rgba(0,0,0,0.25)]"
        >
            <div class="relative w-[196px] h-[64px] flex items-center justify-center">
                <!-- SVG Pixel Art Bubble Sesuai Gambar Referensi Pixel -->
                <svg 
                    class="absolute inset-0 w-full h-full pointer-events-none overflow-visible" 
                    viewBox="0 0 196 64" 
                    fill="none" 
                    xmlns="http://www.w3.org/2000/svg"
                    style="shape-rendering: crispEdges;"
                >
                    <!-- Badan Balon Putih Pixel Art Bertangga dengan Border Hijau Gelap -->
                    <path 
                        d="M 8 0 H 188 V 4 H 192 V 8 H 196 V 40 H 192 V 44 H 188 V 48 H 72 V 52 H 64 V 56 H 56 V 60 H 48 V 64 H 36 V 52 H 44 V 48 H 8 V 44 H 4 V 40 H 0 V 8 H 4 V 4 H 8 Z" 
                        fill="#ffffff" 
                        stroke="#122314" 
                        stroke-width="3" 
                        stroke-linejoin="miter"
                    />
                    <!-- Aksen Bayangan Pixel Bawah Sesuai Gambar Referensi -->
                    <path 
                        d="M 4 38 H 44 V 48 H 72 V 44 H 192 V 40 H 4 Z" 
                        fill="#e7f9dd" 
                    />
                </svg>

                <!-- Konten Teks 2 Baris (Dinaikkan agar Pas di Tengah Balon, Menggunakan Font Resmi Plus Jakarta Sans) -->
                <div class="relative z-10 flex flex-col items-center justify-center text-center w-full px-4 pt-0 pb-4.5 -translate-y-1 font-heading">
                    <p class="text-[12px] font-black text-[#122314] tracking-tight leading-none">
                        Ada yang bisa dibantu?
                    </p>
                    <p class="text-[10.5px] font-extrabold text-[#122314] flex items-center justify-center gap-1 mt-1 leading-none">
                        <span>Chat di sini</span>
                        <span class="text-xs">💬</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- 3D Canvas Box (Completely transparent background, freestanding enlarged doctor) -->
        <div class="relative w-[230px] h-[330px] sm:w-[250px] sm:h-[350px] flex items-center justify-center">
            
            <!-- Canvas Three.js -->
            <div id="doctor3dCanvasContainer" class="size-full relative z-10"></div>
            
            <!-- 3D Loading Spinner -->
            <div id="doctor3dSpinner" class="absolute inset-0 z-20 flex items-center justify-center bg-transparent transition-opacity duration-300">
                <span class="size-6 rounded-full border-2 border-sprout/30 border-t-sprout animate-spin"></span>
            </div>

            <!-- 2D Image Fallback (Hidden by default, shown if WebGL error) -->
            <img 
                id="doctor3dFallback" 
                src="/images/doctor-avatar.png" 
                alt="dr. Nusa Avatar" 
                class="hidden absolute inset-0 size-full object-contain object-bottom pointer-events-none"
            >
        </div>
    </div>

    <!-- ========================================================
         MINIMALIST RIGHT-SIDE CHAT DRAWER / POP-UP (PALETTE GRADIENT & HIGIENIS)
         ======================================================== -->
    <div 
        id="doctorChatDrawer"
        class="fixed bottom-24 right-4 sm:right-8 z-50 w-[380px] max-w-[calc(100vw-32px)] h-[580px] max-h-[82vh] flex flex-col rounded-3xl bg-white border border-[#30322a]/15 shadow-[0_25px_60px_rgba(18,35,20,0.22)] overflow-hidden transition-all duration-300 ease-out opacity-0 pointer-events-none translate-y-8 scale-95 text-[#222222]"
    >
        <!-- Header Gradasi Palet Hijau Botani Khas Landing Page -->
        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-[#122314] via-[#1b3d22] to-[#0f8a7e] text-white shadow-sm">
            <div class="flex items-center gap-3">
                <div class="relative size-10 rounded-full overflow-hidden border border-white/30 shadow-sm bg-white/10 backdrop-blur-xs">
                    <img src="/images/doctor-avatar.png" alt="dr. Nusa" class="size-full object-cover object-top scale-105">
                    <span class="absolute bottom-0 right-0 size-2.5 rounded-full bg-[#68ef3f] border-2 border-[#122314]"></span>
                </div>
                <div>
                    <h3 class="text-sm font-heading font-black text-white flex items-center gap-1.5">
                        dr. Nusa AI
                        <span class="rounded-full bg-[#68ef3f]/20 text-[#68ef3f] border border-[#68ef3f]/40 px-2 py-0.2 text-[9px] font-black uppercase">Resmi</span>
                    </h3>
                    <p class="text-[10px] text-[#d9deca] font-medium">Asisten Medis Klinik Pratama UNUSA</p>
                </div>
            </div>
            
            <div class="flex items-center gap-1">
                <button 
                    type="button"
                    onclick="window.toggleDoctorChat(false)"
                    class="size-8 rounded-full flex items-center justify-center text-white/70 hover:text-white hover:bg-white/15 transition-colors cursor-pointer"
                    aria-label="Tutup Chat"
                >
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Quick Question Chips -->
        <div class="px-3.5 py-2.5 bg-[#f4f7ee] border-b border-[#30322a]/10 flex gap-1.5 overflow-x-auto no-scrollbar text-[11px]">
            <button type="button" onclick="window.sendDoctorMessage('Jadwal dokter dan jam pelayanan klinik')" class="shrink-0 px-3 py-1 rounded-full bg-white hover:bg-[#122314] hover:text-white text-[#122314] border border-[#0f8a7e]/30 transition-colors font-semibold cursor-pointer shadow-2xs">
                Jadwal Dokter
            </button>
            <button type="button" onclick="window.sendDoctorMessage('Bagaimana alur dan syarat pasien BPJS Kesehatan?')" class="shrink-0 px-3 py-1 rounded-full bg-white hover:bg-[#122314] hover:text-white text-[#122314] border border-[#0f8a7e]/30 transition-colors font-semibold cursor-pointer shadow-2xs">
                Alur BPJS
            </button>
            <button type="button" onclick="window.sendDoctorMessage('Apa saja layanan poli yang tersedia?')" class="shrink-0 px-3 py-1 rounded-full bg-white hover:bg-[#122314] hover:text-white text-[#122314] border border-[#0f8a7e]/30 transition-colors font-semibold cursor-pointer shadow-2xs">
                Layanan Poli
            </button>
        </div>

        <!-- Messages Body -->
        <div id="doctorChatList" class="flex-1 overflow-y-auto p-4 space-y-3 scroll-smooth text-xs bg-[#f6f8f2]">
            <!-- Initial Welcome Message -->
            <div class="flex gap-2.5 items-end justify-start">
                <img src="/images/doctor-avatar.png" alt="dr. Nusa" class="size-7 rounded-full object-cover border border-[#0f8a7e]/30 shadow-xs shrink-0 mb-1 bg-white">
                <div class="max-w-[85%] rounded-2xl rounded-bl-xs bg-white border border-[#30322a]/10 p-3.5 text-xs text-[#222222] leading-relaxed shadow-sm">
                    <p class="font-bold text-[#1e7e34] mb-1 font-heading">Halo Civitas &amp; Pasien UNUSA</p>
                    <p>Saya <strong>dr. Nusa</strong>, asisten AI resmi Klinik Pratama UNUSA. Ada yang bisa saya bantu hari ini mengenai informasi layanan medis, jadwal dokter, pendaftaran BPJS, atau pemeriksaan kesehatan?</p>
                </div>
            </div>

            <!-- Typing indicator (hidden by default) -->
            <div id="doctorTypingIndicator" class="hidden flex gap-2.5 items-center justify-start">
                <img src="/images/doctor-avatar.png" alt="dr. Nusa" class="size-7 rounded-full object-cover border border-[#0f8a7e]/30 shadow-xs shrink-0 bg-white">
                <div class="rounded-2xl rounded-bl-xs bg-white border border-[#30322a]/10 px-3.5 py-2 text-[11px] text-[#7e8371] flex items-center gap-1.5 shadow-xs">
                    <span>dr. Nusa sedang mengetik</span>
                    <span class="flex gap-0.5">
                        <span class="size-1 rounded-full bg-[#0f8a7e] animate-bounce"></span>
                        <span class="size-1 rounded-full bg-[#0f8a7e] animate-bounce [animation-delay:0.15s]"></span>
                        <span class="size-1 rounded-full bg-[#0f8a7e] animate-bounce [animation-delay:0.3s]"></span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Input Bar (Bersih Tanpa Teks Kecil di Bawah) -->
        <div class="p-3 border-t border-[#30322a]/10 bg-white">
            <form onsubmit="event.preventDefault(); window.sendDoctorMessage();" class="flex items-center gap-2">
                <input 
                    type="text" 
                    id="doctorChatInput"
                    placeholder="Tulis pertanyaan Anda di sini..." 
                    autocomplete="off"
                    class="flex-1 rounded-full bg-[#f4f7ee] border border-slate-300 focus:border-[#0f8a7e] focus:bg-white px-4 py-2.5 text-xs text-[#222222] placeholder-slate-400 focus:outline-none transition-colors"
                >
                <button 
                    type="submit" 
                    id="doctorChatSendBtn"
                    class="size-10 rounded-full bg-[#122314] hover:bg-[#273f2b] active:scale-95 text-white flex items-center justify-center shadow-sm transition-colors shrink-0 font-semibold cursor-pointer"
                    aria-label="Kirim Pesan"
                >
                    <svg class="size-4 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- ========================================================
         JAVASCRIPT LOGIC
         1. Auto Slider Promo Bergerak Kanan - Kiri
         2. Jantung 3D Luma-Key Transparency Extraction (100% Bebas Kotak Hitam)
         3. Filter Tabs Struktur Organisasi (19 Personel Resmi SK Rektor)
         4. 3D Solar Arc Carousel (8 Fasilitas Medis)
         5. Kalkulator Kesehatan Multi-Tool Digital (BMI, Tensi, GDA, Kalori + Speedometer)
         ======================================================== -->
    <script>
        // ------------------------------------------------------------------
        // 1. PROMO 3D PERSPECTIVE CAROUSEL
        // ------------------------------------------------------------------
        const promoTrack = document.getElementById('promoCardsTrack');
        const promoDotsContainer = document.getElementById('promoDotsContainer');
        const promoPrevBtn = document.getElementById('promoPrevBtn');
        const promoNextBtn = document.getElementById('promoNextBtn');

        if (promoTrack && promoDotsContainer) {
            const promoCards = Array.from(promoTrack.querySelectorAll('.promo-3d-card'));
            let promoCurrentIndex = 0;

            // Generate pill dots indicator
            promoCards.forEach((_, idx) => {
                const dot = document.createElement('div');
                dot.className = 'promo-dot' + (idx === 0 ? ' on' : '');
                dot.setAttribute('aria-label', `Pindah ke slide ${idx + 1}`);
                dot.addEventListener('click', () => movePromoTo(idx));
                promoDotsContainer.appendChild(dot);
            });

            // Handle card click (if current -> open link, if not -> rotate to center)
            promoCards.forEach((card, idx) => {
                card.addEventListener('click', () => {
                    if (promoCurrentIndex === idx) {
                        const link = card.getAttribute('data-link');
                        if (link) window.open(link, '_blank');
                    } else {
                        movePromoTo(idx);
                    }
                });
            });

            function movePromoTo(index) {
                promoCurrentIndex = (index + promoCards.length) % promoCards.length;
                renderPromoCarousel();
            }

            function renderPromoCarousel() {
                const total = promoCards.length;
                promoCards.forEach((card, i) => {
                    let diff = i - promoCurrentIndex;
                    if (diff < -2) diff += total;
                    if (diff > 2) diff -= total;
                    card.setAttribute('data-pos', Math.abs(diff) > 2 ? '99' : diff);
                });
                const dots = promoDotsContainer.querySelectorAll('.promo-dot');
                dots.forEach((dot, i) => {
                    dot.classList.toggle('on', i === promoCurrentIndex);
                });
            }

            if (promoPrevBtn) {
                promoPrevBtn.addEventListener('click', () => movePromoTo(promoCurrentIndex - 1));
            }
            if (promoNextBtn) {
                promoNextBtn.addEventListener('click', () => movePromoTo(promoCurrentIndex + 1));
            }

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (document.activeElement && ['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) return;
                if (e.key === 'ArrowLeft') movePromoTo(promoCurrentIndex - 1);
                if (e.key === 'ArrowRight') movePromoTo(promoCurrentIndex + 1);
            });

            // Autoplay timer
            let promoAutoTimer = setInterval(() => movePromoTo(promoCurrentIndex + 1), 4500);
            promoTrack.addEventListener('mouseenter', () => clearInterval(promoAutoTimer));
            promoTrack.addEventListener('mouseleave', () => {
                promoAutoTimer = setInterval(() => movePromoTo(promoCurrentIndex + 1), 4500);
            });

            // Touch swipe support on mobile
            let promoTouchStartX = 0;
            promoTrack.addEventListener('touchstart', (e) => {
                promoTouchStartX = e.changedTouches[0].clientX;
            }, { passive: true });
            promoTrack.addEventListener('touchend', (e) => {
                const diffX = promoTouchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diffX) > 40) {
                    movePromoTo(promoCurrentIndex + (diffX > 0 ? 1 : -1));
                }
            }, { passive: true });

            renderPromoCarousel();
        }

        // ------------------------------------------------------------------
        // 2. LUMA-KEY TRANSPARENCY CANVAS UNTUK JANTUNG 3D BERDETAK
        // ------------------------------------------------------------------
        const heartVideo = document.getElementById('heartVideoSource');
        const heartCanvas = document.getElementById('heartCanvas');

        if (heartVideo && heartCanvas) {
            const ctx = heartCanvas.getContext('2d', { willReadFrequently: true });

            function renderHeartFrame() {
                if (!heartVideo.paused && !heartVideo.ended) {
                    const w = heartCanvas.width;
                    const h = heartCanvas.height;

                    ctx.drawImage(heartVideo, 0, 0, w, h);

                    try {
                        const frame = ctx.getImageData(0, 0, w, h);
                        const data = frame.data;
                        const len = data.length;
                        const cx = w / 2;
                        const cy = h / 2;
                        const maxR = Math.min(cx, cy) * 0.96;

                        for (let i = 0; i < len; i += 4) {
                            const r = data[i];
                            const g = data[i + 1];
                            const b = data[i + 2];
                            const maxVal = Math.max(r, g, b);

                            const px = (i / 4) % w;
                            const py = Math.floor((i / 4) / w);
                            const dist = Math.hypot(px - cx, py - cy);

                            // Potong bersih di luar radius agar tidak ada kotak hitam
                            if (dist > maxR) {
                                data[i + 3] = 0;
                                continue;
                            }

                            // Hapus latar belakang hitam pekat
                            if (maxVal < 42) {
                                data[i + 3] = 0;
                            } else if (maxVal < 88) {
                                // Feathering lembut pada tepi organ jantung
                                data[i + 3] = Math.round(((maxVal - 42) / 46) * 255);
                            }
                        }

                        ctx.putImageData(frame, 0, 0);

                        const mobileCanvas = document.getElementById('heartCanvasMobile');
                        if (mobileCanvas && mobileCanvas.offsetParent !== null) {
                            const mCtx = mobileCanvas.getContext('2d');
                            mCtx.clearRect(0, 0, w, h);
                            mCtx.drawImage(heartCanvas, 0, 0);
                        }
                    } catch (e) {
                        // fallback
                    }
                }
                requestAnimationFrame(renderHeartFrame);
            }

            heartVideo.addEventListener('play', () => {
                requestAnimationFrame(renderHeartFrame);
            });

            heartVideo.play().catch(() => {
                window.addEventListener('click', () => heartVideo.play(), { once: true });
            });
        }

        // ------------------------------------------------------------------
        // 3. FILTER TABS STRUKTUR ORGANISASI
        // ------------------------------------------------------------------
        function filterStaff(category, btn) {
            // Update Tab Styling
            document.querySelectorAll('.staff-tab-btn').forEach(b => {
                b.className = 'staff-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold transition-colors duration-200 bg-white/70 text-slate-600 hover:bg-slate-100 hover:text-[#0A4D2E] border border-slate-200 cursor-pointer';
            });
            btn.className = 'staff-tab-btn active px-4 py-1.5 rounded-full text-xs font-bold transition-colors duration-200 bg-[#0A4D2E] text-white shadow-sm cursor-pointer';

            // Filter Cards
            const cards = document.querySelectorAll('.staff-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (category === 'Semua' || cardCat === category) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const countDisplay = document.getElementById('staffCountDisplay');
            if (countDisplay) {
                countDisplay.innerText = `${visibleCount} Personel Resmi`;
            }
        }

        // ------------------------------------------------------------------
        // 4. 3D SOLAR ARC CAROUSEL FASILITAS (PERSPEKTIF ROTASI BUSUR)
        // ------------------------------------------------------------------
        let activeArcIdx = 0;
        const totalArcCards = 8;
        const solarArcCards = document.querySelectorAll('.solar-arc-card');
        const solarArcDotsContainer = document.getElementById('solarArcDots');
        let arcAutoTimer = null;

        const solarArcPositions = {
            '0':  { x: 0,    y: 0,   rot: 0,     opacity: 1,    z: 40 },
            '-1': { x: -390, y: 36,  rot: -10,   opacity: 0.96, z: 30 },
            '1':  { x: 390,  y: 36,  rot: 10,    opacity: 0.96, z: 30 },
            '-2': { x: -750, y: 135, rot: -20,   opacity: 0.75, z: 20 },
            '2':  { x: 750,  y: 135, rot: 20,    opacity: 0.75, z: 20 },
        };

        function renderSolarArc() {
            solarArcCards.forEach((card, idx) => {
                let offset = (idx - activeArcIdx + totalArcCards) % totalArcCards;
                if (offset > totalArcCards / 2) offset -= totalArcCards;

                const isOutside = Math.abs(offset) > 2;
                const pos = solarArcPositions[String(offset)] || {
                    x: offset < 0 ? -1180 : 1180,
                    y: 420,
                    rot: offset < 0 ? -40 : 40,
                    opacity: 0,
                    z: 0
                };

                card.style.zIndex = pos.z;
                card.style.opacity = pos.opacity;
                card.style.pointerEvents = isOutside ? 'none' : 'auto';
                card.style.transformOrigin = '50% 100%';
                card.style.transform = `translate3d(${pos.x}px, ${pos.y}px, 0) rotate(${pos.rot}deg)`;
            });

            // Update Pagination Dots
            if (solarArcDotsContainer) {
                solarArcDotsContainer.innerHTML = '';
                for (let i = 0; i < totalArcCards; i++) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('aria-label', `Fasilitas ${i + 1}`);
                    dot.className = `h-2 rounded-full transition-all duration-300 cursor-pointer border-0 ${
                        activeArcIdx === i ? 'w-8 bg-sprout shadow-sm' : 'w-2 bg-fern/40 hover:bg-fern/70'
                    }`;
                    dot.onclick = () => {
                        activeArcIdx = i;
                        renderSolarArc();
                    };
                    solarArcDotsContainer.appendChild(dot);
                }
            }
        }

        solarArcCards.forEach((card, idx) => {
            card.addEventListener('click', () => {
                activeArcIdx = idx;
                renderSolarArc();
            });
        });

        const solarPrev = document.getElementById('solarArcPrevBtn');
        const solarNext = document.getElementById('solarArcNextBtn');

        if (solarPrev) {
            solarPrev.addEventListener('click', () => {
                activeArcIdx = (activeArcIdx - 1 + totalArcCards) % totalArcCards;
                renderSolarArc();
            });
        }
        if (solarNext) {
            solarNext.addEventListener('click', () => {
                activeArcIdx = (activeArcIdx + 1) % totalArcCards;
                renderSolarArc();
            });
        }

        // Auto play solar arc carousel
        const arcContainer = document.getElementById('solarArcContainer');
        function startArcTimer() {
            arcAutoTimer = setInterval(() => {
                activeArcIdx = (activeArcIdx + 1) % totalArcCards;
                renderSolarArc();
            }, 3600);
        }
        if (arcContainer) {
            startArcTimer();
            arcContainer.addEventListener('mouseenter', () => clearInterval(arcAutoTimer));
            arcContainer.addEventListener('mouseleave', () => startArcTimer());
        }
        renderSolarArc();

        // ------------------------------------------------------------------
        // 5. KALKULATOR KESEHATAN DIGITAL & SPEEDOMETER
        // ------------------------------------------------------------------
        let currentCalcTab = 'bmi';
        let gdaCondition = 'puasa';
        let kalGender = 'pria';

        function setCalcTab(tab, btn) {
            currentCalcTab = tab;
            document.querySelectorAll('.calc-tab-btn').forEach(b => {
                b.className = 'calc-tab-btn inline-flex items-center gap-2 rounded-xl px-3.5 sm:px-4 py-2 text-xs font-semibold transition-colors duration-200 text-sage hover:text-white hover:bg-moss/40 cursor-pointer';
            });
            btn.className = 'calc-tab-btn active inline-flex items-center gap-2 rounded-xl px-3.5 sm:px-4 py-2 text-xs font-bold transition-colors duration-200 bg-sprout text-forest shadow-sm cursor-pointer';

            // Show relevant form
            document.querySelectorAll('.calc-form-panel').forEach(f => f.classList.add('hidden'));
            if (tab === 'bmi') document.getElementById('formBMI').classList.remove('hidden');
            if (tab === 'tensi') document.getElementById('formTensi').classList.remove('hidden');
            if (tab === 'gda') document.getElementById('formGDA').classList.remove('hidden');
            if (tab === 'kalori') document.getElementById('formKalori').classList.remove('hidden');

            updateCalculators();
        }

        function setBmiPreset(h, w) {
            document.getElementById('bmiHeight').value = h;
            document.getElementById('bmiWeight').value = w;
            updateCalculators();
        }

        function setTensiPreset(s, d) {
            document.getElementById('tensiSys').value = s;
            document.getElementById('tensiDia').value = d;
            updateCalculators();
        }

        function setGdaPreset(cond, val) {
            setGdaCondition(cond);
            document.getElementById('gdaRange').value = val;
            updateCalculators();
        }

        function setGdaCondition(cond) {
            gdaCondition = cond;
            const btnP = document.getElementById('gdaBtnPuasa');
            const btnS = document.getElementById('gdaBtnSewaktu');
            if (cond === 'puasa') {
                btnP.className = 'flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-colors cursor-pointer bg-sprout text-forest border-sprout shadow-sm';
                btnS.className = 'flex-1 py-2.5 px-3 rounded-xl text-xs font-semibold border transition-colors cursor-pointer bg-forest text-sage border-fern/30 hover:border-fern/60';
            } else {
                btnS.className = 'flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-colors cursor-pointer bg-sprout text-forest border-sprout shadow-sm';
                btnP.className = 'flex-1 py-2.5 px-3 rounded-xl text-xs font-semibold border transition-colors cursor-pointer bg-forest text-sage border-fern/30 hover:border-fern/60';
            }
            updateCalculators();
        }

        function setGender(g) {
            kalGender = g;
            const bP = document.getElementById('genderPria');
            const bW = document.getElementById('genderWanita');
            if (g === 'pria') {
                bP.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-sprout text-forest cursor-pointer';
                bW.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-[#1a2d1d] text-sage border border-fern/30 cursor-pointer';
            } else {
                bW.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-sprout text-forest cursor-pointer';
                bP.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-[#1a2d1d] text-sage border border-fern/30 cursor-pointer';
            }
            updateCalculators();
        }

        function updateCalculators() {
            let valDisplay = '0';
            let unit = '';
            let title = '';
            let standardTag = '';
            let statusText = 'Normal';
            let statusBadgeClass = 'text-sprout bg-moss border border-sprout/40';
            let gaugePercent = 50;
            let advice = '';
            let targetRange = '';
            let riskLevel = 'Rendah (Aman)';
            let clinicalGuide = '';
            let waText = '';

            if (currentCalcTab === 'bmi') {
                title = 'Indeks Massa Tubuh (BMI / IMT)';
                standardTag = 'Standar WHO & Kemenkes RI';
                unit = 'kg/m²';
                clinicalGuide = 'Klasifikasi Kemenkes RI: <18.5 (Underweight) • 18.5–24.9 (Normal/Ideal) • 25.0–29.9 (Kelebihan BB) • ≥30.0 (Obesitas). Pengukuran akurat rasio lingkar perut & komposisi lemak tubuh dapat dikonfirmasi di ruang periksa faskes.';
                
                const h = parseFloat(document.getElementById('bmiHeight').value);
                const w = parseFloat(document.getElementById('bmiWeight').value);
                document.getElementById('bmiHeightVal').innerText = `${h} cm`;
                document.getElementById('bmiWeightVal').innerText = `${w} kg`;

                const hm = h / 100;
                const bmi = (w / (hm * hm)).toFixed(1);
                valDisplay = bmi;
                targetRange = 'Target Ideal: 18.5 – 24.9 kg/m²';

                if (bmi < 18.5) {
                    statusText = 'Berat Badan Kurang (Underweight)';
                    statusBadgeClass = 'text-sky-300 bg-sky-950/80 border border-sky-400/40';
                    riskLevel = 'Perlu Nutrisi Tambahan';
                    advice = 'Tingkatkan asupan kalori bernutrisi seimbang & perbanyak protein.';
                    gaugePercent = Math.max(10, (bmi / 18.5) * 25);
                } else if (bmi <= 24.9) {
                    statusText = 'Berat Badan Normal / Ideal';
                    statusBadgeClass = 'text-sprout bg-moss border border-sprout/40';
                    riskLevel = 'Sangat Sehat (Ideal)';
                    advice = 'Pertahankan pola makan seimbang dan olahraga teratur 150 menit/minggu.';
                    gaugePercent = 25 + ((bmi - 18.5) / 6.4) * 35;
                } else if (bmi <= 29.9) {
                    statusText = 'Kelebihan Berat Badan (Pre-Obesitas)';
                    statusBadgeClass = 'text-amber-300 bg-amber-950/80 border border-amber-400/40';
                    riskLevel = 'Waspada (Pre-Obesitas)';
                    advice = 'Batasi konsumsi gula, karbohidrat olahan, dan tingkatkan kardio harian.';
                    gaugePercent = 60 + ((bmi - 25) / 4.9) * 25;
                } else {
                    statusText = 'Obesitas / Risiko Metabolik';
                    statusBadgeClass = 'text-rose-300 bg-rose-950/80 border border-rose-400/40';
                    riskLevel = 'Risiko Tinggi (Obesitas)';
                    advice = 'Sangat disarankan konsultasi panduan nutrisi medis dengan dokter faskes.';
                    gaugePercent = Math.min(100, 85 + ((bmi - 30) / 10) * 15);
                }
                waText = `Halo Dokter David, hasil hitung BMI saya adalah ${bmi} (${statusText}), saya ingin konsultasi pola nutrisi`;

            } else if (currentCalcTab === 'tensi') {
                title = 'Interpretasi Tekanan Darah Klinis';
                standardTag = 'Panduan JNC-8 & AHA';
                unit = 'mmHg';
                clinicalGuide = 'Panduan JNC-8: Normal (<120/<80) • Pre-Hipertensi (120–129/<80) • Hipertensi Tk 1 (130–139/80–89) • Hipertensi Tk 2 (≥140/≥90). Sebelum tensi dianjurkan duduk rileks 5 menit dan hindari kopi/rokok 30 menit sebelumnya.';
                
                const s = parseInt(document.getElementById('tensiSys').value);
                const d = parseInt(document.getElementById('tensiDia').value);
                document.getElementById('tensiSysVal').innerText = `${s} mmHg`;
                document.getElementById('tensiDiaVal').innerText = `${d} mmHg`;

                valDisplay = `${s}/${d}`;
                targetRange = 'Target Normal: <120 / <80 mmHg';
                gaugePercent = Math.min(100, Math.max(10, ((s - 90) / 90) * 100));

                if (s < 120 && d < 80) {
                    statusText = 'Tekanan Darah Optimal Normal';
                    statusBadgeClass = 'text-sprout bg-moss border border-sprout/40';
                    riskLevel = 'Optimal Sehat';
                    advice = 'Pertahankan tekanan darah stabil dengan mengurangi asupan natrium/garam.';
                } else if (s <= 129 && d < 80) {
                    statusText = 'Pre-Hipertensi (Elevated)';
                    statusBadgeClass = 'text-amber-300 bg-amber-950/80 border border-amber-400/40';
                    riskLevel = 'Pre-Hipertensi';
                    advice = 'Batasi garam < 1 sendok teh/hari dan kelola stres dengan relaksasi.';
                } else {
                    statusText = 'Hipertensi Klinis (Tingkat 1/2)';
                    statusBadgeClass = 'text-rose-300 bg-rose-950/80 border border-rose-400/40';
                    riskLevel = 'Perlu Evaluasi Dokter';
                    advice = 'Segera periksakan tensi berkala ke ruang periksa Klinik Pratama UNUSA.';
                }
                waText = `Halo Dokter David, tensi saya terukur ${s}/${d} mmHg (${statusText}), mohon arahan medis`;

            } else if (currentCalcTab === 'gda') {
                title = 'Interpretasi Kadar Glukosa Darah';
                standardTag = 'Standar PERKENI 2021';
                unit = 'mg/dL';
                clinicalGuide = 'Standar PERKENI 2021: Puasa >8 Jam (Normal: 70–99, Pre-Diabetes: 100–125, Diabetes: ≥126). Sewaktu / 2 Jam Pasca Makan (Normal: <140, Pre-Diabetes: 140–199, Diabetes: ≥200). Hasil abnormal dikonfirmasi uji lab instan faskes.';
                
                const gda = parseInt(document.getElementById('gdaRange').value);
                document.getElementById('gdaValDisplay').innerText = `${gda} mg/dL`;
                valDisplay = gda;

                targetRange = gdaCondition === 'puasa' ? 'Target Puasa: 70 – 99 mg/dL' : 'Target Sewaktu: < 140 mg/dL';
                gaugePercent = Math.min(100, Math.max(10, ((gda - 60) / 200) * 100));

                if (gdaCondition === 'puasa') {
                    if (gda < 70) {
                        statusText = 'Hipoglikemia (Glukosa Rendah)';
                        statusBadgeClass = 'text-sky-300 bg-sky-950/80 border border-sky-400/40';
                        riskLevel = 'Perlu Asupan Glukosa';
                        advice = 'Konsumsi cairan manis segera untuk menghindari gejala pusing dan lemas.';
                    } else if (gda <= 99) {
                        statusText = 'Normal Terkendali (GDP)';
                        statusBadgeClass = 'text-sprout bg-moss border border-sprout/40';
                        riskLevel = 'Normal Terkendali';
                        advice = 'Kadar gula dalam batas aman. Pertahankan pola makan serat tinggi.';
                    } else if (gda <= 125) {
                        statusText = 'Prediabetes (Toleransi Terganggu)';
                        statusBadgeClass = 'text-amber-300 bg-amber-950/80 border border-amber-400/40';
                        riskLevel = 'Waspada (Pre-Diabetes)';
                        advice = 'Kurangi minuman manis, camilan olahan, dan jadwalkan cek GDA berkala.';
                    } else {
                        statusText = 'Diabetes Melitus Terindikasi';
                        statusBadgeClass = 'text-rose-300 bg-rose-950/80 border border-rose-400/40';
                        riskLevel = 'Risiko Tinggi (Diabetes)';
                        advice = 'Lakukan skrining konfirmasi laboratorium lengkap 5 menit di Klinik UNUSA.';
                    }
                } else {
                    if (gda < 140) {
                        statusText = 'Normal Sewaktu (<140)';
                        statusBadgeClass = 'text-sprout bg-moss border border-sprout/40';
                        riskLevel = 'Normal Sehat';
                        advice = 'Kadar gula darah pasca makan dalam batas metabolisme aman.';
                    } else if (gda <= 199) {
                        statusText = 'Prediabetes Sewaktu';
                        statusBadgeClass = 'text-amber-300 bg-amber-950/80 border border-amber-400/40';
                        riskLevel = 'Pre-Diabetes';
                        advice = 'Batasi konsumsi karbohidrat sederhana dan perbanyak sayur serat.';
                    } else {
                        statusText = 'Diabetes Terindikasi (≥200)';
                        statusBadgeClass = 'text-rose-300 bg-rose-950/80 border border-rose-400/40';
                        riskLevel = 'Tinggi';
                        advice = 'Segera konsultasikan hasil glukosa darah sewaktu Anda ke dokter faskes.';
                    }
                }
                waText = `Halo Dokter David, gula darah saya ${gda} mg/dL (${statusText}), saya ingin konsultasi tes lab`;

            } else if (currentCalcTab === 'kalori') {
                title = 'Kebutuhan Kalori Harian (TDEE & BMR)';
                standardTag = 'Formula Mifflin-St Jeor';
                unit = 'kkal/hari';
                clinicalGuide = 'Formula Mifflin-St Jeor: BMR (Basal Metabolic Rate) adalah kebutuhan energi minimal saat istirahat total. TDEE (Total Daily Energy Expenditure) adalah kebutuhan energi riil harian berdasarkan tingkat aktivitas fisik Anda.';

                const h = parseFloat(document.getElementById('bmiHeight').value) || 165;
                const w = parseFloat(document.getElementById('bmiWeight').value) || 58;
                const age = parseInt(document.getElementById('kalAge').value) || 25;
                const act = parseFloat(document.getElementById('kalActivity').value) || 1.55;

                let bmr = (10 * w) + (6.25 * h) - (5 * age);
                bmr = kalGender === 'pria' ? bmr + 5 : bmr - 161;
                const tdee = Math.round(bmr * act);

                valDisplay = tdee;
                statusText = `BMR: ${Math.round(bmr)} kkal`;
                statusBadgeClass = 'text-sprout bg-moss border border-sprout/40';
                targetRange = `Pemeliharaan: ${tdee} kkal/hari`;
                riskLevel = 'Kebutuhan Energi Harian';
                advice = `Defisit 400 kkal (${tdee - 400} kkal) untuk turun BB, atau surplus 400 kkal untuk naik BB.`;
                gaugePercent = Math.min(100, Math.max(15, (tdee / 3200) * 100));
                waText = `Halo Dokter David, kebutuhan kalori harian saya ${tdee} kkal, saya butuh panduan diet seimbang`;
            }

            // Update DOM Elements
            document.getElementById('calcTitle').innerText = title;
            document.getElementById('calcStandardTag').innerText = standardTag;
            const guideEl = document.getElementById('calcClinicalGuide');
            if (guideEl) guideEl.innerText = clinicalGuide;
            document.getElementById('calcValDisplay').innerText = valDisplay;
            document.getElementById('calcUnit').innerText = unit;
            document.getElementById('calcStatusBadge').innerText = statusText;
            document.getElementById('calcStatusBadge').className = `inline-block px-3.5 py-1 rounded-full text-xs font-semibold ${statusBadgeClass}`;
            document.getElementById('calcRiskLevel').innerText = riskLevel;
            const adviceEl = document.getElementById('calcAdvice');
            if (adviceEl) adviceEl.innerText = advice;
            document.getElementById('calcTargetRange').innerText = targetRange;
            document.getElementById('calcWaBtn').href = `https://wa.me/6282141190600?text=${encodeURIComponent(waText)}`;

            // Horizontal Progress Bar
            const progressBar = document.getElementById('calcProgressBar');
            if (progressBar) {
                progressBar.style.width = `${Math.min(100, Math.max(8, gaugePercent))}%`;
            }

            // Update range labels based on active tab
            const minLbl = document.getElementById('calcMinLabel');
            const midLbl = document.getElementById('calcIdealLabel');
            const maxLbl = document.getElementById('calcMaxLabel');
            if (minLbl && midLbl && maxLbl) {
                if (currentCalcTab === 'bmi') {
                    minLbl.innerText = 'Underweight (<18.5)';
                    midLbl.innerText = 'Ideal (18.5–24.9)';
                    maxLbl.innerText = 'Obesitas (≥30)';
                } else if (currentCalcTab === 'tensi') {
                    minLbl.innerText = 'Hipotensi (<90)';
                    midLbl.innerText = 'Normal (120/80)';
                    maxLbl.innerText = 'Hipertensi (≥140)';
                } else if (currentCalcTab === 'gda') {
                    minLbl.innerText = 'Rendah (<70)';
                    midLbl.innerText = 'Normal (70–140)';
                    maxLbl.innerText = 'Tinggi (>200)';
                } else {
                    minLbl.innerText = 'Defisit (-400)';
                    midLbl.innerText = 'Maintenance';
                    maxLbl.innerText = 'Surplus (+400)';
                }
            }

            // Update Category Chips & Quick Insight Box dynamically
            const c1 = document.getElementById('chipCat1');
            const c2 = document.getElementById('chipCat2');
            const c3 = document.getElementById('chipCat3');
            const c4 = document.getElementById('chipCat4');
            const insLabel = document.getElementById('calcInsightLabel');
            const insVal = document.getElementById('calcInsightValue');

            const inactiveChip = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-semibold border transition-colors duration-200 bg-white/5 text-sage border-white/10';
            const activeSky = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-colors duration-200 bg-sky-500/20 text-sky-300 border-sky-400/50 shadow-sm';
            const activeSprout = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-colors duration-200 bg-sprout/20 text-sprout border-sprout/50 shadow-sm';
            const activeAmber = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-colors duration-200 bg-amber-500/20 text-amber-300 border-amber-400/50 shadow-sm';
            const activeRose = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-colors duration-200 bg-rose-500/20 text-rose-300 border-rose-400/50 shadow-sm';

            if (c1 && c2 && c3 && c4 && insLabel && insVal) {
                if (currentCalcTab === 'bmi') {
                    const h = parseFloat(document.getElementById('bmiHeight').value) || 165;
                    const w = parseFloat(document.getElementById('bmiWeight').value) || 58;
                    const bmi = w / ((h / 100) * (h / 100));

                    c1.innerText = 'Underweight (<18.5)';
                    c2.innerText = 'Normal (18.5–24.9)';
                    c3.innerText = 'Pre-Obesitas (25–29.9)';
                    c4.innerText = 'Obesitas (≥30)';

                    c1.className = bmi < 18.5 ? activeSky : inactiveChip;
                    c2.className = (bmi >= 18.5 && bmi <= 24.9) ? activeSprout : inactiveChip;
                    c3.className = (bmi >= 25.0 && bmi <= 29.9) ? activeAmber : inactiveChip;
                    c4.className = bmi >= 30.0 ? activeRose : inactiveChip;

                    const minW = (18.5 * (h / 100) * (h / 100)).toFixed(1);
                    const maxW = (24.9 * (h / 100) * (h / 100)).toFixed(1);
                    insLabel.innerText = 'Rentang BB Ideal Rekomendasi:';
                    insVal.innerText = `${minW} – ${maxW} kg (Tinggi ${h} cm)`;

                } else if (currentCalcTab === 'tensi') {
                    const s = parseInt(document.getElementById('tensiSys').value) || 120;
                    const d = parseInt(document.getElementById('tensiDia').value) || 80;

                    c1.innerText = 'Hipotensi (<90)';
                    c2.innerText = 'Optimal (<120/<80)';
                    c3.innerText = 'Pre-Hipertensi (120–129)';
                    c4.innerText = 'Hipertensi (≥130/≥80)';

                    c1.className = s < 90 ? activeSky : inactiveChip;
                    c2.className = (s < 120 && d < 80) ? activeSprout : inactiveChip;
                    c3.className = (s >= 120 && s <= 129 && d < 80) ? activeAmber : inactiveChip;
                    c4.className = (s >= 130 || d >= 80) ? activeRose : inactiveChip;

                    insLabel.innerText = 'Batas Denyut Arteri Normal:';
                    insVal.innerText = '60 – 100 denyut/menit saat istirahat';

                } else if (currentCalcTab === 'gda') {
                    const gda = parseInt(document.getElementById('gdaRange').value) || 110;
                    c1.innerText = 'Rendah (<70)';
                    c2.innerText = gdaCondition === 'puasa' ? 'Normal GDP (70–99)' : 'Normal GDS (<140)';
                    c3.innerText = gdaCondition === 'puasa' ? 'Pre-Diabetes (100–125)' : 'Pre-Diabetes (140–199)';
                    c4.innerText = gdaCondition === 'puasa' ? 'Diabetes (≥126)' : 'Diabetes (≥200)';

                    if (gdaCondition === 'puasa') {
                        c1.className = gda < 70 ? activeSky : inactiveChip;
                        c2.className = (gda >= 70 && gda <= 99) ? activeSprout : inactiveChip;
                        c3.className = (gda >= 100 && gda <= 125) ? activeAmber : inactiveChip;
                        c4.className = gda >= 126 ? activeRose : inactiveChip;
                    } else {
                        c1.className = gda < 70 ? activeSky : inactiveChip;
                        c2.className = (gda >= 70 && gda < 140) ? activeSprout : inactiveChip;
                        c3.className = (gda >= 140 && gda <= 199) ? activeAmber : inactiveChip;
                        c4.className = gda >= 200 ? activeRose : inactiveChip;
                    }

                    insLabel.innerText = 'Layanan Uji Lab UNUSA:';
                    insVal.innerText = 'Hasil Skrining Instan 5 Menit di Faskes';

                } else if (currentCalcTab === 'kalori') {
                    const h = parseFloat(document.getElementById('bmiHeight').value) || 165;
                    const w = parseFloat(document.getElementById('bmiWeight').value) || 58;
                    const age = parseInt(document.getElementById('kalAge').value) || 25;
                    let bmr = (10 * w) + (6.25 * h) - (5 * age);
                    bmr = kalGender === 'pria' ? bmr + 5 : bmr - 161;

                    c1.innerText = 'Defisit BB (-400)';
                    c2.innerText = 'Pemeliharaan (TDEE)';
                    c3.innerText = 'Surplus Otot (+400)';
                    c4.innerText = 'BMR Tubuh';

                    c1.className = inactiveChip;
                    c2.className = activeSprout;
                    c3.className = inactiveChip;
                    c4.className = inactiveChip;

                    insLabel.innerText = 'Metabolisme Basal (BMR):';
                    insVal.innerText = `${Math.round(bmr)} kkal / hari (Energi Minimum)`;
                }
            }
        }

        // Initialize Calculator
        updateCalculators();
    </script>
</body>
</html>
