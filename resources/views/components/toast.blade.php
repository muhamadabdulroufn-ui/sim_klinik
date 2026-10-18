@if (session('toast'))
    <div
        x-data="{ visible: true }"
        x-show="visible"
        x-transition.opacity
        x-init="setTimeout(() => visible = false, 4200)"
        class="fixed right-5 top-24 z-[80] flex max-w-sm items-center gap-3 rounded-2xl bg-[#073f3d] px-5 py-4 text-sm font-semibold text-white shadow-2xl"
        role="status"
    >
        <x-icon name="circle-check" class="size-5 text-emerald-300" />
        <span>{{ session('toast') }}</span>
        <button type="button" @click="visible = false" class="ml-auto rounded-full p-1 hover:bg-white/10" aria-label="Tutup">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endif
