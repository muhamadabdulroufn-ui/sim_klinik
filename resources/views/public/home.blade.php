@extends('layouts.app')

@section('title', 'KLIK UNUSA — Klinik Pratama')

@section('content')
@php
    $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $hoursByDay = $openingHours->keyBy('day_of_week');
    $videoPath = $settings->get('hero_video_path');
    $videoUrl = $settings->get('hero_video_url');
    $videoSource = $videoPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($videoPath) : null;
    $youtubeId = null;
    $directVideoUrl = null;
    if ($videoUrl) {
        $host = parse_url($videoUrl, PHP_URL_HOST);
        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtube-nocookie.com'], true)) {
            parse_str((string) parse_url($videoUrl, PHP_URL_QUERY), $videoQuery);
            $youtubeId = $host === 'youtu.be'
                ? trim((string) parse_url($videoUrl, PHP_URL_PATH), '/')
                : ($videoQuery['v'] ?? (preg_match('~/(?:embed|shorts)/([A-Za-z0-9_-]{6,})~', (string) parse_url($videoUrl, PHP_URL_PATH), $match) ? $match[1] : null));
        } elseif (in_array(strtolower(pathinfo((string) parse_url($videoUrl, PHP_URL_PATH), PATHINFO_EXTENSION)), ['mp4', 'webm'], true)) {
            $directVideoUrl = $videoUrl;
        }
    }
    $hasVideo = $videoSource || $youtubeId || $directVideoUrl;
@endphp
<div x-data="clinicApp(@js(app()->getLocale()), @js($showEmergencyScreening), @js([__('Apakah Anda mengalami sesak napas berat atau sulit bernapas?'), __('Apakah ada nyeri dada hebat atau terasa seperti tertindih?'), __('Apakah terjadi kelemahan mendadak, wajah mencong, atau bicara pelo?'), __('Apakah terjadi perdarahan berat, pingsan, atau penurunan kesadaran?')]), @js(['emergencyTitle' => __('Segera cari pertolongan darurat'), 'clinicTitle' => __('Silakan hubungi KLIK Pratama UNUSA'), 'emergencyBody' => __('Jika kondisinya gawat atau memburuk, segera menuju IGD terdekat atau hubungi 119.'), 'clinicBody' => __('Berdasarkan jawaban Anda, Anda dapat menghubungi klinik untuk konsultasi atau membuat janji.')]))" @keydown.escape.window="screeningOpen = false; chatOpen = false; closeCalculator()" class="overflow-x-clip">
    <form data-locale-form method="POST" action="{{ route('locale.update') }}" class="hidden">@csrf<input type="hidden" name="locale" value="{{ app()->getLocale() }}"></form>
    <header :class="scrollY > 24 || {{ $hasVideo ? 'true' : 'false' }} ? 'border-white/70 bg-white/90 shadow-sm backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/90' : 'border-transparent bg-transparent'" class="fixed inset-x-0 top-0 z-40 border-b transition-all duration-300">
        <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="relative z-10 flex shrink-0 items-center gap-3">
                <span class="grid size-11 place-items-center rounded-2xl bg-[#0f8a7e] text-white shadow-lg shadow-[#0f8a7e]/20"><x-icon name="stethoscope" class="size-6" /></span>
                <span class="leading-tight"><strong class="block text-[15px] font-extrabold tracking-tight text-[#073f3d] dark:text-white">KLIK UNUSA</strong><small class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Klinik Pratama</small></span>
            </a>
            <nav class="hidden items-center gap-6 xl:flex">
                <a class="nav-link" href="#beranda">{{ __('Beranda') }}</a>
                <details class="group relative">
                    <summary class="nav-link flex cursor-pointer list-none items-center gap-1">{{ __('Tentang') }} <span class="transition-transform group-open:rotate-180" aria-hidden="true">⌄</span></summary>
                    <div class="absolute left-0 top-full z-50 mt-2 min-w-52 rounded-2xl border border-slate-100 bg-white p-2 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                        <a class="block rounded-xl px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-teal-50 hover:text-[#0f8a7e] dark:text-slate-300 dark:hover:bg-slate-800" href="#visi-misi">{{ __('Visi Misi') }}</a>
                        <a class="block rounded-xl px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-teal-50 hover:text-[#0f8a7e] dark:text-slate-300 dark:hover:bg-slate-800" href="#tujuan">{{ __('Tujuan') }}</a>
                        <a class="block rounded-xl px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-teal-50 hover:text-[#0f8a7e] dark:text-slate-300 dark:hover:bg-slate-800" href="#moto">{{ __('Moto') }}</a>
                        <a class="block rounded-xl px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-teal-50 hover:text-[#0f8a7e] dark:text-slate-300 dark:hover:bg-slate-800" href="#struktur-organisasi">{{ __('Struktur Organisasi') }}</a>
                    </div>
                </details>
                <a class="nav-link" href="#layanan">{{ __('Layanan') }}</a><a class="nav-link" href="#fasilitas">{{ __('Fasilitas') }}</a><a class="nav-link" href="#kalkulator">{{ __('Kalkulator') }}</a><a class="nav-link" href="#jam">{{ __('Jam Pelayanan') }}</a>
            </nav>
            <div class="hidden items-center gap-2 lg:flex">
                <button @click="toggleLocale()" class="rounded-xl px-2.5 py-2 text-xs font-extrabold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"><span :class="locale === 'id' ? 'text-[#0f8a7e]' : ''">ID</span><span class="mx-1 text-slate-300">/</span><span :class="locale === 'en' ? 'text-[#0f8a7e]' : ''">EN</span></button>
                <button @click="$store.theme.toggle()" class="rounded-xl p-2.5 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" aria-label="Ganti tema"><x-icon name="sun" class="hidden dark:block" /><x-icon name="moon" class="dark:hidden" /></button>
                <button @click="screeningOpen = true" class="inline-flex items-center gap-2 rounded-xl border border-red-200 px-3.5 py-2.5 text-sm font-bold text-red-600 transition hover:bg-red-50 dark:border-red-900/70 dark:hover:bg-red-950/40"><x-icon name="alert" class="size-4" /> Skrining Darurat</button>
                @auth
                    <a href="{{ auth()->user()->role === 'dokter' ? route('doctor.dashboard') : (auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard')) }}" class="rounded-xl bg-[#0f8a7e] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#0c756b]">Akun Saya</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-[#0f8a7e] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#0c756b]">Masuk / Daftar</a>
                @endauth
            </div>
            <button @click="mobileMenu = !mobileMenu" class="relative z-10 rounded-xl border border-slate-200 bg-white/75 p-2.5 text-[#073f3d] dark:border-slate-700 dark:bg-slate-900 dark:text-white xl:hidden" aria-label="Buka menu"><x-icon name="menu" x-show="!mobileMenu" /><x-icon name="x" x-show="mobileMenu" x-cloak /></button>
        </div>
        <nav x-show="mobileMenu" x-cloak x-transition class="absolute inset-x-0 top-full border-b border-slate-100 bg-white p-4 shadow-xl dark:border-slate-800 dark:bg-slate-950 xl:hidden">
            <div class="mx-auto grid max-w-7xl gap-1 sm:grid-cols-2">
                <a @click="mobileMenu = false" class="mobile-nav-link" href="#beranda"><x-icon name="home" /> Beranda</a>
                <details class="group">
                    <summary class="mobile-nav-link cursor-pointer list-none"><x-icon name="info" /> {{ __('Tentang') }} <span class="ml-auto transition-transform group-open:rotate-180" aria-hidden="true">⌄</span></summary>
                    <div class="ml-10 grid gap-1">
                        <a @click="mobileMenu = false; $el.closest('details').open = false" class="mobile-nav-link py-2.5 text-sm" href="#visi-misi">{{ __('Visi Misi') }}</a>
                        <a @click="mobileMenu = false; $el.closest('details').open = false" class="mobile-nav-link py-2.5 text-sm" href="#tujuan">{{ __('Tujuan') }}</a>
                        <a @click="mobileMenu = false; $el.closest('details').open = false" class="mobile-nav-link py-2.5 text-sm" href="#moto">{{ __('Moto') }}</a>
                        <a @click="mobileMenu = false; $el.closest('details').open = false" class="mobile-nav-link py-2.5 text-sm" href="#struktur-organisasi">{{ __('Struktur Organisasi') }}</a>
                    </div>
                </details>
                <a @click="mobileMenu = false" class="mobile-nav-link" href="#layanan"><x-icon name="heart-pulse" /> Layanan</a><a @click="mobileMenu = false" class="mobile-nav-link" href="#fasilitas"><x-icon name="building" /> Fasilitas</a><a @click="mobileMenu = false" class="mobile-nav-link" href="#kalkulator"><x-icon name="calculator" /> Kalkulator</a><a @click="mobileMenu = false" class="mobile-nav-link" href="#jam"><x-icon name="clock-3" /> Jam Pelayanan</a>
                <button @click="toggleLocale()" class="mobile-nav-link text-left"><x-icon name="info" /> Bahasa <span class="ml-auto font-extrabold text-[#0f8a7e]" x-text="locale.toUpperCase()"></span></button>
                <button @click="$store.theme.toggle()" class="mobile-nav-link text-left"><x-icon name="moon" /> Ganti tema</button>
                <button @click="screeningOpen = true; mobileMenu = false" class="mobile-nav-link text-left text-red-600"><x-icon name="alert" /> Skrining Darurat</button>
                @auth
                    <a class="mobile-nav-link" href="{{ auth()->user()->role === 'dokter' ? route('doctor.dashboard') : (auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard')) }}"><x-icon name="user" /> Akun Saya</a>
                @else
                    <a class="mobile-nav-link" href="{{ route('login') }}"><x-icon name="user" /> Masuk / Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section id="beranda" class="relative isolate min-h-[780px] overflow-hidden bg-[#f1f8f6] pt-28 dark:bg-slate-900 {{ $hasVideo ? 'text-white' : '' }}">
            @if ($videoSource || $directVideoUrl)
                <video class="absolute inset-0 -z-20 h-full w-full object-cover" autoplay muted loop playsinline aria-hidden="true"><source src="{{ $videoSource ?? $directVideoUrl }}" type="{{ str_ends_with(strtolower((string) ($videoSource ?? $directVideoUrl)), '.webm') ? 'video/webm' : 'video/mp4' }}"></video>
            @elseif ($youtubeId)
                <iframe class="pointer-events-none absolute inset-0 -z-20 h-full w-full scale-[1.35] object-cover" src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}&controls=0&modestbranding=1&rel=0" title="Video profil KLIK Pratama UNUSA" allow="autoplay; encrypted-media" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            @endif
            @if ($hasVideo)
                <div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(7,63,61,.98)_0%,rgba(7,63,61,.88)_40%,rgba(7,63,61,.45)_70%,rgba(7,63,61,.08)_100%)]"></div>
            @else
                <div class="absolute -right-32 -top-20 -z-10 size-[34rem] rounded-full bg-[#14a294]/10 blur-3xl"></div><div class="absolute -bottom-44 left-1/3 -z-10 size-[35rem] rounded-full bg-teal-200/25 blur-3xl"></div>
            @endif
            <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 pb-24 pt-14 sm:px-8 lg:grid-cols-[1.08fr_.92fr] lg:gap-4 lg:px-10 lg:pb-28 lg:pt-16">
                <div class="relative z-10 max-w-[650px]">
                    <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-[#0f8a7e]/15 bg-white/75 px-4 py-2 text-xs font-extrabold tracking-wide text-[#0f8a7e] shadow-sm dark:border-white/15 dark:bg-white/10 dark:text-teal-100"><span class="size-2 rounded-full bg-[#14a294]"></span> {{ __('KLINIK PRATAMA UNIVERSITAS NAHDLATUL ULAMA SURABAYA') }}</div>
                    <h1 class="max-w-[680px] text-[clamp(2.8rem,6vw,4.5rem)] font-extrabold leading-[1.02] tracking-[-.055em] {{ $hasVideo ? 'text-white' : 'text-[#073f3d] dark:text-white' }}">{{ $settings->get(app()->getLocale() === 'en' ? 'hero_title_en' : 'hero_title', __('Layanan kesehatan terpercaya, lebih dekat dengan Anda.')) }}</h1>
                    <p class="mt-6 max-w-xl text-base leading-8 {{ $hasVideo ? 'text-white/75' : 'text-slate-600 dark:text-slate-300' }}">{{ $settings->get(app()->getLocale() === 'en' ? 'hero_description_en' : 'hero_description', __('Temukan layanan kesehatan yang ramah, profesional, dan nyaman untuk Anda dan keluarga. Kami hadir untuk membantu Anda tetap sehat, setiap hari.')) }}</p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="#buat-janji" class="inline-flex items-center justify-center gap-2 rounded-2xl {{ $hasVideo ? 'bg-white text-[#0f8a7e]' : 'bg-[#0f8a7e] text-white shadow-xl shadow-[#0f8a7e]/20' }} px-6 py-4 font-extrabold transition hover:-translate-y-0.5"><x-icon name="calendar" class="size-5" /> {{ __('Buat Janji Sekarang') }} <x-icon name="arrow-right" class="size-4" /></a>
                        <button @click="chatOpen = true" class="inline-flex items-center justify-center gap-2 rounded-2xl border px-6 py-4 font-bold transition {{ $hasVideo ? 'border-white/40 text-white hover:bg-white/10' : 'border-[#0f8a7e]/20 bg-white/70 text-[#073f3d] hover:bg-white dark:border-white/20 dark:bg-slate-900/70 dark:text-white' }}"><x-icon name="message-circle" class="size-5" /> {{ __('Tanya Nusa AI') }}</button>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-sm font-semibold {{ $hasVideo ? 'text-white/80' : 'text-slate-600 dark:text-slate-300' }}">
                        <span class="inline-flex items-center gap-2"><x-icon name="circle-check" class="size-4 text-[#14a294]" /> Dokter kompeten</span><span class="inline-flex items-center gap-2"><x-icon name="circle-check" class="size-4 text-[#14a294]" /> Layanan ramah</span><span class="inline-flex items-center gap-2"><x-icon name="circle-check" class="size-4 text-[#14a294]" /> Fasilitas nyaman</span>
                    </div>
                </div>
                @unless ($hasVideo)
                    <div class="relative mx-auto w-full max-w-[490px] lg:ml-auto">
                        <div class="absolute -right-5 top-10 size-24 rounded-full border border-[#14a294]/20"></div><div class="absolute -bottom-6 -left-8 size-36 rounded-full bg-[#14a294]/10"></div>
                        <div class="relative h-[440px] overflow-hidden rounded-[2.5rem] bg-[#dceee9] shadow-2xl shadow-[#073f3d]/15 sm:h-[510px]">
                            <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1000&q=85" alt="Dokter KLIK Pratama UNUSA" class="h-full w-full object-cover object-center" loading="eager">
                            <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-[#073f3d]/40 to-transparent"></div>
                        </div>
                        <div class="absolute -left-4 top-12 flex items-center gap-3 rounded-2xl border border-white/70 bg-white/95 p-4 shadow-xl dark:border-slate-700 dark:bg-slate-900 sm:-left-12"><span class="grid size-11 place-items-center rounded-xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="shield-plus" /></span><span><strong class="block text-sm font-extrabold">{{ __('Terakreditasi') }}</strong><small class="text-xs text-slate-500 dark:text-slate-400">{{ __('Pelayanan terstandar') }}</small></span></div>
                        <div class="absolute -bottom-5 right-3 flex items-center gap-3 rounded-2xl border border-white/70 bg-white/95 p-4 shadow-xl dark:border-slate-700 dark:bg-slate-900 sm:-right-10"><span class="grid size-11 place-items-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950"><x-icon name="calendar" /></span><span><strong class="block text-sm font-extrabold">{{ __('Pendaftaran mudah') }}</strong><small class="text-xs text-slate-500 dark:text-slate-400">{{ __('Online dan langsung') }}</small></span></div>
                    </div>
                @endunless
            </div>
            <div class="mx-auto grid max-w-7xl grid-cols-2 gap-y-7 border-t border-slate-200/80 px-5 py-8 dark:border-white/10 sm:grid-cols-4 sm:px-8 lg:px-10">
                <div class="text-center"><strong class="block text-3xl font-extrabold tracking-tight {{ $hasVideo ? 'text-white' : 'text-[#073f3d] dark:text-white' }}">15+</strong><span class="mt-1 block text-sm {{ $hasVideo ? 'text-white/65' : 'text-slate-500 dark:text-slate-400' }}">{{ __('Tenaga medis') }}</span></div>
                <div class="text-center"><strong class="block text-3xl font-extrabold tracking-tight {{ $hasVideo ? 'text-white' : 'text-[#073f3d] dark:text-white' }}">20rb+</strong><span class="mt-1 block text-sm {{ $hasVideo ? 'text-white/65' : 'text-slate-500 dark:text-slate-400' }}">{{ __('Pasien dilayani') }}</span></div>
                <div class="text-center"><strong class="block text-3xl font-extrabold tracking-tight {{ $hasVideo ? 'text-white' : 'text-[#073f3d] dark:text-white' }}">6</strong><span class="mt-1 block text-sm {{ $hasVideo ? 'text-white/65' : 'text-slate-500 dark:text-slate-400' }}">{{ __('Hari per minggu') }}</span></div>
                <div class="text-center"><strong class="block text-3xl font-extrabold tracking-tight {{ $hasVideo ? 'text-white' : 'text-[#073f3d] dark:text-white' }}">4.9<span class="text-amber-400">★</span></strong><span class="mt-1 block text-sm {{ $hasVideo ? 'text-white/65' : 'text-slate-500 dark:text-slate-400' }}">{{ __('Kepuasan pasien') }}</span></div>
            </div>
        </section>

        <section id="tentang" class="scroll-mt-20 px-5 py-24 sm:px-8 lg:px-10">
            <div class="mx-auto grid max-w-7xl gap-14 lg:grid-cols-[.8fr_1.2fr] lg:items-center">
                <div><p class="section-kicker">{{ __('Tentang KLIK') }}</p><h2 class="section-title mt-3">{{ __('Merawat kesehatan, membangun harapan.') }}</h2><p class="mt-5 max-w-lg leading-8 text-slate-600 dark:text-slate-300">{{ __('KLIK Pratama UNUSA hadir sebagai mitra kesehatan keluarga dan sivitas akademika melalui layanan primer yang mudah dijangkau, terintegrasi, dan berorientasi pada pasien.') }}</p><div id="moto" class="mt-8 scroll-mt-24 rounded-[1.75rem] bg-[#073f3d] p-7 text-white shadow-xl shadow-[#073f3d]/10 sm:p-9"><span class="text-xs font-bold uppercase tracking-[.2em] text-teal-200">{{ __('Moto kami') }}</span><p class="mt-3 text-2xl font-extrabold leading-snug">“{{ $settings->get(app()->getLocale() === 'en' ? 'motto_en' : 'motto', __('Melayani dengan ilmu, merawat dengan hati.')) }}”</p></div></div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <article id="visi-misi" class="soft-card scroll-mt-24 p-7 sm:p-8"><span class="grid size-12 place-items-center rounded-2xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="scan-heart" class="size-6" /></span><h3 class="mt-5 text-xl font-extrabold">{{ __('Visi') }}</h3><p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">{{ $settings->get(app()->getLocale() === 'en' ? 'vision_en' : 'vision', __('Menjadi klinik pratama terpercaya yang memberikan pelayanan kesehatan berkualitas, profesional, dan berlandaskan nilai-nilai Islam.')) }}</p></article>
                    <article class="soft-card p-7 sm:p-8"><span class="grid size-12 place-items-center rounded-2xl bg-amber-50 text-amber-600 dark:bg-amber-950"><x-icon name="shield-plus" class="size-6" /></span><h3 class="mt-5 text-xl font-extrabold">{{ __('Misi') }}</h3><p class="mt-3 whitespace-pre-line leading-7 text-slate-600 dark:text-slate-300">{{ $settings->get(app()->getLocale() === 'en' ? 'mission_en' : 'mission', __("Memberikan pelayanan kesehatan yang aman dan bermutu.\nMengembangkan tenaga kesehatan yang kompeten dan empatik.\nMendorong edukasi serta perilaku hidup sehat.")) }}</p></article>
                    <div id="tujuan" class="scroll-mt-24 rounded-[1.75rem] bg-[#e8f5f1] p-7 dark:bg-teal-950/60 sm:col-span-2 sm:p-8"><div class="flex flex-col gap-5 sm:flex-row sm:items-center"><span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-white text-[#0f8a7e] shadow-sm dark:bg-slate-900"><x-icon name="heart-pulse" class="size-7" /></span><div><h3 class="text-xl font-extrabold">{{ __('Tujuan kami') }}</h3><p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $settings->get(app()->getLocale() === 'en' ? 'purpose_description_en' : 'purpose_description', __('Pelayanan yang tulus, mudah diakses, dan didukung tenaga kesehatan profesional.')) }}</p></div></div></div>
                </div>
            </div>
        </section>

        <section id="struktur-organisasi" class="scroll-mt-20 bg-[#f2f8f6] px-5 py-20 dark:bg-slate-900/60 sm:px-8 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <p class="section-kicker">{{ __('Tentang KLIK') }}</p>
                <h2 class="section-title mt-3 text-center">{{ __('Struktur Organisasi Klinik Pratama') }}</h2>
                <p class="mt-2 text-center font-semibold text-slate-500 dark:text-slate-400">{{ __('Universitas Nahdlatul Ulama Surabaya') }}</p>
                <div class="organization-chart mt-10 rounded-[1.75rem] border border-slate-200 bg-white px-4 py-8 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:px-8">
                    <x-organization-chart :nodes="$organizationChart" />
                </div>
            </div>
        </section>

        <section id="layanan" class="scroll-mt-20 bg-[#f2f8f6] px-5 py-24 dark:bg-slate-900/60 sm:px-8 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto max-w-2xl text-center"><p class="section-kicker">{{ __('Layanan kami') }}</p><h2 class="section-title mt-3">{{ __('Perawatan yang Anda butuhkan, dalam satu tempat.') }}</h2><p class="mt-4 leading-7 text-slate-600 dark:text-slate-300">{{ __('Dukungan kesehatan menyeluruh dari tenaga medis berpengalaman untuk Anda dan keluarga.') }}</p></div>
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($services as $index => $service)
                        <article class="soft-card group relative overflow-hidden p-7 transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:p-8"><div class="flex items-start justify-between"><span class="grid size-14 place-items-center rounded-2xl bg-teal-50 text-[#0f8a7e] transition group-hover:bg-[#0f8a7e] group-hover:text-white dark:bg-teal-950"><x-icon :name="$service->icon" class="size-6" /></span><span class="text-sm font-extrabold tracking-widest text-slate-300 dark:text-slate-700">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span></div><h3 class="mt-6 text-xl font-extrabold">{{ app()->getLocale() === 'en' ? ($service->title_en ?: $service->title) : $service->title }}</h3><p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">{{ app()->getLocale() === 'en' ? ($service->description_en ?: $service->description) : $service->description }}</p><a href="#buat-janji" class="mt-6 inline-flex items-center gap-2 text-sm font-extrabold text-[#0f8a7e]">{{ __('Pelajari lebih lanjut') }} <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" /></a></article>
                    @empty
                        <div class="soft-card p-8 text-center text-slate-500 sm:col-span-2 lg:col-span-3">{{ __('Daftar layanan sedang disiapkan.') }}</div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="fasilitas" class="scroll-mt-20 px-5 py-24 sm:px-8 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto max-w-2xl text-center"><p class="section-kicker">{{ __('Fasilitas klinik') }}</p><h2 class="section-title mt-3">{{ __('Lingkungan nyaman untuk perawatan terbaik.') }}</h2><p class="mt-5 leading-8 text-slate-600 dark:text-slate-300">{{ __('Kami menyiapkan fasilitas yang mendukung pengalaman berobat lebih tenang, bersih, dan mudah diakses.') }}</p></div>
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($facilities as $facility)
                        <article class="soft-card overflow-hidden">
                            @if ($facility->image_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($facility->image_path) }}" alt="{{ app()->getLocale() === 'en' ? ($facility->name_en ?: $facility->name) : $facility->name }}" loading="lazy" class="aspect-video w-full object-cover">
                            @else
                                <div class="grid aspect-video place-items-center bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="building" class="size-12" /></div>
                            @endif
                            <div class="p-5 text-center"><h3 class="font-extrabold">{{ app()->getLocale() === 'en' ? ($facility->name_en ?: $facility->name) : $facility->name }}</h3></div>
                        </article>
                    @empty
                        <p class="text-sm text-slate-500 sm:col-span-2 lg:col-span-3">{{ __('Informasi fasilitas sedang disiapkan.') }}</p>
                    @endforelse
                </div>
                <a href="#jam" class="mt-8 inline-flex items-center gap-2 font-extrabold text-[#0f8a7e]">{{ __('Lihat jam pelayanan') }} <x-icon name="arrow-right" class="size-4" /></a>
            </div>
        </section>

        <section id="kalkulator" class="scroll-mt-20 bg-[#f2f8f6] px-5 py-24 dark:bg-slate-900/60 sm:px-8 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"><div><p class="section-kicker">{{ __('Alat bantu kesehatan') }}</p><h2 class="section-title mt-3">{{ __('Kenali kesehatan Anda.') }}</h2><p class="mt-4 max-w-xl leading-7 text-slate-600 dark:text-slate-300">{{ __('Kalkulator sederhana untuk membantu memahami beberapa indikator kesehatan.') }}</p></div><p class="max-w-xs text-xs leading-5 text-slate-500 dark:text-slate-400">{{ __('Semua hasil bersifat edukatif dan tidak menggantikan diagnosis dokter.') }}</p></div>
                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="(calculator, index) in calculators" :key="calculator.id">
                        <button @click="openCalculator(calculator.id)" class="soft-card group flex min-h-[230px] flex-col items-start p-6 text-left transition hover:-translate-y-1 hover:shadow-xl sm:p-7">
                            <div class="flex w-full items-center justify-between"><span class="grid size-12 place-items-center rounded-2xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="calculator" class="size-5" /></span><span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 dark:bg-slate-800 dark:text-slate-300" x-text="calculator.category"></span></div>
                            <h3 class="mt-5 text-lg font-extrabold" x-text="calculator.title"></h3><p class="mt-2 flex-1 text-sm leading-6 text-slate-600 dark:text-slate-300" x-text="calculator.description"></p><span class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold text-[#0f8a7e]">Mulai hitung <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" /></span>
                        </button>
                    </template>
                </div>
            </div>
        </section>

        <section id="jam" class="scroll-mt-20 px-5 py-24 sm:px-8 lg:px-10">
            <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[1fr_.85fr] lg:items-center">
                <div><p class="section-kicker">Kunjungi kami</p><h2 class="section-title mt-3">Kami siap membantu <span class="text-[#0f8a7e]">Anda tetap sehat.</span></h2><p class="mt-5 max-w-lg leading-8 text-slate-600 dark:text-slate-300">Datang langsung atau buat janji terlebih dahulu untuk pengalaman layanan yang lebih mudah.</p><div class="mt-7 flex flex-wrap gap-3"><a href="#buat-janji" class="rounded-2xl bg-[#0f8a7e] px-6 py-3.5 font-extrabold text-white shadow-lg shadow-[#0f8a7e]/20">Buat janji</a><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->get('phone', '+62318472800')) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-6 py-3.5 font-extrabold dark:border-slate-700"><x-icon name="phone" class="size-4 text-[#0f8a7e]" /> Hubungi klinik</a></div></div>
                <div class="rounded-[2rem] bg-[#073f3d] p-7 text-white shadow-2xl shadow-[#073f3d]/15 sm:p-9"><div class="flex items-start justify-between"><div><span class="text-xs font-bold uppercase tracking-[.18em] text-teal-200">Jam pelayanan</span><h3 class="mt-2 text-2xl font-extrabold">Waktu untuk kesehatan Anda.</h3></div><span class="grid size-12 place-items-center rounded-2xl bg-white/10 text-teal-200"><x-icon name="clock-3" class="size-6" /></span></div><div class="mt-7 divide-y divide-white/10">
                    @php $dayNamesEnglish = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']; @endphp
                    @foreach ($dayNames as $dayIndex => $dayName)
                        @php $hour = $hoursByDay->get($dayIndex); @endphp
                        <div class="flex items-center justify-between gap-4 py-4"><span class="font-bold {{ $dayIndex === now()->dayOfWeek ? 'text-teal-200' : 'text-white/80' }}">{{ app()->getLocale() === 'en' ? $dayNamesEnglish[$dayIndex] : $dayName }}</span><span class="text-sm {{ $hour?->is_closed ? 'text-white/45' : 'font-semibold text-white' }}">{{ $hour?->is_closed ? __('Tutup') : ($hour ? substr($hour->opens_at, 0, 5).'–'.substr($hour->closes_at, 0, 5) : '08.00–20.00') }}</span></div>
                    @endforeach
                </div><p class="mt-5 flex items-center gap-2 text-sm text-white/65"><x-icon name="phone" class="size-4 text-teal-200" /> {{ $settings->get('phone', '+62 31 8472 800') }}</p></div>
            </div>
        </section>

        <section id="buat-janji" class="px-5 pb-24 sm:px-8 lg:px-10">
            <div class="mx-auto max-w-7xl rounded-[2rem] bg-gradient-to-br from-[#0f8a7e] to-[#073f3d] px-7 py-10 text-white shadow-xl sm:px-12 sm:py-14"><div class="flex flex-col gap-7 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-100">Mulai hari ini</p><h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Kesehatan Anda prioritas kami.</h2><p class="mt-3 max-w-xl leading-7 text-white/75">Daftar atau masuk untuk membuat antrean dan mengelola kunjungan Anda.</p></div><a href="{{ auth()->check() ? (auth()->user()->role === 'member' ? route('member.dashboard') : route('login')) : route('register') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-white px-6 py-4 font-extrabold text-[#0f8a7e] shadow-lg transition hover:-translate-y-0.5">Buat janji sekarang <x-icon name="arrow-right" class="size-4" /></a></div></div>
        </section>
    </main>

    <footer class="bg-[#073f3d] px-5 pb-28 pt-14 text-white sm:px-8 sm:pb-12 lg:px-10">
        <div class="mx-auto grid max-w-7xl gap-10 sm:grid-cols-2 lg:grid-cols-[1.3fr_.7fr_1fr]">
            <div><a href="{{ route('home') }}" class="flex items-center gap-3"><span class="grid size-11 place-items-center rounded-2xl bg-white/10 text-teal-200"><x-icon name="heart-pulse" class="size-6" /></span><span><strong class="block text-lg font-extrabold">KLIK UNUSA</strong><small class="text-white/60">Klinik Pratama</small></span></a><p class="mt-5 max-w-sm text-sm leading-7 text-white/60">Melayani dengan ilmu, merawat dengan hati. Mitra kesehatan Anda dan keluarga.</p></div>
            <div><h3 class="font-extrabold">Tautan cepat</h3><ul class="mt-4 grid gap-3 text-sm text-white/65"><li><a class="hover:text-white" href="#tentang">Tentang kami</a></li><li><a class="hover:text-white" href="#layanan">Layanan</a></li><li><a class="hover:text-white" href="#fasilitas">Fasilitas</a></li><li><a class="hover:text-white" href="#jam">Jam pelayanan</a></li><li><a class="hover:text-white" href="#kalkulator">Kalkulator kesehatan</a></li></ul></div>
            <div><h3 class="font-extrabold">Hubungi kami</h3><p class="mt-4 text-sm leading-7 text-white/65">KLIK Pratama UNUSA<br>Universitas Nahdlatul Ulama Surabaya</p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->get('phone', '+62318472800')) }}" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-teal-200"><x-icon name="phone" class="size-4" /> {{ $settings->get('phone', '+62 31 8472 800') }}</a><button @click="chatOpen = true" class="mt-5 flex items-center gap-2 rounded-xl border border-white/15 px-4 py-2.5 text-sm font-bold hover:bg-white/10"><x-icon name="message-circle" class="size-4" /> Chat dengan Nusa</button></div>
        </div>
        <div class="mx-auto mt-12 max-w-7xl border-t border-white/10 pt-6 text-xs text-white/45">© {{ now()->year }} KLIK Pratama UNUSA. Seluruh hak cipta dilindungi.</div>
    </footer>

    <button @click="chatOpen = !chatOpen" class="fixed bottom-6 right-6 z-40 hidden size-14 place-items-center rounded-full bg-[#0f8a7e] text-white shadow-xl shadow-[#073f3d]/25 transition hover:scale-105 sm:grid" aria-label="Buka chat Nusa"><x-icon name="message-circle" class="size-6" /></button>
    <section x-show="chatOpen" x-cloak x-transition class="fixed inset-x-3 bottom-24 z-50 flex h-[min(620px,calc(100dvh-8rem))] flex-col overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900 sm:inset-auto sm:bottom-24 sm:right-6 sm:w-[390px]">
        <header class="flex items-center justify-between bg-[#073f3d] px-5 py-4 text-white"><div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-white/10 text-teal-200"><x-icon name="message-circle" /></span><div><strong class="block">Nusa</strong><small class="text-xs text-white/60">Asisten KLIK UNUSA</small></div></div><button @click="chatOpen = false" aria-label="Tutup chat"><x-icon name="x" /></button></header>
        <div x-ref="chatList" class="flex-1 space-y-3 overflow-y-auto bg-[#f5faf8] p-4 dark:bg-slate-950"><div class="max-w-[88%] rounded-2xl rounded-tl-md bg-white p-3.5 text-sm leading-6 shadow-sm dark:bg-slate-800">Halo, saya Nusa. Saya bisa membantu informasi layanan, jam klinik, pendaftaran, dan BPJS. Untuk kondisi darurat, segera ke IGD.</div><template x-for="(item, index) in chatMessages" :key="index"><div :class="item.role === 'user' ? 'ml-auto bg-[#0f8a7e] text-white' : 'bg-white text-slate-700 dark:bg-slate-800 dark:text-slate-100'" class="max-w-[88%] whitespace-pre-line rounded-2xl p-3.5 text-sm leading-6 shadow-sm" x-text="item.content"></div></template><p x-show="chatBusy" class="text-xs text-slate-500">Nusa sedang menyiapkan jawaban…</p></div>
        <form @submit.prevent="sendChat()" class="flex gap-2 border-t border-slate-100 p-3 dark:border-slate-800"><input x-model="chatInput" type="text" maxlength="2000" placeholder="Tulis pertanyaan..." class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm outline-none focus:border-[#0f8a7e] dark:border-slate-700 dark:bg-slate-950"><button :disabled="chatBusy || !chatInput.trim()" class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#0f8a7e] text-white disabled:opacity-50" aria-label="Kirim pesan"><x-icon name="arrow-right" /></button></form>
    </section>

    <nav class="fixed inset-x-3 bottom-3 z-40 grid h-[68px] grid-cols-5 items-center rounded-[1.5rem] border border-slate-200/80 bg-white/95 px-2 shadow-[0_12px_45px_rgba(7,63,61,.18)] backdrop-blur-xl dark:border-slate-700 dark:bg-slate-900/95 sm:hidden">
        <a href="#beranda" class="mobile-tab"><x-icon name="home" class="size-5" /><span>Beranda</span></a><a href="#layanan" class="mobile-tab"><x-icon name="heart-pulse" class="size-5" /><span>Layanan</span></a>
        <button @click="screeningOpen = true" class="relative -mt-7 mx-auto grid size-[58px] place-items-center rounded-full border-4 border-[#fbfdfc] bg-red-600 text-white shadow-lg shadow-red-600/30 dark:border-slate-950" aria-label="Skrining darurat"><x-icon name="alert" class="size-6" /><span class="absolute -bottom-4 whitespace-nowrap text-[9px] font-extrabold text-red-600">DARURAT</span></button>
        <button @click="chatOpen = true" class="mobile-tab"><x-icon name="message-circle" class="size-5" /><span>Nusa</span></button>
        @auth
            <a href="{{ auth()->user()->role === 'dokter' ? route('doctor.dashboard') : (auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard')) }}" class="mobile-tab"><x-icon name="user" class="size-5" /><span>Akun</span></a>
        @else
            <a href="{{ route('login') }}" class="mobile-tab"><x-icon name="user" class="size-5" /><span>Akun</span></a>
        @endauth
    </nav>

    <div x-show="screeningOpen" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-end justify-center bg-slate-950/60 p-0 backdrop-blur-sm sm:items-center sm:p-5" role="dialog" aria-modal="true" aria-labelledby="screening-title">
        <section class="max-h-[92dvh] w-full max-w-xl overflow-y-auto rounded-t-[2rem] bg-white p-6 shadow-2xl dark:bg-slate-900 sm:rounded-[2rem] sm:p-8">
            <div class="flex items-start justify-between gap-5"><div><span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-extrabold text-red-600 dark:bg-red-950/50"><x-icon name="alert" class="size-4" /> {{ __('Skrining cepat') }}</span><h2 id="screening-title" class="mt-4 text-2xl font-extrabold tracking-tight">{{ __('Apakah Anda mengalami kondisi darurat?') }}</h2><p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ __('Jawab empat pertanyaan berikut untuk mendapatkan arahan awal.') }}</p></div><button @click="screeningOpen = false" class="rounded-xl p-2 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Tutup"><x-icon name="x" /></button></div>
            <div class="mt-6 space-y-3"><template x-for="(question, index) in screeningQuestions" :key="index"><div class="rounded-2xl border border-slate-100 p-4 dark:border-slate-800"><p class="text-sm font-bold leading-6" x-text="`${index + 1}. ${question}`"></p><div class="mt-3 flex gap-2"><button @click="screeningAnswers[index] = 'yes'" :class="screeningAnswers[index] === 'yes' ? 'border-red-600 bg-red-50 text-red-700 dark:bg-red-950/50' : 'border-slate-200 dark:border-slate-700'" class="rounded-xl border px-5 py-2 text-sm font-bold">{{ __('Ya') }}</button><button @click="screeningAnswers[index] = 'no'" :class="screeningAnswers[index] === 'no' ? 'border-[#0f8a7e] bg-teal-50 text-[#0f8a7e] dark:bg-teal-950/40' : 'border-slate-200 dark:border-slate-700'" class="rounded-xl border px-5 py-2 text-sm font-bold">{{ __('Tidak') }}</button></div></div></template></div>
            <div x-show="screeningComplete" x-cloak class="mt-5 rounded-2xl p-5" :class="emergencyDetected ? 'bg-red-50 text-red-900 dark:bg-red-950/45 dark:text-red-100' : 'bg-teal-50 text-teal-950 dark:bg-teal-950/45 dark:text-teal-100'"><p class="font-extrabold" x-text="emergencyDetected ? screeningMessages.emergencyTitle : screeningMessages.clinicTitle"></p><p class="mt-2 text-sm leading-6" x-text="emergencyDetected ? screeningMessages.emergencyBody : screeningMessages.clinicBody"></p><a x-show="emergencyDetected" href="tel:119" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-3 font-extrabold text-white"><x-icon name="phone" class="size-4" /> Telepon 119</a><a x-show="!emergencyDetected" href="#jam" @click="screeningOpen = false" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#0f8a7e] px-4 py-3 font-extrabold text-white"><x-icon name="clock-3" class="size-4" /> Lihat jam klinik</a></div>
            <div class="mt-5 flex items-center justify-between"><button @click="screeningAnswers = [null, null, null, null]" class="text-sm font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white">{{ __('Ulangi skrining') }}</button><button @click="screeningOpen = false" class="rounded-xl px-5 py-3 text-sm font-extrabold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('Lewati') }}</button></div>
        </section>
    </div>

    <div x-show="calculatorOpen" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-end justify-center bg-slate-950/60 p-0 backdrop-blur-sm sm:items-center sm:p-5" role="dialog" aria-modal="true" aria-labelledby="calculator-title">
        <section class="max-h-[92dvh] w-full max-w-2xl overflow-y-auto rounded-t-[2rem] bg-white p-6 shadow-2xl dark:bg-slate-900 sm:rounded-[2rem] sm:p-9">
            <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-extrabold uppercase tracking-[.17em] text-[#0f8a7e]" x-text="selectedCalculator?.category"></p><h2 id="calculator-title" class="mt-2 text-2xl font-extrabold" x-text="selectedCalculator?.title"></h2><p class="mt-2 text-sm text-slate-500 dark:text-slate-400" x-text="selectedCalculator?.description"></p></div><button @click="closeCalculator()" class="rounded-xl p-2 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Tutup"><x-icon name="x" /></button></div>
            <form @submit.prevent="calculate()" class="mt-6 grid gap-4 sm:grid-cols-2">
                <template x-for="field in calculatorFields" :key="field.key">
                    <label class="block" :class="field.type === 'rating' ? 'sm:col-span-2' : ''">
                        <span class="form-label" x-text="field.type === 'rating' ? actQuestions[Number(field.key.slice(-1)) - 1] : field.label"></span>
                        <template x-if="field.type === 'select'"><select x-model="calc[field.key]" class="form-input"><template x-for="option in field.options" :key="option[0]"><option :value="option[0]" x-text="option[1]"></option></template></select></template>
                        <template x-if="field.type === 'number' || field.type === 'date'"><input :type="field.type" x-model="calc[field.key]" :min="field.min" :max="field.max" :step="field.step || 1" required class="form-input"></template>
                        <template x-if="field.type === 'boolean'"><select x-model="calc[field.key]" class="form-input"><option :value="false">Tidak</option><option :value="true">Ya</option></select></template>
                        <template x-if="field.type === 'rating'"><select x-model.number="calc[field.key]" required class="form-input"><option value="">Pilih skor</option><template x-for="score in [1,2,3,4,5]" :key="score"><option :value="score" x-text="`${score} — ${score === 1 ? 'Tidak pernah / sangat buruk' : score === 5 ? 'Selalu / sangat baik' : 'Kadang-kadang'}`"></option></template></select></template>
                    </label>
                </template>
                <button class="sm:col-span-2 rounded-2xl bg-[#0f8a7e] px-5 py-3.5 font-extrabold text-white shadow-lg shadow-[#0f8a7e]/15 hover:bg-[#0c756b]">Hitung hasil</button>
            </form>
            <div x-show="calculatorResult" x-cloak class="mt-5 rounded-2xl border p-5" :class="calculatorResult?.level === 'green' ? 'border-emerald-200 bg-emerald-50 text-emerald-950 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-100' : calculatorResult?.level === 'yellow' ? 'border-amber-200 bg-amber-50 text-amber-950 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-100' : 'border-red-200 bg-red-50 text-red-950 dark:border-red-900 dark:bg-red-950/40 dark:text-red-100'"><h3 class="font-extrabold" x-text="calculatorResult?.title"></h3><p class="mt-2 text-sm leading-6" x-text="calculatorResult?.detail"></p></div>
            <p class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-500 dark:bg-slate-800 dark:text-slate-400">Informasi kalkulator untuk edukasi. Hasil dapat berbeda dari penilaian klinis. Konsultasikan hasil dan keluhan Anda dengan dokter; jangan menunda pertolongan darurat.</p>
        </section>
    </div>
</div>
@endsection
