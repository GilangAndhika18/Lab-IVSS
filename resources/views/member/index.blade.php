<x-app-layout>
    <x-slot name="title">Anggota & Tim Peneliti - Laboratorium IVSS</x-slot>

    {{-- 1. HERO SECTION --}}
    <section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start">
                <div class="max-w-2xl">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                        <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">STRUKTUR LABORATORIUM</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                        Orang-orang di balik <span class="text-[#A38300]">riset kami.</span>
                    </h1>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Tim Laboratorium Visi Cerdas dan Sistem Cerdas yang terlibat dalam kegiatan penelitian, pengembangan, dan pembelajaran di Jurusan Teknologi Informasi Politeknik Negeri Malang.
                    </p>
                </div>
                <!-- Angka Watermark  -->
                <div class="hidden lg:block text-8xl font-black text-gray-200/70 select-none">
                    04
                </div>
            </div>
        </div>
    </section>

    {{-- 2. RINGKASAN & STATISTIK --}}
    <section class="bg-white py-10 border-b border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-gray-100 items-center">
                
                <!-- Item 1: Total Anggota -->
                <div class="p-4 flex flex-col justify-center items-center h-full">
                    <p class="text-3xl font-black text-gray-900 leading-none">{{ $members->total() }}</p>
                    <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold mt-2">Total Anggota Lab</p>
                </div>

                <!-- Item 2: Bidang Fokus Riset Utama -->
                <div class="p-4 flex flex-col justify-center items-center h-full">
                    <p class="text-xl sm:text-2xl font-black text-[#A38300] leading-snug">
                        Intelligent Vision
                    </p>
                    <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold mt-1.5">Fokus Utama</p>
                </div>

                <!-- Item 3: Bidang Fokus Riset Kedua -->
                <div class="p-4 flex flex-col justify-center items-center h-full">
                    <p class="text-xl sm:text-2xl font-black text-gray-900 leading-snug">
                        Smart Systems
                    </p>
                    <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold mt-1.5">Fokus Pengembangan</p>
                </div>

                <!-- Item 4: Logo Polinema & Afiliasi -->
                <div class="p-4 flex flex-col justify-center items-center h-full">
                    <div class="h-9 flex items-center justify-center">
                        <img src="{{ asset('images/Jti_polinema.webp') }}" alt="Logo JTI Polinema" class="h-8 w-auto">
                    </div>
                    <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold mt-2">JTI POLINEMA</p>
                </div>

            </div>
        </div>
    </section>

    @php
        // Mencari Kepala Lab dari koleksi member
        $headOfLab = $members->first(function($member) {
            return str_contains(strtolower($member->position->name ?? ''), 'kepala') || str_contains(strtolower($member->position->name ?? ''), 'ketua');
        });
        
        // Sisa member selain Kepala Lab
        $otherMembers = $headOfLab ? $members->where('id', '!=', $headOfLab->id) : $members;
    @endphp

    {{-- 3. SECTION: KEPALA LABORATORIUM --}}
    @if($headOfLab)
    <section class="bg-[#f9f9f6] py-16 border-b border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-2 mb-6">
                <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">KEPALA LABORATORIUM</span>
            </div>

            <div class="bg-white border border-gray-200/80 p-8 sm:p-10 rounded-sm shadow-sm flex flex-col md:flex-row gap-8 items-center">
                <!-- Foto Kepala Lab -->
                <div class="w-full md:w-80 h-96 bg-gray-100 flex-shrink-0 overflow-hidden relative rounded-sm">
                    @if($headOfLab->avatar)
                        <img src="{{ asset('storage/' . $headOfLab->avatar) }}" alt="{{ $headOfLab->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs font-semibold">No Photo</div>
                    @endif
                </div>

                <!-- Info Kepala Lab -->
                <div class="flex-1 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-widest block">
                            {{ $headOfLab->position->name ?? 'KEPALA LABORATORIUM' }}
                        </span>
                    </div>

                    <h2 class="text-3xl font-extrabold text-gray-900 leading-tight">
                        {{ $headOfLab->name }}
                    </h2>

                    @if($headOfLab->identifier)
                        <p class="text-xs text-gray-400 font-medium font-mono">NIP/NIM. {{ $headOfLab->identifier }}</p>
                    @endif

                    @if($headOfLab->email)
                        <p class="text-gray-600 text-sm leading-relaxed pt-1">
                            ✉ {{ $headOfLab->email }}
                        </p>
                    @endif

                    {{-- Link Akademik --}}
                    <div class="pt-4 flex flex-wrap gap-3 text-xs font-bold">
                        @if($headOfLab->google_scholar_url)
                            <a href="{{ $headOfLab->google_scholar_url }}" target="_blank" rel="noopener" class="text-gray-900 hover:text-[#A38300] hover:border-[#A38300] inline-flex items-center gap-1 border border-gray-200 px-3 py-1.5 rounded-sm bg-gray-50 transition">
                                Scholar <span>&nearr;</span>
                            </a>
                        @endif
                        @if($headOfLab->sinta_url)
                            <a href="{{ $headOfLab->sinta_url }}" target="_blank" rel="noopener" class="text-gray-900 hover:text-[#A38300] hover:border-[#A38300] inline-flex items-center gap-1 border border-gray-200 px-3 py-1.5 rounded-sm bg-gray-50 transition">
                                SINTA <span>&nearr;</span>
                            </a>
                        @endif
                        <a href="{{ route('member.show', $headOfLab->id) }}" class="inline-flex items-center gap-1 border border-[#A38300] px-3 py-1.5 rounded-sm bg-[#A38300] text-white hover:bg-[#856a00] transition">
                            Lihat Profil <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- 4. SECTION: ANGGOTA & TIM PENELITI --}}
    <section class="bg-white py-16 border-b border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                        <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">ANGGOTA & STAF LAB</span>
                    </div>
                    <h2 class="text-3xl font-black text-gray-900">Tim penelitian laboratorium.</h2>
                </div>
                <p class="text-xs text-gray-500 max-w-md leading-relaxed">
                    Dosen dan peneliti yang terlibat dalam kegiatan penelitian, pengembangan teknologi, dan pembelajaran di Laboratorium Visi Cerdas dan Sistem Cerdas.
                </p>
            </div>

            <!-- List Member Horizontal -->
            <div class="divide-y divide-gray-100 border-t border-b border-gray-100">
                @forelse ($otherMembers as $member)
                    <div class="group hover:bg-[#f9f9f6] p-4 transition-all duration-200 flex items-center justify-between gap-4">
                        <a href="{{ route('member.show', $member->id) }}" class="flex items-center gap-6 flex-1">
                            <!-- Avatar Kecil -->
                            <div class="w-16 h-20 bg-gray-100 flex-shrink-0 overflow-hidden rounded-sm relative">
                                @if($member->avatar)
                                    <img src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-[10px] text-center">No Photo</div>
                                @endif
                            </div>

                            <!-- Info Member -->
                            <div>
                                <span class="text-[9px] font-bold text-[#A38300] uppercase tracking-widest block mb-0.5">
                                    {{ $member->position->name ?? 'PENELITI' }}
                                </span>

                                <h3 class="text-base sm:text-lg font-bold text-gray-900 group-hover:text-[#A38300] transition">
                                    {{ $member->name }}
                                </h3>

                                @if($member->identifier)
                                    <p class="text-xs text-gray-400 font-mono">NIP/NIM. {{ $member->identifier }}</p>
                                @endif
                            </div>
                        </a>

                        <!-- Link & Aksi Terpisah -->
                        <div class="flex items-center gap-4">
                            <div class="hidden sm:flex items-center gap-3 text-xs font-semibold text-gray-600">
                                @if($member->google_scholar_url)
                                    <a href="{{ $member->google_scholar_url }}" target="_blank" rel="noopener" class="hover:text-[#A38300] transition">Scholar ↗</a>
                                @endif
                                @if($member->sinta_url)
                                    <a href="{{ $member->sinta_url }}" target="_blank" rel="noopener" class="hover:text-[#A38300] transition">SINTA ↗</a>
                                @endif
                            </div>
                            <a href="{{ route('member.show', $member->id) }}" class="text-gray-300 group-hover:text-[#A38300] font-light text-xl transition">
                                &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-gray-500 text-sm bg-[#f9f9f6] rounded-sm">
                        Belum ada data member laboratorium.
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $members->links() }}
            </div>
        </div>
    </section>

</x-app-layout>