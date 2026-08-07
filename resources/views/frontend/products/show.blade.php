<x-app-layout>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-[1.5rem]">
                <div class="p-8 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div data-aos="zoom-in">
                            @if ($product->image)
                                <div data-aos="zoom-in" class="overflow-hidden rounded-[1.5rem] shadow-md">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                        class="w-full h-96 object-cover hover:scale-110 transition-transform duration-500">
                                </div>
                            @else
                                <div
                                    class="w-full h-96 bg-gray-100 flex items-center justify-center text-gray-400 rounded-[1.5rem]">
                                    <i class="fas fa-image text-4xl mb-2 block text-center"></i>
                                    <span class="block">Tidak Ada Gambar</span>
                                </div>
                            @endif
                        </div>
                        <div data-aos="fade-left" data-aos-delay="100">
                            <h1 class="text-3xl font-bold font-serif mb-2" style="color: var(--color-accent)">{{ $product->name }}</h1>
                            <span
                                class="inline-block bg-green-50 text-green-700 px-3 py-1 rounded-full text-sm font-semibold mb-4 border border-green-100">{{ $product->category ?? 'Umum' }}</span>
                            <p class="text-3xl font-bold mb-6" style="color: var(--color-primary)">Rp
                                {{ number_format($product->price ?? 0, 0, ',', '.') }}</p>
                            <p class="text-gray-600 text-lg mb-6 pb-6 border-b border-gray-100">{{ $product->short_description }}</p>

                            <h3 class="text-xl font-bold font-serif text-gray-800 mb-3">Deskripsi Lengkap:</h3>
                            <div class="prose max-w-none text-gray-600 leading-relaxed mb-6">
                                {!! $product->description ?? 'Tidak ada deskripsi lengkap.' !!}
                            </div>

                            <div class="bg-gray-50 rounded-[1.5rem] p-6 border border-gray-100">
                                <h3 class="text-xl font-bold font-serif text-gray-800 mb-4">Informasi Pemesanan</h3>
                                <div class="space-y-3 text-gray-700">
                                    @if ($product->contact_person)
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-500 shadow-sm"><i class="fas fa-user text-sm"></i></div>
                                            <p>{{ $product->contact_person }}</p>
                                        </div>
                                    @endif
                                    @if ($product->contact_phone)
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-green-500 shadow-sm"><i class="fas fa-phone text-sm"></i></div>
                                            <p><a href="tel:{{ $product->contact_phone }}"
                                                class="hover:text-green-600 transition">{{ $product->contact_phone }}</a></p>
                                        </div>
                                    @endif
                                    @if ($product->contact_email)
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-blue-500 shadow-sm"><i class="fas fa-envelope text-sm"></i></div>
                                            <p><a href="mailto:{{ $product->contact_email }}"
                                                class="hover:text-blue-600 transition">{{ $product->contact_email }}</a></p>
                                        </div>
                                    @endif
                                    @if (!$product->contact_person && !$product->contact_phone && !$product->contact_email)
                                        <p class="text-gray-500 italic">Informasi kontak belum tersedia.</p>
                                    @endif
                                </div>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->contact_phone) }}?text=Halo%20saya%20tertarik%20dengan%20produk%20{{ urlencode($product->name) }}%20di%20website%20Desa."
                                    target="_blank"
                                    class="mt-6 w-full inline-flex justify-center items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-[1rem] transition-colors shadow-sm">
                                    <i class="fab fa-whatsapp text-lg"></i> Pesan via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-100 text-center" data-aos="fade-up" data-aos-delay="200">
                        <a href="{{ route('products') }}"
                            class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-8 rounded-[1.5rem] transition">
                            &larr; Kembali ke Daftar Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
