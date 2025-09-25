{{-- resources/views/frontend/news/news_show.blade.php --}}
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $data_pembangunan->title }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- === Artikel & Komentar (2 Kolom) === --}}
                <div class="lg:col-span-1">

                    <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6 text-gray-900">
                        <h1 class="text-3xl font-bold mb-4" style="color: var(--color-accent);" data-aos="fade-down">
                            {{ $data_pembangunan->title }}
                        </h1>
                        <p class="text-sm text-gray-600 mb-4" data-aos="fade-down" data-aos-delay="100"> Pelaksanaan
                            {{ $data_pembangunan->date_at ? $data_pembangunan->date_at->format('d F Y') : '-' }}
                        </p>
                        @if ($data_pembangunan->image)
                            <img src="{{ $data_pembangunan->image_url }}" alt="{{ $data_pembangunan->title }}"
                                class="w-full h-96 object-cover rounded-lg shadow-md mb-6" data-aos="zoom-in">
                        @endif

                        <div class="prose max-w-none text-gray-700 leading-relaxed mt-6"
                            style="color: var(--color-dark-text);" data-aos="fade-up">
                            {!! $data_pembangunan->content !!}
                        </div>

                        <div class="mt-8 text-center" data-aos="fade-up" data-aos-delay="200">
                            <a href="{{ route('news') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150"
                                style="color: var(--color-dark-text); focus-ring-color: var(--color-secondary);">
                                {{-- Ubah warna fokus --}}
                                &larr; Kembali ke Data Pembangunan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

</x-app-layout>
