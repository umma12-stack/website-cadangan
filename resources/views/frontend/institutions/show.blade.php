<x-app-layout>
    <div class="bg-white text-slate-800">
        <x-frontend.page-header
            :title="$institution->name"
            :subtitle="'Ketua: ' . ($institution->leader_name ?? 'Belum ditentukan')"
            :breadcrumbs="[
                ['label' => 'Lembaga Desa', 'url' => route('institutions.index')],
                ['label' => $institution->name],
            ]"
        />

        <section class="py-12 md:py-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        @if ($institution->image)
                            <img src="{{ $institution->image_url }}" alt="{{ $institution->name }}"
                                class="w-full h-72 md:h-80 object-cover rounded-2xl border border-slate-200">
                        @else
                            <div class="w-full h-72 md:h-80 bg-slate-100 flex items-center justify-center text-slate-400 text-sm rounded-2xl">
                                Tidak Ada Logo
                            </div>
                        @endif
                    </div>

                    <div>
                        <span class="text-xs font-semibold text-[var(--color-primary)] mb-2 block">
                            {{ $institution->category ?? 'Umum' }}
                        </span>

                        <x-frontend.content-card eyebrow="Profil Lembaga">
                            <div class="prose max-w-none text-base text-slate-700 leading-relaxed">
                                {!! $institution->description ?? 'Tidak ada deskripsi lengkap untuk lembaga ini.' !!}
                            </div>
                        </x-frontend.content-card>

                        <div class="mt-4 bg-white rounded-2xl border border-slate-100 p-6">
                            <p class="text-xs uppercase tracking-widest text-[var(--color-primary)] font-semibold mb-3">Kontak Lembaga</p>
                            <div class="space-y-2 text-base text-slate-700">
                                @if ($institution->contact_phone)
                                    <p><strong>Telepon:</strong>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $institution->contact_phone) }}"
                                            class="text-[var(--color-primary)] hover:underline">{{ $institution->contact_phone }}</a>
                                    </p>
                                @endif
                                @if ($institution->contact_email)
                                    <p><strong>Email:</strong>
                                        <a href="mailto:{{ $institution->contact_email }}"
                                            class="text-[var(--color-primary)] hover:underline">{{ $institution->contact_email }}</a>
                                    </p>
                                @endif
                                @if (!$institution->contact_phone && !$institution->contact_email)
                                    <p class="text-slate-500">Informasi kontak belum tersedia.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 text-center">
                    <a href="{{ route('institutions.index') }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-full border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-all">
                        <i class="fa-solid fa-arrow-left mr-2 text-[10px]"></i>
                        Kembali ke Daftar Lembaga
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
