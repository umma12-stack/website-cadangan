<x-app-layout>
    @php
        $heroSlides = $sliders->map(function ($s) {
            return [
                'image' => $s->image ? \Illuminate\Support\Facades\Storage::url($s->image) : null,
                'title' => $s->title,
                'description' => $s->description,
            ];
        });

        // Cek apakah avatar menggunakan URL storage atau path aset lokal
        $avatarPath = $avatarKepalaDesa->content ?? 'images/avatar_kades_dummy.jpg';
        $avatarUrl = \Illuminate\Support\Str::startsWith($avatarPath, 'images/') 
            ? asset($avatarPath) 
            : asset('storage/' . $avatarPath);

        $namaKades = $namaKepalaDesa->content ?? 'Kepala Desa';
        $periodeKades = $periodeKepalaDesa->content ?? '2025 - 2029';
        $villageTitle = $villageName->content ?? 'Nama Desa';

        $cleanPhoneNumber = null;
        if ($contactPhone && $contactPhone->content) {
            $cleanPhoneNumber = preg_replace('/[^0-9+]/', '', $contactPhone->content);
        }
    @endphp

    <div class="bg-white text-slate-800">
        {{-- ======================================================
            HERO SLIDER
        ======================================================= --}}
        <section id="hero" class="relative overflow-hidden bg-gradient-to-br from-emerald-800 via-slate-800 to-slate-900" 
            x-data="{
                slides: {{ $heroSlides->toJson() }},
                active: 0,
                next() { if (this.slides.length) this.active = (this.active + 1) % this.slides.length },
                prev() { if (this.slides.length) this.active = (this.active - 1 + this.slides.length) % this.slides.length }
            }"
            x-init="if (slides.length > 1) { setInterval(() => next(), 7000); }">

            <div class="absolute inset-0">
                <template x-if="slides.length">
                    <div class="w-full h-full bg-cover bg-center transition-all duration-700 opacity-20"
                        :style="slides[active].image ? `background-image:url('${slides[active].image}')` : ''">
                    </div>
                </template>
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-teal-400/10 rounded-full blur-3xl"></div>
            </div>

            <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-24 md:pt-28 md:pb-28">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/10 px-4 py-1.5 rounded-full text-xs md:text-sm text-emerald-100 mb-6">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        Portal Resmi {{ $villageTitle }}
                    </div>

                    <h1 class="text-4xl md:text-6xl font-bold leading-[1.05] text-white tracking-tight mb-6"
                        x-text="slides.length && slides[active].title ? slides[active].title : 'Ruang Layanan Digital Desa'">
                    </h1>

                    <p class="text-base text-emerald-100/70 leading-relaxed mb-8"
                        x-text="slides.length && slides[active].description ? slides[active].description : 'Akses informasi, layanan administrasi, hingga program pembangunan dalam satu platform yang transparan, cepat, dan mudah diakses.'">
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('surat-online.index') }}"
                            class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl text-sm font-semibold bg-emerald-400 hover:bg-emerald-300 text-emerald-950 transition-all">
                            Ajukan Surat Online
                            <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </a>
                        <a href="{{ route('service-procedures') }}"
                            class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl text-sm font-semibold border border-white/20 text-white hover:bg-white/10 backdrop-blur-sm transition-all">
                            Lihat Prosedur Layanan
                        </a>
                    </div>
                </div>

                @if (count($heroSlides) > 1)
                    <div class="flex items-center gap-2 mt-10">
                        <template x-for="(s, i) in slides" :key="i">
                            <button @click="active = i" class="h-1.5 rounded-full transition-all"
                                :class="i === active ? 'w-8 bg-emerald-300' : 'w-3 bg-white/20'"></button>
                        </template>
                    </div>
                @endif
            </div>
        </section>

        {{-- ======================================================
            KEUNGGULAN + SAMBUTAN KADES (SINGLE SECTION OVERLAP)
        ======================================================= --}}
        <section class="relative z-20 -mt-12 pb-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-[1.3fr_1fr] gap-6">
                    {{-- Keunggulan --}}
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_4px_25px_rgba(0,0,0,0.06)] p-6 md:p-8">
                        <p class="text-xs uppercase tracking-widest text-emerald-700 font-semibold mb-6">Kenapa memilih layanan kami</p>

                        <div class="space-y-4">
                            <div class="flex items-center gap-4 rounded-2xl bg-emerald-50/60 p-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-600 flex items-center justify-center text-white flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                </div>
                                <p class="text-sm font-medium text-slate-800">Data transparan & terverifikasi</p>
                            </div>
                            <div class="flex items-center gap-4 rounded-2xl bg-emerald-50/60 p-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-600 flex items-center justify-center text-white flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                </div>
                                <p class="text-sm font-medium text-slate-800">Pelayanan lebih cepat</p>
                            </div>
                            <div class="flex items-center gap-4 rounded-2xl bg-emerald-50/60 p-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-600 flex items-center justify-center text-white flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-8 0 4 4 0 008 0zm6 0a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                </div>
                                <p class="text-sm font-medium text-slate-800">Akses untuk semua warga</p>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 mt-6 pt-6">
                            <p class="text-xs uppercase tracking-widest text-emerald-700 font-semibold mb-3">Akses cepat</p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                                <a href="{{ route('aduan.index') }}" class="flex items-center gap-2 rounded-xl bg-slate-50 hover:bg-emerald-50 px-3 py-2.5 transition-all text-slate-700 font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Pengaduan
                                </a>
                                <a href="{{ route('data-pembangunan.index') }}" class="flex items-center gap-2 rounded-xl bg-slate-50 hover:bg-emerald-50 px-3 py-2.5 transition-all text-slate-700 font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Pembangunan
                                </a>
                                <a href="{{ route('news') }}" class="flex items-center gap-2 rounded-xl bg-slate-50 hover:bg-emerald-50 px-3 py-2.5 transition-all text-slate-700 font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Berita
                                </a>
                                <a href="{{ route('gallery') }}" class="flex items-center gap-2 rounded-xl bg-slate-50 hover:bg-emerald-50 px-3 py-2.5 transition-all text-slate-700 font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Galeri
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu Sambutan --}}
                    <div class="relative bg-gradient-to-br from-emerald-950 to-teal-900 text-white rounded-3xl p-6 md:p-8 flex flex-col justify-between overflow-hidden shadow-[0_4px_25px_rgba(0,0,0,0.08)]">
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-400/10 rounded-full blur-2xl"></div>
                        <div class="relative">
                            <div class="flex items-center gap-4 mb-5">
                                <div class="w-14 h-14 rounded-full overflow-hidden ring-2 ring-emerald-400/50 bg-emerald-800 flex-shrink-0">
                                    <img src="{{ $avatarUrl }}" alt="Kepala Desa {{ $namaKades }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <p class="text-[11px] text-emerald-300/80 uppercase tracking-widest">Sambutan</p>
                                    <h3 class="text-sm font-semibold">{{ $namaKades }}</h3>
                                    <p class="text-[11px] text-emerald-200/50">Kepala {{ $villageTitle }} · {{ $periodeKades }}</p>
                                </div>
                            </div>
                            <div class="text-xs text-emerald-50/70 leading-relaxed space-y-2 max-h-32 overflow-y-auto custom-scroll">
                                {!! $sekilasDesa->content ?? '<p>Puji syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa sehingga portal resmi desa ini dapat hadir sebagai jembatan informasi dan layanan bagi seluruh warga.</p>' !!}
                            </div>
                        </div>
                        <p class="relative text-[11px] text-emerald-200/50 border-t border-emerald-800/50 pt-4 mt-5">
                            Jam layanan kantor: <span class="font-semibold text-white">Senin–Jumat, 08.00–15.00 WIB</span>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ======================================================
            LAYANAN CEPAT
        ======================================================= --}}
        <section id="akses-cepat" class="py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-emerald-600 font-semibold">Layanan</p>
                        <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Akses Layanan Utama</h2>
                    </div>
                    <a href="{{ route('service-procedures') }}" class="inline-flex items-center text-sm font-medium text-emerald-700 hover:text-emerald-900">
                        Lihat semua layanan <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ([
                        ['route' => 'surat-online.index', 'icon' => 'fa-file-signature', 'title' => 'Pengajuan Surat', 'desc' => 'Ajukan berbagai jenis surat secara online.', 'num' => '01'],
                        ['route' => 'service-procedures', 'icon' => 'fa-list-check', 'title' => 'Prosedur Layanan', 'desc' => 'Alur dan persyaratan pelayanan desa.', 'num' => '02'],
                        ['route' => 'aduan.index', 'icon' => 'fa-comments', 'title' => 'Pengaduan Warga', 'desc' => 'Sampaikan aspirasi dan keluhan Anda.', 'num' => '03'],
                        ['route' => 'data-pembangunan.index', 'icon' => 'fa-database', 'title' => 'Data Pembangunan', 'desc' => 'Ikuti progres dan program desa.', 'num' => '04'],
                    ] as $item)
                        <a href="{{ route($item['route']) }}"
                            class="group relative rounded-2xl bg-slate-50 hover:bg-slate-900 border border-slate-200 hover:border-slate-900 p-6 transition-all duration-300 overflow-hidden">
                            <span class="absolute -right-2 -top-4 text-6xl font-black text-slate-200 group-hover:text-white/10 transition-colors">{{ $item['num'] }}</span>
                            <div class="relative w-11 h-11 rounded-xl bg-emerald-100 group-hover:bg-emerald-500 flex items-center justify-center text-emerald-600 group-hover:text-white mb-5 transition-colors">
                                <i class="fa-solid {{ $item['icon'] }}"></i>
                            </div>
                            <h3 class="relative text-sm font-semibold text-slate-900 group-hover:text-white mb-1.5 transition-colors">{{ $item['title'] }}</h3>
                            <p class="relative text-xs text-slate-600 group-hover:text-slate-300 leading-relaxed transition-colors">{{ $item['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ======================================================
            ALUR LAYANAN
        ======================================================= --}}
        <section id="alur-layanan" class="bg-slate-50 py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-xl mx-auto mb-12">
                    <p class="text-xs uppercase tracking-widest text-emerald-600 font-semibold">Panduan</p>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Langkah Layanan Digital</h2>
                    <p class="text-sm text-slate-600 mt-3">Proses yang ringkas dan transparan agar warga dapat mengakses layanan dengan nyaman.</p>
                </div>
                <div class="grid md:grid-cols-3 gap-6 relative">
                    <div class="hidden md:block absolute top-6 left-[16.5%] right-[16.5%] h-px bg-slate-300"></div>
                    @foreach ([
                        ['title' => 'Isi Permohonan', 'desc' => 'Lengkapi data dan unggah dokumen yang dibutuhkan.'],
                        ['title' => 'Verifikasi', 'desc' => 'Petugas memeriksa kelengkapan dan validasi data.'],
                        ['title' => 'Dokumen Siap', 'desc' => 'Notifikasi dikirim saat dokumen dapat diambil.'],
                    ] as $i => $step)
                        <div class="relative text-center">
                            <div class="w-12 h-12 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold mx-auto mb-4 relative z-10">
                                {{ $i + 1 }}
                            </div>
                            <h3 class="text-sm font-semibold text-slate-900 mb-1.5">{{ $step['title'] }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ======================================================
            STATISTIK DESA
        ======================================================= --}}
        <section id="statistik" class="py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10">
                    <p class="text-xs uppercase tracking-widest text-emerald-600 font-semibold">Data</p>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Statistik Desa</h2>
                    <p class="text-sm text-slate-600 mt-2">Gambaran singkat kondisi {{ $villageTitle }} berdasarkan data terakhir.</p>
                </div>

                @if ($dataStatistik->count())
                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach ($dataStatistik as $index => $statistik)
                            @php
                                $accents = ['bg-emerald-500', 'bg-sky-500', 'bg-amber-500', 'bg-violet-500'];
                                $accent = $accents[$index % count($accents)];
                            @endphp
                            <div class="relative bg-white rounded-2xl border border-slate-200 p-6 pl-7 overflow-hidden">
                                <span class="absolute left-0 top-0 bottom-0 w-1.5 {{ $accent }}"></span>
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-[11px] text-slate-400 uppercase tracking-widest">{{ $statistik->nama_statistik }}</p>
                                    @if ($statistik->icon)
                                        <i class="{{ $statistik->icon }} text-slate-300"></i>
                                    @endif
                                </div>
                                <p class="text-3xl font-bold text-slate-900">{{ $statistik->formatted_jumlah }}
                                    @if ($statistik->satuan)
                                        <span class="text-xs font-normal text-slate-500">{{ $statistik->satuan }}</span>
                                    @endif
                                </p>
                                <p class="text-xs text-slate-500 mt-2">{{ $statistik->deskripsi ?? 'Jumlah ' . $statistik->nama_statistik }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Data statistik belum tersedia.</p>
                @endif
            </div>
        </section>

        {{-- ======================================================
            PROGRAM DESA
        ======================================================= --}}
        <section id="program-desa" class="bg-slate-50 py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10">
                    <p class="text-xs uppercase tracking-widest text-emerald-600 font-semibold">Program</p>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Program Unggulan Desa</h2>
                </div>

                @if (isset($programDesa) && $programDesa->count())
                    <div class="grid md:grid-cols-2 gap-4">
                        @foreach ($programDesa as $program)
                            <div class="bg-white rounded-2xl p-6 flex gap-4 border border-slate-200 hover:border-emerald-300 transition-colors">
                                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900 mb-1">{{ $program->title }}</h3>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $program->description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Belum ada program unggulan yang ditampilkan.</p>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>