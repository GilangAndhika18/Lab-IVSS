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

                {{-- Toolbar Utama: Search, Filter Kegiatan & Tombol Tambah --}}
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <form method="GET"
                          action="{{ route('admin.galleries.index') }}"
                          id="gallery-filter-form"
                          class="flex flex-wrap md:flex-nowrap flex-1 gap-2">

                        {{-- Search Gallery --}}
                        <div class="relative w-full md:w-64">
                            <input
                            type="text"
                            id="gallery-search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari judul foto..."
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9"
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <img 
                                    src="{{ asset('images/search.svg') }}" 
                                    alt="Search" 
                                    class="w-4 h-4">
                            </div>
                        </div>

                        {{-- Dropdown Filter Kegiatan --}}
                        <select
                            name="activity_id"
                            id="gallery-activity-filter"
                            class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        >
                            <option value="">-- Semua Kegiatan --</option>

                            @foreach ($activities as $act)
                                <option value="{{ $act->id }}"
                                    {{ request('activity_id') == $act->id ? 'selected' : '' }}>
                                    {{ $act->title }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Reset Filter --}}
                        @if(request('activity_id') || request('search'))
                            <a
                                href="{{ route('admin.galleries.index') }}"
                                id="gallery-reset"
                                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors flex items-center"
                            >
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- Tombol Tambah Foto --}}
                    <a href="{{ route('admin.galleries.create') }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0">

                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>

                        Tambah Foto
                    </a>
                </div>

                {{-- Table Data Galeri --}}
                <div id="gallery-table">
                    @include('admin.galleries._table')
                </div>

                {{-- Pagination --}}
                <div id="gallery-pagination" class="mt-4">
                    {{ $galleries->links() }}
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>