<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-accent leading-tight">
            {{ __('Visi & Misi Desa') }}
        </h2>
    </x-slot> --}}

    <section class="py-12 md:py-20 bg-slate-50 dark:bg-gray-900/50 min-h-screen">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">
                    Visi & Misi
                </h2>
                <p class="text-gray-600 dark:text-gray-400 text-lg">
                    Tujuan dan arah pembangunan {{ $villageName->content ?? 'Desa' }}
                </p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm border border-gray-100 dark:border-gray-700 p-8 md:p-12" data-aos="fade-up" data-aos-delay="100">
                <!-- Visi -->
                <div class="mb-12 text-center">
                    <h3 class="inline-block text-2xl font-serif font-bold text-primary border-b-2 border-primary pb-2 mb-6">
                        Visi
                    </h3>
                    <div class="text-xl md:text-2xl font-medium text-gray-800 dark:text-gray-200 leading-relaxed italic">
                        "{!! strip_tags($visi->content ?? 'Visi desa belum diatur. Silakan hubungi admin.') !!}"
                    </div>
                </div>

                <hr class="border-gray-100 dark:border-gray-700 mb-12">

                <!-- Misi -->
                <div>
                    <h3 class="text-2xl font-serif font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Misi
                    </h3>
                    <div class="prose prose-lg dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 leading-relaxed">
                        {!! $misi->content ?? 'Misi desa belum diatur. Silakan hubungi admin.' !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
