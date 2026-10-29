<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Galeri Foto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash Alert Notification --}}
            @if (session('success'))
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

                {{-- Toolbar Utama: Filter Kegiatan & Tombol Tambah --}}
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form method="GET" action="{{ route('admin.galleries.index') }}" class="flex flex-wrap md:flex-nowrap flex-1 gap-2">
                        
                        {{-- Dropdown Filter Kegiatan --}}
                        <select name="activity_id" onchange="this.form.submit()" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Semua Kegiatan --</option>
                            @foreach ($activities as $act)
                                <option value="{{ $act->id }}" {{ request('activity_id') == $act->id ? 'selected' : '' }}>
                                    {{ $act->title }}
                                </option>
                            @endforeach
                        </select>

                        @if(request('activity_id'))
                            <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors flex items-center">
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- Tombol Tambah Foto --}}
                    <a href="{{ route('admin.galleries.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Foto
                    </a>
                </div>

                {{-- Table Data Galeri --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm">
                    <table class="admin-list-table w-full text-left">
                        <thead>
                            <tr>
                                <th class="p-3 w-20 text-center">Gambar</th>
                                <th class="p-3">Judul Foto</th>
                                <th class="p-3">Kegiatan</th>
                                <th class="p-3">Caption</th>
                                <th class="p-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse ($galleries as $gallery)
                                <tr>
                                    <td class="p-3 text-center">
                                        <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-12 h-12 object-cover rounded-md border border-gray-200 mx-auto shadow-sm">
                                    </td>
                                    <td class="p-3">
                                        <div class="font-medium text-gray-900">{{ $gallery->title }}</div>
                                    </td>
                                    <td class="p-3">
                                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs rounded-full font-medium inline-block">
                                            {{ $gallery->activity->title ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-gray-500 max-w-xs truncate">
                                        {{ $gallery->caption ?? '-' }}
                                    </td>
                                    <td class="text-right whitespace-nowrap">
                                        <div class="admin-table-actions">
                                            <a href="{{ route('admin.galleries.show', $gallery) }}" class="admin-table-action admin-table-action--view" aria-label="Detail" title="Detail">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="admin-table-action" aria-label="Edit" title="Edit">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.586-7.414a2 2 0 112.828 2.828L11.828 16H9v-2.828l8.414-8.414z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="admin-table-action admin-table-action--delete" aria-label="Hapus" title="Hapus">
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
                                    <td colspan="5" class="p-8 text-center text-gray-500 bg-gray-50/50">
                                        <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Belum ada foto galeri yang tersimpan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination dengan Query String Persistence --}}
                <div class="mt-4">
                    {{ $galleries->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>