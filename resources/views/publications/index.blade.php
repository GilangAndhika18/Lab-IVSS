<x-app-layout>
    <x-slot name="title">
        Publikasi - Laboratorium Visi Cerdas dan Sistem Cerdas
    </x-slot>

    {{-- HERO SECTION --}}
    <section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start">
                <div class="max-w-2xl">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                        <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">
                            PUBLIKASI LABORATORIUM
                        </span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                        Gagasan dan <span class="text-[#A38300]">penelitian</span><br>
                        yang menjadi<br>
                        kontribusi kami.
                    </h1>

                    <p class="max-w-xl text-gray-600 text-sm sm:text-base leading-relaxed">
                        Kumpulan publikasi ilmiah dan hasil penelitian Laboratorium Visi Cerdas
                        dan Sistem Cerdas yang mencerminkan kegiatan riset, pengembangan
                        teknologi, serta kontribusi akademik di bidang visi cerdas dan sistem cerdas.
                    </p>
                </div>

                {{-- Angka Watermark --}}
                <div class="hidden lg:block text-8xl font-black text-gray-200/70 select-none">
                    05
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR PUBLIKASI --}}
    <section class="bg-white py-16 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-stretch sm:flex-row sm:items-center justify-between mb-12 gap-4 sm:gap-6">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                        <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">
                            DAFTAR PUBLIKASI
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-4xl font-black text-gray-900 tracking-tight">
                        Pengetahuan yang dibagikan.
                    </h2>
                </div>

                <form
                    action="{{ route('publikasi') }}"
                    method="GET"
                    class="flex w-full gap-1 sm:w-auto sm:shrink-0 sm:gap-2"
                >
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari publikasi..."
                        class="min-w-0 flex-1 px-2 sm:px-4 py-3 text-sm border border-gray-200 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#A38300] sm:w-64 sm:flex-none"
                    >

                    <button
                        type="submit"
                        aria-label="Cari"
                        title="Cari"
                        class="inline-flex h-12 w-12 shrink-0 items-center justify-center bg-gray-900 text-white rounded-sm hover:bg-[#A38300] transition"
                    >
                        <img src="{{ asset('images/search.svg') }}" alt="" aria-hidden="true" class="h-5 w-5 brightness-0 invert">
                    </button>
                </form>
            </div>

            <div class="divide-y divide-gray-200/80 bg-white border-y border-gray-200/80">
                @forelse ($publications as $item)
                    @php
                        // Menentukan URL Tautan (Prioritas DOI, lalu URL dari Model jika ada)
                        $linkUrl = '#';
                        if (!empty($item->doi)) {
                            $linkUrl = \Illuminate\Support\Str::startsWith($item->doi, ['http://', 'https://']) 
                                ? $item->doi 
                                : 'https://doi.org/' . ltrim($item->doi, '/');
                        } elseif (!empty($item->publication_url)) {
                            $linkUrl = $item->publication_url;
                        }
                    @endphp

                    <div class="p-6 md:p-8 hover:bg-[#fcfcf9] transition-colors flex flex-col md:flex-row md:items-center justify-between gap-6">
                        
                        <!-- Sisi Kiri: Tahun -->
                        <div class="md:w-24 shrink-0">
                            <span class="text-[10px] text-gray-400 uppercase font-semibold">Tahun</span>
                            <span class="text-xl font-black text-gray-900 block">{{ $item->publication_year ?? '-' }}</span>
                        </div>

                        <!-- Tengah: Kategori, Judul, Abstrak & Penulis -->
                        <div class="flex-1 space-y-2">
                            <span class="text-[12px] font-bold text-[#4D3D00] uppercase tracking-wider block">
                                {{ $item->publication_type ?? ($item->category ?? 'SISTEM INFORMASI') }}
                            </span>
                            
                            <h3 class="text-base sm:text-lg font-extrabold text-gray-900 leading-snug">
                                <a href="{{ $linkUrl }}" @if($linkUrl !== '#') target="_blank" @endif class="hover:text-[#A38300] transition-colors">
                                    {{ $item->title }}
                                </a>
                            </h3>

                            <div class="pt-1 text-[11px] text-brown-400">
                                @if($item->authors && $item->authors->count() > 0)
                                    <span>Penulis: {{ $item->authors->pluck('name')->implode(', ') }}</span>
                                @endif
                                @if($item->publisher)
                                    <span class="ml-2 italic">— {{ $item->publisher }}</span>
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
                    <div class="py-16 text-center text-gray-500 text-sm">
                        Tidak ada data publikasi yang ditemukan.
                    </div>
                @endforelse
            </div>
            @if($publications->hasPages())
                <div class="mt-8">
                    {{ $publications->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>