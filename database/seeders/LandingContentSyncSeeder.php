<?php

namespace Database\Seeders;

use App\Http\Controllers\OrganizationChart;
use App\Models\Facility;
use App\Models\Promo;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class LandingContentSyncSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Sync default landing page promos with their banners
        $defaultPromos = [
            [
                'title' => 'Skrining GDA & Asam Urat',
                'description' => 'INSTAN 5 MENIT • Rp 25.000 — Pemeriksaan cepat kadar gula darah acak & asam urat.',
                'title_en' => 'Blood Glucose & Uric Acid Screening',
                'description_en' => 'INSTANT 5 MINS • Rp 25.000 — Quick check for random blood sugar & uric acid.',
                'banner_path' => 'clinic/promos/promo-screening.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Poli Rawat Jalan',
                'description' => 'GRATIS BPJS • 100% Gratis — Pelayanan poli umum & konsultasi dokter ramah.',
                'title_en' => 'Outpatient Clinic',
                'description_en' => 'FREE BPJS • 100% Free — General outpatient care & doctor consultation.',
                'banner_path' => 'clinic/promos/promo-outpatient.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Perawatan Luka & Jahitan',
                'description' => 'STERIL & HIGIENIS • Autoclave Steril — Perawatan luka diabetes, luka bakar & bedah minor.',
                'title_en' => 'Wound Care & Stitches',
                'description_en' => 'STERILE & HYGIENIC • Autoclave Sterile — Diabetic wound care, burns & minor surgery.',
                'banner_path' => 'clinic/promos/promo-woundcare.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Surat Keterangan Sehat',
                'description' => 'RESMI & CEPAT • < 15 Menit — Surat sehat resmi untuk syarat kerja & kuliah.',
                'title_en' => 'Medical Health Certificate',
                'description_en' => 'OFFICIAL & FAST • < 15 Mins — Official health certificate for work & study.',
                'banner_path' => 'clinic/promos/promo-checkup.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Telekonsultasi Dokter',
                'description' => 'LAYANAN DIGITAL • Siaga Online — Konsultasi medis jarak jauh bersama dokter klinik.',
                'title_en' => 'Doctor Teleconsultation',
                'description_en' => 'DIGITAL SERVICE • Online On-Call — Remote medical consultation with clinic doctors.',
                'banner_path' => 'clinic/promos/promo-telemed.jpg',
                'is_active' => true,
            ],
        ];

        // Remove old placeholder promos that have no banner_path so carousel shows the 5 real ones cleanly
        Promo::query()->whereNull('banner_path')->delete();

        foreach ($defaultPromos as $promo) {
            Promo::query()->updateOrCreate(
                ['title' => $promo['title']],
                $promo + ['starts_at' => today(), 'ends_at' => today()->addYear()],
            );
        }

        // 2. Sync 8 default facilities with their photos
        $defaultFacilities = [
            ['name' => 'Ruang Pendaftaran', 'name_en' => 'Registration Desk', 'image_path' => 'clinic/facilities/gambar1.jpeg', 'sort_order' => 1],
            ['name' => 'Ruang Tunggu', 'name_en' => 'Waiting Lounge', 'image_path' => 'clinic/facilities/gambar2.jpeg', 'sort_order' => 2],
            ['name' => 'Ruang Konsultasi Dokter', 'name_en' => 'Doctor Consultation Room', 'image_path' => 'clinic/facilities/gambar3.jpeg', 'sort_order' => 3],
            ['name' => 'Ruang Tindakan & Bedah Minor', 'name_en' => 'Treatment & Minor Surgery Room', 'image_path' => 'clinic/facilities/gambar4.jpeg', 'sort_order' => 4],
            ['name' => 'Ruang Laktasi', 'name_en' => 'Lactation Room', 'image_path' => 'clinic/facilities/gambar5.jpeg', 'sort_order' => 5],
            ['name' => 'Instalasi Farmasi', 'name_en' => 'Pharmacy Installation', 'image_path' => 'clinic/facilities/gambar6.jpeg', 'sort_order' => 6],
            ['name' => 'Laboratorium Sederhana', 'name_en' => 'Basic Laboratory', 'image_path' => 'clinic/facilities/gambar7.jpeg', 'sort_order' => 7],
            ['name' => 'Parkir & Akses Disabilitas', 'name_en' => 'Parking & Disability Access', 'image_path' => 'clinic/facilities/gambar8.jpeg', 'sort_order' => 8],
        ];

        // Remove old placeholder facilities without image_path
        Facility::query()->whereNull('image_path')->delete();

        foreach ($defaultFacilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility,
            );
        }

        // 3. Sync 8 default services matching the landing page radial orbit
        $defaultServices = [
            ['title' => 'Pengobatan Umum', 'description' => 'Demam, infeksi saluran napas, hipertensi & flu.', 'title_en' => 'General Practice', 'description_en' => 'Fever, respiratory infection, hypertension & flu.', 'icon' => 'stethoscope', 'sort_order' => 1],
            ['title' => 'KB Injeksi', 'description' => 'KB suntik 1 & 3 bulan aman dengan bidan profesional.', 'title_en' => 'Contraceptive Injections', 'description_en' => 'Safe 1 & 3 month contraceptive injections with professional midwives.', 'icon' => 'baby', 'sort_order' => 2],
            ['title' => 'Rawat Luka', 'description' => 'Perawatan luka diabetes, luka bakar & perban autoklaf.', 'title_en' => 'Wound Dressing', 'description_en' => 'Diabetic wound care, burns & sterile autoclave dressing.', 'icon' => 'shield-plus', 'sort_order' => 3],
            ['title' => 'Laboratorium Sederhana', 'description' => 'Cek cepat GDA, Asam Urat, dan Kolesterol instan.', 'title_en' => 'Basic Laboratory', 'description_en' => 'Instant rapid test for Blood Glucose, Uric Acid, and Cholesterol.', 'icon' => 'flask', 'sort_order' => 4],
            ['title' => 'Operasi Kecil (Bedah Minor)', 'description' => 'Pembedahan mata ikan, ekstraksi kuku & rawat luka bedah.', 'title_en' => 'Minor Surgery', 'description_en' => 'Clavus excision, nail extraction & surgical wound care.', 'icon' => 'activity', 'sort_order' => 5],
            ['title' => 'Pengeluaran Benda Asing', 'description' => 'Ekstraksi higienis benda asing di telinga atau hidung.', 'title_en' => 'Foreign Body Extraction', 'description_en' => 'Hygienic extraction of foreign objects in ear or nose.', 'icon' => 'scan-heart', 'sort_order' => 6],
            ['title' => 'Nebulizer', 'description' => 'Terapi bronkodilator untuk asma akut & batuk sesak.', 'title_en' => 'Nebulizer Therapy', 'description_en' => 'Bronchodilator therapy for acute asthma & shortness of breath.', 'icon' => 'heart-pulse', 'sort_order' => 7],
            ['title' => 'Dan Lain Sebagainya', 'description' => 'Surat sehat, edukasi gizi & rujukan BPJS terpadu.', 'title_en' => 'And More Services', 'description_en' => 'Health certificate, nutrition education & integrated BPJS referral.', 'icon' => 'clipboard-heart', 'sort_order' => 8],
        ];

        // Deactivate old generic seeded services not in the 8 orbit services so orbit stays 8 items cleanly
        $keepTitles = array_column($defaultServices, 'title');
        Service::query()->whereNotIn('title', $keepTitles)->update(['active' => false]);

        foreach ($defaultServices as $service) {
            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                $service + ['active' => true],
            );
        }

        // 4. Sync default landing page banner photos & content settings
        $defaultSettings = [
            'hero_bg_path' => 'clinic/banners/background-konten-utama.jpeg',
            'profile_bg_path' => 'clinic/banners/background-login-unusa.jpeg',
            'hours_bg_path' => 'clinic/banners/doctor-corridor-bg.jpg',
            'hero_title' => 'Kesehatan Paripurna Sivitas & Masyarakat',
            'hero_description' => 'Program Unggulan Faskes Tingkat Pertama • Resmi Sivitas UNUSA',
            'hero_title_en' => 'Comprehensive Healthcare for Campus & Public',
            'hero_description_en' => 'Featured Primary Healthcare Facility Program • Official UNUSA Community',
            'motto' => 'Profesional, Cepat, Tanggap & Integritas',
            'motto_en' => 'Professional, Fast, Responsive & Integrity',
            'vision' => 'Klinik Pratama dengan pelayanan kesehatan berkualitas yang mengedepankan profesionalisme, dan integritas untuk kepuasan pelanggan.',
            'vision_en' => 'Primary Clinic delivering quality healthcare prioritizing professionalism and integrity for patient satisfaction.',
            'mission' => "Memberikan pelayanan kesehatan terbaik dan dapat dipertanggungjawabkan klinis profesional.\nKepatuhan penuh terhadap standar mutu, regulasi, dan akreditasi faskes nasional.\nPencegahan penyakit dan perlindungan kesehatan lingkungan kampus sivitas.\nPengembangan sarana prasarana modern & kepuasan pasien berkelanjutan.",
            'mission_en' => "Providing the best healthcare with professional clinical accountability.\nFull compliance with national healthcare quality standards, regulations, and accreditation.\nDisease prevention and environmental health protection for the campus community.\nModern infrastructure development & sustainable patient satisfaction.",
            'phone' => '(031) 8291920',
            'whatsapp_number' => '6282141190600',
            'organization_structure' => OrganizationChart::defaultText(),
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::put($key, $value);
        }
    }
}
