<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            title="Dokumen Publik Desa"
            subtitle="Arsip dokumen resmi yang bisa diunduh dan diakses oleh warga."
            :breadcrumbs="[
                ['label' => 'Dokumen Desa'],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($documents as $document)
                        <div class="bg-white rounded-2xl border border-slate-200 hover:border-[var(--color-primary-light)] transition-colors p-6 flex flex-col">
                            <h3 class="text-base font-semibold text-slate-900 mb-2">{{ $document->title }}</h3>
                            <p class="text-xs text-slate-600 mb-4 flex-1">
                                {{ Str::limit($document->description, 100) }}
                            </p>
                            <div class="flex items-center text-xs text-slate-500 mb-4">
                                <i class="fa-solid fa-file-lines mr-2 text-[var(--color-primary)]"></i>
                                Tipe: {{ strtoupper($document->file_type ?? 'FILE') }}
                            </div>
                            <a href="{{ route('documents.download', $document->slug) }}"
                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-[var(--color-primary)] hover:bg-[var(--color-primary-dark)] text-white transition-all">
                                Unduh Dokumen
                                <i class="fa-solid fa-download ml-2 text-[10px]"></i>
                            </a>
                        </div>
                    @empty
                        <p class="col-span-full text-sm text-slate-600 text-center py-8">Tidak ada dokumen yang dipublikasikan.</p>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $documents->links() }}
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
