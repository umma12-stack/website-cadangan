<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Prosedur Layanan Desa') }}
        </h2>
    </x-slot> --}}

    <section class="py-12 md:py-20 bg-slate-50 dark:bg-gray-900/50 min-h-screen">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Panduan Layanan</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-base md:text-lg">Informasi dan prosedur layanan administrasi untuk mempermudah urusan warga desa.</p>
            </div>

            <div class="max-w-4xl mx-auto flex flex-col space-y-6">
                @forelse ($procedures as $index => $procedure)
                    <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 group flex flex-col sm:flex-row border border-gray-100 dark:border-gray-700 relative"
                        data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
                        
                        <!-- Top/Left Decor Section -->
                        <div class="relative w-full sm:w-48 md:w-56 h-32 sm:h-auto shrink-0 bg-primary/5 flex items-center justify-center border-b sm:border-b-0 sm:border-r border-primary/10">
                            <!-- Background Pattern/Icon -->
                            <div class="absolute inset-0 opacity-10 text-primary flex justify-center items-center overflow-hidden">
                                @if(Str::startsWith($procedure->icon, '<svg'))
                                    <div class="transform scale-[3] opacity-30">{!! $procedure->icon !!}</div>
                                @elseif($procedure->icon)
                                    <i class="{{ $procedure->icon }} text-9xl transform -rotate-12 opacity-30"></i>
                                @else
                                    <svg class="w-32 h-32 transform -rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                @endif
                            </div>
                            
                            <!-- Main Icon -->
                            <div class="relative z-10 w-16 h-16 bg-white dark:bg-gray-700 rounded-full shadow-md flex items-center justify-center text-primary group-hover:scale-110 transition-transform duration-300">
                                @if(Str::startsWith($procedure->icon, '<svg'))
                                    {!! $procedure->icon !!}
                                @elseif($procedure->icon)
                                    <i class="{{ $procedure->icon }} text-2xl"></i>
                                @else
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                @endif
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6 md:p-8 flex-1 flex flex-col justify-center">
                            <!-- Category Badge & Title -->
                            <div class="mb-3">
                                @if($procedure->category)
                                    <span class="inline-block bg-primary/10 text-primary dark:text-primary-dark text-xs font-semibold px-3 py-1 rounded-full mb-3 border border-primary/20">
                                        {{ $procedure->category }}
                                    </span>
                                @endif
                                <h3 class="text-xl md:text-2xl font-serif font-bold text-gray-900 dark:text-white leading-snug group-hover:text-primary transition-colors">
                                    <a href="{{ route('service-procedures.show', $procedure->slug) }}" class="focus:outline-none before:absolute before:inset-0">
                                        {{ $procedure->title }}
                                    </a>
                                </h3>
                            </div>

                            <!-- Excerpt -->
                            <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-6">
                                {{ Str::limit(strip_tags($procedure->description), 150, '...') }}
                            </p>

                            <!-- Footer: Read More -->
                            <div class="mt-auto">
                                <span class="inline-flex items-center gap-2 text-primary font-semibold text-sm group-hover:text-primary-dark transition-colors">
                                    Baca Prosedur Lengkap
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
                        <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada prosedur layanan yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            @if($procedures->hasPages())
                <div class="mt-12">
                    {{ $procedures->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
