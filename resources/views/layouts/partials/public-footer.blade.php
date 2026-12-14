        <!-- ========================================================
             KONTAK, FOOTER & LOKASI FASKES
             ======================================================== -->
        <footer id="kontak" class="py-14 sm:py-20 bg-bone text-onyx dark:bg-forest dark:text-bone border-t border-onyx/10 dark:border-fern/20">
            <div class="max-w-[1240px] mx-auto px-4">
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-fern/15">
                    
                    <div class="md:col-span-5">
                        <div class="flex items-center gap-3 mb-3">
                            <x-clinic-logo iconClass="size-10 text-sprout shrink-0" />
                            <span class="font-display font-black text-white text-lg sm:text-xl tracking-tight">KLINIK PRATAMA UNUSA</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-sprout px-3 py-1 rounded-full bg-moss border border-fern/30">
                                Faskes BPJS 0217B166
                            </span>
                        </div>
                    </div>

                    <div class="md:col-span-4">
                        <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-3">
                            {{ __('Lokasi Praktik') }}
                        </h4>
                        <address class="not-italic text-xs text-fern space-y-1.5 leading-relaxed">
                            <p class="font-bold text-white">Gedung Tower Kampus A UNUSA</p>
                            <p>Jl. SMEA No. 57, Wonokromo, Surabaya</p>
                            <p class="text-sage pt-1">Call Center: (031) 8291920</p>
                        </address>
                    </div>

                    <div class="md:col-span-3 flex flex-col justify-between">
                        <div>
                            <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-3">
                                {{ __('Layanan Pasien') }}
                            </h4>
                        </div>
                        <a href="https://wa.me/6282141190600?text=Halo%20Admin%20Klinik%20Pratama%20UNUSA,%20saya%20ingin%20bertanya%20informasi%20layanan" target="_blank" rel="noopener" class="w-full py-3 px-5 rounded-2xl bg-sprout hover:bg-sproutWash text-forest font-bold text-xs flex items-center justify-center gap-2 transition-transform hover:scale-[1.02] shadow-md">
                            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12.03 2a9.97 9.97 0 0 0-8.44 15.3L2 22l4.85-1.56A9.97 9.97 0 1 0 12.03 2Zm5.8 14.12c-.25.7-1.45 1.34-2 1.42-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.38-5.15-4.58-.15-.2-1.23-1.63-1.23-3.11 0-1.48.78-2.21 1.05-2.51.28-.3.6-.38.8-.38h.58c.18 0 .43-.07.67.51.25.6.85 2.07.92 2.22.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.3.31-.13.61.18.3.78 1.29 1.68 2.09 1.15 1.03 2.13 1.35 2.43 1.5.3.15.48.13.65-.08.18-.2.75-.88.95-1.18.2-.3.4-.25.68-.15.28.1 1.75.83 2.05.98.3.15.5.23.58.35.07.13.07.73-.18 1.43Z"/>
                            </svg>
                            <span>{{ __('Hubungi via WhatsApp') }}</span>
                        </a>
                    </div>

                </div>

                <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left text-xs text-sage">
                    <p>&copy; {{ date('Y') }} Klinik Pratama UNUSA. {{ __('Hak Cipta Dilindungi Undang-Undang.') }}</p>
                    <p>{{ __('Sistem Informasi Manajemen & CRM Faskes Terpadu') }}</p>
                </div>

            </div>
        </footer>
