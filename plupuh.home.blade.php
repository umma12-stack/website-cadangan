<x-app-layout>
    @php
        // Siapkan data untuk hero slider (untuk Alpine)
        $heroSlides = $sliders->map(function ($s) {
            return [
                'image' => $s->image ? \Illuminate\Support\Facades\Storage::url($s->image) : null,
                'title' => $s->title,
                'description' => $s->description,
            ];
        });

        // Avatar & nama kepala desa
        $avatarPath = $avatarKepalaDesa->content ?? 'images/logo.png';
        $namaKades = $namaKepalaDesa->content ?? 'Kepala Desa';
        $periodeKades = $periodeKepalaDesa->content ?? '2025 - 2029';

        // Nama desa
        $villageTitle = $villageName->content ?? 'Nama Desa';

        // Phone (untuk tel: dan WA)
        $cleanPhoneNumber = null;
        if ($contactPhone && $contactPhone->content) {
            $cleanPhoneNumber = preg_replace('/[^0-9+]/', '', $contactPhone->content);
        }
    @endphp

    {{-- WRAPPER UTAMA LIGHT MODE --}}
    <div class="bg-slate-100 text-slate-800">

        {{-- ======================================================
            HERO + SLIDER (LIGHT MODE)
        ======================================================= --}}
        <section id="hero" class="relative overflow-hidden min-h-[80vh] flex items-center" x-data="{
            active: 0,
            slides: {{ $heroSlides->toJson() }},
            next() { if (this.slides.length) this.active = (this.active + 1) % this.slides.length },
            prev() { if (this.slides.length) this.active = (this.active - 1 + this.slides.length) % this.slides.length }
        }"
            x-init="if (slides.length > 1) { setInterval(() => next(), 7000); }">

            {{-- Background --}}
            <div class="absolute inset-0">
                <template x-if="slides.length">
                    <div class="w-full h-full bg-cover bg-center transition-all duration-700"
                        :style="slides[active].image ? `background-image:url('${slides[active].image}')` : ''">
                    </div>
                </template>

                <template x-if="!slides.length">
                    <div class="w-full h-full bg-gradient-to-br from-slate-50 via-slate-100 to-slate-50"></div>
                </template>

                {{-- Overlay lebih terang --}}
                <div class="absolute inset-0 bg-gradient-to-t from-white/70 via-white/50 to-white/10"></div>
            </div>

            {{-- Content --}}
            <div class="relative z-10 w-full">
                <div
                    class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 flex flex-col md:flex-row gap-10 items-center">
                    {{-- Left: Text --}}
                    <div class="flex-1 space-y-6" data-aos="fade-right">
                        <div
                            class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-100 px-3 py-1 rounded-full text-xs md:text-sm text-emerald-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Portal Resmi {{ $villageTitle }}</span>
                        </div>

                        <h1 class="text-3xl md:text-5xl lg:text-6xl font-semibold leading-tight text-slate-900"
                            x-text="slides.length && slides[active].description 
                            ? slides[active].title 
                            : 'Selamat Datang di Desa, '">
                            {{-- Selamat Datang di --}}
                            {{-- <span class="text-emerald-600">{{ $villageTitle }}</span> --}}
                        </h1>


                        <p class="text-sm md:text-base text-slate-600 max-w-xl"
                            x-text="slides.length && slides[active].description 
        ? slides[active].description 
        : 'Akses informasi, pelayanan administrasi, dan program desa dalam satu platform terpadu. Transparan, cepat, dan mudah diakses oleh seluruh warga.'">
                        </p>

                        {{-- CTA --}}
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('surat-online.index') }}"
                                class="inline-flex items-center justify-center px-5 py-3 rounded-full text-sm font-medium bg-primary hover:bg-primary-700 text-white shadow-lg shadow-primary-300/40 transition-all">
                                Ajukan Surat Online
                                <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                            </a>
                            <a href="{{ route('service-procedures') }}"
                                class="inline-flex items-center justify-center px-5 py-3 rounded-full text-sm font-medium border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 transition-all">
                                Jelajahi Layanan Desa
                            </a>
                        </div>
                    </div>

                    {{-- Right: Info Card --}}
                    <div class="w-full md:w-80 lg:w-96" data-aos="fade-left">
                        <div
                            class="bg-white/90 backdrop-blur-xl rounded-2xl border border-slate-200 p-5 shadow-xl space-y-5">
                            {{-- Kepala Desa --}}
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-14 h-14 rounded-full overflow-hidden border-2 border-primary-400 bg-slate-100">
                                    <img src="{{ asset('storage/' . $avatarPath) }}"
                                        alt="Kepala Desa {{ $namaKades }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-400 uppercase tracking-widest">Sambutan</p>
                                    <h3 class="text-sm font-semibold text-slate-900">{{ $namaKades }}</h3>
                                    <p class="text-[11px] text-slate-500">Kepala Desa {{ $villageTitle }}</p>
                                    <p class="text-[11px] text-slate-500">Periode: {{ $periodeKades }}</p>
                                </div>
                            </div>

                            {{-- Sekilas Desa --}}
                            <div class="text-xs text-slate-600 space-y-2 max-h-40 overflow-y-auto custom-scroll">
                                {!! $sekilasDesa->content ??
                                    '<p>Puji syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa sehingga portal resmi desa ini dapat hadir sebagai jembatan informasi dan layanan bagi seluruh warga.</p>' !!}
                            </div>


                            <p class="text-[11px] text-slate-500 border-t border-slate-200 pt-3">
                                Jam layanan kantor: <span class="font-semibold text-slate-800">Senin–Jumat, 08.00–15.00
                                    WIB</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slider nav (jika lebih dari 1) --}}
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-3" x-show="slides.length > 1">
                <button @click="prev"
                    class="w-8 h-8 rounded-full bg-white/80 hover:bg-white shadow flex items-center justify-center text-xs text-slate-700 border border-slate-200">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div class="flex gap-1.5">
                    <template x-for="(s, i) in slides" :key="i">
                        <button @click="active = i" class="w-2.5 h-2.5 rounded-full border border-slate-400"
                            :class="i === active ? 'bg-slate-700' : 'bg-slate-200'"></button>
                    </template>
                </div>
                <button @click="next"
                    class="w-8 h-8 rounded-full bg-white/80 hover:bg-white shadow flex items-center justify-center text-xs text-slate-700 border border-slate-200">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </section>

        {{-- ======================================================
            QUICK ACTIONS (LIGHT MODE)
        ======================================================= --}}
        <section id="akses-cepat" class="bg-slate-50 border-t border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4" data-aos="fade-up">
                    <a href="{{ route('surat-online.index') }}"
                        class="group flex flex-col items-center justify-center rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 hover:border-primary-300 p-4 text-center transition-all shadow-sm hover:shadow-md">
                        <i
                            class="fa-solid fa-file-signature text-lg mb-2 text-primary group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs md:text-sm font-medium text-slate-800">Pengajuan Surat</span>
                        <span class="mt-1 text-[11px] text-slate-500">Ajukan berbagai jenis surat secara online.</span>
                    </a>

                    <a href="{{ route('service-procedures') }}"
                        class="group flex flex-col items-center justify-center rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 hover:border-primary-300 p-4 text-center transition-all shadow-sm hover:shadow-md">
                        <i
                            class="fa-solid fa-list-check text-lg mb-2 text-primary group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs md:text-sm font-medium text-slate-800">Prosedur Layanan</span>
                        <span class="mt-1 text-[11px] text-slate-500">Lihat alur & persyaratan layanan.</span>
                    </a>

                    <a href="{{ route('aduan.index') }}"
                        class="group flex flex-col items-center justify-center rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 hover:border-primary-300 p-4 text-center transition-all shadow-sm hover:shadow-md">
                        <i
                            class="fa-solid fa-comments text-lg mb-2 text-primary group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs md:text-sm font-medium text-slate-800">Pengaduan Warga</span>
                        <span class="mt-1 text-[11px] text-slate-500">Sampaikan aspirasi & keluhan Anda.</span>
                    </a>

                    <a href="{{ route('data-pembangunan.index') }}"
                        class="group flex flex-col items-center justify-center rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 hover:border-primary-300 p-4 text-center transition-all shadow-sm hover:shadow-md">
                        <i
                            class="fa-solid fa-database text-lg mb-2 text-primary group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs md:text-sm font-medium text-slate-800">Data Pembangunan</span>
                        <span class="mt-1 text-[11px] text-slate-500">Informasi program & pembangunan desa.</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ======================================================
            STATISTIK DESA (LIGHT)
        ======================================================= --}}
        <section id="statistik" class="bg-white py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-semibold text-slate-900">Statistik Desa</h2>
                        <p class="text-sm text-slate-600 mt-1">
                            Gambaran singkat kondisi {{ $villageTitle }} berdasarkan data terakhir.
                        </p>
                    </div>
                </div>

                @if ($dataStatistik->count())
                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up">
                        @foreach ($dataStatistik as $index => $statistik)
                            @php
                                $colorSchemes = [
                                    [
                                        'bg' => 'from-blue-50 to-blue-100',
                                        'accent' => 'bg-primary-500',
                                        'text' => 'text-blue-600',
                                    ],
                                    [
                                        'bg' => 'from-emerald-50 to-emerald-100',
                                        'accent' => 'bg-emerald-500',
                                        'text' => 'text-emerald-600',
                                    ],
                                    [
                                        'bg' => 'from-violet-50 to-violet-100',
                                        'accent' => 'bg-violet-500',
                                        'text' => 'text-violet-600',
                                    ],
                                    [
                                        'bg' => 'from-orange-50 to-orange-100',
                                        'accent' => 'bg-orange-500',
                                        'text' => 'text-orange-600',
                                    ],
                                ];
                                $scheme = $colorSchemes[$index % count($colorSchemes)];
                            @endphp

                            <div class="group relative" data-aos="zoom-in" data-aos-delay="{{ $index * 80 }}">
                                <div
                                    class="bg-gradient-to-br {{ $scheme['bg'] }} rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg p-6 transition-all duration-300">
                                    <div class="flex items-start justify-between gap-4 mb-4">
                                        <div>
                                            <p class="text-[11px] text-slate-400 uppercase tracking-widest mb-1">
                                                Statistik
                                            </p>
                                            <h3 class="text-base font-semibold text-slate-900">
                                                {{ $statistik->nama_statistik }}
                                            </h3>
                                        </div>
                                        @if ($statistik->icon)
                                            <div
                                                class="w-9 h-9 rounded-xl bg-white/70 border border-slate-200 flex items-center justify-center text-lg {{ $scheme['text'] }}">
                                                <i class="{{ $statistik->icon }}"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-baseline gap-2 mb-2">
                                        <p class="text-2xl font-semibold text-slate-900">
                                            {{ $statistik->formatted_jumlah }}
                                        </p>
                                        @if ($statistik->satuan)
                                            <span class="text-xs text-slate-600">
                                                {{ $statistik->satuan }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-xs text-slate-600">
                                        {{ $statistik->deskripsi ?? 'Jumlah ' . $statistik->nama_statistik }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Data statistik belum tersedia.</p>
                @endif
            </div>
        </section>

        {{-- ======================================================
            PROGRAM DESA (LIGHT)
        ======================================================= --}}
        <section id="program-desa" class="bg-slate-50 py-16 border-y border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-semibold text-slate-900">Program Unggulan Desa</h2>
                        <p class="text-sm text-slate-600 mt-1">
                            Deretan program kerja yang sedang dan akan dijalankan untuk kemajuan desa.
                        </p>
                    </div>
                </div>

                @if ($programDesa->count())
                    <div class="grid md:grid-cols-2 gap-6" data-aos="fade-up">
                        @foreach ($programDesa as $index => $program)
                            <div class="bg-white border border-slate-200 rounded-2xl p-5 flex gap-4 shadow-sm">
                                <div
                                    class="flex-shrink-0 w-10 h-10 rounded-full bg-primary-50 border border-primary-200 flex items-center justify-center font-semibold text-sm text-emerald-700">
                                    {{ $program->urutan }}
                                </div>
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900 mb-1">
                                        {{ $program->name }}
                                    </h3>
                                    <p class="text-sm text-slate-600">
                                        {{ $program->deskripsi }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Belum ada program desa yang terdaftar.</p>
                @endif
            </div>
        </section>

        {{-- ======================================================
            POTENSI DESA (LIGHT)
        ======================================================= --}}
        <section id="potensi" class="bg-white py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-semibold text-slate-900">
                            Potensi {{ $villageTitle }}
                        </h2>
                        <p class="text-sm text-slate-600 mt-1">
                            Sumber daya dan keunggulan yang dimiliki desa.
                        </p>
                    </div>
                    <a href="{{ route('potentials') }}"
                        class="inline-flex items-center text-sm text-primary hover:text-primary-800">
                        Lihat semua potensi
                        <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>

                @if ($potentials->count())
                    <div class="grid md:grid-cols-3 gap-6" data-aos="fade-up">
                        @foreach ($potentials as $index => $potential)
                            <div
                                class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition-transform hover:-translate-y-1 duration-300">
                                @if ($potential->image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($potential->image) }}"
                                        alt="{{ $potential->title }}" class="w-full h-40 object-cover">
                                @else
                                    <div
                                        class="w-full h-40 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
                                        Tidak ada gambar
                                    </div>
                                @endif

                                <div class="p-5 flex flex-col gap-2">
                                    <h3 class="text-base font-semibold text-slate-900">
                                        {{ $potential->title }}
                                    </h3>
                                    <p class="text-xs text-slate-600">
                                        {!! \Illuminate\Support\Str::limit($potential->description, 120) !!}
                                    </p>
                                    <a href="{{ route('potentials') }}"
                                        class="mt-2 inline-flex items-center text-xs text-primary hover:text-primary-800">
                                        Selengkapnya
                                        <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Belum ada data potensi desa.</p>
                @endif
            </div>
        </section>

        {{-- ======================================================
            BERITA & PENGUMUMAN (LIGHT)
        ======================================================= --}}
        <section id="berita" class="bg-slate-50 py-16 border-y border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-semibold text-slate-900">Berita & Pengumuman</h2>
                        <p class="text-sm text-slate-600 mt-1">
                            Informasi terkini mengenai kegiatan dan kebijakan desa.
                        </p>
                    </div>
                    <a href="{{ route('news') }}"
                        class="inline-flex items-center text-sm text-primary hover:text-primary-800">
                        Lihat semua berita
                        <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>

                @if ($news->count())
                    <div class="grid md:grid-cols-3 gap-6" data-aos="fade-up">
                        @foreach ($news as $index => $article)
                            <article
                                class="bg-white border border-slate-200 rounded-2xl overflow-hidden flex flex-col shadow-sm hover:shadow-lg transition-shadow duration-300">
                                @if ($article->image)
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                        class="w-full h-40 object-cover">
                                @else
                                    <div
                                        class="w-full h-40 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
                                        Tidak ada gambar
                                    </div>
                                @endif

                                <div class="p-5 flex flex-col flex-1">
                                    <p class="text-[11px] text-slate-500 mb-1">
                                        {{ $article->published_at ? $article->published_at->format('d F Y') : '-' }}
                                    </p>
                                    <h3 class="text-sm font-semibold mb-2 text-slate-900 line-clamp-2">
                                        <a href="{{ route('news.show', $article->slug) }}"
                                            class="hover:text-emerald-700">
                                            {{ \Illuminate\Support\Str::limit($article->title, 60) }}
                                        </a>
                                    </h3>
                                    <p class="text-xs text-slate-600 line-clamp-3 flex-1">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 110) }}
                                    </p>
                                    <a href="{{ route('news.show', $article->slug) }}"
                                        class="mt-3 inline-flex items-center text-xs text-primary hover:text-primary-800">
                                        Baca selengkapnya
                                        <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Belum ada berita yang dipublikasikan.</p>
                @endif
            </div>
        </section>

        {{-- ======================================================
            GALERI (LIGHT)
        ======================================================= --}}
        <section id="galeri" class="bg-white py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-semibold text-slate-900">
                            Galeri {{ $villageTitle }}
                        </h2>
                        <p class="text-sm text-slate-600 mt-1">
                            Dokumentasi kegiatan dan momen penting desa.
                        </p>
                    </div>
                    <a href="{{ route('gallery') }}"
                        class="inline-flex items-center text-sm text-primary hover:text-primary-800">
                        Lihat semua galeri
                        <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>

                @if ($homepageGalleries->count())
                    <div class="grid md:grid-cols-3 gap-6" data-aos="fade-up">
                        @foreach ($homepageGalleries as $index => $gallery)
                            <div
                                class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 group">
                                <a href="{{ route('gallery.show', $gallery->slug) }}" class="block">
                                    @if ($gallery->cover_image)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->cover_image) }}"
                                            alt="Sampul {{ $gallery->name }}"
                                            class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-500">
                                    @elseif ($gallery->images->isNotEmpty())
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->images->first()->path) }}"
                                            alt="Sampul {{ $gallery->name }}"
                                            class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div
                                            class="w-full h-40 flex items-center justify-center bg-slate-100 text-slate-400 text-sm">
                                            Tidak ada gambar
                                        </div>
                                    @endif

                                    <div class="p-5">
                                        <h4 class="text-sm font-semibold text-slate-900 mb-1">
                                            {{ \Illuminate\Support\Str::limit($gallery->name, 40) }}
                                        </h4>
                                        <p class="text-[11px] text-slate-500 mb-1">
                                            {{ $gallery->images->count() }} foto
                                        </p>
                                        <span
                                            class="inline-flex items-center text-[11px] text-primary group-hover:text-primary-800">
                                            Lihat galeri
                                            <i class="fa-solid fa-arrow-right ml-1 text-[9px]"></i>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Belum ada galeri yang ditampilkan.</p>
                @endif
            </div>
        </section>

        {{-- ======================================================
            KONTAK & LOKASI (LIGHT)
        ======================================================= --}}
        <section id="kontak" class="bg-slate-50 py-16 border-t border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-10 items-start">
                {{-- Map --}}
                <div data-aos="fade-right">
                    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden h-72 md:h-80 shadow-sm">
                        @if ($googleMapsEmbedUrl)
                            <iframe src="{{ $googleMapsEmbedUrl }}" width="100%" height="100%"
                                style="min-height: 300px; border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade" class="rounded-none"></iframe>
                        @else
                            <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400 text-sm"
                                style="min-height: 300px;">
                                Peta belum diatur atau koordinat tidak valid.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Contact Info --}}
                <div data-aos="fade-left" class="space-y-5">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-semibold text-slate-900 mb-2">Kontak & Lokasi</h2>
                        <p class="text-sm text-slate-600">
                            Hubungi kami atau kunjungi kantor desa pada jam operasional.
                        </p>
                    </div>

                    <div class="space-y-4 text-sm text-slate-700">
                        {{-- Alamat --}}
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1 text-primary"></i>
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-widest mb-0.5">Alamat</p>
                                <p class="text-sm">
                                    @if ($contactAddress && $contactAddress->content)
                                        {!! $contactAddress->content !!}
                                    @else
                                        Alamat belum diatur.
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-envelope mt-1 text-primary"></i>
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-widest mb-0.5">Email</p>
                                <p class="text-sm">
                                    @if ($contactEmail && $contactEmail->content)
                                        <a href="mailto:{{ strip_tags($contactEmail->content) }}"
                                            class="text-primary hover:underline">
                                            {{ strip_tags($contactEmail->content) }}
                                        </a>
                                    @else
                                        Email belum diatur.
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Telepon --}}
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-phone mt-1 text-primary"></i>
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-widest mb-0.5">Telepon</p>
                                <p class="text-sm">
                                    @if ($contactPhone && $contactPhone->content)
                                        @php
                                            $cleanPhoneNumber = preg_replace('/[^0-9+]/', '', $contactPhone->content);
                                        @endphp
                                        <a href="tel:{{ $cleanPhoneNumber }}" class="text-primary hover:underline">
                                            {{ strip_tags($contactPhone->content) }}
                                        </a>
                                    @else
                                        Telepon belum diatur.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- CTA --}}
                    <div class="flex flex-wrap gap-3 pt-2">
                        @if (!empty($cleanPhoneNumber))
                            <a href="https://wa.me/{{ ltrim($cleanPhoneNumber, '+') }}" target="_blank"
                                class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-xs font-medium text-white transition-all shadow">
                                <i class="fa-brands fa-whatsapp mr-2"></i>
                                Hubungi via WhatsApp
                            </a>
                        @endif
                        <a href="#hero"
                            class="inline-flex items-center px-4 py-2 rounded-full border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-all">
                            <i class="fa-solid fa-arrow-up mr-2 text-[10px]"></i>
                            Kembali ke atas
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
