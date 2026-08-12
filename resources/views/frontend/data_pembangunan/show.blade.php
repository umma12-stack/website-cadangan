{{-- resources/views/frontend/news/news_show.blade.php --}}
<x-app-layout>

    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Pembangunan: {{ $data_pembangunan->title }}
        </h2>
    </x-slot> --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-[1.5rem] border border-gray-100">
                <div class="p-8 text-gray-900">
                    <div class="max-w-4xl mx-auto">
                        <h3 class="text-3xl font-bold font-serif mb-6 text-center" style="color: var(--color-accent);" data-aos="fade-down">
                            {{ $data_pembangunan->title }}
                        </h3>
                        
                        @if ($data_pembangunan->image)
                            <div class="rounded-[1.5rem] overflow-hidden shadow-md mb-8" data-aos="zoom-in">
                                <img src="{{ $data_pembangunan->image_url }}" alt="{{ $data_pembangunan->title }}"
                                    class="w-full h-auto object-cover hover:scale-105 transition-transform duration-500">
                            </div>
                        @endif

                        <div class="bg-gray-50 rounded-[1.5rem] p-6 mb-8 flex flex-col sm:flex-row gap-6 justify-center text-center sm:text-left border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                            <div class="flex-1 border-b sm:border-b-0 sm:border-r border-gray-200 pb-4 sm:pb-0">
                                <p class="text-sm text-gray-500 mb-1 uppercase tracking-wider font-semibold">Pelaksanaan</p>
                                <p class="text-lg font-medium text-gray-800">
                                    <i class="far fa-calendar-alt mr-2" style="color: var(--color-primary)"></i>
                                    {{ $data_pembangunan->date_at ? $data_pembangunan->date_at->format('d F Y') : '-' }}
                                </p>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-500 mb-1 uppercase tracking-wider font-semibold">Lokasi</p>
                                <p class="text-lg font-medium text-gray-800">
                                    <i class="fas fa-map-marker-alt mr-2" style="color: var(--color-accent)"></i>
                                    {{ $data_pembangunan->lokasi ? $data_pembangunan->lokasi : '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="prose max-w-none text-gray-700 leading-relaxed" data-aos="fade-up">
                            {!! $data_pembangunan->content !!}
                        </div>

                        <div class="mt-12 pt-8 border-t border-gray-100 text-center" data-aos="fade-up" data-aos-delay="200">
                            <a href="{{ route('data-pembangunan.index') }}"
                                class="inline-flex items-center px-6 py-3 bg-gray-100 rounded-[1.5rem] font-semibold text-sm text-gray-700 hover:bg-gray-200 transition ease-in-out duration-150">
                                &larr; Kembali ke Data Pembangunan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

</x-app-layout>
