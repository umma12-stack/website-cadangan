<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dokumen Publik Desa') }}
        </h2>
    </x-slot> --}}

    <section class="py-12 md:py-20 bg-slate-50 dark:bg-gray-900/50 min-h-screen">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Arsip Dokumen</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-base md:text-lg">Kumpulan dokumen publik, arsip resmi, dan laporan desa yang dapat diunduh.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($documents as $index => $document)
                    <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 group flex flex-col border border-gray-100 dark:border-gray-700 relative"
                        data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
                        
                        <!-- Top Decor Section -->
                        <div class="relative w-full h-32 md:h-40 overflow-hidden bg-primary/5 flex items-center justify-center">
                            <!-- Background Pattern/Icon -->
                            <div class="absolute inset-0 opacity-10 text-primary flex justify-center items-center overflow-hidden">
                                <svg class="w-32 h-32 transform -rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            </div>
                            
                            <!-- Main Icon -->
                            <div class="relative z-10 w-16 h-16 bg-white dark:bg-gray-700 rounded-full shadow-md flex items-center justify-center text-primary group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>

                            <!-- Category/Type Badge -->
                            <div class="absolute top-4 left-4 z-20">
                                <span class="bg-white/80 dark:bg-gray-800/80 text-primary dark:text-white text-xs font-medium px-3 py-1 rounded-full shadow-sm backdrop-blur-sm border border-primary/20">
                                    {{ strtoupper($document->file_type ?? 'FILE') }}
                                </span>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6 md:p-8 flex-1 flex flex-col">
                            <!-- Title -->
                            <h3 class="text-xl font-serif font-bold text-gray-900 dark:text-white mb-3 leading-snug group-hover:text-primary transition-colors line-clamp-2">
                                <a href="{{ route('documents.download', $document->slug) }}" class="focus:outline-none before:absolute before:inset-0">
                                    {{ $document->title }}
                                </a>
                            </h3>

                            <!-- Excerpt -->
                            <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-6 flex-1 line-clamp-3">
                                {{ Str::limit(strip_tags($document->description), 120, '...') }}
                            </p>

                            <!-- Footer: Download Action -->
                            <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                                <span class="inline-flex items-center gap-2 text-primary font-semibold text-sm group-hover:text-primary-dark transition-colors">
                                    Unduh Dokumen
                                    <svg class="w-4 h-4 transition-transform group-hover:-translate-y-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada dokumen yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            @if($documents->hasPages())
                <div class="mt-12">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
