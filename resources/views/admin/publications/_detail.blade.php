<div id="publication-detail">
    <div class="p-6">
        {{-- Tahun & Nama Publikasi --}}
        <div class="flex items-center gap-2 text-sm font-medium text-indigo-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>

            <span>{{ $publication->publication_year }}</span>

            <span class="text-gray-300">&middot;</span>

            <span class="text-gray-600">{{ $publication->publisher }}</span>
        </div>

        {{-- Judul Publikasi --}}
        <h3 class="mt-3 text-2xl font-bold text-gray-900">
            {{ $publication->title }}
        </h3>

        {{-- Jenis Publikasi --}}
        <div class="mt-5">
            <h4 class="text-sm font-semibold text-gray-800 mb-1">
                Jenis Publikasi
            </h4>
            <p class="text-sm text-gray-700">
                {{ $publication->publication_type }}
            </p>
        </div>

        {{-- Penulis --}}
        <div class="mt-5">
            <h4 class="text-sm font-semibold text-gray-800 mb-2">Penulis</h4>

            <ol class="list-decimal list-inside text-gray-700 text-sm space-y-1">
                @forelse($publication->authors as $author)
                    <li>{{ $author->name }}</li>
                @empty
                    <li class="list-none text-gray-400">Belum ada penulis.</li>
                @endforelse
            </ol>
        </div>

        {{-- DOI --}}
        @if($publication->doi)
            <div class="mt-5">
                <h4 class="text-sm font-semibold text-gray-800 mb-1">DOI</h4>
                <p class="text-sm text-gray-700 break-all">
                    {{ $publication->doi }}
                </p>
            </div>
        @endif

        {{-- Link Paper --}}
        @if($publication->publication_url)
            <div class="mt-5">
                <a href="{{ $publication->publication_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors">
                    Baca
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>
            </div>
        @endif
    </div>
</div>