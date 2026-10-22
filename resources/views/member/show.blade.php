<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        
        <!-- Back Link -->
        <a href="{{ route('member') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-900 transition">
            &larr; Kembali ke daftar anggota
        </a>

        <!-- Header Profile Card -->
        <div class="bg-white border border-gray-100 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-col md:flex-row items-start gap-8">
                
                <!-- Foto Profil dengan Rasio 4:5 (Portrait / Pasfoto) -->
                <img src="{{ $member->avatar ? asset('storage/' . $member->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($member->name) }}" 
                    alt="{{ $member->name }}" 
                    class="w-32 h-[160px] md:w-36 md:h-[180px] rounded-xl object-cover bg-gray-100 flex-shrink-0 border">
                
                <div class="space-y-4 flex-1">
                    <div>
                        <span class="text-xs font-bold text-yellow-600 uppercase tracking-wider">
                            {{ $member->position->name ?? 'Anggota' }}
                        </span>
                        <h1 class="text-3xl font-bold text-gray-900 mt-1">{{ $member->name }}</h1>
                        <p class="text-xs font-mono text-gray-400 mt-1">NIP / NIM: {{ $member->identifier ?? '-' }}</p>
                    </div>

                    @if($member->skills)
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $member->skills) as $skill)
                                @if(trim($skill) !== '')
                                    <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-[#1900BB] bg-blue-50 border border-[#1900BB]/30 rounded-lg">
                                        {{ trim($skill) }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-3 pt-2">
                        @if($member->email)
                            <a href="mailto:{{ $member->email }}" class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-50 text-gray-700 rounded-md text-xs font-medium border border-gray-200 hover:bg-gray-100 transition">
                                <img src="{{ asset('images/gmail.png') }}" alt="" class="w-4 h-4 flex-shrink-0">
                                <span class="break-all">{{ $member->email }}</span>
                            </a>
                        @endif

                        @if($member->google_scholar_url)
                            <a href="{{ $member->google_scholar_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-700 rounded-md text-xs font-medium border border-blue-100 hover:bg-blue-100 transition">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M5.242 13.769L0 9.5 12 0l12 9.5-5.242 4.269C17.548 11.249 14.978 9.5 12 9.5c-2.977 0-5.548 1.748-6.758 4.269zM12 11a4.5 4.5 0 100 9 4.5 4.5 0 000-9z"/>
                                </svg>
                                Google Scholar &nearr;
                            </a>
                        @endif

                        @if($member->sinta_url)
                            <a href="{{ $member->sinta_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-3 py-1.5 bg-amber-50 text-amber-800 rounded-md text-xs font-medium border border-amber-200 hover:bg-amber-100 transition">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                </svg>
                                SINTA Profile &nearr;
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Publikasi Member -->
        <div class="space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-2xl font-bold text-gray-900">Daftar Publikasi</h2>
            </div>

            <div class="divide-y divide-gray-100 border border-gray-100 rounded-xl bg-white overflow-hidden shadow-sm">
                @forelse($member->publications as $publication)
                    @php
                        // Penentuan URL publikasi (sama seperti logika $linkUrl)
                        $linkUrl = $publication->publication_url ?? ($publication->doi ? 'https://doi.org/' . $publication->doi : '#');
                    @endphp

                    <div class="p-6 md:p-8 hover:bg-[#fcfcf9] transition-colors flex flex-col md:flex-row md:items-center justify-between gap-6">
                        
                        <!-- Sisi Kiri: Tahun & Urutan Penulis -->
                        <div class="md:w-28 shrink-0">
                            <span class="text-[10px] text-gray-400 uppercase font-semibold block">Tahun</span>
                            <span class="text-xl font-black text-gray-900 block">{{ $publication->publication_year ?? '-' }}</span>
                        </div>

                        <!-- Tengah: Kategori, Judul, Penulis & Publisher -->
                        <div class="flex-1 space-y-2">
                            <span class="text-[12px] font-bold text-[#4D3D00] uppercase tracking-wider block">
                                {{ $publication->publication_type ?? ($publication->category ?? 'SISTEM INFORMASI') }}
                            </span>
                            
                            <h3 class="text-base sm:text-lg font-extrabold text-gray-900 leading-snug">
                                <a href="{{ $linkUrl }}" @if($linkUrl !== '#') target="_blank" @endif class="hover:text-[#A38300] transition-colors">
                                    {{ $publication->title }}
                                </a>
                            </h3>

                            <div class="pt-1 text-[11px] text-gray-500">
                                @if($publication->authors && $publication->authors->count() > 0)
                                    <span>Penulis: {{ $publication->authors->pluck('name')->implode(', ') }}</span>
                                @endif
                                @if($publication->publisher)
                                    <span class="ml-2 italic">— {{ $publication->publisher }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Akses -->
                        <div class="shrink-0 md:text-right pt-2 md:pt-0">
                            <a href="{{ $linkUrl }}" @if($linkUrl !== '#') target="_blank" @endif class="text-xs font-bold text-gray-900 hover:text-[#A38300] inline-flex items-center gap-1 group">
                                Baca <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 py-6 text-center">Belum ada data publikasi terhubung untuk anggota ini.</p>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>