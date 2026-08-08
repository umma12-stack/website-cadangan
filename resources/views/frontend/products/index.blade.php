<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            :title="($category && $category !== 'all') ? 'Produk Kategori ' . $category : 'Produk BumDesa'"
            subtitle="Produk-produk unggulan Badan Usaha Milik Desa."
            :breadcrumbs="[
                ['label' => 'BumDesa'],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    <div class="lg:col-span-1">
                        @include('frontend.products.partials._filter_sidebar', [
                            'categories' => $categories,
                            'category' => $category,
                        ])
                    </div>

                    <div class="lg:col-span-3">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @forelse ($products as $product)
                                <a href="{{ route('products.show', $product->slug) }}"
                                    class="block bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-[var(--color-primary-light)] hover:shadow-lg transition-all duration-300">
                                    @if ($product->image)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                            class="w-full h-40 object-cover">
                                    @else
                                        <div class="w-full h-40 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
                                            No Image
                                        </div>
                                    @endif
                                    <div class="p-5">
                                        <span class="text-xs font-semibold text-[var(--color-primary)] mb-1 block">
                                            {{ $product->category ?? 'Umum' }}
                                        </span>
                                        <h3 class="text-sm font-semibold text-slate-900 mb-1">{{ $product->name }}</h3>
                                        <p class="text-xs text-slate-600 mb-3">
                                            {{ Str::limit($product->short_description, 100) }}
                                        </p>
                                        <p class="text-base font-bold text-slate-900 mb-3">
                                            Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                                        </p>
                                        <span class="inline-flex items-center text-xs font-medium text-[var(--color-primary)]">
                                            Lihat Detail
                                            <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <p class="col-span-full text-sm text-slate-600 text-center py-8">Belum ada produk yang dipublikasikan.</p>
                            @endforelse
                        </div>

                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
