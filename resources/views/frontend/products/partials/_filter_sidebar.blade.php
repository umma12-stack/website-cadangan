{{-- resources/views/frontend/products/partials/_filter_sidebar.blade.php --}}

<aside class="bg-white rounded-2xl border border-slate-200 p-6">
    <h3 class="text-xs uppercase tracking-widest text-[var(--color-primary)] font-semibold mb-5">Filter Produk</h3>

    {{-- Filter Kategori --}}
    <div class="mb-6">
        <h4 class="text-sm font-semibold text-slate-900 mb-2">Kategori</h4>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('products', ['min_price' => request('min_price'), 'max_price' => request('max_price'), 'category' => 'all']) }}"
                    class="block py-1 text-sm text-slate-600 hover:text-[var(--color-primary)] transition-colors
                   {{ !request('category') || request('category') == 'all' ? 'font-semibold text-[var(--color-primary)]' : '' }}">
                    Semua Kategori
                </a>
            </li>
            @foreach ($categories as $cat)
                @if ($cat !== 'Semua Kategori')
                    <li>
                        <a href="{{ route('products', ['min_price' => request('min_price'), 'max_price' => request('max_price'), 'category' => $cat]) }}"
                            class="block py-1 text-sm text-slate-600 hover:text-[var(--color-primary)] transition-colors
                       {{ request('category') == $cat ? 'font-semibold text-[var(--color-primary)]' : '' }}">
                            {{ $cat }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </div>

    {{-- Filter Harga --}}
    <div>
        <h4 class="text-sm font-semibold text-slate-900 mb-2">Harga</h4>
        <ul class="space-y-1">
            @foreach ($priceRanges as $range)
                <li>
                    <a href="{{ route('products', ['category' => request('category'), 'min_price' => $range['min'], 'max_price' => $range['max']]) }}"
                        class="block py-1 text-sm text-slate-600 hover:text-[var(--color-primary)] transition-colors
                       {{ request('min_price') == $range['min'] && request('max_price') == $range['max'] ? 'font-semibold text-[var(--color-primary)]' : '' }}">
                        {{ $range['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>
