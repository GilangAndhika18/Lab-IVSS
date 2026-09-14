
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
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari judul publikasi atau jurnal..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9">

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
                            <a href="{{ route('admin.publications.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors">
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
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <th class="p-3 w-12 text-center">No</th>
                                <th class="p-3">Judul Publikasi</th>
                                <th class="p-3">Jurnal</th>
                                <th class="p-3">Tahun</th>
                                <th class="p-3">Penulis</th>
                                <th class="p-3 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($publications as $publication)
                                <tr class="hover:bg-gray-50/75 transition-colors">
                                    <td class="p-3 text-center text-gray-500">
                                        {{ $publications->firstItem() + $loop->index }}
                                    </td>

                                    <td class="p-3">
                                        <div class="font-medium text-gray-900">
                                            {{ $publication->title }}
                                        </div>
                                    </td>

                                    <td class="p-3 text-xs text-gray-600">
                                        {{ $publication->journal_name }}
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

                                    <td class="p-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.publications.show', $publication) }}"
                                            class="text-gray-600 hover:text-gray-900 font-medium text-xs hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.publications.edit', $publication) }}"
                                            class="text-indigo-600 hover:text-indigo-900 font-medium text-xs hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.publications.destroy', $publication) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus publikasi ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 font-medium text-xs hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500 bg-gray-50/50">
                                        Belum ada data publikasi yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $publications->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>