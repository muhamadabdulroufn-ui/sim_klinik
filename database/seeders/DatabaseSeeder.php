<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\OpeningHour;
use App\Models\Setting;
use App\Models\DoctorSchedule;
use App\Models\Facility;
use App\Models\Promo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Super Administrator', 'email' => 'superadmin@klik.unusa.ac.id', 'password' => 'superadmin123', 'role' => 'super_admin'],
            ['name' => 'Administrator Klinik', 'email' => 'admin@klik.unusa.ac.id', 'password' => 'admin123', 'role' => 'admin'],
            ['name' => 'Dokter Klinik', 'email' => 'dokter@klik.unusa.ac.id', 'password' => 'dokter123', 'role' => 'dokter'],
            ['name' => 'Pasien Demo', 'email' => 'member@klik.unusa.ac.id', 'password' => 'member123', 'role' => 'member'],
        ];

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                    'active' => true,
                    'nik' => $account['role'] === 'member' ? '3578010101900001' : null,
                    'medical_record_number' => $account['role'] === 'member' ? 'RM00000001' : null,
                    'birth_place' => $account['role'] === 'member' ? 'Surabaya' : null,
                    'birth_date' => $account['role'] === 'member' ? '1990-01-01' : null,
                    'address' => $account['role'] === 'member' ? 'Surabaya, Jawa Timur' : null,
                ],
            );
        }

        $services = [
            ['title' => 'Konsultasi Dokter Umum', 'description' => 'Pemeriksaan kesehatan dasar, konsultasi keluhan, dan rencana perawatan bersama dokter umum.', 'title_en' => 'General Practitioner Consultation', 'description_en' => 'Primary care check-ups, symptom consultations, and care planning with a general practitioner.', 'icon' => 'stethoscope'],
            ['title' => 'Kesehatan Ibu dan Anak', 'description' => 'Pemantauan kesehatan ibu, anak, tumbuh kembang, dan edukasi keluarga.', 'title_en' => 'Maternal and Child Health', 'description_en' => 'Care for mothers and children, growth monitoring, and family health education.', 'icon' => 'baby'],
            ['title' => 'Pemeriksaan Laboratorium', 'description' => 'Pemeriksaan penunjang dasar untuk membantu evaluasi kondisi kesehatan.', 'title_en' => 'Laboratory Tests', 'description_en' => 'Basic supporting tests to help evaluate your health.', 'icon' => 'flask'],
            ['title' => 'Imunisasi', 'description' => 'Layanan imunisasi dan informasi pencegahan penyakit untuk keluarga.', 'title_en' => 'Immunization', 'description_en' => 'Immunization services and disease prevention information for your family.', 'icon' => 'syringe'],
            ['title' => 'Pemeriksaan Kesehatan', 'description' => 'Pemeriksaan kesehatan berkala dan konsultasi gaya hidup sehat.', 'title_en' => 'Health Check-ups', 'description_en' => 'Routine health check-ups and healthy lifestyle consultations.', 'icon' => 'activity'],
            ['title' => 'Konsultasi Penyakit Kronis', 'description' => 'Pendampingan dan pemantauan kondisi kronis bersama tenaga kesehatan.', 'title_en' => 'Chronic Condition Care', 'description_en' => 'Ongoing support and monitoring for chronic conditions with healthcare professionals.', 'icon' => 'heart-pulse'],
        ];

        foreach ($services as $index => $service) {
            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                $service + ['active' => true, 'sort_order' => $index + 1],
            );
        }

        foreach ([
            ['name' => 'Ruang tunggu nyaman', 'name_en' => 'Comfortable waiting area'],
            ['name' => 'Ruang pemeriksaan dokter', 'name_en' => 'Consultation rooms'],
            ['name' => 'Farmasi dan obat-obatan', 'name_en' => 'Pharmacy and medication'],
            ['name' => 'Laboratorium dasar', 'name_en' => 'Basic laboratory'],
            ['name' => 'Ruang tindakan', 'name_en' => 'Treatment room'],
            ['name' => 'Area yang bersih dan terawat', 'name_en' => 'Clean, well-maintained facilities'],
        ] as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility + ['sort_order' => $index + 1],
            );
        }

        foreach ([
            0 => [null, null, true],
            1 => ['08:00:00', '20:00:00', false],
            2 => ['08:00:00', '20:00:00', false],
            3 => ['08:00:00', '20:00:00', false],
            4 => ['08:00:00', '20:00:00', false],
            5 => ['08:00:00', '20:00:00', false],
            6 => ['08:00:00', '14:00:00', false],
        ] as $day => [$opens, $closes, $closed]) {
            OpeningHour::query()->updateOrCreate(
                ['day_of_week' => $day],
                ['opens_at' => $opens, 'closes_at' => $closes, 'is_closed' => $closed],
            );
        }

        foreach ([
            'hero_title' => 'Layanan kesehatan terpercaya, lebih dekat dengan Anda.',
            'hero_description' => 'Temukan layanan kesehatan yang ramah, profesional, dan nyaman untuk Anda dan keluarga. Kami hadir untuk membantu Anda tetap sehat, setiap hari.',
            'vision' => 'Menjadi klinik pratama terpercaya yang memberikan pelayanan kesehatan berkualitas, profesional, dan berlandaskan nilai-nilai Islam.',
            'mission' => "Memberikan pelayanan kesehatan yang aman dan bermutu.\nMengembangkan tenaga kesehatan yang kompeten dan empatik.\nMendorong edukasi serta perilaku hidup sehat.",
            'motto' => 'Melayani dengan ilmu, merawat dengan hati.',
            'purpose_description' => 'Pelayanan yang tulus, mudah diakses, dan didukung tenaga kesehatan profesional.',
            'phone' => '+62 31 8472 800',
            'whatsapp_number' => '6281234567890',
            'whatsapp_receiver_name' => 'Admin KLIK UNUSA',
            'whatsapp_template' => "Halo KLIK Pratama UNUSA, saya ingin konsultasi.\nNama: {nama}\nNIK: {nik}\nKeluhan: {keluhan}",
            'chatbot_enabled' => '1',
            'hero_title_en' => 'Trusted healthcare, closer to you.',
            'hero_description_en' => 'Find friendly, professional, and comfortable healthcare for you and your family. We are here to help you stay healthy, every day.',
            'vision_en' => 'To be a trusted primary care clinic delivering high-quality, professional healthcare grounded in Islamic values.',
            'mission_en' => "Provide safe, high-quality healthcare.\nDevelop competent and empathetic healthcare professionals.\nPromote health education and healthy living.",
            'motto_en' => 'Serving with knowledge, caring with heart.',
            'purpose_description_en' => 'Compassionate, accessible care supported by healthcare professionals.',
        ] as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $doctor = User::query()->where('email', 'dokter@klik.unusa.ac.id')->firstOrFail();
        DoctorSchedule::query()->updateOrCreate(
            ['doctor_id' => $doctor->id, 'day_of_week' => 1, 'starts_at' => '08:00:00'],
            ['ends_at' => '14:00:00', 'room' => 'Ruang Pemeriksaan 1', 'active' => true],
        );

        $promos = [
            [
                'title' => 'Pemeriksaan Lab GDA, AU, dan Kolesterol',
                'description' => 'Paket skrining laboratorium sederhana untuk memantau kadar gula darah acak, asam urat, dan kolesterol total dengan hasil cepat.',
                'title_en' => 'Basic Blood Sugar, Uric Acid & Cholesterol Screening',
                'description_en' => 'Simple lab checkup package to monitor random blood sugar, uric acid, and total cholesterol with quick turnaround.',
                'is_active' => true,
                'starts_at' => today(),
                'ends_at' => today()->addMonths(3),
            ],
            [
                'title' => 'Layanan Perawatan Luka & Nebulizer',
                'description' => 'Tindakan medis rawat luka steril dan terapi uap nebulizer untuk melegakan saluran pernapasan oleh tenaga medis berpengalaman.',
                'title_en' => 'Wound Care & Nebulizer Therapy',
                'description_en' => 'Sterile wound dressing and nebulizer steam therapy provided by experienced healthcare staff.',
                'is_active' => true,
                'starts_at' => today(),
                'ends_at' => today()->addMonths(6),
            ],
        ];

        foreach ($promos as $promo) {
            Promo::query()->updateOrCreate(
                ['title' => $promo['title']],
                $promo,
            );
        }
    }
}
