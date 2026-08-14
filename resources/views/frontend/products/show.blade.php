<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            :title="$product->name"
            :subtitle="$product->short_description"
            :breadcrumbs="[
                ['label' => 'BumDesa', 'url' => route('products')],
                ['label' => $product->name],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        @if ($product->image)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                class="w-full h-72 md:h-80 object-cover rounded-2xl border border-slate-200">
                        @else
                            <div class="w-full h-72 md:h-80 bg-slate-100 flex items-center justify-center text-slate-400 text-sm rounded-2xl">
                                Tidak Ada Gambar
                            </div>
                        @endif
                    </div>

                    <div>
                        <span class="text-xs font-semibold text-[var(--color-primary)] mb-2 block">
                            {{ $product->category ?? 'Umum' }}
                        </span>
                        <p class="text-2xl font-bold text-slate-900 mb-6">
                            Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                        </p>

                        <x-frontend.content-card eyebrow="Deskripsi Lengkap">
                            <div class="prose max-w-none text-base text-slate-700 leading-relaxed">
                                {!! $product->description ?? 'Tidak ada deskripsi lengkap.' !!}
                            </div>
                        </x-frontend.content-card>

                        <div class="mt-4 bg-white rounded-2xl border border-slate-100 p-6">
                            <p class="text-xs uppercase tracking-widest text-[var(--color-primary)] font-semibold mb-3">Informasi Pemesanan</p>
                            <div class="space-y-2 text-base text-slate-700 mb-4">
                                @if ($product->contact_person)
                                    <p><strong>Kontak:</strong> {{ $product->contact_person }}</p>
                                @endif
                                @if ($product->contact_phone)
                                    <p><strong>Telepon:</strong>
                                        <a href="tel:{{ $product->contact_phone }}" class="text-[var(--color-primary)] hover:underline">{{ $product->contact_phone }}</a>
                                    </p>
                                @endif
                                @if ($product->contact_email)
                                    <p><strong>Email:</strong>
                                        <a href="mailto:{{ $product->contact_email }}" class="text-[var(--color-primary)] hover:underline">{{ $product->contact_email }}</a>
                                    </p>
                                @endif
                                @if (!$product->contact_person && !$product->contact_phone && !$product->contact_email)
                                    <p class="text-slate-500">Informasi kontak belum tersedia.</p>
                                @endif
                            </div>
                            @if ($product->contact_phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->contact_phone) }}?text=Halo%20saya%20tertarik%20dengan%20produk%20{{ urlencode($product->name) }}%20di%20website%20Desa."
                                    target="_blank"
                                    class="inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold transition-all">
                                    <i class="fa-brands fa-whatsapp mr-2"></i>
                                    Pesan via WhatsApp
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-8 text-center">
                    <a href="{{ route('products') }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-full border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-all">
                        <i class="fa-solid fa-arrow-left mr-2 text-[10px]"></i>
                        Kembali ke Daftar Produk
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
