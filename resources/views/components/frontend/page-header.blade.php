@props(['title', 'subtitle' => null, 'breadcrumbs' => []])

<section class="relative overflow-hidden bg-gradient-to-br from-[var(--color-primary)] via-[var(--color-secondary)] to-[var(--color-accent)]">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/30 via-transparent to-transparent"></div>
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-emerald-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-16 md:pt-16 md:pb-20">
        @if (count($breadcrumbs))
            <nav class="flex items-center gap-2 text-xs text-emerald-100/70 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                @foreach ($breadcrumbs as $crumb)
                    <span>/</span>
                    @if (!empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-white transition-colors">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-white">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">{{ $title }}</h1>

        @if ($subtitle)
            <p class="text-sm text-emerald-100/70 leading-relaxed mt-3 max-w-2xl">{{ $subtitle }}</p>
        @endif
    </div>
</section>
