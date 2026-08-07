{{-- resources/views/frontend/news/news_show.blade.php --}}
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- === Artikel & Komentar (2 Kolom) === --}}
                <div class="lg:col-span-2">

                    <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-[1.5rem] p-6 text-gray-900">
                        <h1 class="text-3xl font-bold font-serif mb-4" style="color: var(--color-accent);" data-aos="fade-down">
                            {{ $article->title }}
                        </h1>
                        <p class="text-sm text-gray-600 mb-4" data-aos="fade-down" data-aos-delay="100">
                            Oleh {{ $article->author ?? 'Admin' }} pada
                            {{ $article->published_at ? $article->published_at->format('d F Y H:i') : '-' }}
                        </p>
                        @if ($article->image)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                class="w-full h-96 object-cover rounded-[1.5rem] shadow-md mb-6" data-aos="zoom-in">
                        @endif

                        <div class="prose max-w-none text-gray-700 leading-relaxed mt-6"
                            style="color: var(--color-dark-text);" data-aos="fade-up">
                            {!! $article->content !!}
                        </div>

                        <div class="mt-8 text-center" data-aos="fade-up" data-aos-delay="200">
                            <a href="{{ route('news') }}"
                                class="inline-flex items-center px-6 py-3 bg-gray-100 rounded-[1.5rem] font-semibold text-sm text-gray-800 hover:bg-gray-200 transition ease-in-out duration-150"
                                style="color: var(--color-dark-text);">
                                &larr; Kembali ke Berita
                            </a>
                        </div>
                    </div>

                </div>

                {{-- === Sidebar (1 Kolom) === --}}
                <aside class="space-y-8" data-aos="fade-left">

                    {{-- Berita Terbaru --}}
                    <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-100 p-6">
                        <h3 class="text-xl font-bold font-serif mb-4 border-b pb-2"
                            style="color: var(--color-accent); border-color: var(--color-soft-gray-dark);">Berita
                            Terbaru</h3>
                        <ul class="space-y-3">
                            @foreach ($latestNews as $latest)
                                <li>
                                    <a href="{{ route('news.show', $latest->slug) }}"
                                        class="block text-sm font-medium transition hover:text-green-600"
                                        style="color: var(--color-dark-text);">
                                        • {{ Str::limit($latest->title, 60) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Kategori (Jika ada) --}}
                    {{-- Anda bisa mengaktifkan ini jika punya kategori --}}
                    {{-- <div class="bg-white rounded-lg shadow p-4">
                        <h3 class="text-xl font-bold text-desa-brown mb-4 border-b pb-2">Kategori</h3>
                        <ul class="flex flex-wrap gap-2">
                            @foreach ($categories as $category)
                                <a href="{{ route('news.category', $category->slug) }}"
                                    class="bg-gray-100 hover:bg-desa-green-100 text-gray-700 text-xs px-3 py-1 rounded-full transition">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </ul>
                    </div> --}}

                </aside>
            </div>
        </div>
    </div>

</x-app-layout>
