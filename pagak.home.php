<x-app-layout>
    <!-- Floating WhatsApp Button -->
    <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-3">
        <div x-data="{ isOpen: false }" class="relative">
            <!-- WhatsApp Quick Actions -->
            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="absolute bottom-16 right-0 bg-white rounded-lg shadow-xl p-3 mb-2 w-64">
                <div class="text-sm font-semibold text-gray-800 mb-2">Hubungi Kami via WhatsApp</div>
                <div class="space-y-2">
                    <a href="https://wa.me/628123456789?text=Halo%20saya%20mau%20bertanya%20tentang%20surat%20keterangan"
                        class="block w-full text-left px-3 py-2 bg-green-50 hover:bg-green-100 rounded-lg text-gray-700 text-sm transition">
                        💼 Layanan Surat
                    </a>
                    <a href="https://wa.me/628123456789?text=Halo%20saya%20mau%20melaporkan%20aduan"
                        class="block w-full text-left px-3 py-2 bg-green-50 hover:bg-green-100 rounded-lg text-gray-700 text-sm transition">
                        📝 Pengaduan
                    </a>
                    <a href="https://wa.me/628123456789?text=Halo%20saya%20butuh%20informasi%20desa"
                        class="block w-full text-left px-3 py-2 bg-green-50 hover:bg-green-100 rounded-lg text-gray-700 text-sm transition">
                        ℹ️ Informasi Desa
                    </a>
                </div>
            </div>

            <!-- Main WhatsApp Button -->
            <button @click="isOpen = !isOpen"
                class="relative w-14 h-14 bg-green-500 hover:bg-green-600 text-white rounded-full shadow-lg transition-all duration-300 hover:scale-110 flex items-center justify-center group">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.149-.67.149-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414-.074-.123-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                </svg>
                <span
                    class="absolute -top-12 right-0 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                    Hubungi Kami
                </span>
            </button>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button x-data="{ isVisible: false }" x-show="isVisible" @scroll.window.throttle="isVisible = window.pageYOffset > 300"
        @click="window.scrollTo({top: 0, behavior: 'smooth'})"
        class="fixed bottom-6 right-24 z-40 w-12 h-12 bg-accent hover:bg-primary text-white rounded-full shadow-lg transition-all duration-300 opacity-0 transform translate-y-10"
        :class="isVisible ? 'opacity-100 translate-y-0' : ''">
        <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    {{-- Hero Slider Section --}}
    <div class="relative w-full overflow-hidden h-screen" x-data="{ activeSlide: 0, slides: {{ $sliders->toJson() }}, isPaused: false }" x-init="if (slides.length > 1) {
        setInterval(() => {
            if (!isPaused) {
                activeSlide = (activeSlide + 1) % slides.length;
            }
        }, 5000);
    }">
        {{-- Slides --}}
        @forelse ($sliders as $index => $slider)
            <div x-show="activeSlide === {{ $index }}" @mouseenter="isPaused = true"
                @mouseleave="isPaused = false" x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="absolute inset-0 w-full h-full bg-cover bg-center bg-no-repeat flex items-center justify-center"
                style="background-image: url('{{ Storage::url($slider->image) }}');">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                {{-- description Slides --}}
                <div class="relative z-10 text-center px-4 max-w-2xl mx-auto mt-8 md:mt-16">
                    <div class="space-y-6" data-aos="fade-up">
                        <h1 class="text-3xl md:text-5xl font-extrabold text-white drop-shadow-2xl mb-3 md:mb-4">
                            {{ $slider->title }}
                        </h1>
                        <p class="text-base md:text-xl text-white/95 leading-relaxed max-w-xl mx-auto">
                            {{ $slider->description }}
                        </p>

                    </div>
                </div>
            </div>
        @empty
            <div class="relative w-full overflow-hidden h-screen flex items-center justify-center">
                <p class="text-gray-600 text-xl">Tidak ada slider aktif yang tersedia.</p>
            </div>
        @endforelse

        {{-- Quick Actions Grid --}}
        <div class="absolute bottom-24 left-0 right-0 z-10 px-6" data-aos="fade-up" data-aos-delay="300">
            <div class="container mx-auto max-w-4xl">
                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 border border-white/20 shadow-2xl">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        {{-- Menu Item 1 --}}
                        <a href="{{ route('surat-online.index') }}"
                            class="group bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-xl p-4 border border-white/20 hover:border-white/40 transition-all duration-300 transform hover:scale-105 text-center">
                            <div
                                class="bg-accent/20 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-accent/30 transition-colors">
                                <svg class="h-6 w-6 text-white" fill="none" stroke-width="1.5" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-white">Surat Online</span>
                        </a>

                        {{-- Menu Item 2 --}}
                        <a href="{{ route('service-procedures') }}"
                            class="group bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-xl p-4 border border-white/20 hover:border-white/40 transition-all duration-300 transform hover:scale-105 text-center">
                            <div
                                class="bg-primary/20 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-primary/30 transition-colors">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-white">Prosedur</span>
                        </a>

                        {{-- Menu Item 3 --}}
                        <a href="{{ route('aduan.index') }}"
                            class="group bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-xl p-4 border border-white/20 hover:border-white/40 transition-all duration-300 transform hover:scale-105 text-center">
                            <div
                                class="bg-red-500/20 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-red-500/30 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="h-6 w-6 text-white">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-white">Aduan</span>
                        </a>

                        {{-- Menu Item 4 --}}
                        <a href="{{ route('data-pembangunan.index') }}"
                            class="group bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-xl p-4 border border-white/20 hover:border-white/40 transition-all duration-300 transform hover:scale-105 text-center">
                            <div
                                class="bg-green-500/20 w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-green-500/30 transition-colors">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-white">Pembangunan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Enhanced Navigation Controls --}}
        @if ($sliders->count() > 1)
            <!-- Dots with enhanced design -->
            <div class="absolute bottom-6 left-0 right-0 flex justify-center space-x-3 z-10" data-aos="fade-up"
                data-aos-delay="500">
                @foreach ($sliders as $index => $slider)
                    <button @click="activeSlide = {{ $index }}"
                        class="group relative transition-all duration-300 focus:outline-none"
                        :class="activeSlide === {{ $index }} ? 'scale-125' : 'hover:scale-110'">
                        <div class="w-3 h-3 rounded-full bg-white/60 group-hover:bg-white/80 transition-all duration-300"
                            :class="activeSlide === {{ $index }} ? 'bg-white shadow-lg shadow-white/50' : ''">
                        </div>
                        @if ($slider->title)
                            <span
                                class="absolute -top-8 left-1/2 -translate-x-1/2 bg-black/80 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                                {{ Str::limit($slider->title, 20) }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Enhanced Navigation Arrows -->
            <button @click="activeSlide = (activeSlide - 1 + slides.length) % slides.length"
                class="absolute left-6 top-1/2 -translate-y-1/2 bg-white/10 backdrop-blur-md hover:bg-white/20 text-white p-4 rounded-full z-10 transition-all duration-300 hover:scale-110 border border-white/20 hidden md:flex items-center justify-center group">
                <svg class="w-6 h-6 transition-transform group-hover:-translate-x-1" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span
                    class="absolute left-full ml-3 bg-black/80 text-white text-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                    Previous
                </span>
            </button>

            <button @click="activeSlide = (activeSlide + 1) % slides.length"
                class="absolute right-6 top-1/2 -translate-y-1/2 bg-white/10 backdrop-blur-md hover:bg-white/20 text-white p-4 rounded-full z-10 transition-all duration-300 hover:scale-110 border border-white/20 hidden md:flex items-center justify-center group">
                <svg class="w-6 h-6 transition-transform group-hover:translate-x-1" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span
                    class="absolute right-full mr-3 bg-black/80 text-white text-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                    Next
                </span>
            </button>
        @endif
    </div>

    <section class="py-16 bg-white dark:bg-gray-900" x-data="{ activeTab: 'sambutan' }">
        <div class="max-w-6xl mx-auto px-6">
            <!-- Tab Navigation -->
            <div class="flex justify-center mb-8">
                <div class="flex bg-gray-100 dark:bg-gray-800 rounded-full p-1">
                    <button @click="activeTab = 'sambutan'"
                        :class="activeTab === 'sambutan' ? 'bg-primary text-white shadow-md' :
                            'text-gray-600 dark:text-gray-300 hover:text-primary'"
                        class="px-6 py-2 rounded-full font-medium transition-all duration-300 flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                            </path>
                        </svg>
                        <span>Sambutan</span>
                    </button>
                    <button @click="activeTab = 'program'"
                        :class="activeTab === 'program' ? 'bg-primary text-white shadow-md' :
                            'text-gray-600 dark:text-gray-300 hover:text-primary'"
                        class="px-6 py-2 rounded-full font-medium transition-all duration-300 flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                        <span>Program Desa</span>
                    </button>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="relative">
                <!-- Sambutan Tab -->
                <div x-show="activeTab === 'sambutan'" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform translate-y-4"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform translate-y-4">

                    <div class="flex flex-col lg:flex-row items-center gap-12">
                        <!-- Profile Image -->
                        <div class="flex-shrink-0">
                            <div class="relative">
                                <div
                                    class="w-48 h-48 rounded-full overflow-hidden shadow-2xl border-4 border-primary/20">
                                    @php
                                        $avatarKepalaDesa = $avatarKepalaDesa->content ?? 'images/logo.png';
                                    @endphp
                                    <img src="{{ asset('storage/' . $avatarKepalaDesa) }}" alt="Avatar Kepala Desa"
                                        class="w-full h-full object-cover">
                                </div>
                            </div>
                            <!-- Profile Info -->
                            <div class="text-center mt-6">
                                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                                    {{ $namaKepalaDesa->content ?? 'Bp. Kades' }}</h3>
                                <p class="text-primary font-semibold">Kepala Desa</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $periodeKepalaDesa->content ?? '2025 - 2029' }}</p>
                            </div>
                        </div>

                        <!-- Welcome Content -->
                        <div class="flex-1 text-left">
                            <div
                                class="prose prose-lg max-w-none text-gray-700 dark:text-gray-300 leading-relaxed space-y-4">
                                {!! $sekilasDesa->content ??
                                    '<p>Puji syukur kita panjatkan kehadirat Allah SWT, karena atas berkat dan rahmat-Nya kita masih diberikan kesehatan dan kesempatan untuk menjalankan tugas sebagai pelayan masyarakat di Desa.</p>                                                                                                                                                                                                                                                                                                                                                            <p>Mari bersama-sama kita bangun Desa Kedungwungu yang lebih baik, maju, dan sejahtera. Dengan kerjasama dan gotong royong, tidak ada yang tidak mungkin untuk kita wujudkan.</p>' !!}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Program Desa -->
                <div x-show="activeTab === 'program'" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform translate-y-4"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform translate-y-4">

                    <div class="text-center mb-8">
                        <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                            Program yang menjadi fokus pembangunan dan pengembangan desa untuk mewujudkan kesejahteraan
                            masyarakat
                        </p>
                    </div>

                    <!-- Program Tabs -->
                    <div class="flex justify-center mb-8" x-data="{ programTab: 'prioritas' }">
                        <!-- Program Content -->
                        <div class="w-full mt-8">
                            <!-- Program Prioritas -->
                            <div x-show="programTab === 'prioritas'" class="max-w-4xl mx-auto">
                                <div class="space-y-6">
                                    @forelse ($programDesa as $index => $program)
                                        <div
                                            class="flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                                            <div
                                                class="flex-shrink-0 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center font-bold text-sm">
                                                {{ $program->urutan }}</div>
                                            <div>
                                                <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">
                                                    {{ $program->name }}</h4>
                                                <p class="text-gray-600 dark:text-gray-300"> {{ $program->deskripsi }}
                                                </p>
                                            </div>
                                        </div>
                                    @empty
                                        <div
                                            class="relative w-full overflow-hidden h-screen flex items-center justify-center">
                                            <p class="text-gray-600 text-xl">Tidak ada program desa yang tersedia.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Dashboard Section -->
    <section class="py-20 bg-gradient-to-br from-primary/5 via-white to-accent/5 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60"
                height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none"
                fill-rule="evenodd"%3E%3Cg fill="%230099ff" fill-opacity="0.4"%3E%3Cpath
                d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"
                /%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl md:text-5xl font-extrabold text-center text-accent mb-6 tracking-tight">
                    Data Statistik Desa
                </h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Informasi statistik terkini mengenai demografi dan kondisi desa kami
                </p>
                <div class="w-32 h-1 bg-gradient-to-r from-primary to-accent mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse ($dataStatistik as $index => $statistik)
                    @php
                        // Enhanced color scheme
                        $colorSchemes = [
                            [
                                'bg' => 'bg-gradient-to-br from-blue-500/10 to-blue-600/10',
                                'text' => 'text-blue-600',
                                'border' => 'border-blue-500/20',
                                'accent' => 'bg-blue-500',
                            ],
                            [
                                'bg' => 'bg-gradient-to-br from-green-500/10 to-green-600/10',
                                'text' => 'text-green-600',
                                'border' => 'border-green-500/20',
                                'accent' => 'bg-green-500',
                            ],
                            [
                                'bg' => 'bg-gradient-to-br from-purple-500/10 to-purple-600/10',
                                'text' => 'text-purple-600',
                                'border' => 'border-purple-500/20',
                                'accent' => 'bg-purple-500',
                            ],
                            [
                                'bg' => 'bg-gradient-to-br from-orange-500/10 to-orange-600/10',
                                'text' => 'text-orange-600',
                                'border' => 'border-orange-500/20',
                                'accent' => 'bg-orange-500',
                            ],
                        ];

                        $scheme = $colorSchemes[$index % 4];
                    @endphp

                    <div class="group relative" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                        <!-- Card with enhanced styling -->
                        <div
                            class="bg-white/80 backdrop-blur-sm border {{ $scheme['border'] }} rounded-2xl shadow-xl hover:shadow-2xl p-8 transition-all duration-500 hover:-translate-y-2 overflow-hidden">
                            <!-- Background decoration -->
                            <div
                                class="absolute top-0 right-0 w-32 h-32 {{ $scheme['accent'] }}/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-700">
                            </div>

                            <!-- Icon Badge -->
                            <div class="relative mb-6">
                                <div
                                    class="w-16 h-16 {{ $scheme['bg'] }} {{ $scheme['text'] }} rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-all duration-300">
                                    @if ($statistik->icon)
                                        <i class="{{ $statistik->icon }} text-2xl"></i>
                                    @else
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                        </svg>
                                    @endif
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="relative">
                                <div
                                    class="inline-flex items-center px-3 py-1 rounded-full {{ $scheme['bg'] }} {{ $scheme['text'] }} text-xs font-semibold mb-3">
                                    {{ $statistik->nama_statistik }}
                                </div>

                                <div class="flex items-baseline gap-2 mb-3">
                                    <span class="text-3xl font-bold {{ $scheme['text'] }} counter"
                                        data-target="{{ preg_replace('/[^0-9]/', '', $statistik->formatted_jumlah) }}">
                                        {{ $statistik->formatted_jumlah }}
                                    </span>
                                    <span class="text-sm font-medium {{ $scheme['text'] }}/70">
                                        {{ $statistik->satuan }}
                                    </span>
                                </div>

                                <p class="text-gray-600 text-sm leading-relaxed">
                                    {{ $statistik->deskripsi ?? 'Jumlah ' . $statistik->nama_statistik }}
                                </p>

                                <!-- Progress indicator -->
                                <div class="mt-4 h-1 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full {{ $scheme['accent'] }} rounded-full transform origin-left transition-all duration-1000 ease-out"
                                        style="width: 0%" x-init="setTimeout(() => $el.style.width = '{{ min(100, preg_replace('/[^0-9]/', '', $statistik->formatted_jumlah) * 10) }}%', 500)">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16" data-aos="fade-up">
                        <div class="max-w-md mx-auto">
                            <div
                                class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17v1a1 1 0 001 1h4a1 1 0 001-1v-1m3-2V8a2 2 0 00-2-2H8a2 2 0 00-2 2v6m3 0h6">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Data Statistik Belum Tersedia</h3>
                            <p class="text-gray-500">Silakan tambahkan data statistik melalui panel admin untuk
                                menampilkan informasi demografi desa.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Enhanced News Section -->
    <section id="berita-terbaru" class="py-20 bg-gradient-to-br from-gray-50 to-gray-100 relative overflow-hidden">
        <!-- Background decoration -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-10 left-10 w-64 h-64 bg-primary/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-accent/20 rounded-full blur-3xl"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <!-- Enhanced Section Header -->
            <div class="text-center mb-16" data-aos="fade-down">
                <div class="inline-flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-primary to-accent bg-clip-text text-transparent">
                        Berita Terbaru
                    </h2>
                </div>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-4">
                    Informasi terkini dan kegiatan penting desa kami
                </p>
                <div class="w-32 h-1 bg-gradient-to-r from-primary to-accent mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($news as $index => $article)
                    <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover:-translate-y-2"
                            data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        
                        <!-- Enhanced Image Container -->
                        <div class="relative overflow-hidden h-56">
                            @if ($article->image)
                                <img src="{{ $article->image_url }}" 
                                     alt="{{ $article->title }}"
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                <!-- Image Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                <!-- Date Badge -->
                                <div class="absolute top-4 left-4">
                                    <div class="bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2 shadow-lg">
                                        <div class="text-xs font-semibold text-primary">
                                            {{ $article->published_at ? $article->published_at->format('d M Y') : 'No Date' }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Category Badge -->
                                <div class="absolute top-4 right-4">
                                    <div class="bg-primary/90 backdrop-blur-sm rounded-full px-3 py-1.5">
                                        <span class="text-xs font-semibold text-white">
                                            Berita
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                        </svg>
                                        <p class="text-gray-500">No Image</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Enhanced Content -->
                        <div class="p-6 space-y-4">
                            <!-- Meta Information -->
                            <div class="flex items-center gap-3 text-sm text-gray-500">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span>{{ $article->author ?? 'Admin Desa' }}</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>{{ $article->published_at ? $article->published_at->diffForHumans() : 'Recently' }}</span>
                                </div>
                            </div>

                            <!-- Title with hover effect -->
                            <h3 class="text-xl font-bold text-gray-800 line-clamp-2 group-hover:text-primary transition-colors duration-300">
                                <a href="{{ route('news.show', $article->slug) }}" class="block">
                                    {{ Str::limit($article->title, 60) }}
                                </a>
                            </h3>

                            <!-- Description -->
                            <p class="text-gray-600 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>

                            <!-- Enhanced CTA -->
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <a href="{{ route('news.show', $article->slug) }}" 
                                   class="inline-flex items-center gap-2 text-primary font-semibold hover:text-accent transition-colors duration-300 group/btn">
                                    Baca Selengkapnya
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                                
                                <!-- Share button -->
                                <button class="p-2 rounded-full hover:bg-gray-100 transition-colors duration-300 group"
                                        onclick="navigator.share && navigator.share({title: '{{ $article->title }}', url: '{{ route('news.show', $article->slug) }}')">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m9.032 4.026a3 3 0 10-4.732 2.684m4.732-2.684a3 3 0 00-4.732-2.684M3 12a3 3 0 104.732 2.684M3 12a3 3 0 014.732-2.684"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <!-- Enhanced Empty State -->
                    <div class="col-span-full text-center py-16" data-aos="fade-up">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Berita Terbaru</h3>
                            <p class="text-gray-500 mb-6">Belum ada berita yang dipublikasikan saat ini. Silakan kembali lagi nanti.</p>
                            <a href="{{ route('news') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary-dark transition-colors duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Lihat Arsip Berita
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($news->count() > 0)
                <!-- Enhanced View All Button -->
                <div class="text-center mt-12" data-aos="fade-up">
                    <a href="{{ route('news') }}" 
                       class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-primary to-accent text-white font-bold rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 group">
                        <span>Lihat Semua Berita</span>
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Enhanced Potentials Section -->
    <section id="potensi" class="py-20 bg-gradient-to-br from-green-50 via-white to-blue-50 relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-0 left-0 w-96 h-96 bg-green-400 rounded-full filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-400 rounded-full filter blur-3xl animate-pulse"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <!-- Enhanced Section Header -->
            <div class="text-center mb-16" data-aos="fade-down">
                <div class="inline-flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-blue-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
                        Potensi {{ $villageName->content ?? 'Nama Desa' }}
                    </h2>
                </div>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-4">
                    Keunggulan dan sumber daya yang menjadi daya tarik desa kami
                </p>
                <div class="w-32 h-1 bg-gradient-to-r from-green-500 to-blue-500 mx-auto rounded-full"></div>
            </div>

            <!-- Filter Pills (Optional Enhancement) -->
            <div class="flex justify-center mb-12">
                <div class="inline-flex bg-white rounded-full p-1 shadow-lg">
                    <button class="px-6 py-2 rounded-full bg-gradient-to-r from-green-500 to-blue-500 text-white font-medium text-sm transition-all">
                        Semua
                    </button>
                    <button class="px-6 py-2 rounded-full text-gray-600 font-medium text-sm hover:bg-gray-100 transition-all">
                        Pertanian
                    </button>
                    <button class="px-6 py-2 rounded-full text-gray-600 font-medium text-sm hover:bg-gray-100 transition-all">
                        Wisata
                    </button>
                    <button class="px-6 py-2 rounded-full text-gray-600 font-medium text-sm hover:bg-gray-100 transition-all">
                        UMKM
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($potentials as $index => $potential)
                    <article class="group bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden hover:-translate-y-3"
                            data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
                        
                        <!-- Enhanced Image Container with Overlay -->
                        <div class="relative overflow-hidden h-64">
                            @if ($potential->image)
                                <img src="{{ Storage::url($potential->image) }}" 
                                     alt="{{ $potential->title }}"
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                
                                <!-- Image Overlay with Gradient -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                <!-- Category Badge -->
                                <div class="absolute top-4 right-4">
                                    <div class="bg-white/90 backdrop-blur-sm rounded-full px-4 py-2 shadow-lg">
                                        <span class="text-sm font-bold text-transparent bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text">
                                            {{ $potential->category ?? 'Potensi' }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- View More Overlay Button -->
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <button class="bg-white/90 backdrop-blur-sm rounded-full p-4 shadow-xl transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                        <svg class="w-6 h-6 text-gradient-to-r from-green-600 to-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-green-100 to-blue-100 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="w-16 h-16 bg-white/80 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 text-sm">No Image</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Enhanced Content -->
                        <div class="p-6 space-y-4">
                            <!-- Title with Icon -->
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-green-100 to-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                    <svg class="w-5 h-5 text-transparent bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800 leading-tight group-hover:text-transparent group-hover:bg-gradient-to-r group-hover:from-green-600 group-hover:to-blue-600 group-hover:bg-clip-text transition-all duration-300">
                                    {{ $potential->title }}
                                </h3>
                            </div>

                            <!-- Description -->
                            <p class="text-gray-600 leading-relaxed line-clamp-3">
                                {!! Str::limit($potential->description, 120) !!}
                            </p>

                            <!-- Stats/Features -->
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Updated {{ $potential->updated_at ? $potential->updated_at->diffForHumans() : 'Recently' }}</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    <span>{{ rand(100, 999) }} views</span>
                                </div>
                            </div>

                            <!-- Enhanced CTA -->
                            <div class="pt-4 border-t border-gray-100">
                                <a href="{{ route('potentials') }}" 
                                   class="inline-flex items-center justify-between w-full group/btn py-3 px-4 rounded-lg border-2 border-transparent bg-gradient-to-r from-green-50 to-blue-50 hover:from-green-100 hover:to-blue-100 transition-all duration-300">
                                    <span class="font-semibold text-transparent bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text group-hover/btn:translate-x-1 transition-transform duration-300">
                                        Jelajahi Potensi
                                    </span>
                                    <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-blue-500 rounded-full flex items-center justify-center transition-transform duration-300 group-hover/btn:scale-110">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <!-- Enhanced Empty State -->
                    <div class="col-span-full text-center py-16" data-aos="fade-up">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 bg-gradient-to-br from-green-50 to-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-transparent bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Potensi Desa Belum Tersedia</h3>
                            <p class="text-gray-500 mb-6">Belum ada informasi potensi desa yang ditambahkan. Silakan hubungi admin desa untuk menambahkan data potensi.</p>
                            <button class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-blue-500 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300 hover:scale-105">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                Hubungi Admin
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($potentials->count() > 0)
                <!-- Enhanced View All Button -->
                <div class="text-center mt-12" data-aos="fade-up">
                    <a href="{{ route('potentials') }}" 
                       class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-green-500 to-blue-500 text-white font-bold rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 group">
                        <span>Eksplor Semua Potensi</span>
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Enhanced Gallery Section -->
    <section id="galeri" class="py-20 bg-gradient-to-br from-purple-50 via-white to-pink-50 relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-0 right-0 w-80 h-80 bg-purple-400 rounded-full filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-pink-400 rounded-full filter blur-3xl animate-pulse"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <!-- Enhanced Section Header -->
            <div class="text-center mb-16" data-aos="fade-down">
                <div class="inline-flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                        Galeri {{ $villageName->content ?? 'Nama Desa' }}
                    </h2>
                </div>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-4">
                    Dokumentasi kegiatan dan potret indah desa kami
                </p>
                <div class="w-32 h-1 bg-gradient-to-r from-purple-500 to-pink-500 mx-auto rounded-full"></div>
            </div>

            <!-- Gallery Categories Pills -->
            <div class="flex justify-center mb-12">
                <div class="inline-flex bg-white rounded-full p-1 shadow-lg">
                    <button class="px-6 py-2 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium text-sm transition-all">
                        Semua
                    </button>
                    <button class="px-6 py-2 rounded-full text-gray-600 font-medium text-sm hover:bg-gray-100 transition-all">
                        Kegiatan
                    </button>
                    <button class="px-6 py-2 rounded-full text-gray-600 font-medium text-sm hover:bg-gray-100 transition-all">
                        Wisata
                    </button>
                    <button class="px-6 py-2 rounded-full text-gray-600 font-medium text-sm hover:bg-gray-100 transition-all">
                        Infrastruktur
                    </button>
                </div>
            </div>

            <!-- Enhanced Masonry Gallery Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $homepageGalleries = App\Models\Gallery::where('is_published', true)
                        ->orderBy('created_at', 'desc')
                        ->take(6)
                        ->with('images')
                        ->get();
                @endphp

                @forelse ($homepageGalleries as $index => $gallery)
                    <article class="group bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden hover:-translate-y-3"
                             data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                        
                        <!-- Enhanced Image Container -->
                        <div class="relative overflow-hidden">
                            <a href="{{ route('gallery.show', $gallery->slug) }}" class="block">
                                <!-- Dynamic Height for Masonry Effect -->
                                <div class="h-64 md:h-72 lg:h-80 relative">
                                    @if ($gallery->cover_image)
                                        <img src="{{ Storage::url($gallery->cover_image) }}"
                                             alt="Sampul {{ $gallery->name }}"
                                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    @elseif ($gallery->images->isNotEmpty())
                                        <img src="{{ Storage::url($gallery->images->first()->path) }}"
                                             alt="Sampul {{ $gallery->name }}"
                                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center">
                                            <div class="text-center">
                                                <div class="w-16 h-16 bg-white/80 rounded-full flex items-center justify-center mx-auto mb-3">
                                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                                <p class="text-gray-500 text-sm">No Image</p>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Image Overlay with Gradient -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    
                                    <!-- Photo Count Badge -->
                                    <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <div class="bg-white/90 backdrop-blur-sm rounded-full px-3 py-1.5 shadow-lg">
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <span class="text-sm font-bold text-purple-600">{{ $gallery->images->count() }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Category Badge -->
                                    <div class="absolute top-4 left-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <div class="bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full px-3 py-1.5 shadow-lg">
                                            <span class="text-xs font-semibold">{{ $gallery->category ?? 'Album' }}</span>
                                        </div>
                                    </div>

                                    <!-- View More Overlay -->
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <div class="bg-white/90 backdrop-blur-sm rounded-full p-4 shadow-xl transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                            <svg class="w-6 h-6 text-gradient-to-r from-purple-600 to-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Enhanced Content -->
                        <div class="p-5 space-y-3">
                            <!-- Album Info with Icon -->
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-transparent bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xl font-bold text-gray-800 leading-tight group-hover:text-transparent group-hover:bg-gradient-to-r group-hover:from-purple-600 group-hover:to-pink-600 group-hover:bg-clip-text transition-all duration-300">
                                        {{ Str::limit($gallery->name, 50) }}
                                    </h4>
                                    <p class="text-sm text-gray-500">Album Gallery</p>
                                </div>
                            </div>

                            <!-- Album Stats -->
                            <div class="flex items-center justify-between text-sm text-gray-500">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span>{{ $gallery->images->count() }} Foto</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>{{ $gallery->created_at ? $gallery->created_at->diffForHumans() : 'Recently' }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    <span>{{ rand(500, 5000) }}</span>
                                </div>
                            </div>

                            <!-- Enhanced CTA -->
                            <div class="pt-3 border-t border-gray-100">
                                <a href="{{ route('gallery.show', $gallery->slug) }}" 
                                   class="inline-flex items-center justify-between w-full group/btn py-3 px-4 rounded-lg border-2 border-transparent bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 transition-all duration-300">
                                    <span class="font-semibold text-transparent bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text">
                                        Lihat Album
                                    </span>
                                    <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center transition-transform duration-300 group-hover/btn:scale-110">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <!-- Enhanced Empty State -->
                    <div class="col-span-full text-center py-16" data-aos="fade-up">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 bg-gradient-to-br from-purple-50 to-pink-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-transparent bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Galeri Belum Tersedia</h3>
                            <p class="text-gray-500 mb-6">Belum ada album galeri yang dipublikasikan. Silakan kembali lagi nanti untuk melihat dokumentasi kegiatan desa kami.</p>
                            <button class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300 hover:scale-105">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Suggest Gallery
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Enhanced Load More Button -->
            @if ($homepageGalleries->count() > 0)
                <div class="text-center mt-16" data-aos="fade-up">
                    <div class="inline-flex items-center gap-4">
                        <a href="{{ route('gallery') }}" 
                           class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-bold rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 group">
                            <span>Eksplor Semua Galeri</span>
                            <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        
                        <!-- Social Share Button -->
                        <button class="p-4 bg-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 group">
                            <svg class="w-5 h-5 text-transparent bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m9.032 4.026a3 3 0 10-4.732 2.684m4.732-2.684a3 3 0 00-4.732-2.684M3 12a3 3 0 104.732 2.684M3 12a3 3 0 014.732-2.684"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section id="lokasi" class="py-20 bg-soft-gray">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-3xl md:text-4xl font-bold text-accent mb-4">Lokasi Kantor Desa</h2>
                <div class="w-24 h-1 bg-accent mx-auto"></div>
            </div>
            <div class="flex flex-col lg:flex-row gap-10">
                <div class="lg:w-full" data-aos="fade-left" data-aos-delay="100">
                    <div class="bg-white p-8 rounded-lg shadow-md h-full">
                        <h3 class="text-xl font-semibold text-dark-text mb-4">Informasi Kontak & Lokasi</h3>
                        <div class="aspect-w-16 aspect-h-9 mb-6">
                            {{-- Menggunakan string URL Google Maps dinamis --}}
                            @if ($googleMapsEmbedUrl)
                                {{-- Cukup cek apakah string URLnya tidak null --}}
                                <iframe src="{{ $googleMapsEmbedUrl }}" width="100%" height="100%"
                                    {{-- Langsung pakai variabel --}} style="min-height: 300px;" allowfullscreen=""
                                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded-lg">
                                </iframe>
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500 rounded-lg"
                                    style="min-height: 300px;">
                                    Peta belum diatur atau koordinat tidak valid.
                                </div>
                            @endif
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-desa-green-600 mt-1"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <p class="text-gray-700">
                                    @if ($contactAddress && $contactAddress->content)
                                        {!! $contactAddress->content !!}
                                    @else
                                        Alamat belum diatur.
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-start space-x-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-desa-green-600 mt-1"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-700">
                                    @if ($contactEmail && $contactEmail->content)
                                        <a href="mailto:{{ strip_tags($contactEmail->content) }}"
                                            class="text-desa-skyblue hover:underline">{{ strip_tags($contactEmail->content) }}</a>
                                    @else
                                        Email belum diatur.
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-start space-x-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-desa-green-600 mt-1"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <p class="text-gray-700">
                                    @if ($contactPhone && $contactPhone->content)
                                        @php $cleanPhoneNumber = preg_replace('/[^0-9+]/', '', $contactPhone->content); @endphp
                                        <a href="tel:{{ $cleanPhoneNumber }}"
                                            class="text-desa-skyblue hover:underline">{{ strip_tags($contactPhone->content) }}</a>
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
    </section>
</x-app-layout>

