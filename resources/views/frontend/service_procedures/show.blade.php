<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            :title="$procedure->title"
            :subtitle="$procedure->description"
            :breadcrumbs="[
                ['label' => 'Prosedur Layanan', 'url' => route('service-procedures')],
                ['label' => $procedure->title],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-frontend.content-card eyebrow="Langkah-langkah & Persyaratan">
                    @if ($procedure->category)
                        <span class="inline-block bg-emerald-50 text-[var(--color-primary)] text-xs font-semibold px-2.5 py-1 rounded-full mb-4">
                            {{ $procedure->category }}
                        </span>
                    @endif

                    <div class="prose max-w-none text-base text-slate-700 leading-relaxed">
                        {!! $procedure->steps_requirements !!}
                    </div>
                </x-frontend.content-card>

                <div class="mt-8 text-center">
                    <a href="{{ route('service-procedures') }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-full border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-all">
                        <i class="fa-solid fa-arrow-left mr-2 text-[10px]"></i>
                        Kembali ke Daftar Prosedur
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
