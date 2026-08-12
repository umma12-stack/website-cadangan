<x-app-layout>
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $procedure->title }}
        </h2>
    </x-slot> --}}

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-[1.5rem] border border-gray-100">
                <div class="p-8 text-gray-900">
                    <div class="text-center mb-10" data-aos="fade-down">
                        @if ($procedure->category)
                            <span
                                class="inline-block bg-blue-50 text-blue-600 text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full mb-4 border border-blue-100">{{ $procedure->category }}</span>
                        @endif
                        <h1 class="text-4xl font-bold font-serif" style="color: var(--color-accent)">{{ $procedure->title }}</h1>
                    </div>

                    <div class="bg-gray-50 rounded-[1.5rem] p-6 mb-8 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                        <p class="text-gray-700 text-lg leading-relaxed text-center italic">
                            "{{ $procedure->description }}"
                        </p>
                    </div>

                    <h2 class="text-2xl font-bold font-serif mb-6 flex items-center gap-3" style="color: var(--color-primary)" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-600 shadow-sm border border-green-100">
                            <i class="fas fa-list-ol text-sm"></i>
                        </div>
                        Langkah-langkah & Persyaratan
                    </h2>
                    
                    <div class="prose max-w-none text-gray-600 leading-relaxed bg-white p-6 rounded-[1.5rem] border border-gray-100 shadow-sm" data-aos="fade-up"
                        data-aos-delay="300">
                        {!! $procedure->steps_requirements !!}
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-100 text-center" data-aos="fade-up" data-aos-delay="400">
                        <a href="{{ route('service-procedures') }}"
                            class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-8 rounded-[1.5rem] transition">
                            &larr; Kembali ke Daftar Prosedur
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
