<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            title="Lembaga Desa"
            subtitle="Organisasi dan lembaga yang aktif di desa."
            :breadcrumbs="[
                ['label' => 'Lembaga Desa'],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($institutions as $institution)
                        <a href="{{ route('institutions.show', $institution->slug) }}"
                            class="block bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-[var(--color-primary-light)] hover:shadow-lg transition-all duration-300">
                            @if ($institution->image)
                                <img src="{{ $institution->image_url }}" alt="Logo {{ $institution->name }}"
                                    class="w-full h-44 object-cover">
                            @else
                                <div class="w-full h-44 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
                                    Tidak Ada Logo
                                </div>
                            @endif
                            <div class="p-5">
                                <span class="text-xs font-semibold text-[var(--color-primary)] mb-1 block">
                                    {{ $institution->category ?? 'Umum' }}
                                </span>
                                <h3 class="text-base font-semibold text-slate-900 mb-3">{{ $institution->name }}</h3>
                                <span class="inline-flex items-center text-xs font-medium text-[var(--color-primary)]">
                                    Lihat Detail
                                    <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
                                </span>
                            </div>
                        </a>
                    @empty
                        <p class="col-span-full text-sm text-slate-600 text-center py-8">Belum ada lembaga desa yang dipublikasikan.</p>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $institutions->links() }}
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
