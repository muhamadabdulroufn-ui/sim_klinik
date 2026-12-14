@extends('layouts.public')

@section('title', 'Letak Kami — Klinik Pratama UNUSA')

@section('content')
        <!-- ========================================================
             LETAK KAMI: LOKASI FASKES & PETA GOOGLE MAPS
             ======================================================== -->
        <section id="letak-kami" class="pt-32 sm:pt-36 pb-24 bg-bone text-onyx dark:bg-forest dark:text-bone relative overflow-hidden">
            <div class="max-w-[1240px] mx-auto px-4">

                <!-- Header -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 pb-6 border-b border-onyx/10 dark:border-fern/20">
                    <div>
                        <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
                            {{ __('Lokasi & Akses Faskes') }}
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx dark:text-white display-tight-sm">
                            {{ __('Letak Klinik') }} <span class="text-verdant dark:text-sprout">Pratama UNUSA</span>
                        </h2>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white dark:bg-[#1a2d1d] border border-onyx/10 dark:border-fern/25 text-xs font-bold text-onyx dark:text-sprout self-start md:self-end">
                        <span class="size-2 rounded-full bg-verdant dark:bg-sprout animate-pulse"></span>
                        <span>Wonokromo, Surabaya</span>
                    </div>
                </div>

                <!-- Grid Peta & Informasi Lokasi -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

                    <!-- Kolom Kiri: Peta Lokasi -->
                    <div class="lg:col-span-7 rounded-[28px] overflow-hidden border border-onyx/15 dark:border-fern/25 bg-white dark:bg-[#1a2d1d] shadow-lg min-h-[360px] sm:min-h-[430px] flex flex-col">
                        <iframe
                            title="Peta Lokasi Universitas Nahdlatul Ulama Surabaya - Kampus A"
                            src="https://maps.google.com/maps?q=Universitas+Nahdlatul+Ulama+Surabaya+-+Kampus+A&t=&z=16&ie=UTF8&iwloc=&output=embed"
                            class="w-full flex-1 min-h-[360px] border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>

                    <!-- Kolom Kanan: Detail Alamat & Kontak -->
                    <div class="lg:col-span-5 flex flex-col justify-between gap-6">
                        <div class="p-8 rounded-[28px] bg-white dark:bg-[#1a2d1d] border border-onyx/10 dark:border-fern/20 shadow-sm space-y-6">
                            <div>
                                <span class="inline-block px-3 py-1 rounded-full bg-sproutWash dark:bg-moss text-forest dark:text-sprout text-xs font-bold mb-3">
                                    Faskes BPJS 0217B166
                                </span>
                                <h3 class="text-2xl font-display font-black text-onyx dark:text-white">
                                    Universitas Nahdlatul Ulama Surabaya - Kampus A
                                </h3>
                                <p class="mt-2 text-sm text-onyx/80 dark:text-fern leading-relaxed">
                                    Jl. SMEA No. 57, Wonokromo, Kota Surabaya, Jawa Timur 60243
                                </p>
                            </div>

                            <div class="space-y-3 pt-4 border-t border-onyx/10 dark:border-fern/20 text-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sage dark:text-fern font-medium">Call Center</span>
                                    <span class="font-bold text-onyx dark:text-white">(031) 8291920</span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sage dark:text-fern font-medium">WhatsApp Layanan</span>
                                    <span class="font-bold text-onyx dark:text-white">0821-4119-0600</span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sage dark:text-fern font-medium">Aksesibilitas</span>
                                    <span class="font-bold text-verdant dark:text-sprout">Parkir Luas &amp; Ramah Kursi Roda</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-3">
                            <a
                                href="https://maps.google.com/?q=Universitas+Nahdlatul+Ulama+Surabaya+-+Kampus+A"
                                target="_blank"
                                rel="noopener"
                                class="py-3.5 px-5 rounded-2xl bg-sprout hover:bg-sprout/90 text-forest font-bold text-xs flex items-center justify-center gap-2 transition-transform hover:scale-[1.02] shadow-md"
                            >
                                <span>{{ __('Buka Google Maps') }}</span>
                            </a>
                            <a
                                href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20Pratama%20UNUSA,%20saya%20ingin%20bertanya%20arah%20lokasi%20klinik"
                                target="_blank"
                                rel="noopener"
                                class="py-3.5 px-5 rounded-2xl bg-white dark:bg-[#1a2d1d] border border-onyx/15 dark:border-fern/30 text-onyx dark:text-white font-bold text-xs flex items-center justify-center gap-2 transition hover:border-sprout"
                            >
                                <span>Tanya Arah via WA</span>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </section>
@endsection
