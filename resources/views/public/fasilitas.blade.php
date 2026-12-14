@extends('layouts.public')

@section('title', 'Fasilitas Klinik — Klinik Pratama UNUSA')

@section('content')
        <!-- ========================================================
             SEKSI 6 [DARK]: FASILITAS KLINIK — 3D SOLAR ARC CAROUSEL
             Latar: Forest Green (#122314) + Glassmorphism Lebar Kanan-Kiri
             ======================================================== -->
        <section id="fasilitas" class="pt-32 sm:pt-36 pb-24 bg-bone text-onyx dark:bg-forest dark:text-bone relative overflow-hidden">
            
            <div class="w-full max-w-[1680px] mx-auto px-2 sm:px-3">
                
                <div class="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-transparent p-6 sm:p-10 lg:p-12">
                    
                    <!-- Header Fasilitas -->
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 pb-6 border-b border-onyx/10">
                        <div>
                            <span class="text-xs font-mono font-bold text-verdant uppercase tracking-wider block mb-1">
                                {{ __('Sarana & Prasarana Medis') }}
                            </span>
                            <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx display-tight-sm">
                                {{ __('Sarana & Fasilitas Medis') }} <br class="hidden sm:inline" />
                                <span class="text-verdant">{{ __('Lengkap & Terstandar') }}</span>
                            </h2>
                        </div>

                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-mono font-bold text-[#0A4D2E]">
                            <span class="size-2 rounded-full bg-verdant animate-pulse"></span>
                            <span>{{ __('8 Ruang & Layanan Medis Terstandar') }}</span>
                        </div>
                    </div>

                    <!-- HORIZONTAL CAROUSEL (FULL WIDTH WITH EDGE FEATHERING MASK & LEFT/RIGHT BUTTONS) -->
                    <div id="solarArcContainer" class="hidden md:block relative overflow-hidden py-6 select-none w-full" style="height: 610px; -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.85) 6%, black 12%, black 88%, rgba(0,0,0,0.85) 94%, transparent 100%); mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.85) 6%, black 12%, black 88%, rgba(0,0,0,0.85) 94%, transparent 100%);">
                        
                        <!-- Soft Edge Vignette Gradient Overlays -->
                        <div class="pointer-events-none absolute left-0 top-0 bottom-0 w-20 sm:w-32 bg-gradient-to-r from-bone via-bone/60 dark:from-forest dark:via-forest/60 to-transparent z-40"></div>
                        <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-20 sm:w-32 bg-gradient-to-l from-bone via-bone/60 dark:from-forest dark:via-forest/60 to-transparent z-40"></div>

                        <!-- Tombol Geser Kiri -->
                        <button
                            type="button"
                            id="solarArcPrevBtn"
                            aria-label="Fasilitas Sebelumnya"
                            class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-50 size-12 sm:size-14 rounded-full bg-white/95 dark:bg-[#1a2d1d]/95 text-forest dark:text-white border border-onyx/15 dark:border-sprout/40 shadow-[0_10px_30px_rgba(0,0,0,0.28)] backdrop-blur-md flex items-center justify-center hover:bg-sprout hover:text-forest hover:border-sprout hover:scale-110 active:scale-95 transition-all cursor-pointer"
                        >
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Tombol Geser Kanan -->
                        <button
                            type="button"
                            id="solarArcNextBtn"
                            aria-label="Fasilitas Berikutnya"
                            class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-50 size-12 sm:size-14 rounded-full bg-white/95 dark:bg-[#1a2d1d]/95 text-forest dark:text-white border border-onyx/15 dark:border-sprout/40 shadow-[0_10px_30px_rgba(0,0,0,0.28)] backdrop-blur-md flex items-center justify-center hover:bg-sprout hover:text-forest hover:border-sprout hover:scale-110 active:scale-95 transition-all cursor-pointer"
                        >
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                        
                        <!-- Card 1 -->
                        <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="0" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                            <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                <img src="/images/facilities/gambar1.jpeg" alt="Ruang Pendaftaran" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                <div class="relative z-10 flex items-start justify-between gap-2">
                                    <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                        Loket Administrasi
                                    </span>
                                </div>
                                <div class="absolute bottom-8 left-7 right-7 z-10">
                                    <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">Ruang Pendaftaran</h3>
                                    <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                        Penerimaan pasien baru, pendaftaran Mobile JKN BPJS, dan validasi berkas civitas UNUSA dengan ramah, rapi, dan cepat.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="1" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                            <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                <img src="/images/facilities/gambar2.jpeg" alt="Ruang Tunggu" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                <div class="relative z-10 flex items-start justify-between gap-2">
                                    <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                        Kenyamanan Pasien
                                    </span>
                                </div>
                                <div class="absolute bottom-8 left-7 right-7 z-10">
                                    <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">Ruang Tunggu</h3>
                                    <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                        Area tunggu ber-AC dengan sofa empuk ergonomis, pencahayaan ramah pasien, dan suasana tenang minim kebisingan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="2" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                            <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                <img src="/images/facilities/gambar3.jpeg" alt="Ruang Konsultasi Dokter" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                <div class="relative z-10 flex items-start justify-between gap-2">
                                    <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                        Privasi Terjaga
                                    </span>
                                </div>
                                <div class="absolute bottom-8 left-7 right-7 z-10">
                                    <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">Ruang Konsultasi Dokter</h3>
                                    <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                        Ruang konsultasi privat dengan meja dokter pemeriksa, lemari instrumen higienis, serta alat diagnostik primer terstandar.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="3" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                            <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                <img src="/images/facilities/gambar4.jpeg" alt="Ruang Tindakan" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                <div class="relative z-10 flex items-start justify-between gap-2">
                                    <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                        Sterilisasi Autoklaf
                                    </span>
                                </div>
                                <div class="absolute bottom-8 left-7 right-7 z-10">
                                    <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">Ruang Tindakan &amp; Bedah Minor</h3>
                                    <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                        Bed periksa tirai privasi, wastafel higienis, lampu sorot tindakan, dan instrumen steril autoklaf siap pakai.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="4" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                            <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                <img src="/images/facilities/gambar5.jpeg" alt="Ruang Laktasi" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                <div class="relative z-10 flex items-start justify-between gap-2">
                                    <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                        Ibu &amp; Balita
                                    </span>
                                </div>
                                <div class="absolute bottom-8 left-7 right-7 z-10">
                                    <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">Ruang Laktasi</h3>
                                    <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                        Fasilitas khusus ibu menyusui dilengkapi sofa laktasi ergonomis empuk, wastafel bersih, dan meja ganti popok bayi.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 6 -->
                        <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="5" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                            <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                <img src="/images/facilities/gambar6.jpeg" alt="Instalasi Farmasi" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                <div class="relative z-10 flex items-start justify-between gap-2">
                                    <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                        Dispensing Obat
                                    </span>
                                </div>
                                <div class="absolute bottom-8 left-7 right-7 z-10">
                                    <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">Instalasi Farmasi</h3>
                                    <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                        Pelayanan resep obat rasional formularium nasional, peracikan steril, serta edukasi kepatuhan terapi apoteker.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 7 -->
                        <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="6" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                            <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                <img src="/images/facilities/gambar7.jpeg" alt="Laboratorium" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                <div class="relative z-10 flex items-start justify-between gap-2">
                                    <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                        Hasil 5 Menit
                                    </span>
                                </div>
                                <div class="absolute bottom-8 left-7 right-7 z-10">
                                    <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">Laboratorium Sederhana</h3>
                                    <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                        Pemeriksaan instan darah kapiler berakurasi tinggi untuk skrining Glukosa (GDA), Asam Urat, dan Kolesterol.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 8 -->
                        <div class="solar-arc-card absolute block text-white group cursor-pointer solar-card-transition" data-index="7" style="width: 390px; height: 560px; left: 50%; top: 15px; margin-left: -195px;">
                            <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                <img src="/images/facilities/gambar8.jpeg" alt="Parkir & Akses" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-transparent pointer-events-none"></div>
                                <div class="relative z-10 flex items-start justify-between gap-2">
                                    <span class="inline-block rounded-full bg-black/40 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                        Aksesibilitas Kampus
                                    </span>
                                </div>
                                <div class="absolute bottom-8 left-7 right-7 z-10">
                                    <h3 class="text-2xl font-black leading-snug tracking-tight text-white mb-2">Parkir &amp; Akses Disabilitas</h3>
                                    <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                        Area parkir luas Kampus A UNUSA dilengkapi jalur ramah kursi roda untuk kenyamanan pasien lansia &amp; difabel.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- PAGINATION DOTS (8 FASILITAS) -->
                    <div id="solarArcDots" class="hidden md:flex mt-4 items-center justify-center gap-2">
                        <!-- Populated via JS -->
                    </div>



                    <!-- Tampilan Mobile Fallback -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:hidden mt-4">
                        <div class="relative rounded-3xl p-6 text-white shadow-xl overflow-hidden min-h-[260px] flex flex-col justify-end">
                            <img src="/images/facilities/gambar1.jpeg" alt="Pendaftaran" class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#06301d] via-[#0A4D2E]/80 to-transparent"></div>
                            <div class="relative z-10">
                                <span class="inline-block rounded-full bg-moss border border-sprout/40 px-3 py-1 text-[10px] font-bold text-sprout mb-2">Loket Administrasi</span>
                                <h3 class="text-lg font-bold mb-1">Ruang Pendaftaran</h3>
                                <p class="text-xs text-fern">Penerimaan pasien dan validasi berkas BPJS.</p>
                            </div>
                        </div>
                        <div class="relative rounded-3xl p-6 text-white shadow-xl overflow-hidden min-h-[260px] flex flex-col justify-end">
                            <img src="/images/facilities/gambar2.jpeg" alt="Ruang Tunggu" class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#06301d] via-[#0A4D2E]/80 to-transparent"></div>
                            <div class="relative z-10">
                                <span class="inline-block rounded-full bg-moss border border-sprout/40 px-3 py-1 text-[10px] font-bold text-sprout mb-2">Kenyamanan Pasien</span>
                                <h3 class="text-lg font-bold mb-1">Ruang Tunggu Nyaman</h3>
                                <p class="text-xs text-fern">Area tunggu sofa ber-AC dan tenang.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>
@endsection

@push('scripts')
    <script>
        // ------------------------------------------------------------------
        // 4. 3D SOLAR ARC CAROUSEL FASILITAS (PERSPEKTIF ROTASI BUSUR)
        // ------------------------------------------------------------------
        let activeArcIdx = 0;
        const totalArcCards = 8;
        const solarArcCards = document.querySelectorAll('.solar-arc-card');
        const solarArcDotsContainer = document.getElementById('solarArcDots');
        let arcAutoTimer = null;

        const solarArcPositions = {
            '0':  { x: 0,    y: 0, rot: 0, opacity: 1,    scale: 1,    z: 40 },
            '-1': { x: -415, y: 0, rot: 0, opacity: 0.92, scale: 0.95, z: 30 },
            '1':  { x: 415,  y: 0, rot: 0, opacity: 0.92, scale: 0.95, z: 30 },
            '-2': { x: -815, y: 0, rot: 0, opacity: 0.65, scale: 0.9,  z: 20 },
            '2':  { x: 815,  y: 0, rot: 0, opacity: 0.65, scale: 0.9,  z: 20 },
        };

        function renderSolarArc(instantWrap = true) {
            solarArcCards.forEach((card, idx) => {
                let offset = (idx - activeArcIdx + totalArcCards) % totalArcCards;
                if (offset > totalArcCards / 2) offset -= totalArcCards;

                const prevOffset = card.dataset.prevOffset !== undefined ? Number(card.dataset.prevOffset) : offset;
                const wrapped = instantWrap && Math.abs(offset - prevOffset) > 2;

                const isOutside = Math.abs(offset) > 2;
                const pos = solarArcPositions[String(offset)] || {
                    x: offset < 0 ? -1220 : 1220,
                    y: 0,
                    rot: 0,
                    opacity: 0,
                    scale: 0.85,
                    z: 0
                };

                if (wrapped) {
                    const entryX = offset > 0 ? 1220 : -1220;
                    card.style.transition = 'none';
                    card.style.opacity = '0';
                    card.style.zIndex = '0';
                    card.style.transform = `translate3d(${entryX}px, 0, 0) scale(0.85)`;
                    void card.offsetWidth;
                    card.style.transition = '';
                }

                card.dataset.prevOffset = String(offset);
                card.style.zIndex = pos.z;
                card.style.opacity = pos.opacity;
                card.style.pointerEvents = isOutside ? 'none' : 'auto';
                card.style.transformOrigin = '50% 50%';
                card.style.transform = `translate3d(${pos.x}px, ${pos.y}px, 0) scale(${pos.scale})`;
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
    </script>
@endpush
