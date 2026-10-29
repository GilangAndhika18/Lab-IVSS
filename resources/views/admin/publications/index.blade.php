<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Publikasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash Alert Notification --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-md shadow-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700 font-bold text-lg leading-none">&times;</button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Toolbar Utama --}}
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form method="GET" action="{{ route('admin.publications.index') }}" class="flex flex-wrap md:flex-nowrap flex-1 gap-2">

                        <div class="relative w-full md:w-80">
                            <input
                                type="text"
                                id="publication-search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari judul publikasi atau jurnal..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9"
                            >

                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-md text-sm font-medium transition-colors">
                            Cari
                        </button>

                        @if(request('search'))
                            <a
                                href="{{ route('admin.publications.index') }}"
                                class="publication-reset-search px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors"
                            >
                                Reset
                            </a>
                        @endif
                    </form>

                    <a href="{{ route('admin.publications.create') }}"
                        class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Publikasi
                    </a>
                </div>

                {{-- Table Data Publikasi --}}
                <div id="publication-table" class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm">
                    <table class="admin-list-table w-full text-left">
                        <thead>
                            <tr>
                                <th class="p-3 w-12 text-center">No</th>
                                <th class="p-3">Judul Publikasi</th>
                                <th class="p-3">Tipe Publikasi</th>
                                <th class="p-3">Penerbit</th>
                                <th class="p-3">Tahun</th>
                                <th class="p-3">Penulis</th>
                                <th class="p-3">Link</th>
                                <th class="p-3 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="text-sm">
                            @forelse($publications as $publication)
                                <tr>
                                    <td class="p-3 text-center text-gray-500">
                                        {{ $publications->firstItem() + $loop->index }}
                                    </td>

                                    <td class="p-3">
                                        <div class="font-medium text-gray-900">
                                            {{ $publication->title }}
                                        </div>
                                    </td>

                                    <td class="p-3 text-xs text-gray-600">
                                        {{ $publication->publication_type }}
                                    </td>

                                    <td class="p-3 text-xs text-gray-600">
                                        {{ $publication->publisher }}
                                    </td>

                                    <td class="p-3 text-xs text-gray-600">
                                        {{ $publication->publication_year }}
                                    </td>

                                    <td class="p-3 text-xs text-gray-600">
                                        @forelse($publication->authors as $author)
                                            <div>{{ $author->name }}</div>
                                        @empty
                                            <span class="text-gray-400">-</span>
                                        @endforelse
                                    </td>

                                    {{-- Kolom Link Paper --}}
                                    <td class="p-3 text-center">
                                        @php
                                            // Menentukan URL target (mengutamakan publication_url/paper_url, lalu fallback ke DOI)
                                            $targetUrl = $publication->publication_url ?? $publication->paper_url ?? null;
                                            
                                            if (!$targetUrl && !empty($publication->doi)) {
                                                // Jika DOI sudah menyertakan http/https, gunakan langsung; jika tidak, format dengan prefix doi.org
                                                $targetUrl = str_starts_with($publication->doi, 'http') 
                                                    ? $publication->doi 
                                                    : 'https://doi.org/' . $publication->doi;
                                            }
                                        @endphp

                                        @if($targetUrl)
                                            <a href="{{ $targetUrl }}" 
                                                target="_blank" 
                                                rel="noopener noreferrer" 
                                                class="inline-flex items-center gap-1 text-xs text-indigo-600 hover:text-indigo-800 font-medium hover:underline"
                                                title="{{ $publication->publication_url || $publication->paper_url ? 'Buka Link Paper' : 'Buka DOI' }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                </svg>
                                                Buka
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="text-right whitespace-nowrap">
                                            <div class="admin-table-actions">
                                                <a href="{{ route('admin.publications.show', $publication) }}"
                                                    class="admin-table-action admin-table-action--view"
                                                    aria-label="Detail"
                                                    title="Detail">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </a>

                                                <a href="{{ route('admin.publications.edit', $publication) }}"
                                                    class="admin-table-action"
                                                    aria-label="Edit"
                                                    title="Edit">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.586-7.414a2 2 0 112.828 2.828L11.828 16H9v-2.828l8.414-8.414z"/>
                                                    </svg>
                                                </a>

                                                <form action="{{ route('admin.publications.destroy', $publication) }}"
                                                    method="POST" class="inline"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus publikasi ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="button"
                                                        class="btn-delete-publication admin-table-action admin-table-action--delete"
                                                        data-url="{{ route('admin.publications.destroy', $publication) }}"
                                                        data-title="{{ $publication->title }}"
                                                        aria-label="Hapus"
                                                        title="Hapus"
                                                    >
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-8 text-center text-gray-500 bg-gray-50/50">
                                        Belum ada data publikasi yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div id="publication-pagination" class="mt-4">
                    {{ $publications->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>