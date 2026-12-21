@extends('layouts.public')

@section('title', 'Kalkulator Kesehatan Digital — Klinik Pratama UNUSA')

@section('content')
        <!-- ========================================================
             SEKSI 7 [DARK OBSIDIAN]: KALKULATOR KESEHATAN DIGITAL
             Latar: Deep Obsidian (#090d0a) + Glassmorphism Mewah & Modern
             Lebar Kanan-Kiri Diperbesar & Tampilan Serasi dengan Video Profil
             ======================================================== -->
        <section id="kalkulator" class="pt-32 sm:pt-36 pb-24 bg-bone text-onyx dark:bg-forest dark:text-bone relative overflow-hidden">
            
            <div class="w-full max-w-[1680px] mx-auto px-2 sm:px-3">
                
                <div class="relative w-full overflow-hidden rounded-[2.5rem] sm:rounded-[3rem] bg-[#0f1411] border border-white/10 p-6 sm:p-10 lg:p-12 shadow-[0_25px_60px_rgba(0,0,0,0.6)]">
                    
                    <!-- Header Kalkulator + 4 Tabs Switcher -->
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-8 pb-5 border-b border-white/10">
                        <div>
                            <h2 class="text-2xl sm:text-4xl font-display font-black tracking-tight text-white">
                                {{ __('Kalkulator Kesehatan') }}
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
                            </a>

                        </div>

                    </div>

                </div>

            </div>
        </section>
@endsection

@push('scripts')
    <script>
        // ------------------------------------------------------------------
        // 5. KALKULATOR KESEHATAN DIGITAL & SPEEDOMETER
        // ------------------------------------------------------------------
        let currentCalcTab = 'bmi';
        let gdaCondition = 'puasa';
        let kalGender = 'pria';

        function setCalcTab(tab, btn) {
            currentCalcTab = tab;
            document.querySelectorAll('.calc-tab-btn').forEach(b => {
                b.className = 'calc-tab-btn inline-flex items-center gap-2 rounded-xl px-3.5 sm:px-4 py-2 text-xs font-bold transition-all duration-300 text-sage hover:text-white hover:bg-moss/40 cursor-pointer';
            });
            btn.className = 'calc-tab-btn active inline-flex items-center gap-2 rounded-xl px-3.5 sm:px-4 py-2 text-xs font-black transition-all duration-300 bg-sprout text-forest shadow-md scale-[1.02] cursor-pointer';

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
                btnP.className = 'flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-sprout text-forest border-sprout shadow-sm';
                btnS.className = 'flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-forest text-sage border-fern/30 hover:border-fern/60';
            } else {
                btnS.className = 'flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-sprout text-forest border-sprout shadow-sm';
                btnP.className = 'flex-1 py-2.5 px-3 rounded-xl text-xs font-bold border transition-all cursor-pointer bg-forest text-sage border-fern/30 hover:border-fern/60';
            }
            updateCalculators();
        }

        function setGender(g) {
            kalGender = g;
            const bP = document.getElementById('genderPria');
            const bW = document.getElementById('genderWanita');
            if (g === 'pria') {
                bP.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-sprout text-forest cursor-pointer';
                bW.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-[#162a19] text-sage border border-fern/30 cursor-pointer';
            } else {
                bW.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-sprout text-forest cursor-pointer';
                bP.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-[#162a19] text-sage border border-fern/30 cursor-pointer';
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
            document.getElementById('calcStatusBadge').className = `inline-block px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider ${statusBadgeClass}`;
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

            const inactiveChip = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-white/5 text-sage border-white/10';
            const activeSky = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-sky-500/20 text-sky-300 border-sky-400/50 shadow-sm';
            const activeSprout = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-sprout/20 text-sprout border-sprout/50 shadow-sm';
            const activeAmber = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-amber-500/20 text-amber-300 border-amber-400/50 shadow-sm';
            const activeRose = 'calc-cat-chip px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-all duration-300 bg-rose-500/20 text-rose-300 border-rose-400/50 shadow-sm';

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
@endpush
