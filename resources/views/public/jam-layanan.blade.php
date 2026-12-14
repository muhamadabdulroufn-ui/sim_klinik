@extends('layouts.public')

@section('title', 'Jam Layanan Operasional — Klinik Pratama UNUSA')

@section('content')
        <!-- ========================================================
             SEKSI 8: JAM LAYANAN OPERASIONAL FASKES (DOKTER DI LORONG RS)
             Transisi Lembut: Atas dari Kalkulator (#090d0a) → Bawah ke Footer Hijau (#122314)
             ======================================================== -->
        <section id="jam-layanan" class="relative pt-32 sm:pt-36 pb-24 overflow-hidden bg-bone text-onyx dark:bg-forest dark:text-bone">

            <div class="relative z-10 max-w-[1240px] mx-auto px-4">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 pb-6 border-b border-white/15">
                    <div>
                        <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-white display-tight-sm drop-shadow-md">
                            {{ __('Jam Layanan Operasional') }}
                        </h2>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-forest/80 backdrop-blur-md text-sprout text-xs font-bold border border-sprout/40 shadow-sm">
                        <span class="size-2 rounded-full bg-sprout animate-pulse"></span>
                        <span>{{ __('Faskes Buka Hari Ini') }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- Hari Senin - Kamis -->
                    <div class="p-8 rounded-[28px] bg-[#f7f8f3]/95 backdrop-blur-xl border border-white/40 shadow-xl flex flex-col justify-between hover:shadow-2xl transition-all">
                        <div>
                            <span class="text-xs font-bold text-verdant uppercase tracking-wider block mb-2">Hari Kerja Reguler</span>
                            <h3 class="text-2xl font-display font-black text-onyx mb-6">Senin &ndash; Kamis</h3>
                            
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Sesi Pagi</span>
                                    <span class="font-bold text-onyx">07:00 &ndash; 12:00</span>
                                </div>
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Sesi Sore</span>
                                    <span class="font-bold text-onyx">13:00 &ndash; 16:00</span>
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
                                    <span class="text-onyx/80">Sesi Pagi</span>
                                    <span class="font-bold text-onyx">07:00 &ndash; 11:00</span>
                                </div>
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Sesi Sore</span>
                                    <span class="font-bold text-onyx">13:00 &ndash; 16:00</span>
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
                            <h3 class="text-2xl font-display font-black text-onyx mb-6">Sabtu</h3>
                            
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10">
                                    <span class="text-onyx/80">Sesi Setengah Hari</span>
                                    <span class="font-bold text-onyx">08:00 &ndash; 12:00</span>
                                </div>
                                <div class="flex items-center justify-between pb-2 border-b border-onyx/10 text-sage">
                                    <span>Minggu / Libur</span>
                                    <span class="text-red-500 font-bold">Tutup</span>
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
@endsection
