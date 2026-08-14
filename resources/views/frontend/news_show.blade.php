<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            :title="$article->title"
            :subtitle="'Oleh ' . ($article->author ?? 'Admin') . ' pada ' . ($article->published_at ? $article->published_at->format('d F Y H:i') : '-')"
            :breadcrumbs="[
                ['label' => 'Berita', 'url' => route('news')],
                ['label' => $article->title],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {{-- Artikel & Komentar --}}
                    <div class="lg:col-span-2 space-y-6">
                        <x-frontend.content-card>
                            @if ($article->image)
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                    class="w-full h-72 md:h-96 object-cover rounded-2xl mb-6">
                            @endif

                            <div class="prose max-w-none text-base text-slate-700 leading-relaxed">
                                {!! $article->content !!}
                            </div>

                            <div class="mt-8 text-center">
                                <a href="{{ route('news') }}"
                                    class="inline-flex items-center px-5 py-2.5 rounded-full border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-all">
                                    <i class="fa-solid fa-arrow-left mr-2 text-[10px]"></i>
                                    Kembali ke Berita
                                </a>
                            </div>
                        </x-frontend.content-card>

                        {{-- Komentar --}}
                        <x-frontend.content-card eyebrow="Komentar ({{ $article->comments()->where('is_approved', true)->count() }})">
                            @if (session('success_comment'))
                                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl relative mb-6 text-sm" role="alert">
                                    <strong class="font-semibold">Berhasil!</strong>
                                    <span class="block sm:inline">{{ session('success_comment') }}</span>
                                </div>
                            @endif

                            <div class="space-y-4 mb-8">
                                @forelse ($article->comments()->where('is_approved', true)->orderBy('created_at', 'asc')->get() as $comment)
                                    <div class="p-4 rounded-xl bg-slate-50">
                                        <div class="flex items-center mb-1.5">
                                            <div class="text-sm font-semibold text-slate-900">
                                                {{ $comment->guest_name ?? ($comment->user->name ?? 'Anonim') }}
                                            </div>
                                            <div class="text-xs text-slate-500 ml-3">
                                                {{ $comment->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                        <p class="text-base text-slate-700 leading-relaxed">{{ $comment->content }}</p>
                                    </div>
                                @empty
                                    <p class="text-sm text-slate-500 text-center py-4">Belum ada komentar yang disetujui. Jadilah yang pertama berkomentar!</p>
                                @endforelse
                            </div>

                            <h4 class="text-sm font-semibold text-slate-900 mb-4">Tinggalkan Komentar Anda</h4>
                            <form action="{{ route('comments.store', $article->slug) }}" method="POST"
                                class="p-5 rounded-2xl bg-slate-50 space-y-4">
                                @csrf
                                @guest
                                    <div>
                                        <label for="guest_name" class="block text-xs font-medium text-slate-700 mb-1">Nama Anda</label>
                                        <input type="text" name="guest_name" id="guest_name"
                                            class="block w-full rounded-lg border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]"
                                            value="{{ old('guest_name') }}" required>
                                        @error('guest_name')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="guest_email" class="block text-xs font-medium text-slate-700 mb-1">Email Anda</label>
                                        <input type="email" name="guest_email" id="guest_email"
                                            class="block w-full rounded-lg border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]"
                                            value="{{ old('guest_email') }}" required>
                                        @error('guest_email')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endguest
                                <div>
                                    <label for="content_comment_form" class="block text-xs font-medium text-slate-700 mb-1">Komentar Anda</label>
                                    <textarea name="content" id="content_comment_form" rows="5"
                                        class="block w-full rounded-lg border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]" required>{{ old('content') }}</textarea>
                                    @error('content')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit"
                                    class="inline-flex items-center px-5 py-2.5 rounded-xl font-semibold text-xs text-white uppercase tracking-widest bg-[var(--color-primary)] hover:bg-[var(--color-primary-dark)] transition-all">
                                    Kirim Komentar
                                </button>
                            </form>
                        </x-frontend.content-card>
                    </div>

                    {{-- Sidebar --}}
                    <aside>
                        <x-frontend.content-card eyebrow="Berita Terbaru">
                            <ul class="space-y-3">
                                @foreach ($latestNews as $latest)
                                    <li>
                                        <a href="{{ route('news.show', $latest->slug) }}"
                                            class="block text-sm text-slate-700 hover:text-[var(--color-primary)] transition-colors font-medium">
                                            {{ Str::limit($latest->title, 60) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </x-frontend.content-card>
                    </aside>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
