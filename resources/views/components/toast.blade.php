@if (session('toast'))
    <div
        x-data="{ visible: true, progress: 100 }"
        x-show="visible"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90 translate-y-3"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        x-init="
            setTimeout(() => progress = 0, 50);
            setTimeout(() => visible = false, 4200);
        "
        @keydown.escape.window="visible = false"
        class="fixed inset-0 z-[80] flex items-center justify-center bg-black/35 backdrop-blur-[2px] px-4"
        role="status"
        aria-live="polite"
    >
        <div
            @click.outside="visible = false"
            class="relative w-full max-w-sm overflow-hidden rounded-[28px] border border-verdant/20 dark:border-sprout/40 bg-white dark:bg-[#1f5930] p-6 sm:p-7 text-center shadow-[0_25px_70px_rgba(22,66,35,0.35)]"
        >
            {{-- Tombol Tutup Pojok Kanan Atas --}}
            <button
                type="button"
                @click="visible = false"
                class="absolute right-4 top-4 rounded-full p-1.5 text-sage hover:bg-bone dark:text-fern dark:hover:bg-white/10 transition cursor-pointer"
                aria-label="Tutup notifikasi"
            >
                <x-icon name="x" class="size-4" />
            </button>

            {{-- Ikon Sukses dengan Ring Glow --}}
            <div class="mx-auto grid size-16 place-items-center rounded-full bg-sproutWash dark:bg-sprout/20 ring-8 ring-sprout/15 text-verdant dark:text-sprout">
                <x-icon name="circle-check" class="size-8" />
            </div>

            {{-- Judul & Pesan --}}
            <h3 class="mt-4 text-lg font-display font-black tracking-tight text-onyx dark:text-white">
                Berhasil!
            </h3>
            <p class="mt-1.5 text-sm leading-relaxed text-onyx/80 dark:text-fern">
                {{ session('toast') }}
            </p>

            {{-- Tombol Aksi --}}
            <div class="mt-5">
                <button
                    type="button"
                    @click="visible = false"
                    class="inline-flex items-center justify-center rounded-2xl bg-sprout hover:bg-sprout/90 px-6 py-2.5 text-xs font-extrabold text-forest shadow-md transition hover:scale-[1.02] active:scale-95 cursor-pointer"
                >
                    Oke, Mengerti
                </button>
            </div>

            {{-- Progress Bar Auto-Close --}}
            <div class="absolute inset-x-0 bottom-0 h-1 bg-bone dark:bg-forest/60">
                <div
                    class="h-full bg-gradient-to-r from-verdant to-sprout transition-all ease-linear duration-[4150ms]"
                    :style="`width: ${progress}%`"
                ></div>
            </div>
        </div>
    </div>
@endif
