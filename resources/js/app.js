import Alpine from 'alpinejs';
import { initLandingAnimations } from './landing-animations.js';

window.Alpine = Alpine;

// Initialize GSAP, Lenis, and Motion animations on the landing page
initLandingAnimations();

Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),

    toggle() {
        this.dark = !this.dark;
        const theme = this.dark ? 'dark' : 'light';
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.setItem('klik-theme', theme);
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        if (csrf && document.body?.dataset?.authenticated === '1') {
            fetch('/preferensi-tema', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ theme }),
            }).catch(() => {});
        }
    },
});

Alpine.data('dashboardLayout', () => {
    let sidebarCollapsed = false;

    try {
        sidebarCollapsed = localStorage.getItem('klik-sidebar-collapsed') === 'true';
    } catch (_) {}

    return {
        sidebarOpen: false,
        sidebarCollapsed,

        toggleSidebar() {
            if (window.matchMedia('(min-width: 1024px)').matches) {
                this.sidebarCollapsed = !this.sidebarCollapsed;

                try {
                    localStorage.setItem('klik-sidebar-collapsed', this.sidebarCollapsed ? 'true' : 'false');
                } catch (_) {
                    // The sidebar still works when browser storage is unavailable.
                }

                return;
            }

            this.sidebarCollapsed = false;
            this.sidebarOpen = !this.sidebarOpen;
        },
    };
});

Alpine.data('clinicApp', (locale = 'id', showScreening = false, localizedScreeningQuestions = [], localizedScreeningMessages = {}) => ({
    locale,
    mobileMenu: false,
    chatOpen: false,
    chatBusy: false,
    chatInput: '',
    chatMessages: [],
    screeningOpen: showScreening,
    screeningAnswers: [null, null, null, null],
    screeningMessages: localizedScreeningMessages,
    calculatorOpen: false,
    calculatorId: null,
    calculatorResult: null,
    scrollY: 0,
    calculators: [
        { id: 'bmi', category: 'Nutrisi', title: 'IMT & Berat Ideal', description: 'Hitung indeks massa tubuh dan rentang berat badan sehat.', icon: 'activity' },
        { id: 'egfr', category: 'Ginjal', title: 'Estimasi eGFR', description: 'Perkiraan fungsi ginjal menggunakan CKD-EPI 2021.', icon: 'flask' },
        { id: 'calories', category: 'Nutrisi', title: 'Kalori Harian', description: 'Estimasi BMR dan kebutuhan kalori harian.', icon: 'heart-pulse' },
        { id: 'fertility', category: 'Kesehatan Ibu', title: 'Masa Subur & HPL', description: 'Estimasi ovulasi dan hari perkiraan lahir.', icon: 'baby' },
        { id: 'blood-pressure', category: 'Jantung', title: 'Tekanan Darah', description: 'Kenali kategori tekanan darah berdasarkan AHA.', icon: 'activity' },
        { id: 'heart-rate', category: 'Kebugaran', title: 'Zona Detak Jantung', description: 'Lima zona latihan berdasarkan rumus Tanaka.', icon: 'heart-pulse' },
        { id: 'chadsvasc', category: 'Jantung', title: 'CHA₂DS₂-VASc', description: 'Skor risiko stroke pada fibrilasi atrium.', icon: 'shield-plus' },
        { id: 'diabetes', category: 'Metabolik', title: 'Risiko Diabetes', description: 'Skrining risiko diabetes tipe 2 untuk edukasi.', icon: 'flask' },
        { id: 'act', category: 'Pernapasan', title: 'Kontrol Asma (ACT)', description: 'Evaluasi kendali asma dengan lima pertanyaan.', icon: 'stethoscope' },
    ],
    screeningQuestions: localizedScreeningQuestions,
    actQuestions: [
        'Seberapa sering asma mengganggu Anda saat bekerja atau beraktivitas?',
        'Seberapa sering sesak napas terjadi?',
        'Seberapa sering asma membangunkan Anda pada malam hari?',
        'Seberapa sering menggunakan inhaler pelega?',
        'Bagaimana Anda menilai kendali asma dalam 4 minggu terakhir?',
    ],
    calc: {},
    fieldSets: {
        bmi: [
            { key: 'height', label: 'Tinggi badan (cm)', type: 'number', min: 80, max: 230 },
            { key: 'weight', label: 'Berat badan (kg)', type: 'number', min: 10, max: 300 },
        ],
        egfr: [
            { key: 'age', label: 'Usia (tahun)', type: 'number', min: 18, max: 120 },
            { key: 'creatinine', label: 'Kreatinin serum (mg/dL)', type: 'number', min: 0.1, max: 30, step: 0.1 },
            { key: 'sex', label: 'Jenis kelamin biologis', type: 'select', options: [['female', 'Perempuan'], ['male', 'Laki-laki']] },
        ],
        calories: [
            { key: 'age', label: 'Usia (tahun)', type: 'number', min: 12, max: 100 },
            { key: 'height', label: 'Tinggi badan (cm)', type: 'number', min: 80, max: 230 },
            { key: 'weight', label: 'Berat badan (kg)', type: 'number', min: 20, max: 300 },
            { key: 'sex', label: 'Jenis kelamin biologis', type: 'select', options: [['female', 'Perempuan'], ['male', 'Laki-laki']] },
            { key: 'activity', label: 'Tingkat aktivitas', type: 'select', options: [['1.2', 'Minimal'], ['1.375', 'Ringan (1–3 hari/minggu)'], ['1.55', 'Sedang (3–5 hari/minggu)'], ['1.725', 'Tinggi (6–7 hari/minggu)']] },
        ],
        fertility: [
            { key: 'lastPeriod', label: 'Hari pertama haid terakhir (HPHT)', type: 'date' },
            { key: 'cycle', label: 'Panjang siklus (hari)', type: 'number', min: 20, max: 45 },
        ],
        'blood-pressure': [
            { key: 'systolic', label: 'Tekanan sistolik (mmHg)', type: 'number', min: 50, max: 300 },
            { key: 'diastolic', label: 'Tekanan diastolik (mmHg)', type: 'number', min: 30, max: 200 },
        ],
        'heart-rate': [
            { key: 'age', label: 'Usia (tahun)', type: 'number', min: 12, max: 100 },
        ],
        chadsvasc: [
            { key: 'heartFailure', label: 'Gagal jantung', type: 'boolean' },
            { key: 'hypertension', label: 'Hipertensi', type: 'boolean' },
            { key: 'age75', label: 'Usia 75 tahun atau lebih', type: 'boolean' },
            { key: 'diabetes', label: 'Diabetes', type: 'boolean' },
            { key: 'stroke', label: 'Riwayat stroke/TIA/emboli', type: 'boolean' },
            { key: 'vascular', label: 'Penyakit vaskular', type: 'boolean' },
            { key: 'age65', label: 'Usia 65–74 tahun', type: 'boolean' },
            { key: 'female', label: 'Jenis kelamin perempuan', type: 'boolean' },
        ],
        diabetes: [
            { key: 'ageBand', label: 'Usia', type: 'select', options: [['0', 'Di bawah 40 tahun'], ['1', '40–49 tahun'], ['2', '50–59 tahun'], ['3', '60 tahun atau lebih']] },
            { key: 'bmiBand', label: 'Indeks massa tubuh', type: 'select', options: [['0', 'Di bawah 25'], ['1', '25–30'], ['3', 'Di atas 30']] },
            { key: 'familyHistory', label: 'Riwayat keluarga diabetes', type: 'boolean' },
            { key: 'hypertension', label: 'Pernah didiagnosis hipertensi', type: 'boolean' },
            { key: 'inactive', label: 'Kurang aktivitas fisik', type: 'boolean' },
            { key: 'gestational', label: 'Riwayat diabetes saat kehamilan', type: 'boolean' },
        ],
        act: [
            { key: 'act1', label: 'Pertanyaan 1', type: 'rating' },
            { key: 'act2', label: 'Pertanyaan 2', type: 'rating' },
            { key: 'act3', label: 'Pertanyaan 3', type: 'rating' },
            { key: 'act4', label: 'Pertanyaan 4', type: 'rating' },
            { key: 'act5', label: 'Pertanyaan 5', type: 'rating' },
        ],
    },

    init() {
        window.addEventListener('scroll', () => { this.scrollY = window.scrollY; }, { passive: true });
    },

    get emergencyDetected() {
        return this.screeningAnswers.some((answer) => answer === 'yes');
    },

    get screeningComplete() {
        return this.screeningAnswers.every((answer) => answer !== null);
    },

    get selectedCalculator() {
        return this.calculators.find((item) => item.id === this.calculatorId);
    },

    get calculatorFields() {
        return this.fieldSets[this.calculatorId] || [];
    },

    toggleLocale() {
        const next = this.locale === 'id' ? 'en' : 'id';
        const form = document.querySelector('[data-locale-form]');
        if (!form) return;
        form.querySelector('[name="locale"]').value = next;
        form.requestSubmit();
    },

    openCalculator(id) {
        this.calculatorId = id;
        this.calculatorResult = null;
        this.calc = {};
        for (const field of this.fieldSets[id] || []) {
            this.calc[field.key] = field.type === 'boolean' ? false : field.type === 'select' ? field.options[0][0] : '';
        }
        this.calculatorOpen = true;
        document.body.classList.add('overflow-hidden');
    },

    closeCalculator() {
        this.calculatorOpen = false;
        document.body.classList.remove('overflow-hidden');
    },

    calculate() {
        const number = (key) => Number(this.calc[key]);
        const valid = (keys) => keys.every((key) => this.calc[key] !== '' && Number.isFinite(number(key)));
        const result = (title, detail, level = 'green') => { this.calculatorResult = { title, detail, level }; };
        const disclaimer = 'Hasil ini hanya untuk edukasi, bukan diagnosis atau pengganti konsultasi tenaga kesehatan.';

        switch (this.calculatorId) {
            case 'bmi': {
                if (!valid(['height', 'weight']) || number('height') <= 0 || number('weight') <= 0) return;
                const height = number('height') / 100;
                const bmi = number('weight') / (height * height);
                const category = bmi < 18.5 ? ['Berat badan kurang', 'yellow'] : bmi < 23 ? ['Rentang normal Asia-Pasifik', 'green'] : bmi < 25 ? ['Berat badan berlebih', 'yellow'] : bmi < 30 ? ['Obesitas tingkat I', 'red'] : ['Obesitas tingkat II', 'red'];
                result(`IMT ${bmi.toFixed(1)} — ${category[0]}`, `Rentang berat ideal perkiraan: ${(18.5 * height * height).toFixed(1)}–${(22.9 * height * height).toFixed(1)} kg. ${disclaimer}`, category[1]);
                break;
            }
            case 'egfr': {
                if (!valid(['age', 'creatinine']) || number('age') < 18 || number('creatinine') <= 0) return;
                const female = this.calc.sex === 'female';
                const kappa = female ? 0.7 : 0.9;
                const alpha = female ? -0.241 : -0.302;
                const ratio = number('creatinine') / kappa;
                const egfr = 142 * Math.pow(Math.min(ratio, 1), alpha) * Math.pow(Math.max(ratio, 1), -1.2) * Math.pow(0.9938, number('age')) * (female ? 1.012 : 1);
                const stage = egfr >= 90 ? 'G1' : egfr >= 60 ? 'G2' : egfr >= 45 ? 'G3a' : egfr >= 30 ? 'G3b' : egfr >= 15 ? 'G4' : 'G5';
                const level = egfr >= 60 ? (egfr >= 90 ? 'green' : 'yellow') : 'red';
                result(`eGFR ${egfr.toFixed(1)} mL/menit/1,73 m² — ${stage}`, `Estimasi CKD-EPI 2021. Penentuan penyakit ginjal memerlukan pemeriksaan berulang dan evaluasi klinis. ${disclaimer}`, level);
                break;
            }
            case 'calories': {
                if (!valid(['age', 'height', 'weight'])) return;
                const female = this.calc.sex === 'female';
                const bmr = 10 * number('weight') + 6.25 * number('height') - 5 * number('age') + (female ? -161 : 5);
                const tdee = bmr * Number(this.calc.activity);
                result(`BMR ${Math.round(bmr)} kkal/hari`, `Perkiraan kebutuhan pemeliharaan (TDEE) ${Math.round(tdee)} kkal/hari. Untuk penyesuaian berat, kisaran edukasi ±500 kkal dari TDEE adalah ${Math.max(1200, Math.round(tdee - 500))}–${Math.round(tdee + 500)} kkal/hari. ${disclaimer}`, 'yellow');
                break;
            }
            case 'fertility': {
                if (!this.calc.lastPeriod || !valid(['cycle'])) return;
                const start = new Date(`${this.calc.lastPeriod}T12:00:00`);
                const addDays = (days) => { const date = new Date(start); date.setDate(date.getDate() + days); return new Intl.DateTimeFormat(this.locale === 'id' ? 'id-ID' : 'en-US', { dateStyle: 'long' }).format(date); };
                result('Perkiraan masa subur', `Ovulasi sekitar ${addDays(number('cycle') - 14)}. Hari perkiraan lahir sekitar ${addDays(280 + number('cycle') - 28)}. Ini adalah estimasi kalender, bukan konfirmasi medis.`, 'yellow');
                break;
            }
            case 'blood-pressure': {
                if (!valid(['systolic', 'diastolic'])) return;
                const sys = number('systolic'), dia = number('diastolic');
                const category = sys > 180 || dia > 120 ? ['Krisis hipertensi', 'red'] : sys >= 140 || dia >= 90 ? ['Hipertensi tahap 2', 'red'] : sys >= 130 || dia >= 80 ? ['Hipertensi tahap 1', 'yellow'] : sys >= 120 && dia < 80 ? ['Tekanan darah meningkat', 'yellow'] : ['Normal', 'green'];
                result(`${category[0]} (${sys}/${dia} mmHg)`, `Kategori AHA ini bukan diagnosis tunggal. Tekanan darah perlu diukur dengan teknik yang benar dan dikonfirmasi tenaga kesehatan. ${disclaimer}`, category[1]);
                break;
            }
            case 'heart-rate': {
                if (!valid(['age'])) return;
                const max = Math.round(208 - 0.7 * number('age'));
                const zones = [[0.5, 0.6], [0.6, 0.7], [0.7, 0.8], [0.8, 0.9], [0.9, 1]];
                result(`Perkiraan detak maksimal ${max} bpm`, `Zona Tanaka: ${zones.map(([low, high], index) => `Z${index + 1} ${Math.round(max * low)}–${Math.round(max * high)} bpm`).join(' • ')}. Konsultasikan intensitas latihan bila memiliki penyakit jantung.`, 'green');
                break;
            }
            case 'chadsvasc': {
                const score = Number(this.calc.heartFailure) + Number(this.calc.hypertension) + Number(this.calc.age75) * 2 + Number(this.calc.diabetes) + Number(this.calc.stroke) * 2 + Number(this.calc.vascular) + Number(this.calc.age65) + Number(this.calc.female);
                const annual = [0.2, 0.6, 2.2, 3.2, 4.8, 7.2, 9.7, 11.2, 10.8, 12.2];
                result(`Skor CHA₂DS₂-VASc ${score}`, `Estimasi risiko stroke tahunan pada kelompok penelitian sekitar ${annual[Math.min(score, 9)]}% (angka populasi, bukan prediksi individual). Keputusan terapi harus oleh dokter.`, score < 2 ? 'green' : score < 4 ? 'yellow' : 'red');
                break;
            }
            case 'diabetes': {
                const score = Math.min(10, Number(this.calc.ageBand) + Number(this.calc.bmiBand) + Number(this.calc.familyHistory) + Number(this.calc.hypertension) + Number(this.calc.inactive) + Number(this.calc.gestational));
                result(`Skor skrining ${score}/10 — ${score >= 5 ? 'berisiko' : 'risiko lebih rendah'}`, `${score >= 5 ? 'Pertimbangkan pemeriksaan gula darah dan konsultasi tenaga kesehatan.' : 'Tetap jaga pola hidup sehat dan lakukan pemeriksaan rutin.'} Skrining ini tidak mendiagnosis diabetes.`, score >= 5 ? 'red' : score >= 3 ? 'yellow' : 'green');
                break;
            }
            case 'act': {
                const keys = ['act1', 'act2', 'act3', 'act4', 'act5'];
                if (!valid(keys)) return;
                const score = keys.reduce((sum, key) => sum + number(key), 0);
                result(`Skor ACT ${score}/25 — ${score >= 20 ? 'asma terkontrol' : score >= 16 ? 'kontrol belum optimal' : 'asma tidak terkontrol'}`, 'ACT adalah alat bantu skrining. Bawa hasil ini saat kontrol; jangan mengubah obat tanpa arahan dokter.', score >= 20 ? 'green' : score >= 16 ? 'yellow' : 'red');
                break;
            }
        }
    },

    async sendChat() {
        const message = this.chatInput.trim();
        if (!message || this.chatBusy) return;
        this.chatMessages.push({ role: 'user', content: message });
        this.chatInput = '';
        this.chatBusy = true;
        try {
            const response = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ message, history: this.chatMessages.slice(-8, -1) }),
            });
            if (!response.ok) throw new Error(`Permintaan Nusa gagal (${response.status}).`);
            const data = await response.json();
            this.chatMessages.push({ role: 'assistant', content: data.answer });
        } catch (error) {
            this.chatMessages.push({ role: 'assistant', content: error.message || 'Nusa belum dapat dihubungi. Coba kembali sebentar lagi.' });
        } finally {
            this.chatBusy = false;
            this.$nextTick(() => {
                const list = this.$refs.chatList;
                if (list) list.scrollTop = list.scrollHeight;
            });
        }
    },
}));

Alpine.start();
