<section class="bg-white py-16 border-b border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
            <div>
                <div class="flex items-center space-x-2 mb-3">
                    <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                    <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">RISET & PUBLIKASI</span>
                </div>
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">
                    Publikasi <span class="text-[#A38300]">Terbaru</span>
                </h2>
            </div>
            
            <a href="{{ route('publikasi') }}" class="mt-4 md:mt-0 inline-flex items-center text-xs font-bold text-gray-800 hover:text-[#A38300] transition-colors group">
                Lihat Semua Publikasi 
                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>

        <!-- Grid Cards -->
        <!-- Grid Cards -->
        @if($latestPublications->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($latestPublications as $publication)
                    @php
                        // Ambil DOI dulu, jika kosong gunakan publication_url
                        $link = $publication->doi ?? $publication->publication_url;
                    @endphp

                    <div class="bg-[#f9f9f6] border border-gray-200/80 p-6 flex flex-col justify-between hover:border-[#A38300] transition-all duration-300 group">
                        <div>
                            <!-- Badge Meta (Tahun) -->
                            <div class="flex items-center justify-between text-xs mb-3">
                                <span class="bg-[#4D3D00] text-white text-[10px] font-bold px-2.5 py-0.5 tracking-wider uppercase">
                                    {{ $publication->publication_year }}
                                </span>
                            </div>

                            <!-- Judul Publikasi (Bisa Diklik) -->
                            <h3 class="text-base font-bold text-gray-900 leading-snug mb-3 line-clamp-2">
                                @if(!empty($link))
                                    <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#A38300] transition-colors inline-flex items-start gap-1.5 group/link">
                                        <span>{{ $publication->title }}</span>
                                        <svg class="w-4 h-4 text-gray-400 group-hover/link:text-[#A38300] shrink-0 mt-0.5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                    </a>
                                @else
                                    <span>{{ $publication->title }}</span>
                                @endif
                            </h3>

                            <!-- Author/Penulis -->
                            @if($publication->authors && $publication->authors->isNotEmpty())
                                <p class="text-xs text-gray-600 mb-4 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span class="truncate">
                                        {{ $publication->authors->pluck('name')->implode(', ') }}
                                    </span>
                                </p>
                            @endif
                        </div>

                        <!-- Footer Card (Penerbit / Publisher) -->
                        <div class="pt-3 border-t border-gray-200/60 flex items-center justify-between text-[11px] text-gray-500">
                            <span class="font-medium text-gray-700 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V3m0 0h4m-4 0H7"></path>
                                </svg>
                                {{ $publication->publisher ?? 'Penerbit tidak ditentukan' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- State Jika Data Kosong -->
            <div class="bg-[#f9f9f6] border border-dashed border-gray-300 rounded-sm p-8 text-center text-gray-500 text-sm">
                Belum ada data publikasi yang ditampilkan.
            </div>
        @endif

    </div>
</section>