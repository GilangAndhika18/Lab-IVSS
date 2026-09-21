
<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detail Publikasi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">

                <div class="p-6">

                    {{-- Navigasi Atas --}}
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
                        <a href="{{ route('admin.publications.index') }}"
                            class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Kembali ke Daftar Publikasi
                        </a>
                    </div>

                    {{-- Tahun & Jurnal --}}
                    <div class="flex items-center gap-2 text-sm font-medium text-indigo-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>

                        <span>{{ $publication->publication_year }}</span>

                        <span class="text-gray-300">&middot;</span>

                        <span class="text-gray-600">{{ $publication->journal_name }}</span>
                    </div>

                    {{-- Judul Publikasi --}}
                    <h3 class="mt-3 text-2xl font-bold text-gray-900">
                        {{ $publication->title }}
                    </h3>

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
                            <p class="text-sm text-gray-700 break-all">{{ $publication->doi }}</p>
                        </div>
                    @endif

                    {{-- Abstrak --}}
                    @if($publication->abstract)
                        <div class="mt-5">
                            <h4 class="text-sm font-semibold text-gray-800 mb-2">Abstrak</h4>
                            <div class="prose max-w-none text-gray-700 leading-relaxed text-sm">
                                {!! nl2br(e($publication->abstract)) !!}
                            </div>
                        </div>
                    @endif

                    {{-- Link Paper --}}
                    @if($publication->paper_url)
                        <div class="mt-5">
                            <a href="{{ $publication->paper_url }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors">
                                Buka Paper
                            </a>
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="mt-8 pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.publications.edit', $publication) }}"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors">
                            Edit
                        </a>
                        <form action="{{ route('admin.publications.destroy', $publication) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus publikasi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-admin-layout>