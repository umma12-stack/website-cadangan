<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-accent leading-tight">
            {{ __('Sejarah Desa') }}
        </h2>
    </x-slot> --}}

    <section class="py-12 md:py-20 bg-slate-50 dark:bg-gray-900/50 min-h-screen">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">
                    Sejarah Singkat
                </h2>
                <p class="text-gray-600 dark:text-gray-400 text-lg">
                    Menelusuri jejak langkah berdirinya {{ $villageName->content ?? 'Desa' }}
                </p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm border border-gray-100 dark:border-gray-700 p-8 md:p-12" data-aos="fade-up" data-aos-delay="100">
                <div class="prose prose-lg dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 leading-relaxed">
                    {!! $sejarah->content ?? 'Sejarah desa belum diatur. Silakan hubungi admin.' !!}
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
