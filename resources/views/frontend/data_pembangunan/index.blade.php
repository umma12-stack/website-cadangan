<x-app-layout>
    {{-- <x-slot title="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Pembangunan Desa') }}
        </h2>
    </x-slot> --}}

    <section class="py-12 md:py-20 bg-slate-50 dark:bg-gray-900/50 min-h-screen">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Data Pembangunan Desa</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-base md:text-lg">Informasi dan transparansi pelaksanaan proyek pembangunan di desa kami.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($data_pembangunan as $index => $pembangunan)
                    <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 group flex flex-col border border-gray-100 dark:border-gray-700 relative"
                        data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">

                        <!-- Image Section with Date Badge -->
                        <div class="relative w-full h-56 overflow-hidden bg-gray-100 dark:bg-gray-700">
                            @if ($pembangunan->image)
                                <img src="{{ Storage::url($pembangunan->image) }}" alt="Sampul {{ $pembangunan->title }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                            @endif
                            <!-- Date Badge -->
                            <div class="absolute top-4 left-4 z-20">
                                <span class="bg-primary/90 text-white text-xs font-medium px-3 py-1 rounded-full shadow-sm backdrop-blur-sm">
                                    {{ $pembangunan->date_at ? $pembangunan->date_at->format('d M Y') : 'Ongoing' }}
                                </span>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6 md:p-8 flex-1 flex flex-col">
                            <!-- Title -->
                            <h3 class="text-xl md:text-2xl font-serif font-bold text-gray-900 dark:text-white mb-3 leading-snug group-hover:text-primary transition-colors">
                                <a href="{{ route('data-pembangunan.show', $pembangunan->slug) }}" class="focus:outline-none before:absolute before:inset-0">
                                    {{ $pembangunan->title }}
                                </a>
                            </h3>
                            
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-6 flex items-center gap-2">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Pelaksanaan: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $pembangunan->date_at ? $pembangunan->date_at->format('d F Y') : '-' }}</span>
                            </p>

                            <!-- Footer: Read More -->
                            <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                                <span class="inline-flex items-center gap-2 text-primary font-semibold text-sm group-hover:text-primary-dark transition-colors">
                                    Lihat Detail
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada data pembangunan yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            @if($data_pembangunan->hasPages())
                <div class="mt-12">
                    {{ $data_pembangunan->links() }}
                </div>
            @endif
        </div>
    </section>


</x-app-layout>
