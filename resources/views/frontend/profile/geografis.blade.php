<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            title="Geografis Desa"
            subtitle="Letak, kondisi wilayah, dan lokasi {{ $villageName->content ?? 'desa' }}."
            :breadcrumbs="[
                ['label' => 'Profil Desa'],
                ['label' => 'Geografis Desa'],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <x-frontend.content-card eyebrow="Kondisi Geografis {{ $villageName->content ?? '' }}">
                    <div class="prose max-w-none text-base text-slate-700 leading-relaxed">
                        {!! $geografis->content ?? 'Geografis desa belum diatur. Silakan hubungi admin.' !!}
                    </div>
                </x-frontend.content-card>

                <x-frontend.content-card eyebrow="Lokasi & Peta">
                    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden h-72 md:h-80">
                        @if ($googleMapsEmbedUrl)
                            <iframe src="{{ $googleMapsEmbedUrl }}" width="100%" height="100%"
                                style="min-height: 300px; border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @else
                            <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400 text-sm"
                                style="min-height: 300px;">
                                Peta belum diatur atau koordinat tidak valid.
                            </div>
                        @endif
                    </div>
                </x-frontend.content-card>
            </div>
        </section>
    </div>
</x-app-layout>
