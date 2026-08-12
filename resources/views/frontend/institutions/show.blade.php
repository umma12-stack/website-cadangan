<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $institution->name }}
        </h2>
    </x-slot> --}}

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-[1.5rem] border border-gray-100">
                <div class="p-8 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div data-aos="zoom-in">
                            @if ($institution->image)
                                <div class="rounded-[1.5rem] overflow-hidden shadow-md">
                                    <img src="{{ $institution->image_url }}" alt="{{ $institution->name }}"
                                        class="w-full h-96 object-cover hover:scale-105 transition-transform duration-500">
                                </div>
                            @else
                                <div
                                    class="w-full h-96 bg-gray-100 flex items-center justify-center text-gray-400 rounded-[1.5rem]">
                                    <div class="text-center">
                                        <i class="fas fa-building text-4xl mb-2"></i>
                                        <span class="block">Tidak Ada Logo</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div data-aos="fade-left" data-aos-delay="100" class="flex flex-col justify-center">
                            <span
                                class="inline-block bg-green-50 text-green-700 px-3 py-1 rounded-full text-sm font-semibold mb-4 border border-green-100 self-start">{{ $institution->category ?? 'Umum' }}</span>
                            <h1 class="text-4xl font-bold font-serif mb-4" style="color: var(--color-accent)">{{ $institution->name }}</h1>
                            
                            <div class="flex items-center gap-3 mb-6 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-gray-500 shadow-sm"><i class="fas fa-user-tie"></i></div>
                                <div>
                                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-0.5">Ketua Lembaga</p>
                                    <p class="text-gray-800 font-medium">{{ $institution->leader_name ?? 'Belum ditentukan' }}</p>
                                </div>
                            </div>

                            <h3 class="text-xl font-bold font-serif text-gray-800 mb-3">Profil Lembaga</h3>
                            <div class="prose max-w-none text-gray-600 leading-relaxed mb-6">
                                {!! $institution->description ?? 'Tidak ada deskripsi lengkap untuk lembaga ini.' !!}
                            </div>

                            <div class="space-y-3 text-gray-600">
                                @if ($institution->contact_phone)
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-phone text-green-500 w-5 text-center"></i>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $institution->contact_phone) }}"
                                            class="hover:text-green-600 transition">{{ $institution->contact_phone }}</a>
                                    </div>
                                @endif
                                @if ($institution->contact_email)
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-envelope text-blue-500 w-5 text-center"></i>
                                        <a href="mailto:{{ $institution->contact_email }}"
                                            class="hover:text-blue-600 transition">{{ $institution->contact_email }}</a>
                                    </div>
                                @endif
                                @if (!$institution->contact_phone && !$institution->contact_email)
                                    <p class="text-gray-400 italic text-sm">Informasi kontak belum tersedia.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-100 text-center" data-aos="fade-up" data-aos-delay="200">
                        <a href="{{ route('institutions.index') }}"
                            class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-8 rounded-[1.5rem] transition">
                            &larr; Kembali ke Daftar Lembaga
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
