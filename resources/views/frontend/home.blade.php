<x-app-layout>
    {{-- Hero Slider Section --}}
    <div class="bg-white dark:bg-gray-900 p-3 md:p-5 lg:p-6 pb-0">
        <div class="relative w-full overflow-hidden h-[85vh] rounded-[2rem] md:rounded-[3rem] shadow-2xl"
            x-data="{ activeSlide: 0, slides: {{ $sliders->toJson() }} }" x-init="if (slides.length > 1) {
                setInterval(() => {
                    activeSlide = (activeSlide + 1) % slides.length;
                }, 6000);
            }">
            {{-- Slides --}}
            @forelse ($sliders as $index => $slider)
                <div x-show="activeSlide === {{ $index }}"
                    x-transition:enter="transition ease-out duration-[2000ms]"
                    x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-1000" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-105"
                    class="absolute inset-0 w-full h-full bg-cover bg-center bg-no-repeat flex items-center justify-center"
                    style="background-image: url('{{ Storage::url($slider->image) }}');">

                    {{-- Soft Gradient Overlay to match the image style --}}
                    <div class="absolute inset-0 bg-black/20"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-black/10"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-transparent"></div>

                    {{-- Title & Description --}}
                    <div
                        class="relative z-10 w-full h-full flex flex-col items-center justify-center px-4 md:px-8 mt-[-4rem]">
                        <div class="text-center max-w-4xl mx-auto mb-8">
                            <h1 class="text-4xl md:text-6xl lg:text-[4.5rem] font-extrabold text-white mb-6 leading-tight font-serif drop-shadow-xl"
                                style="font-family: 'Playfair Display', Georgia, serif;">
                                {{ $slider->title }}
                            </h1>
                            <p
                                class="text-base md:text-xl lg:text-2xl text-white/95 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-md">
                                {{ $slider->description }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="relative w-full overflow-hidden h-full flex items-center justify-center bg-gray-100">
                    <p class="text-gray-600 text-xl font-medium">Tidak ada slider aktif yang tersedia.</p>
                </div>
            @endforelse

            {{-- Menus Overlay - Re-styled as sleek pill buttons --}}
            @if ($sliders->count() > 0)
                <div
                    class="absolute inset-x-0 top-1/2 mt-16 md:mt-24 flex flex-col items-center justify-center z-20 pointer-events-none px-4">
                    <div
                        class="pointer-events-auto w-full max-w-4xl mx-auto flex flex-wrap items-center justify-center gap-3 md:gap-4">

                        {{-- Menu Item 2 --}}
                        <a href="{{ route('service-procedures') }}"
                            class="group flex items-center px-5 py-3 md:px-6 md:py-3.5 bg-white/20 backdrop-blur-md text-white border border-white/40 rounded-full hover:bg-white/30 transition-all duration-300 shadow-xl hover:shadow-2xl hover:-translate-y-1">
                            <svg class="h-5 w-5 mr-2 md:mr-2.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            <span class="text-sm md:text-base font-semibold tracking-wide">Prosedur Layanan</span>
                        </a>

                        {{-- Menu Item 3 --}}
                        <a href="{{ route('aduan.index') }}"
                            class="group flex items-center px-5 py-3 md:px-6 md:py-3.5 bg-white/20 backdrop-blur-md text-white border border-white/40 rounded-full hover:bg-white/30 transition-all duration-300 shadow-xl hover:shadow-2xl hover:-translate-y-1">
                            <svg class="h-5 w-5 mr-2 md:mr-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                            </svg>
                            <span class="text-sm md:text-base font-semibold tracking-wide">Aduan/Laporan</span>
                        </a>

                        {{-- Menu Item 4 --}}
                        <a href="{{ route('data-pembangunan.index') }}"
                            class="group flex items-center px-5 py-3 md:px-6 md:py-3.5 bg-white/20 backdrop-blur-md text-white border border-white/40 rounded-full hover:bg-white/30 transition-all duration-300 shadow-xl hover:shadow-2xl hover:-translate-y-1">
                            <svg class="h-5 w-5 mr-2 md:mr-2.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                            </svg>
                            <span class="text-sm md:text-base font-semibold tracking-wide">Data Pembangunan</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- Controls Wrapper (Dots on Right) --}}
            <div
                class="absolute bottom-6 md:bottom-10 left-6 right-8 md:right-12 flex justify-end items-center z-20 pointer-events-none">
                {{-- Dots to match the image (bottom right) --}}
                @if ($sliders->count() > 1)
                    <div
                        class="flex space-x-2.5 pointer-events-auto bg-black/30 backdrop-blur-sm px-4 py-2.5 rounded-full">
                        @foreach ($sliders as $index => $slider)
                            <button @click="activeSlide = {{ $index }}"
                                :class="activeSlide === {{ $index }} ?
                                    'w-6 h-2.5 bg-green-500' :
                                    'w-2.5 h-2.5 bg-white/80 hover:bg-white'"
                                class="rounded-full transition-all duration-300 shadow-sm focus:outline-none"></button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Tombol Navigasi (Kiri Kanan) --}}
            @if ($sliders->count() > 1)
                <button @click="activeSlide = (activeSlide - 1 + slides.length) % slides.length"
                    class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/30 backdrop-blur-md text-white p-3 rounded-full z-20 hidden md:flex items-center justify-center transition-all shadow-lg border border-white/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </button>
                <button @click="activeSlide = (activeSlide + 1) % slides.length"
                    class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/30 backdrop-blur-md text-white p-3 rounded-full z-20 hidden md:flex items-center justify-center transition-all shadow-lg border border-white/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            @endif
        </div>
    </div>

    {{-- Statistik --}}
    <section class="py-16 md:py-24 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6 max-w-5xl">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12">
                @forelse ($dataStatistik as $index => $statistik)
                    @php
                        $iconColors = [
                            ['bg-blue-50 dark:bg-blue-900/20', 'text-blue-500 dark:text-blue-400'],
                            ['bg-orange-50 dark:bg-orange-900/20', 'text-orange-500 dark:text-orange-400'],
                            ['bg-green-50 dark:bg-green-900/20', 'text-green-500 dark:text-green-400'],
                            ['bg-purple-50 dark:bg-purple-900/20', 'text-purple-500 dark:text-purple-400'],
                        ];
                        $colorGroup = $iconColors[$index % 4];
                        $bgClass = $colorGroup[0];
                        $textClass = $colorGroup[1];
                    @endphp

                    <div class="flex flex-col items-center justify-start text-center group" data-aos="zoom-in"
                        data-aos-delay="{{ 100 * ($index + 1) }}">
                        {{-- Circular Icon Badge --}}
                        <div
                            class="w-12 h-12 md:w-14 md:h-14 rounded-full {{ $bgClass }} flex items-center justify-center mb-4 transition-transform duration-300 group-hover:scale-110">
                            @if ($statistik->icon)
                                <i class="{{ $statistik->icon }} text-xl md:text-2xl {{ $textClass }}"></i>
                            @else
                                {{-- Default SVG Icon --}}
                                <svg class="w-6 h-6 md:w-7 md:h-7 {{ $textClass }}" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            @endif
                        </div>

                        {{-- Value / Number --}}
                        <h3
                            class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-1.5 flex items-baseline justify-center">
                            {{ $statistik->formatted_jumlah }}
                            @if ($statistik->satuan)
                                <span class="text-lg md:text-xl font-bold ml-1">{{ $statistik->satuan }}</span>
                            @endif
                        </h3>

                        {{-- Label / Deskripsi Utama --}}
                        <p class="text-sm md:text-base text-gray-800 dark:text-gray-200">
                            {{ $statistik->nama_statistik }}
                        </p>

                        {{-- Optional Subtext / Deskripsi Tambahan --}}
                        @if ($statistik->deskripsi)
                            <p class="text-xs md:text-sm text-gray-500 dark:text-gray-400 mt-1">
                                {{ $statistik->deskripsi }}
                            </p>
                        @endif
                    </div>
                @empty
                    {{-- Fallback jika tidak ada data statistik --}}
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 font-medium">Data statistik belum tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Sambutan & Program Desa Section -->
    <section class="py-16 md:py-24 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
                <!-- Kiri: Profil & Sambutan (5 kolom di lg) -->
                <div class="lg:col-span-5 flex flex-col gap-6 md:gap-8">
                    <!-- Kepala Desa Profile -->
                    <div
                        class="bg-primary dark:bg-primary-dark rounded-[2rem] p-2 md:p-4 shadow-xl flex flex-col items-center justify-center text-center overflow-hidden">
                        <!-- Avatar -->
                        <div
                            class="relative z-10 w-32 h-32 md:w-44 md:h-44 mb-6 rounded-full overflow-hidden border-[4px] border-white/30 shadow-xl transform transition duration-500 hover:scale-105">
                            @php
                                $avatarKepalaDesa = $avatarKepalaDesa->content ?? 'images/logo.png';
                            @endphp
                            <img src="{{ asset('storage/' . $avatarKepalaDesa) }}" alt="Avatar Kepala Desa"
                                class="w-full h-full object-cover">
                        </div>

                        <!-- Profile Info (Glassmorphism card) -->
                        <div
                            class="relative z-10 bg-white/20 backdrop-blur-lg rounded-2xl p-5 border border-white/30 shadow-xl w-full max-w-[90%] mx-auto transform transition duration-500 hover:-translate-y-1">
                            <h3 class="text-xl md:text-2xl font-extrabold text-white mb-1 drop-shadow-md">
                                {{ $namaKepalaDesa->content ?? 'Bp. Kades' }}
                            </h3>
                            <p
                                class="text-white/90 font-semibold text-xs md:text-sm uppercase tracking-widest mb-2 drop-shadow-sm">
                                Kepala Desa</p>
                            <p
                                class="inline-block bg-white/20 rounded-full px-4 py-1 text-white text-xs font-medium border border-white/10">
                                Periode: {{ $periodeKepalaDesa->content ?? '2025 - 2029' }}
                            </p>
                        </div>
                    </div>

                    <!-- Sambutan Card -->
                    <div
                        class="bg-slate-50 dark:bg-gray-800 rounded-[2rem] p-8 shadow-sm border border-gray-100 dark:border-gray-700 flex-1">
                        <h2 class="text-2xl md:text-3xl font-serif font-bold text-gray-900 dark:text-white mb-6">
                            Sambutan</h2>
                        <div
                            class="prose prose-lg max-w-none text-gray-600 dark:text-gray-300 leading-relaxed text-sm md:text-base">
                            {!! $sekilasDesa->content ??
                                '<p>Puji syukur kita panjatkan kehadirat Allah SWT, karena atas berkat dan rahmat-Nya kita masih diberikan kesehatan dan kesempatan untuk menjalankan tugas sebagai pelayan masyarakat di Desa.</p><p>Mari bersama-sama kita bangun Desa Kedungwungu yang lebih baik, maju, dan sejahtera. Dengan kerjasama dan gotong royong, tidak ada yang tidak mungkin untuk kita wujudkan.</p>' !!}
                        </div>
                    </div>
                </div>

                <!-- Kanan: Program Desa (7 kolom di lg) -->
                <div class="lg:col-span-7 h-full">
                    <div
                        class="bg-slate-50 dark:bg-gray-800 rounded-[2rem] p-8 md:p-10 shadow-sm border border-gray-100 dark:border-gray-700 h-full">
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-8">Program Desa</h2>
                        <div class="space-y-8">
                            @forelse ($programDesa as $index => $program)
                                <div class="flex items-start gap-5">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 bg-primary/10 dark:bg-primary/20 text-primary rounded-full flex items-center justify-center font-bold text-lg">
                                        {{ $program->urutan }}
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                            {{ $program->name }}
                                        </h4>
                                        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                                            {{ $program->deskripsi }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">Tidak ada program desa yang tersedia.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="berita-terbaru" class="py-20 md:py-24 bg-slate-50 dark:bg-gray-900/50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Berita Terbaru
                </h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-lg">Ikuti terus berita, acara, dan
                    informasi terbaru dari desa kami.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($news as $index => $article)
                    <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 group flex flex-col"
                        data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">

                        <!-- Image Section with Badge -->
                        <div class="relative w-full h-56 overflow-hidden">
                            @if ($article->image)
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div
                                    class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 transition-transform duration-700 group-hover:scale-110">
                                    <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            @endif
                            <!-- Category Badge -->
                            <div class="absolute top-4 left-4">
                                <span
                                    class="bg-green-500/90 text-white text-xs font-medium px-3 py-1 rounded-full shadow-sm backdrop-blur-sm">
                                    {{ $article->category->name ?? 'Berita' }}
                                </span>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6 md:p-8 flex-1 flex flex-col">
                            <!-- Meta: Date & Location -->
                            <div
                                class="flex items-center gap-4 text-xs font-medium text-gray-500 dark:text-gray-400 mb-4">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span>{{ $article->published_at ? $article->published_at->diffForHumans() : 'Baru saja' }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>{{ $villageName->content ?? 'Desa' }}</span>
                                </div>
                            </div>

                            <!-- Title -->
                            <h3
                                class="text-xl md:text-2xl font-serif font-bold text-gray-900 dark:text-white mb-3 leading-snug group-hover:text-primary transition-colors">
                                <a href="{{ route('news.show', $article->slug) }}" class="focus:outline-none">
                                    {{ Str::limit($article->title, 60) }}
                                </a>
                            </h3>

                            <!-- Excerpt -->
                            <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-6 flex-1">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>

                            <!-- Footer: Read More -->
                            <div class="mt-auto">
                                <a href="{{ route('news.show', $article->slug) }}"
                                    class="inline-flex items-center gap-2 text-primary font-semibold text-sm hover:text-primary-dark transition-colors group/link">
                                    Read more
                                    <svg class="w-4 h-4 transition-transform group-hover/link:translate-x-1"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500 dark:text-gray-300 py-10">
                        Belum ada berita terbaru yang dipublikasikan.
                    </p>
                @endforelse
            </div>

            @if ($news->count() > 0)
                <div class="text-center mt-12 md:mt-16">
                    <a href="{{ route('news') }}"
                        class="inline-block text-white text-sm bg-primary font-bold py-3.5 px-8 rounded-full transition duration-300 hover:bg-primary-dark hover:shadow-lg transform hover:-translate-y-1">
                        Lihat Semua Berita
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section id="potensi" class="py-20 md:py-24 bg-slate-50 dark:bg-gray-900/50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">
                    Potensi {{ $villageName->content ?? 'Nama Desa' }}
                </h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-lg">Jelajahi keindahan dan potensi
                    terbaik yang dimiliki oleh desa kami.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($potentials as $index => $potential)
                    <div class="bg-white dark:bg-gray-800 rounded-[1.5rem] shadow-sm hover:shadow-xl overflow-hidden transition-all duration-300 group flex flex-col"
                        data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">

                        <!-- Image Section with Circular Icon Badge -->
                        <div class="relative w-full h-56 overflow-hidden">
                            @if ($potential->image)
                                <img src="{{ Storage::url($potential->image) }}" alt="{{ $potential->title }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div
                                    class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 transition-transform duration-700 group-hover:scale-110">
                                    <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            @endif
                            <!-- Circular Badge -->
                            <div class="absolute top-4 left-4">
                                <div
                                    class="bg-white/90 backdrop-blur-sm text-primary w-10 h-10 rounded-full flex items-center justify-center shadow-md">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6 md:p-8 flex-1 flex flex-col">
                            <!-- Category / Meta info -->
                            <div class="flex items-center gap-1.5 text-xs font-semibold text-primary mb-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>Potensi Unggulan</span>
                            </div>

                            <!-- Title -->
                            <h3
                                class="text-xl md:text-2xl font-serif font-bold text-gray-900 dark:text-white mb-3 leading-snug group-hover:text-primary transition-colors">
                                <a href="{{ route('potentials') }}" class="focus:outline-none">
                                    {{ $potential->title }}
                                </a>
                            </h3>

                            <!-- Excerpt -->
                            <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-6 flex-1">
                                {!! Str::limit(strip_tags($potential->description), 100) !!}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500 dark:text-gray-300 py-10">Belum ada potensi desa
                        yang ditambahkan.</p>
                @endforelse
            </div>

            @if ($potentials->count() > 0)
                <div class="text-center mt-12 md:mt-16">
                    <a href="{{ route('potentials') }}"
                        class="inline-flex items-center gap-2 text-white text-sm bg-primary font-bold py-3.5 px-8 rounded-full transition duration-300 hover:bg-primary-dark hover:shadow-lg transform hover:-translate-y-1">
                        Lihat Semua Potensi
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section id="galeri" class="py-20 md:py-24 bg-slate-50 dark:bg-gray-900/50">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                @php
                    $namaDesaFormat = str_replace(' ', '', $villageName->content ?? 'Desa');
                @endphp
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">
                    Galeri {{ $namaDesaFormat }}
                </h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-base md:text-lg">Lihat desa kami
                    melalui dokumentasi kegiatan dan potret momen-momen terbaik.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                @php
                    $homepageGalleries = App\Models\Gallery::where('is_published', true)
                        ->orderBy('created_at', 'desc')
                        ->take(6)
                        ->with('images')
                        ->get();
                @endphp

                @forelse ($homepageGalleries as $index => $gallery)
                    @php
                        $colSpanClass = '';
                        if ($index % 4 == 0) {
                            $colSpanClass = 'md:col-span-2';
                        } elseif ($index % 4 == 1) {
                            $colSpanClass = 'md:col-span-1';
                        } elseif ($index % 4 == 2) {
                            $colSpanClass = 'md:col-span-1';
                        } elseif ($index % 4 == 3) {
                            $colSpanClass = 'md:col-span-2';
                        }
                    @endphp

                    <div class="{{ $colSpanClass }} relative rounded-[1.5rem] overflow-hidden group shadow-sm hover:shadow-xl transition-all duration-300"
                        data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
                        <a href="{{ route('gallery.show', $gallery->slug) }}"
                            class="block w-full h-64 md:h-80 relative">
                            @if ($gallery->cover_image)
                                <img src="{{ Storage::url($gallery->cover_image) }}"
                                    alt="Sampul {{ $gallery->name }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @elseif ($gallery->images->isNotEmpty())
                                <img src="{{ Storage::url($gallery->images->first()->path) }}"
                                    alt="Sampul {{ $gallery->name }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-700 text-gray-500 transition-transform duration-700 group-hover:scale-110">
                                    <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            @endif

                            <!-- Gradient Overlay for Content -->
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>

                            <div
                                class="absolute bottom-0 left-0 w-full p-6 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                                <h4 class="text-xl font-bold text-white mb-1">
                                    {{ Str::limit($gallery->name, 40) }}
                                </h4>
                                <p class="text-sm text-gray-300">
                                    <i class="fas fa-camera mr-1"></i> {{ $gallery->images->count() }} Foto
                                </p>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500 dark:text-gray-400 py-10">
                        Belum ada album galeri yang dipublikasikan.
                    </p>
                @endforelse
            </div>

            @if ($homepageGalleries->count() > 0)
                <div class="text-center mt-12 md:mt-16">
                    <a href="{{ route('gallery') }}"
                        class="inline-flex items-center gap-2 text-white text-sm bg-primary font-bold py-3.5 px-8 rounded-full transition duration-300 hover:bg-primary-dark hover:shadow-lg transform hover:-translate-y-1">
                        Lihat Semua Galeri
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section id="lokasi" class="py-20 md:py-24 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12 md:mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 dark:text-white mb-4">Lokasi Kantor
                    Desa</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-base md:text-lg">Kunjungi kami untuk
                    layanan administrasi dan informasi seputar desa.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Peta Lokasi -->
                <div class="lg:col-span-2" data-aos="fade-right" data-aos-delay="100">
                    <div
                        class="bg-slate-50 dark:bg-gray-800 rounded-[2rem] p-4 shadow-sm h-full overflow-hidden border border-gray-100 dark:border-gray-700">
                        <div class="w-full h-[350px] md:h-[450px] rounded-[1.5rem] overflow-hidden">
                            @if ($googleMapsEmbedUrl)
                                <iframe src="{{ $googleMapsEmbedUrl }}" width="100%" height="100%"
                                    style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" class="w-full h-full">
                                </iframe>
                            @else
                                <div
                                    class="w-full h-full bg-gray-200 dark:bg-gray-700 flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <p>Peta belum diatur atau koordinat tidak valid.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Informasi Kontak -->
                <div class="lg:col-span-1" data-aos="fade-left" data-aos-delay="200">
                    <div
                        class="bg-primary dark:bg-primary-dark rounded-[2rem] p-8 md:p-10 shadow-xl h-full flex flex-col justify-center text-white relative overflow-hidden">
                        <!-- Dekorasi Background -->
                        <div class="absolute -top-24 -right-24 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
                        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>

                        <div class="relative z-10">
                            <h3 class="text-2xl font-serif font-bold mb-8">Informasi Kontak</h3>

                            <div class="space-y-6">
                                <!-- Alamat -->
                                <div class="flex items-start space-x-4 group">
                                    <div
                                        class="w-12 h-12 rounded-full bg-white/20 flex-shrink-0 flex items-center justify-center group-hover:bg-white group-hover:text-primary transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-white/80 text-sm font-semibold mb-1">Alamat</p>
                                        <div class="text-white text-sm md:text-base leading-relaxed">
                                            @if ($contactAddress && $contactAddress->content)
                                                {!! strip_tags($contactAddress->content) !!}
                                            @else
                                                Alamat belum diatur.
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="flex items-start space-x-4 group">
                                    <div
                                        class="w-12 h-12 rounded-full bg-white/20 flex-shrink-0 flex items-center justify-center group-hover:bg-white group-hover:text-primary transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-white/80 text-sm font-semibold mb-1">Email</p>
                                        <p class="text-white text-sm md:text-base break-all">
                                            @if ($contactEmail && $contactEmail->content)
                                                <a href="mailto:{{ strip_tags($contactEmail->content) }}"
                                                    class="hover:underline">{{ strip_tags($contactEmail->content) }}</a>
                                            @else
                                                Email belum diatur.
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <!-- Telepon -->
                                <div class="flex items-start space-x-4 group">
                                    <div
                                        class="w-12 h-12 rounded-full bg-white/20 flex-shrink-0 flex items-center justify-center group-hover:bg-white group-hover:text-primary transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-white/80 text-sm font-semibold mb-1">Telepon</p>
                                        <p class="text-white text-sm md:text-base">
                                            @if ($contactPhone && $contactPhone->content)
                                                @php $cleanPhoneNumber = preg_replace('/[^0-9+]/', '', $contactPhone->content); @endphp
                                                <a href="tel:{{ $cleanPhoneNumber }}"
                                                    class="hover:underline">{{ strip_tags($contactPhone->content) }}</a>
                                            @else
                                                Telepon belum diatur.
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
