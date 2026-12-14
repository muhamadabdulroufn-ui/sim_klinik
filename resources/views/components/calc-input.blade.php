{{-- resources/views/components/calc-input.blade.php --}}
@props(['id', 'label', 'unit', 'min', 'max', 'decimals' => 0, 'value' => '', 'placeholder' => ''])
<div class="rounded-2xl bg-[#0a0f0c] p-4 border border-white/10">
    <label for="{{ $id }}" class="mb-2 block text-xs font-bold uppercase text-sage">{{ $label }}</label>
    <div class="flex items-center gap-2">
        <input type="text" id="{{ $id }}" value="{{ $value }}" placeholder="{{ $placeholder }}"
            inputmode="{{ $decimals ? 'decimal' : 'numeric' }}" autocomplete="off" maxlength="6" data-calc-input
            data-min="{{ $min }}" data-max="{{ $max }}" data-decimals="{{ $decimals }}"
            data-label="{{ $label }}" aria-describedby="{{ $id }}Err"
            class="w-full rounded-lg border border-white/10 bg-[#141a15] px-3 py-2 text-lg font-black text-sprout outline-none focus:border-sprout/60 aria-[invalid=true]:border-rose-400/70">
        <span class="shrink-0 text-xs font-bold text-sage">{{ $unit }}</span>
    </div>
    <p id="{{ $id }}Err" role="alert" class="mt-1.5 min-h-4 text-[11px] font-semibold text-rose-300"></p>
</div>
