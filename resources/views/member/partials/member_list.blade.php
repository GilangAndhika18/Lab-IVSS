@php
    // Mencari Kepala Lab dari koleksi member
    $headOfLab = $members->first(function ($member) {
        return str_contains(strtolower($member->position->name ?? ''), 'kepala')
            || str_contains(strtolower($member->position->name ?? ''), 'ketua');
    });

    // Sisa member selain Kepala Lab
    $otherMembers = $headOfLab
        ? $members->where('id', '!=', $headOfLab->id)
        : $members;
@endphp

<section class="bg-white py-16 border-b border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <div class="flex items-center space-x-2 mb-3">
                    <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                    <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">
                        ANGGOTA & STAF LAB
                    </span>
                </div>

                <h2 class="text-3xl font-black text-gray-900">
                    Tim penelitian laboratorium.
                </h2>
            </div>

            <p class="text-xs text-gray-500 max-w-md leading-relaxed">
                Dosen dan peneliti yang terlibat dalam kegiatan penelitian, pengembangan teknologi,
                dan pembelajaran di Laboratorium Visi Cerdas dan Sistem Cerdas.
            </p>
        </div>

        {{-- List Member --}}
        <div class="divide-y divide-gray-100 border-t border-b border-gray-100">
            @forelse ($otherMembers as $member)
                <div class="group hover:bg-[#f9f9f6] p-4 transition-all duration-200 flex items-center justify-between gap-4">
                    <a href="{{ route('member.show', $member->id) }}"
                        class="flex items-center gap-6 flex-1">

                        {{-- Avatar --}}
                        <div class="w-24 h-[120px] bg-gray-100 flex-shrink-0 overflow-hidden relative rounded-lg shadow-sm">
                            @if($member->avatar)
                                <img src="{{ asset('storage/' . $member->avatar) }}"
                                    alt="{{ $member->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-[10px] text-center">
                                    No Photo
                                </div>
                            @endif
                        </div>

                        {{-- Informasi Member --}}
                        <div>
                            <span class="text-[9px] font-bold text-[#A38300] uppercase tracking-widest block mb-0.5">
                                {{ $member->position->name ?? 'PENELITI' }}
                            </span>

                            <h3 class="text-base sm:text-lg font-bold text-gray-900 group-hover:text-[#A38300] transition">
                                {{ $member->name }}
                            </h3>

                            @if($member->identifier)
                                <p class="text-xs text-gray-400 font-mono">
                                    NIP/NIM. {{ $member->identifier }}
                                </p>
                            @endif

                            @if($member->skills)
                                <div class="flex flex-wrap gap-2 mt-2">
                                    @foreach(explode(',', $member->skills) as $skill)
                                        @if(trim($skill) !== '')
                                            <span class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-[#1900BB] bg-blue-50 border border-[#1900BB]/30 rounded-lg">
                                                {{ trim($skill) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </a>

                    {{-- Aksi --}}
                    <div class="flex items-center justify-end sm:justify-center">
                        <a href="{{ route('member.show', $member->id) }}"
                            class="w-9 h-9 rounded-full bg-gray-100 group-hover:bg-[#A38300] text-gray-500 group-hover:text-white flex items-center justify-center transition-all duration-300 transform group-hover:translate-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-gray-500 text-sm bg-[#f9f9f6] rounded-sm">
                    Belum ada data member laboratorium.
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $members->links() }}
        </div>
    </div>
</section>