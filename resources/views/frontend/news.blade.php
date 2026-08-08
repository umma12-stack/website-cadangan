<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            title="Berita Desa"
            subtitle="Informasi terkini mengenai kegiatan dan kebijakan desa."
            :breadcrumbs="[
                ['label' => 'Berita'],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {{-- Kolom Kiri: Daftar Berita --}}
                    <div class="lg:col-span-2 space-y-5">
                        @forelse ($news as $article)
                            <article class="bg-white border border-slate-200 rounded-2xl p-5 hover:border-[var(--color-primary-light)] transition-colors">
                                <div class="flex flex-col md:flex-row gap-5">
                                    @if ($article->image)
                                        <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}"
                                            class="w-full md:w-1/3 h-40 object-cover rounded-xl">
                                    @endif
                                    <div class="md:flex-1">
                                        <h3 class="text-base font-semibold text-slate-900">
                                            <a href="{{ route('news.show', $article->slug) }}" class="hover:text-[var(--color-primary)]">
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Oleh {{ $article->author ?? 'Admin' }} &bull;
                                            {{ $article->published_at ? $article->published_at->format('d F Y') : '-' }}
                                        </p>
                                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                            {{ Str::limit(strip_tags($article->content), 150) }}
                                        </p>
                                        <a href="{{ route('news.show', $article->slug) }}"
                                            class="inline-flex items-center text-xs font-medium text-[var(--color-primary)] hover:text-[var(--color-primary-dark)] mt-3">
                                            Baca Selengkapnya
                                            <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p class="text-sm text-slate-600 text-center py-8">Belum ada berita yang dipublikasikan.</p>
                        @endforelse

                        <div class="mt-8">
                            {{ $news->links() }}
                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <aside>
                        <x-frontend.content-card eyebrow="Berita Terbaru">
                            <ul class="space-y-3">
                                @forelse ($latestNews ?? [] as $latest)
                                    <li>
                                        <a href="{{ route('news.show', $latest->slug) }}"
                                            class="block text-sm text-slate-700 hover:text-[var(--color-primary)] transition-colors font-medium">
                                            {{ Str::limit($latest->title, 60) }}
                                        </a>
                                    </li>
                                @empty
                                    <li class="text-sm text-slate-400">Belum ada berita.</li>
                                @endforelse
                            </ul>
                        </x-frontend.content-card>
                    </aside>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
