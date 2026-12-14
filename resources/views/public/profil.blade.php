@extends('layouts.public')

@section('title', 'Visi, Misi & Profil — Klinik Pratama UNUSA')

@section('content')
        <!-- ========================================================
             SEKSI 2 [LIGHT]: VISI, MISI, MOTTO & FOTO AKTIVITAS KLINIK (EDITORIAL)
             ======================================================== -->
        <section id="profil" class="pt-32 sm:pt-36 pb-24 bg-bone text-onyx dark:bg-forest dark:text-bone">
            <div class="max-w-[1240px] mx-auto px-4">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 pb-6 border-b border-onyx/10">
                    <div>
                        <span class="text-xs font-mono font-bold text-verdant uppercase tracking-wider block mb-1">
                            {{ __('Landasan Nilai & Komitmen Pelayanan') }}
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx display-tight-sm">
                            {{ __('Visi, Misi & Komitmen Faskes') }}
                        </h2>
                    </div>
                    <span class="font-serif italic text-xl text-sage">
                        "Profesional, Cepat, Tanggap &amp; Integritas"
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
                                &ldquo;Klinik Pratama dengan pelayanan kesehatan berkualitas yang mengedepankan profesionalisme, dan integritas untuk kepuasan pelanggan.&rdquo;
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
                                <li class="flex items-start gap-3">
                                    <span class="size-6 rounded-full bg-bone text-verdant font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">01</span>
                                    <span>Memberikan pelayanan kesehatan terbaik dan dapat dipertanggungjawabkan klinis profesional.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="size-6 rounded-full bg-bone text-verdant font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">02</span>
                                    <span>Kepatuhan penuh terhadap standar mutu, regulasi, dan akreditasi faskes nasional.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="size-6 rounded-full bg-bone text-verdant font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">03</span>
                                    <span>Pencegahan penyakit dan perlindungan kesehatan lingkungan kampus sivitas.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="size-6 rounded-full bg-bone text-verdant font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">04</span>
                                    <span>Pengembangan sarana prasarana modern &amp; kepuasan pasien berkelanjutan.</span>
                                </li>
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
                        <img src="/images/background-login-unusa.jpeg" alt="Gedung & Pelayanan Klinik UNUSA" class="w-full h-full object-cover object-center filter brightness-[0.45] contrast-105 scale-105 hover:scale-100 transition-transform duration-1000">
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
                            Terletak strategis di Gedung Tower Kampus A Wonokromo, Klinik Pratama UNUSA hadir memberikan kepastian asuhan medis primer yang ramah, higienis, dan terintegrasi rekam medis digital.
                        </p>

                        <div class="flex flex-wrap items-center gap-4">
                            <a href="https://wa.me/6282141190600?text=Halo%20Admin,%20saya%20ingin%20berkunjung%20ke%20Klinik%20UNUSA" target="_blank" class="px-5 py-2.5 rounded-[28px] bg-sprout hover:bg-sprout/90 text-forest font-bold text-xs transition-transform hover:scale-105 shadow-[0_0_25px_rgba(104,239,63,0.35)]">
                                Kunjungi Faskes Kami
                            </a>
                            <span class="text-xs text-bone/80 font-mono">
                                Jl. SMEA No. 57, Wonokromo, Surabaya
                            </span>
                        </div>
                    </div>

                </div>

            </div>
        </section>
@endsection
