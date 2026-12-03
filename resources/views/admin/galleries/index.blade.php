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
                                class="w-full rounded-lg border-gray-300 pl-10"
                            >

                            <img
                                src="{{ asset('images/search.svg') }}"
                                alt="Search"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4"
                            >
                        </div>

                        {{-- Dropdown Filter Kegiatan --}}
                        <select
                            name="activity_id"
                            id="gallery-activity-filter"
                            class="rounded-lg border-gray-300"
                        >
                            <option value=""> Semua Kegiatan </option>

                            @foreach ($activities as $act)
                                <option
                                    value="{{ $act->id }}"
                                    {{ request('activity_id') == $act->id ? 'selected' : '' }}
                                >
                                    {{ $act->title }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    {{-- Tombol Tambah Foto --}}
                    <a
                        href="{{ route('admin.galleries.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                    >
                        <img
                            src="{{ asset('images/plus.svg') }}"
                            alt="add"
                            class="w-5 h-5 brightness-0 invert"
                        >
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