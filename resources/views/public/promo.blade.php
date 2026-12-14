@extends('layouts.public')

@section('title', 'Promo & Layanan Unggulan — Klinik Pratama UNUSA')

@section('content')
        <!-- ========================================================
             SEKSI 1 [DARK]: KONTEN PROMO (HERO 3D CAROUSEL PERSPECTIVE SLIDER)
             ======================================================== -->
        <section id="promo" class="relative w-full overflow-hidden pt-28 sm:pt-36 pb-24 bg-bone text-onyx dark:bg-forest dark:text-bone">

            <div class="relative z-10 max-w-[1240px] mx-auto px-4">
                
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-fern/30 bg-forest/80 text-xs text-bone/90 mb-5 backdrop-blur-md shadow-lg">
                        <span class="size-2 rounded-full bg-sprout animate-pulse"></span>
                        <span>{{ __('Program Unggulan Faskes Tingkat Pertama') }}</span>
                        <span class="text-sprout font-serif italic text-sm">{{ __('Resmi Sivitas UNUSA') }}</span>
                    </div>
                    
                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-display font-black text-white display-tight tracking-tight drop-shadow-md">
                        {{ __('Kesehatan Paripurna') }} <br>
                        <span class="text-sprout">{{ __('Sivitas & Masyarakat') }}</span>
                    </h1>
                </div>

                <!-- 3D CAROUSEL PREVIEW (REFERENCE LAYOUT & ANIMATION) -->
                <div class="promo-3d-wrapper">
                    <div class="promo-cards-track" id="promoCardsTrack">
                        
                        <!-- Promo Card 0: Skrining Lab (Center data-pos="0") -->
                        <div class="promo-3d-card" data-pos="0" data-link="https://wa.me/6282141190600?text=Halo%20Admin,%20saya%20ingin%20ambil%20Paket%20Skrining%20Lab">
                            <div class="promo-card-img-wrap">
                                <img src="{{ asset('images/promos/promo-screening.jpg') }}" alt="Skrining GDA &amp; Asam Urat" loading="lazy">
                                <div class="promo-card-info">
                                    <span class="promo-card-tag">INSTAN 5 MENIT</span>
                                    <h3 class="promo-card-name">Skrining GDA &amp; Asam Urat</h3>
                                    <span class="promo-card-price">Rp 25.000</span>
                                </div>
                            </div>
                        </div>

                        <!-- Promo Card 1: Poli Rawat Jalan (Right data-pos="1") -->
                        <div class="promo-3d-card" data-pos="1" data-link="https://wa.me/6282141190600?text=Halo%20Admin,%20saya%20ingin%20pindah%20Faskes%20BPJS%20ke%20UNUSA">
                            <div class="promo-card-img-wrap">
                                <img src="{{ asset('images/promos/promo-outpatient.jpg') }}" alt="Pelayanan Poli Rawat Jalan" loading="lazy">
                                <div class="promo-card-info">
                                    <span class="promo-card-tag">GRATIS BPJS</span>
                                    <h3 class="promo-card-name">Poli Rawat Jalan</h3>
                                    <span class="promo-card-price">100% Gratis</span>
                                </div>
                            </div>
                        </div>

                        <!-- Promo Card 2: Perawatan Luka (Far Right data-pos="2") -->
                        <div class="promo-3d-card" data-pos="2" data-link="https://wa.me/6282141190600?text=Halo%20Admin,%20saya%20butuh%20tindakan%20rawat%20luka">
                            <div class="promo-card-img-wrap">
                                <img src="{{ asset('images/promos/promo-woundcare.jpg') }}" alt="Perawatan Luka &amp; Bedah Minor" loading="lazy">
                                <div class="promo-card-info">
                                    <span class="promo-card-tag">STERIL &amp; HIGIENIS</span>
                                    <h3 class="promo-card-name">Perawatan Luka &amp; Jahitan</h3>
                                    <span class="promo-card-price">Autoclave Steril</span>
                                </div>
                            </div>
                        </div>

                        <!-- Promo Card 3: Surat Keterangan Sehat (Far Left data-pos="-2") -->
                        <div class="promo-3d-card" data-pos="-2" data-link="https://wa.me/6282141190600?text=Halo%20Admin,%20saya%20mau%20buat%20Surat%20Sehat">
                            <div class="promo-card-img-wrap">
                                <img src="{{ asset('images/promos/promo-checkup.jpg') }}" alt="Surat Keterangan Sehat" loading="lazy">
                                <div class="promo-card-info">
                                    <span class="promo-card-tag">RESMI &amp; CEPAT</span>
                                    <h3 class="promo-card-name">Surat Keterangan Sehat</h3>
                                    <span class="promo-card-price">&lt; 15 Menit</span>
                                </div>
                            </div>
                        </div>

                        <!-- Promo Card 4: Telekonsultasi Online (Left data-pos="-1") -->
                        <div class="promo-3d-card" data-pos="-1" data-link="https://wa.me/6282141190600?text=Halo%20Admin,%20saya%20ingin%20Telekonsultasi">
                            <div class="promo-card-img-wrap">
                                <img src="{{ asset('images/promos/promo-telemed.jpg') }}" alt="Telekonsultasi Dokter Siaga" loading="lazy">
                                <div class="promo-card-info">
                                    <span class="promo-card-tag">LAYANAN DIGITAL</span>
                                    <h3 class="promo-card-name">Telekonsultasi Dokter</h3>
                                    <span class="promo-card-price">Siaga Online</span>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <!-- Navigasi Panah Bulat & Titik Kapsul Indikator -->
                    <div class="promo-nav">
                        <button class="promo-nav-btn" id="promoPrevBtn" aria-label="Promo Sebelumnya">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <div class="promo-dots" id="promoDotsContainer"></div>
                        <button class="promo-nav-btn" id="promoNextBtn" aria-label="Promo Berikutnya">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

            </div>
        </section>
@endsection

@push('scripts')
    <script>
        // ------------------------------------------------------------------
        // 1. PROMO 3D PERSPECTIVE CAROUSEL
        // ------------------------------------------------------------------
        const promoTrack = document.getElementById('promoCardsTrack');
        const promoDotsContainer = document.getElementById('promoDotsContainer');
        const promoPrevBtn = document.getElementById('promoPrevBtn');
        const promoNextBtn = document.getElementById('promoNextBtn');

        if (promoTrack && promoDotsContainer) {
            const promoCards = Array.from(promoTrack.querySelectorAll('.promo-3d-card'));
            let promoCurrentIndex = 0;

            // Generate pill dots indicator
            promoCards.forEach((_, idx) => {
                const dot = document.createElement('div');
                dot.className = 'promo-dot' + (idx === 0 ? ' on' : '');
                dot.setAttribute('aria-label', `Pindah ke slide ${idx + 1}`);
                dot.addEventListener('click', () => movePromoTo(idx));
                promoDotsContainer.appendChild(dot);
            });

            // Handle card click (if current -> open link, if not -> rotate to center)
            promoCards.forEach((card, idx) => {
                card.addEventListener('click', () => {
                    if (promoCurrentIndex === idx) {
                        const link = card.getAttribute('data-link');
                        if (link) window.open(link, '_blank');
                    } else {
                        movePromoTo(idx);
                    }
                });
            });

            function movePromoTo(index) {
                promoCurrentIndex = (index + promoCards.length) % promoCards.length;
                renderPromoCarousel();
            }

            function renderPromoCarousel() {
                const total = promoCards.length;
                promoCards.forEach((card, i) => {
                    let diff = i - promoCurrentIndex;
                    if (diff < -2) diff += total;
                    if (diff > 2) diff -= total;
                    card.setAttribute('data-pos', Math.abs(diff) > 2 ? '99' : diff);
                });
                const dots = promoDotsContainer.querySelectorAll('.promo-dot');
                dots.forEach((dot, i) => {
                    dot.classList.toggle('on', i === promoCurrentIndex);
                });
            }

            if (promoPrevBtn) {
                promoPrevBtn.addEventListener('click', () => movePromoTo(promoCurrentIndex - 1));
            }
            if (promoNextBtn) {
                promoNextBtn.addEventListener('click', () => movePromoTo(promoCurrentIndex + 1));
            }

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (document.activeElement && ['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) return;
                if (e.key === 'ArrowLeft') movePromoTo(promoCurrentIndex - 1);
                if (e.key === 'ArrowRight') movePromoTo(promoCurrentIndex + 1);
            });

            // Autoplay timer
            let promoAutoTimer = setInterval(() => movePromoTo(promoCurrentIndex + 1), 4500);
            promoTrack.addEventListener('mouseenter', () => clearInterval(promoAutoTimer));
            promoTrack.addEventListener('mouseleave', () => {
                promoAutoTimer = setInterval(() => movePromoTo(promoCurrentIndex + 1), 4500);
            });

            // Touch swipe support on mobile
            let promoTouchStartX = 0;
            promoTrack.addEventListener('touchstart', (e) => {
                promoTouchStartX = e.changedTouches[0].clientX;
            }, { passive: true });
            promoTrack.addEventListener('touchend', (e) => {
                const diffX = promoTouchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diffX) > 40) {
                    movePromoTo(promoCurrentIndex + (diffX > 0 ? 1 : -1));
                }
            }, { passive: true });

            renderPromoCarousel();
        }
    </script>
@endpush
