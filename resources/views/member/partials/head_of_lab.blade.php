@php
    // Mencari Kepala Lab dari koleksi member
    $headOfLab = $members->first(function ($member) {
        return str_contains(strtolower($member->position->name ?? ''), 'kepala')
            || str_contains(strtolower($member->position->name ?? ''), 'ketua');
    });
@endphp

@if($headOfLab)
    <section class="bg-[#f9f9f6] py-16 border-b border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-2 mb-6">
                <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">
                    KEPALA LABORATORIUM
                </span>
            </div>

            <div class="bg-white border border-gray-200/80 p-6 sm:p-10 rounded-sm shadow-sm flex flex-col md:flex-row gap-6 md:gap-8 items-center text-center md:text-left">

                {{-- Foto Kepala Lab --}}
                <div class="w-40 sm:w-44 md:w-48 aspect-[4/5] mx-auto md:mx-0 bg-gray-100 flex-shrink-0 overflow-hidden relative rounded-lg shadow-sm">
                    @if($headOfLab->avatar)
                        <img src="{{ asset('storage/' . $headOfLab->avatar) }}"
                            alt="{{ $headOfLab->name }}"
                            class="w-full h-full object-cover object-top">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs font-semibold">
                            No Photo
                        </div>
                    @endif
                </div>

                {{-- Informasi Kepala Lab --}}
                <div class="flex-1 space-y-4 w-full">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                        <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-widest block">
                            {{ $headOfLab->position->name ?? 'KEPALA LABORATORIUM' }}
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight">
                        {{ $headOfLab->name }}
                    </h2>

                    @if($headOfLab->identifier)
                        <p class="text-xs text-gray-400 font-medium font-mono">
                            NIP/NIM. {{ $headOfLab->identifier }}
                        </p>
                    @endif

                    @if($headOfLab->skills)
                        <div class="flex flex-wrap justify-center md:justify-start gap-2 pt-1">
                            @foreach(explode(',', $headOfLab->skills) as $skill)
                                @if(trim($skill) !== '')
                                    <span class="inline-flex items-center px-3 py-2 text-sm font-medium text-[#1900BB] bg-blue-50 border border-[#1900BB]/30 rounded-lg">
                                        {{ trim($skill) }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    {{-- Link Profil --}}
                    <div class="pt-4 flex flex-wrap justify-center md:justify-start gap-3 text-xs font-bold">
                        <a href="{{ route('member.show', $headOfLab->id) }}"
                            class="inline-flex items-center gap-1 border border-[#A38300] px-3 py-1.5 rounded-sm bg-[#A38300] text-white hover:bg-[#856a00] transition">
                            Lihat Profil <span>&rarr;</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endif