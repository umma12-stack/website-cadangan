<x-app-layout>

    <section class="py-12 md:py-20 bg-slate-50 dark:bg-gray-900/50 min-h-screen">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Berita Desa</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-lg">Ikuti terus berita, acara, dan informasi terbaru dari desa kami.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-12">
                <!-- Kolom Kiri: Daftar Berita -->
                <div class="lg:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @forelse ($news as $article)
                            <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 group flex flex-col border border-gray-100 dark:border-gray-700 relative"
                                data-aos="fade-up" data-aos-delay="{{ 100 * ($loop->iteration % 4) }}">
                                
                                <!-- Image Section with Category Badge -->
                                <div class="relative w-full h-56 overflow-hidden bg-gray-100 dark:bg-gray-700">
                                    @if ($article->image)
                                        <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}"
                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    @else
                                        <div class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 transition-transform duration-700 group-hover:scale-110">
                                            <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                    <!-- Category Badge -->
                                    <div class="absolute top-4 left-4 z-20">
                                        <span class="bg-green-500/90 text-white text-xs font-medium px-3 py-1 rounded-full shadow-sm backdrop-blur-sm">
                                            {{ $article->category->name ?? 'Berita' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Content Section -->
                                <div class="p-6 md:p-8 flex-1 flex flex-col">
                                    <!-- Meta: Date & Author -->
                                    <div class="flex items-center gap-4 text-xs font-medium text-gray-500 dark:text-gray-400 mb-4">
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span>{{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            <span>{{ $article->author ?? 'Admin' }}</span>
                                        </div>
                                    </div>

                                    <!-- Title -->
                                    <h3 class="text-xl md:text-2xl font-serif font-bold text-gray-900 dark:text-white mb-3 leading-snug group-hover:text-primary transition-colors">
                                        <a href="{{ route('news.show', $article->slug) }}" class="focus:outline-none before:absolute before:inset-0">
                                            {{ Str::limit($article->title, 60) }}
                                        </a>
                                    </h3>
                                    
                                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-6 flex-1">
                                        {{ Str::limit(strip_tags($article->content), 100) }}
                                    </p>

                                    <!-- Footer: Read More -->
                                    <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                                        <span class="inline-flex items-center gap-2 text-primary font-semibold text-sm group-hover:text-primary-dark transition-colors">
                                            Baca Selengkapnya
                                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-16 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path></svg>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada berita yang dipublikasikan.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($news->hasPages())
                        <div class="mt-12">
                            {{ $news->links() }}
                        </div>
                    @endif
                </div>

                <!-- Kolom Kanan: Sidebar -->
                <aside class="space-y-8" data-aos="fade-left">
                    <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm border border-gray-100 dark:border-gray-700 p-6 md:p-8 sticky top-24">
                        <h4 class="text-xl font-serif font-bold text-gray-900 dark:text-white border-b-2 border-primary/20 pb-4 mb-6">Berita Terbaru</h4>
                        <ul class="space-y-5">
                            @forelse ($latestNews ?? [] as $latest)
                                <li class="group">
                                    <a href="{{ route('news.show', $latest->slug) }}" class="flex gap-4 items-start">
                                        <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100 dark:bg-gray-700">
                                            @if ($latest->image)
                                                <img src="{{ Storage::url($latest->image) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h5 class="text-sm font-bold text-gray-800 dark:text-gray-200 group-hover:text-primary transition-colors leading-snug">
                                                {{ Str::limit($latest->title, 50) }}
                                            </h5>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 mt-2 flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ $latest->published_at ? $latest->published_at->format('d M Y') : '' }}
                                            </span>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Belum ada berita terbaru.</li>
                            @endforelse
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-app-layout>
