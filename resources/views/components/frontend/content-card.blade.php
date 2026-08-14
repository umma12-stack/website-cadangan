@props(['eyebrow' => null])

<div class="bg-white rounded-3xl border border-slate-100 shadow-[0_4px_25px_rgba(0,0,0,0.06)] p-6 md:p-8">
    @if ($eyebrow)
        <p class="text-sm uppercase tracking-widest text-[var(--color-primary)] font-semibold mb-6">{{ $eyebrow }}</p>
    @endif

    {{ $slot }}
</div>
