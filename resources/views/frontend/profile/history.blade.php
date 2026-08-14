<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            title="Sejarah Desa"
            subtitle="Perjalanan dan asal-usul {{ $villageName->content ?? 'desa' }} dari masa ke masa."
            :breadcrumbs="[
                ['label' => 'Profil Desa'],
                ['label' => 'Sejarah Desa'],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-frontend.content-card eyebrow="Sejarah Singkat {{ $villageName->content ?? '' }}">
                    <div class="prose max-w-none text-base text-slate-700 leading-relaxed">
                        {!! $sejarah->content ?? 'Sejarah desa belum diatur. Silakan hubungi admin.' !!}
                    </div>
                </x-frontend.content-card>
            </div>
        </section>
    </div>
</x-app-layout>
