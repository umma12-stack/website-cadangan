<x-app-layout>

    <section class="py-12 md:py-20 bg-slate-50 dark:bg-gray-900/50 min-h-screen">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">
                    @if ($category && $category !== 'all')
                        Produk Kategori {{ $category }}
                    @else
                        Produk BUMDes
                    @endif
                </h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-lg">Berbagai produk unggulan dari Badan Usaha Milik Desa kami.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Kolom Kiri: Sidebar -->
                <div class="lg:col-span-1" data-aos="fade-right">
                    <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm border border-gray-100 dark:border-gray-700 p-6 md:p-8 sticky top-24">
                        @include('frontend.products.partials._filter_sidebar', [
                            'categories' => $categories,
                            'category' => $category,
                        ])
                    </div>
                </div>

                <!-- Kolom Kanan: Daftar Produk -->
                <div class="lg:col-span-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @forelse ($products as $index => $product)
                            <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 group flex flex-col border border-gray-100 dark:border-gray-700 relative"
                                data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
                                
                                <!-- Image Section with Category Badge -->
                                <div class="relative w-full h-56 overflow-hidden bg-gray-100 dark:bg-gray-700">
                                    @if ($product->image)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    @else
                                        <div class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 transition-transform duration-700 group-hover:scale-110">
                                            <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                        </div>
                                    @endif
                                    <!-- Category Badge -->
                                    <div class="absolute top-4 left-4 z-20">
                                        <span class="bg-primary/90 text-white text-xs font-medium px-3 py-1 rounded-full shadow-sm backdrop-blur-sm">
                                            {{ $product->category ?? 'Umum' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Content Section -->
                                <div class="p-6 md:p-8 flex-1 flex flex-col">
                                    <!-- Title -->
                                    <h3 class="text-xl font-serif font-bold text-gray-900 dark:text-white mb-2 leading-snug group-hover:text-primary transition-colors">
                                        <a href="{{ route('products.show', $product->slug) }}" class="focus:outline-none before:absolute before:inset-0">
                                            {{ $product->name }}
                                        </a>
                                    </h3>
                                    
                                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-4 flex-1">
                                        {{ Str::limit($product->short_description, 80) }}
                                    </p>

                                    <!-- Price & Footer -->
                                    <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                                        <span class="text-lg md:text-xl font-bold text-green-600 dark:text-green-400">
                                            Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                                        </span>
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-16 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada produk yang dipublikasikan.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($products->hasPages())
                        <div class="mt-12">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
