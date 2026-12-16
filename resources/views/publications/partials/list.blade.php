{{-- DAFTAR PUBLIKASI --}}
<div class="divide-y divide-gray-200/80 bg-white border-y border-gray-200/80">
    @forelse ($publications as $item)
        @php
            // Menentukan URL tautan (prioritas DOI, lalu publication_url).
            $linkUrl = '#';

            if (!empty($item->doi)) {
                $linkUrl = \Illuminate\Support\Str::startsWith(
                    $item->doi,
                    ['http://', 'https://']
                )
                    ? $item->doi
                    : 'https://doi.org/' . ltrim($item->doi, '/');
            } elseif (!empty($item->publication_url)) {
                $linkUrl = $item->publication_url;
            }
        @endphp

        <div class="p-6 md:p-8 hover:bg-[#fcfcf9] transition-colors flex flex-col md:flex-row md:items-center justify-between gap-6">

            {{-- Sisi Kiri: Tahun --}}
            <div class="md:w-24 shrink-0">
                <span class="text-[10px] text-gray-400 uppercase font-semibold">
                    Tahun
                </span>

                <span class="text-xl font-black text-gray-900 block">
                    {{ $item->publication_year ?? '-' }}
                </span>
            </div>

            {{-- Tengah: Kategori, Judul, Abstrak & Penulis --}}
            <div class="flex-1 space-y-2">
                <span class="text-[12px] font-bold text-[#4D3D00] uppercase tracking-wider block">
                    {{ $item->publication_type ?? ($item->category ?? 'SISTEM INFORMASI') }}
                </span>

                <h3 class="text-base sm:text-lg font-extrabold text-gray-900 leading-snug">
                    <a
                        href="{{ $linkUrl }}"
                        @if($linkUrl !== '#') target="_blank" rel="noopener noreferrer" @endif
                        class="hover:text-[#A38300] transition-colors"
                    >
                        {{ $item->title }}
                    </a>
                </h3>

                <div class="pt-1 text-[11px] text-brown-400">
                    @if($item->authors && $item->authors->count() > 0)
                        <span>
                            Penulis: {{ $item->authors->pluck('name')->implode(', ') }}
                        </span>
                    @endif

                    @if($item->publisher)
                        <span class="ml-2 italic">
                            — {{ $item->publisher }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Sisi Kanan: Tombol Akses --}}
            <div class="shrink-0 md:text-right pt-2 md:pt-0">
                <a
                    href="{{ $linkUrl }}"
                    @if($linkUrl !== '#') target="_blank" rel="noopener noreferrer" @endif
                    class="text-xs font-bold text-gray-900 hover:text-[#A38300] inline-flex items-center gap-1 group"
                >
                    Baca
                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>
        </div>
    @empty
        <div class="py-16 text-center text-gray-500 text-sm">
            Tidak ada data publikasi yang ditemukan.
        </div>
    @endforelse
</div>

{{-- PAGINATION --}}
@if($publications->hasPages())
    <div class="mt-8">
        {{ $publications->links() }}
    </div>
@endif