<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            title="Visi & Misi Desa"
            subtitle="Arah dan tujuan pembangunan {{ $villageName->content ?? 'desa' }} untuk mewujudkan masyarakat yang maju dan sejahtera."
            :breadcrumbs="[
                ['label' => 'Profil Desa'],
                ['label' => 'Visi & Misi'],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <x-frontend.content-card eyebrow="Visi {{ $villageName->content ?? '' }}">
                    <p class="text-base text-slate-700 leading-relaxed">
                        {!! $visi->content ?? 'Visi desa belum diatur. Silakan hubungi admin.' !!}
                    </p>
                </x-frontend.content-card>

                <x-frontend.content-card eyebrow="Misi {{ $villageName->content ?? '' }}">
                    <div class="prose max-w-none text-base text-slate-700 leading-relaxed">
                        {!! $misi->content ?? 'Misi desa belum diatur. Silakan hubungi admin.' !!}
                    </div>
                </x-frontend.content-card>
            </div>
        </section>
    </div>
</x-app-layout>
