<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-[1.5rem] border border-gray-100">
                <div class="p-8 text-gray-900">
                    <h1 class="text-4xl font-bold font-serif mb-4 text-center" style="color: var(--color-accent)" data-aos="fade-down">
                        {{ $gallery->name }}</h1>
                    <p class="text-gray-600 mb-8 text-center text-lg max-w-3xl mx-auto" data-aos="fade-down" data-aos-delay="100">
                        {!! strip_tags($gallery->description) !!}</p>

                    @if ($gallery->cover_image)
                        <div class="rounded-[1.5rem] overflow-hidden shadow-md mb-10" data-aos="zoom-in">
                            <img src="{{ Storage::url($gallery->cover_image) }}" alt="Sampul {{ $gallery->name }}"
                                class="w-full h-96 object-cover hover:scale-105 transition-transform duration-500">
                        </div>
                    @endif

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @forelse ($gallery->images as $index => $image)
                            <div class="relative overflow-hidden rounded-[1.5rem] shadow-sm hover:shadow-md transition-shadow group border border-gray-50" data-aos="fade-up"
                                data-aos-delay="{{ 100 * ($index + 1) }}">
                                <img src="{{ Storage::url($image->path) }}"
                                    alt="{{ $image->caption ?? $gallery->name }}"
                                    class="w-full h-56 object-cover transform transition-transform duration-500 group-hover:scale-110">
                                <div
                                    class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-sm">
                                    {{-- Untuk lightbox, Anda perlu menyertakan library JS terpisah (misal: GLightbox) --}}
                                    <a href="{{ Storage::url($image->path) }}"
                                        data-gallery="gallery-{{ $gallery->slug }}"
                                        data-glightbox="title: {{ $image->caption ?? $gallery->name }}"
                                        class="w-12 h-12 bg-white text-gray-800 rounded-full flex items-center justify-center text-xl hover:bg-green-500 hover:text-white transform transition-colors duration-300 shadow-lg"><i class="fas fa-search-plus"></i></a>
                                </div>
                                @if ($image->caption)
                                    <div
                                        class="absolute bottom-0 left-0 right-0 p-3">
                                        <div class="bg-white/90 backdrop-blur-sm text-gray-800 text-xs font-medium px-3 py-2 rounded-xl truncate shadow-sm">
                                            {{ $image->caption }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="col-span-full text-center text-gray-500 py-8 bg-gray-50 rounded-[1.5rem]">Tidak ada gambar di album ini.</p>
                        @endforelse
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-100 text-center" data-aos="fade-up"
                        data-aos-delay="{{ count($gallery->images) * 100 + 100 }}">
                        <a href="{{ route('gallery') }}"
                            class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-8 rounded-[1.5rem] transition">
                            &larr; Kembali ke Daftar Galeri
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
