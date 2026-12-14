@extends('layouts.public')

@section('title', 'Struktur Organisasi — Klinik Pratama UNUSA')

@section('content')
        <!-- ========================================================
             SEKSI 4: STRUKTUR ORGANISASI — 3D HIERARCHY INTERACTIVE
             Background: Gradient Hijau Pucat Mewah + 3D Plexus + 3D Tilt Cards
             ======================================================== -->
        <section id="struktur" class="pt-32 sm:pt-36 pb-24 bg-bone text-onyx dark:bg-forest dark:text-bone relative overflow-hidden" style="perspective: 1200px;">
            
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
                            {{ __('Legitimasi & Penanggung Jawab Medis') }}
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx display-tight-sm">
                            {{ __('Struktur Organisasi &') }} <br class="hidden sm:inline" />
                            <span class="text-verdant">{{ __('Kepemimpinan Medis') }}</span>
                        </h2>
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
@endsection

@push('scripts')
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
                                ctx.strokeStyle = `rgba(38, 162, 0, ${lineAlpha})`;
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
                        ctx.fillStyle = `rgba(38, 162, 0, ${p.alpha * 0.4})`;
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

        // ------------------------------------------------------------------
        // 3. FILTER TABS STRUKTUR ORGANISASI
        // ------------------------------------------------------------------
        function filterStaff(category, btn) {
            // Update Tab Styling
            document.querySelectorAll('.staff-tab-btn').forEach(b => {
                b.className = 'staff-tab-btn px-4 py-1.5 rounded-full text-xs font-bold transition-all duration-200 bg-white/70 text-slate-600 hover:bg-slate-100 hover:text-[#0A4D2E] border border-slate-200 cursor-pointer';
            });
            btn.className = 'staff-tab-btn active px-4 py-1.5 rounded-full text-xs font-bold transition-all duration-200 bg-[#0A4D2E] text-white shadow-md scale-105 cursor-pointer';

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
    </script>
@endpush
