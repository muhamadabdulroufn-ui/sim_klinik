@extends('layouts.public')

@section('title', 'Layanan Klinik Terpadu — Klinik Pratama UNUSA')

@section('content')
        <!-- ========================================================
             SEKSI 5 [DARK]: LAYANAN KLINIK TERPADU — 360 DEGREE RADIAL ORBIT
             Latar: Forest Green (#122314) + Glassmorphism Hijau Gelap
             Pusat: Jantung 3D Berdetak Transparan (Luma-Key Tanpa Kotak Hitam)
             8 Kartu Layanan Melingkar Sesuai Jam (12, 1:30, 3, 4:30, 6, 7:30, 9, 10:30)
             ======================================================== -->
        <section id="layanan" class="pt-32 sm:pt-36 pb-24 bg-bone text-onyx dark:bg-forest dark:text-bone relative overflow-hidden">
            
            <!-- Ambient Botanical Glow -->
            <div class="pointer-events-none absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 size-[720px] rounded-full bg-sprout/15 blur-[160px] -z-10"></div>

            <div class="w-full max-w-[1680px] mx-auto px-2 sm:px-3">
                
                <div class="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-[#162a19]/85 backdrop-blur-2xl border border-fern/30 p-8 sm:p-14 lg:p-16 shadow-[0_25px_60px_rgba(0,0,0,0.5)]">
                    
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
                    <div class="hidden xl:block relative w-full select-none" style="height: 860px;">
                        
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
                                <canvas id="heartCanvas" width="540" height="600" class="heart-beating object-contain filter drop-shadow-[0_0_60px_rgba(104,239,63,0.65)] drop-shadow-[0_25px_40px_rgba(0,0,0,0.4)] scale-x-[1.28] max-w-[520px] max-h-[560px]"></canvas>
                            </div>
                        </div>

                        <!-- 8 LAYANAN MELINGKAR PENUH 360 DERAJAT (DARK GLASSMORPHISM & SPROUT ACCENTS) -->

                        <!-- 1. JAM 12 (ATAS MURNI) -->
                        <div class="absolute z-30 group" style="top: 15px; left: 50%; transform: translateX(-50%); width: 440px;">
                            <div class="rounded-full bg-[#1a2d1d]/90 backdrop-blur-2xl px-6 py-4 border border-fern/30 shadow-[0_12px_32px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono text-xs font-black text-forest bg-sprout px-2.5 py-1 rounded-full">01</span>
                                    <div>
                                        <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors leading-tight">Pengobatan Umum</h3>
                                        <p class="text-[11px] text-fern line-clamp-1">Demam, infeksi saluran napas, hipertensi &amp; flu.</p>
                                    </div>
                                </div>
                                <a href="https://wa.me/6282141190600?text=Halo%20Dokter,%20saya%20ingin%20Pengobatan%20Umum" target="_blank" class="shrink-0 px-3 py-1.5 rounded-full bg-moss group-hover:bg-sprout text-sprout group-hover:text-forest flex items-center justify-center transition-all shadow-xs text-[11px] font-bold">
                                    Konsultasi
                                </a>
                            </div>
                        </div>

                        <!-- 2. JAM 1:30 (KANAN ATAS) -->
                        <div class="absolute z-30 group" style="top: 110px; right: 2%; width: 280px;">
                            <div class="rounded-[32px] rounded-tl-lg bg-[#1a2d1d]/90 backdrop-blur-2xl p-5 border border-fern/30 shadow-[0_12px_30px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-mono text-xs font-black text-sprout/60">02</span>
                                    <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">Keluarga Berencana</span>
                                </div>
                                <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors mb-1">KB Injeksi</h3>
                                <p class="text-[11px] text-fern leading-relaxed mb-2.5">KB suntik 1 &amp; 3 bulan aman dengan bidan profesional.</p>
                                <a href="https://wa.me/6282141190600?text=Halo,%20konsultasi%20KB%20Injeksi" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-sprout group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span>
                                </a>
                            </div>
                        </div>

                        <!-- 3. JAM 3 (KANAN MURNI) -->
                        <div class="absolute z-30 group" style="top: 50%; right: 0%; transform: translateY(-50%); width: 285px;">
                            <div class="rounded-[28px] rounded-bl-[36px] bg-[#1a2d1d]/90 backdrop-blur-2xl p-5 border border-fern/30 shadow-[0_12px_30px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-mono text-xs font-black text-sprout/60">03</span>
                                    <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">Tindakan Steril</span>
                                </div>
                                <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors mb-1">Rawat Luka</h3>
                                <p class="text-[11px] text-fern leading-relaxed mb-2.5">Perawatan luka diabetes, luka bakar &amp; perban autoklaf.</p>
                                <a href="https://wa.me/6282141190600?text=Halo,%20butuh%20Rawat%20Luka" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-sprout group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span>
                                </a>
                            </div>
                        </div>

                        <!-- 4. JAM 4:30 (KANAN BAWAH) -->
                        <div class="absolute z-30 group" style="bottom: 120px; right: 2%; width: 280px;">
                            <div class="rounded-[34px] rounded-tr-[38px] bg-[#1a2d1d]/90 backdrop-blur-2xl p-5 border border-fern/30 shadow-[0_12px_30px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-mono text-xs font-black text-sprout/60">04</span>
                                    <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">Hasil 5 Menit</span>
                                </div>
                                <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors mb-1">Laboratorium Sederhana</h3>
                                <p class="text-[11px] text-fern leading-relaxed mb-2.5">Cek cepat GDA, Asam Urat, dan Kolesterol instan.</p>
                                <a href="https://wa.me/6282141190600?text=Halo,%20cek%20Laboratorium" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-sprout group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span>
                                </a>
                            </div>
                        </div>

                        <!-- 5. JAM 6 (BAWAH MURNI) -->
                        <div class="absolute z-30 group" style="bottom: 15px; left: 50%; transform: translateX(-50%); width: 440px;">
                            <div class="rounded-full bg-[#1a2d1d]/90 backdrop-blur-2xl px-6 py-4 border border-fern/30 shadow-[0_12px_32px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono text-xs font-black text-forest bg-sprout px-2.5 py-1 rounded-full">05</span>
                                    <div>
                                        <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors leading-tight">Operasi Kecil (Bedah Minor)</h3>
                                        <p class="text-[11px] text-fern line-clamp-1">Pembedahan mata ikan, ekstraksi kuku &amp; rawat luka bedah.</p>
                                    </div>
                                </div>
                                <a href="https://wa.me/6282141190600?text=Halo%20Dokter,%20saya%20ingin%20Operasi%20Kecil" target="_blank" class="shrink-0 px-3 py-1.5 rounded-full bg-moss group-hover:bg-sprout text-sprout group-hover:text-forest flex items-center justify-center transition-all shadow-xs text-[11px] font-bold">
                                    Konsultasi
                                </a>
                            </div>
                        </div>

                        <!-- 6. JAM 7:30 (KIRI BAWAH) -->
                        <div class="absolute z-30 group" style="bottom: 120px; left: 2%; width: 280px;">
                            <div class="rounded-[34px] rounded-tl-[38px] bg-[#1a2d1d]/90 backdrop-blur-2xl p-5 border border-fern/30 shadow-[0_12px_30px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-mono text-xs font-black text-sprout/60">06</span>
                                    <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">Corpus Alienum</span>
                                </div>
                                <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors mb-1">Pengeluaran Benda Asing</h3>
                                <p class="text-[11px] text-fern leading-relaxed mb-2.5">Ekstraksi higienis benda asing di telinga atau hidung.</p>
                                <a href="https://wa.me/6282141190600?text=Halo,%20bantuan%20Pengeluaran%20Benda%20Asing" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-sprout group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span>
                                </a>
                            </div>
                        </div>

                        <!-- 7. JAM 9 (KIRI MURNI) -->
                        <div class="absolute z-30 group" style="top: 50%; left: 0%; transform: translateY(-50%); width: 285px;">
                            <div class="rounded-[28px] rounded-br-[36px] bg-[#1a2d1d]/90 backdrop-blur-2xl p-5 border border-fern/30 shadow-[0_12px_30px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-mono text-xs font-black text-sprout/60">07</span>
                                    <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">Inhalasi O2</span>
                                </div>
                                <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors mb-1">Nebulizer</h3>
                                <p class="text-[11px] text-fern leading-relaxed mb-2.5">Terapi bronkodilator untuk asma akut &amp; batuk sesak.</p>
                                <a href="https://wa.me/6282141190600?text=Halo,%20penanganan%20Nebulizer" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-sprout group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span>
                                </a>
                            </div>
                        </div>

                        <!-- 8. JAM 10:30 (KIRI ATAS) -->
                        <div class="absolute z-30 group" style="top: 110px; left: 2%; width: 280px;">
                            <div class="rounded-[32px] rounded-tr-lg bg-[#1a2d1d]/90 backdrop-blur-2xl p-5 border border-fern/30 shadow-[0_12px_30px_rgba(0,0,0,0.4)] hover:shadow-[0_0_35px_rgba(104,239,63,0.3)] hover:-translate-y-1 hover:border-sprout transition-all duration-300">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-mono text-xs font-black text-sprout/60">08</span>
                                    <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">Faskes Primer</span>
                                </div>
                                <h3 class="text-sm font-black text-white group-hover:text-sprout transition-colors mb-1">Dan Lain Sebagainya</h3>
                                <p class="text-[11px] text-fern leading-relaxed mb-2.5">Surat sehat, edukasi gizi &amp; rujukan BPJS terpadu.</p>
                                <a href="https://wa.me/6282141190600?text=Halo,%20layanan%20klinik%20lainnya" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-sprout group-hover:gap-2 transition-all">
                                    <span>Konsultasi</span>
                                </a>
                            </div>
                        </div>

                    </div>



                    <!-- TAMPILAN MOBILE & TABLET: KARTU GRID RESPONSIVE DARK THEME -->
                    <div class="xl:hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 mt-6">
                        <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                            <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">01 &bull; Pemeriksaan Primer</span>
                            <h4 class="text-sm font-black text-white mt-2 mb-1">Pengobatan Umum</h4>
                            <p class="text-[11px] text-fern">Demam akut, infeksi saluran napas, hipertensi &amp; flu harian.</p>
                        </div>
                        <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                            <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">02 &bull; Keluarga Berencana</span>
                            <h4 class="text-sm font-black text-white mt-2 mb-1">KB Injeksi</h4>
                            <p class="text-[11px] text-fern">Suntik KB 1 &amp; 3 bulan aman dengan bidan profesional.</p>
                        </div>
                        <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                            <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">03 &bull; Tindakan Steril</span>
                            <h4 class="text-sm font-black text-white mt-2 mb-1">Rawat Luka</h4>
                            <p class="text-[11px] text-fern">Perawatan luka diabetes, luka bakar &amp; balut autoklaf.</p>
                        </div>
                        <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                            <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">04 &bull; Hasil 5 Menit</span>
                            <h4 class="text-sm font-black text-white mt-2 mb-1">Laboratorium Sederhana</h4>
                            <p class="text-[11px] text-fern">Skrining cepat GDA, Asam Urat, dan Kolesterol instan.</p>
                        </div>
                        <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                            <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">05 &bull; Bedah Minor</span>
                            <h4 class="text-sm font-black text-white mt-2 mb-1">Operasi Kecil</h4>
                            <p class="text-[11px] text-fern">Pembedahan mata ikan, ekstraksi kuku &amp; hecting luka.</p>
                        </div>
                        <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                            <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">06 &bull; Corpus Alienum</span>
                            <h4 class="text-sm font-black text-white mt-2 mb-1">Pengeluaran Benda Asing</h4>
                            <p class="text-[11px] text-fern">Ekstraksi aman benda asing di telinga dan hidung.</p>
                        </div>
                        <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                            <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">07 &bull; Inhalasi O2</span>
                            <h4 class="text-sm font-black text-white mt-2 mb-1">Nebulizer</h4>
                            <p class="text-[11px] text-fern">Terapi bronkodilator untuk asma akut &amp; batuk sesak.</p>
                        </div>
                        <div class="rounded-2xl bg-[#1a2d1d] p-4 border border-fern/30 shadow-xs">
                            <span class="text-[10px] font-bold uppercase text-sprout bg-moss px-2.5 py-0.5 rounded-full border border-sprout/30">08 &bull; Faskes Primer</span>
                            <h4 class="text-sm font-black text-white mt-2 mb-1">Dan Lain Sebagainya</h4>
                            <p class="text-[11px] text-fern">Surat sehat resmi, edukasi gizi &amp; rujukan BPJS.</p>
                        </div>
                    </div>

                </div>

            </div>
        </section>
@endsection

@push('scripts')
    <script>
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
    </script>
@endpush
