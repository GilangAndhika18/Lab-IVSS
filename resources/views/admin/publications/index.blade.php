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
                <div id="publication-table" class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead class="bg-[#eff5fb]">
                            <tr>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155] w-12 text-center">No</th>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Judul Publikasi</th>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Tipe Publikasi</th>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Penerbit</th>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Tahun</th>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Penulis</th>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Link</th>
                                <th class="border-b border-[#dce4ed] p-3 w-28 text-xs font-semibold normal-case tracking-normal text-[#334155] text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#e2e8f0] text-sm">
                            @forelse($publications as $publication)
                                <tr class="odd:bg-white even:bg-[#f8fafc] hover:bg-[#f1f5f9] transition-colors">
                                    <td class="p-3 text-center text-gray-500">
                                        {{ $publications->firstItem() + $loop->index }}
                                    </td>

                                    <td class="p-3">
                                        <div class="font-medium text-gray-900 break-words">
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

                                    <td class="p-3 w-28 text-right whitespace-nowrap">
                                        <div class="inline-flex shrink-0 items-center justify-end gap-3">
                                        <a href="{{ route('admin.publications.show', $publication) }}"
                                            class="inline-flex shrink-0 items-center justify-center rounded-md p-1 text-sky-600 transition-colors hover:bg-sky-50 hover:text-sky-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600"
                                            aria-label="Detail" title="Detail">
                                            <img src="{{ asset('images/eye.svg') }}" alt="Detail" class="h-4 w-4 shrink-0" />
                                        </a>

                                        <a href="{{ route('admin.publications.edit', $publication) }}"
                                            class="inline-flex shrink-0 items-center justify-center rounded-md p-1 text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600"
                                            aria-label="Edit" title="Edit">
                                            <img src="{{ asset('images/pencil-square.svg') }}" alt="Edit" class="h-4 w-4 shrink-0" />
                                        </a>

                                        <form action="{{ route('admin.publications.destroy', $publication) }}"
                                            method="POST" class="inline shrink-0"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus publikasi ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="button"
                                                class="btn-delete-publication inline-flex shrink-0 items-center justify-center rounded-md p-1 text-slate-600 transition-colors hover:bg-red-50 hover:text-red-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                                data-url="{{ route('admin.publications.destroy', $publication) }}"
                                                data-title="{{ $publication->title }}"
                                                aria-label="Hapus"
                                                title="Hapus"
                                            >
                                                <img src="{{ asset('images/trash.svg') }}" alt="Hapus" class="h-4 w-4 shrink-0" />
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