<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            title="Prosedur Layanan Desa"
            subtitle="Panduan langkah-langkah dan persyaratan untuk mengurus berbagai layanan desa."
            :breadcrumbs="[
                ['label' => 'Prosedur Layanan'],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="space-y-4">
                    @forelse ($procedures as $procedure)
                        <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-[var(--color-primary-light)] transition-colors">
                            <div class="flex items-start justify-between gap-4 flex-wrap">
                                <h3 class="text-lg font-semibold text-slate-900">{{ $procedure->title }}</h3>
                                @if ($procedure->category)
                                    <span class="inline-block bg-emerald-50 text-[var(--color-primary)] text-xs font-semibold px-2.5 py-1 rounded-full">
                                        {{ $procedure->category }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                {{ $procedure->description ?? 'Tidak ada deskripsi singkat.' }}
                            </p>
                            <a href="{{ route('service-procedures.show', $procedure->slug) }}"
                                class="inline-flex items-center text-xs font-medium text-[var(--color-primary)] hover:text-[var(--color-primary-dark)] mt-4">
                                Baca Prosedur Lengkap
                                <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
                            </a>
                        </div>
                    @empty
                        <p class="text-sm text-slate-600 text-center py-8">Belum ada prosedur layanan yang dipublikasikan.</p>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $procedures->links() }}
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
