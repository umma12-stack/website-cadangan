<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Struktur Pemerintahan') }}
        </h2>
    </x-slot> --}}
    <section class="py-12 md:py-20 bg-slate-50 dark:bg-gray-900/50 min-h-screen">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">
                    Geografis Desa
                </h2>
                <p class="text-gray-600 dark:text-gray-400 text-lg">
                    Lokasi, wilayah, dan kondisi geografis {{ $villageName->content ?? 'Desa' }}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Content Card -->
                <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm border border-gray-100 dark:border-gray-700 p-8 md:p-10 flex flex-col" data-aos="fade-right" data-aos-delay="100">
                    <h3 class="text-2xl font-serif font-bold text-gray-900 dark:text-white mb-6">Keterangan Geografis</h3>
                    <div class="prose prose-lg dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 leading-relaxed">
                        {!! $geografis->content ?? 'Geografis desa belum diatur. Silakan hubungi admin.' !!}
                    </div>
                </div>

                <!-- Map Card -->
                <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm border border-gray-100 dark:border-gray-700 p-4 flex flex-col" data-aos="fade-left" data-aos-delay="200">
                    <div class="w-full h-[400px] md:h-full min-h-[400px] rounded-[1rem] overflow-hidden bg-gray-100 dark:bg-gray-700">
                        @if ($googleMapsEmbedUrl)
                            <iframe src="{{ $googleMapsEmbedUrl }}" width="100%" height="100%"
                                style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade" class="w-full h-full">
                            </iframe>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-500">
                                <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <p>Peta belum diatur atau koordinat tidak valid.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
