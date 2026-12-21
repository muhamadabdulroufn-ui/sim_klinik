@extends('layouts.public')

@section('title', 'Video Profil — Klinik Pratama UNUSA')

@section('content')
@php
    $videos = [
        [
            'tag' => '01 · Fasilitas Medis',
            'title' => 'Profil & Fasilitas Klinik Pratama UNUSA',
            'desc' => 'Mengenal ruang layanan, fasilitas medis terstandar, dan kenyamanan pelayanan di Klinik Pratama UNUSA.',
            'url' => 'https://www.youtube.com/watch?v=6i0NBWCYFjI',
            'thumb' => 'https://img.youtube.com/vi/6i0NBWCYFjI/hqdefault.jpg',
        ],
        [
            'tag' => '02 · Pelayanan Faskes',
            'title' => 'Pelayanan Kesehatan & Pengabdian Medis',
            'desc' => 'Dokumentasi layanan pemeriksaan dokter, edukasi kesehatan, dan pengabdian medis bagi sivitas dan masyarakat.',
            'url' => 'https://www.youtube.com/watch?v=_WqTZAoy3fI',
            'thumb' => 'https://img.youtube.com/vi/_WqTZAoy3fI/hqdefault.jpg',
        ],
        [
            'tag' => '03 · Kampus UNUSA',
            'title' => 'Profil Sivitas & Lingkungan Kampus UNUSA',
            'desc' => 'Gambaran lingkungan Kampus A UNUSA yang terintegrasi dengan layanan kesehatan primer faskes.',
            'url' => 'https://www.youtube.com/watch?v=3dwJF5BKYyw',
            'thumb' => 'https://img.youtube.com/vi/3dwJF5BKYyw/hqdefault.jpg',
        ],
        [
            'tag' => '04 · Inovasi Klinik',
            'title' => 'Kiprah & Inovasi Kesehatan UNUSA',
            'desc' => 'Inovasi layanan digital, rekam medis terintegrasi, dan komitmen mutu Klinik Pratama UNUSA.',
            'url' => 'https://www.youtube.com/watch?v=eJ3TG0eoRRE',
            'thumb' => 'https://img.youtube.com/vi/eJ3TG0eoRRE/hqdefault.jpg',
        ],
    ];
@endphp

        <!-- ========================================================
             SEKSI 3: VIDEO PROFIL UNUSA — HORIZONTAL CAROUSEL
             ======================================================== -->
        <section id="video" class="pt-32 sm:pt-36 pb-24 bg-bone text-onyx dark:bg-forest dark:text-bone relative overflow-hidden">

            <div class="w-full max-w-[1680px] mx-auto px-2 sm:px-3">

                <div class="relative w-full overflow-hidden rounded-[3rem] sm:rounded-[4rem] bg-transparent p-6 sm:p-10 lg:p-12">

                    <!-- Header Video Profil -->
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 pb-6 border-b border-onyx/10 dark:border-fern/20">
                        <div>
                            <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
                                {{ __('Dokumentasi Klinik Pratama UNUSA') }}
                            </span>
                            <h2 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx dark:text-white display-tight-sm">
                                {{ __('Video Profil') }} <br class="hidden sm:inline" />
                                <span class="text-verdant dark:text-sprout">{{ __('Layanan & Aktivitas') }}</span>
                            </h2>
                        </div>

                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-50 dark:bg-moss/70 border border-emerald-200 dark:border-fern/30 text-xs font-mono font-bold text-[#0A4D2E] dark:text-sprout self-start md:self-end">
                            <span class="size-2 rounded-full bg-verdant dark:bg-sprout animate-pulse"></span>
                            <span>{{ __('4 Video Dokumentasi') }}</span>
                        </div>
                    </div>

                    <!-- HORIZONTAL CAROUSEL (FULL WIDTH WITH EDGE FEATHERING MASK & LEFT/RIGHT BUTTONS) -->
                    <div id="videoCarouselContainer" class="hidden md:block relative overflow-hidden py-6 select-none w-full" style="height: 570px; -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.85) 6%, black 12%, black 88%, rgba(0,0,0,0.85) 94%, transparent 100%); mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.85) 6%, black 12%, black 88%, rgba(0,0,0,0.85) 94%, transparent 100%);">

                        <!-- Soft Edge Vignette Gradient Overlays -->
                        <div class="pointer-events-none absolute left-0 top-0 bottom-0 w-20 sm:w-32 bg-gradient-to-r from-bone via-bone/60 dark:from-forest dark:via-forest/60 to-transparent z-40"></div>
                        <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-20 sm:w-32 bg-gradient-to-l from-bone via-bone/60 dark:from-forest dark:via-forest/60 to-transparent z-40"></div>

                        <!-- Tombol Geser Kiri -->
                        <button
                            type="button"
                            id="videoPrevBtn"
                            aria-label="Video Sebelumnya"
                            class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-50 size-12 sm:size-14 rounded-full bg-white/95 dark:bg-[#1a2d1d]/95 text-forest dark:text-white border border-onyx/15 dark:border-sprout/40 shadow-[0_10px_30px_rgba(0,0,0,0.28)] backdrop-blur-md flex items-center justify-center hover:bg-sprout hover:text-forest hover:border-sprout hover:scale-110 active:scale-95 transition-all cursor-pointer"
                        >
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Tombol Geser Kanan -->
                        <button
                            type="button"
                            id="videoNextBtn"
                            aria-label="Video Berikutnya"
                            class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-50 size-12 sm:size-14 rounded-full bg-white/95 dark:bg-[#1a2d1d]/95 text-forest dark:text-white border border-onyx/15 dark:border-sprout/40 shadow-[0_10px_30px_rgba(0,0,0,0.28)] backdrop-blur-md flex items-center justify-center hover:bg-sprout hover:text-forest hover:border-sprout hover:scale-110 active:scale-95 transition-all cursor-pointer"
                        >
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>

                        @foreach ($videos as $idx => $video)
                            <div class="video-slide-card absolute block text-white group cursor-pointer solar-card-transition" data-index="{{ $idx }}" style="width: 390px; height: 520px; left: 50%; top: 15px; margin-left: -195px;">
                                <div class="relative w-full h-full rounded-[44px] overflow-hidden p-8 border border-white/30 shadow-[0_25px_50px_rgba(0,0,0,0.6)] transition-transform duration-500 group-hover:scale-[1.02]">
                                    <img src="{{ $video['thumb'] }}" alt="{{ $video['title'] }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A4D2E]/95 via-[#0F7B45]/45 to-black/25 pointer-events-none"></div>

                                    <div class="relative z-10 flex items-start justify-between gap-2">
                                        <span class="inline-block rounded-full bg-black/45 backdrop-blur-md px-4 py-1.5 text-[11px] font-black uppercase tracking-wider text-sprout border border-white/25 shadow-md">
                                            {{ $video['tag'] }}
                                        </span>
                                    </div>

                                    <!-- Play Button -->
                                    <div class="absolute inset-0 flex items-center justify-center z-20">
                                        <a href="{{ $video['url'] }}" target="_blank" rel="noopener" onclick="event.stopPropagation()" aria-label="Putar {{ $video['title'] }}" class="size-18 rounded-full bg-sprout text-forest flex items-center justify-center shadow-[0_0_45px_rgba(104,239,63,0.55)] hover:scale-110 active:scale-95 transition-all duration-300 font-bold text-lg">
                                            ▶
                                        </a>
                                    </div>

                                    <div class="absolute bottom-8 left-7 right-7 z-10">
                                        <h3 class="text-xl sm:text-2xl font-black leading-snug tracking-tight text-white mb-2">{{ $video['title'] }}</h3>
                                        <p class="text-xs leading-relaxed text-white/90 font-medium line-clamp-3 border-t border-white/25 pt-2.5">
                                            {{ $video['desc'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- PAGINATION DOTS (4 VIDEO) -->
                    <div id="videoDots" class="hidden md:flex mt-4 items-center justify-center gap-2">
                        <!-- Populated via JS -->
                    </div>

                    <!-- Tampilan Mobile Fallback -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:hidden mt-4">
                        @foreach ($videos as $video)
                            <a href="{{ $video['url'] }}" target="_blank" rel="noopener" class="video-slide-card relative rounded-3xl p-6 text-white shadow-xl overflow-hidden min-h-[260px] flex flex-col justify-between group">
                                <img src="{{ $video['thumb'] }}" alt="{{ $video['title'] }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#06301d] via-[#0A4D2E]/80 to-black/25"></div>
                                <div class="relative z-10 flex items-center justify-between">
                                    <span class="inline-block rounded-full bg-moss border border-sprout/40 px-3 py-1 text-[10px] font-bold text-sprout">{{ $video['tag'] }}</span>
                                    <span class="size-10 rounded-full bg-sprout text-forest flex items-center justify-center font-bold text-xs shadow-md">▶</span>
                                </div>
                                <div class="relative z-10 mt-10">
                                    <h3 class="text-lg font-bold mb-1 text-white">{{ $video['title'] }}</h3>
                                    <p class="text-xs text-fern line-clamp-2">{{ $video['desc'] }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>

                </div>

            </div>
        </section>
@endsection

@push('scripts')
    <script>
        // ------------------------------------------------------------------
        // HORIZONTAL VIDEO CAROUSEL (REFERENSI HALAMAN FASILITAS)
        // ------------------------------------------------------------------
        let activeVideoIdx = 0;
        const videoSlideCards = document.querySelectorAll('.video-slide-card[data-index]');
        const totalVideoCards = videoSlideCards.length;
        const videoDotsContainer = document.getElementById('videoDots');
        let videoAutoTimer = null;

        const videoSlidePositions = {
            '0':  { x: 0,    y: 0, opacity: 1,    scale: 1,    z: 40 },
            '-1': { x: -415, y: 0, opacity: 0.92, scale: 0.95, z: 30 },
            '1':  { x: 415,  y: 0, opacity: 0.92, scale: 0.95, z: 30 },
        };

        function renderVideoCarousel(direction = 1) {
            if (!totalVideoCards) return;

            videoSlideCards.forEach((card, idx) => {
                let offset = (idx - activeVideoIdx + totalVideoCards) % totalVideoCards;
                if (offset > totalVideoCards / 2) offset -= totalVideoCards;

                // For 4 cards, keep offset=2 (or -2) offscreen in the exit direction
                const prevOffset = card.dataset.prevOffset !== undefined ? Number(card.dataset.prevOffset) : offset;
                const isOutside = Math.abs(offset) > 1;
                const exitX = direction >= 0 ? -830 : 830;
                const entryX = direction >= 0 ? 830 : -830;

                const pos = videoSlidePositions[String(offset)] || {
                    x: exitX,
                    y: 0,
                    opacity: 0,
                    scale: 0.88,
                    z: 0
                };

                // If card wrapped around from offscreen/opposite side into visible slot, snap invisibly to entry edge first
                const wrapped = Math.abs(offset - prevOffset) > 1 || (Math.abs(prevOffset) > 1 && Math.abs(offset) === 1 && ((direction >= 0 && offset === 1) || (direction < 0 && offset === -1)));
                if (wrapped) {
                    card.style.transition = 'none';
                    card.style.opacity = '0';
                    card.style.zIndex = '0';
                    card.style.transform = `translate3d(${entryX}px, 0, 0) scale(0.88)`;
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

            if (videoDotsContainer) {
                videoDotsContainer.innerHTML = '';
                for (let i = 0; i < totalVideoCards; i++) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('aria-label', `Video ${i + 1}`);
                    dot.className = `h-2 rounded-full transition-all duration-300 cursor-pointer border-0 ${
                        activeVideoIdx === i ? 'w-8 bg-sprout shadow-sm' : 'w-2 bg-fern/40 hover:bg-fern/70'
                    }`;
                    dot.onclick = () => {
                        activeVideoIdx = i;
                        renderVideoCarousel();
                    };
                    videoDotsContainer.appendChild(dot);
                }
            }
        }

        videoSlideCards.forEach((card, idx) => {
            card.addEventListener('click', () => {
                activeVideoIdx = idx;
                renderVideoCarousel();
            });
        });

        const videoPrev = document.getElementById('videoPrevBtn');
        const videoNext = document.getElementById('videoNextBtn');

        if (videoPrev) {
            videoPrev.addEventListener('click', () => {
                activeVideoIdx = (activeVideoIdx - 1 + totalVideoCards) % totalVideoCards;
                renderVideoCarousel(-1);
            });
        }
        if (videoNext) {
            videoNext.addEventListener('click', () => {
                activeVideoIdx = (activeVideoIdx + 1) % totalVideoCards;
                renderVideoCarousel(1);
            });
        }

        const videoContainer = document.getElementById('videoCarouselContainer');
        function startVideoTimer() {
            videoAutoTimer = setInterval(() => {
                activeVideoIdx = (activeVideoIdx + 1) % totalVideoCards;
                renderVideoCarousel(1);
            }, 3600);
        }
        if (videoContainer) {
            startVideoTimer();
            videoContainer.addEventListener('mouseenter', () => clearInterval(videoAutoTimer));
            videoContainer.addEventListener('mouseleave', () => startVideoTimer());
        }
        renderVideoCarousel();
    </script>
@endpush
