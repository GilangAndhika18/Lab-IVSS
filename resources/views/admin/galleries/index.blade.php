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
                    <button
                        type="button"
                        id="btn-create-gallery"
                        data-url="{{ route('admin.galleries.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                    >
                        <img
                            src="{{ asset('images/plus.svg') }}"
                            alt="add"
                            class="w-5 h-5 brightness-0 invert"
                        >
                        Tambah Foto
                    </button>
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

    {{-- Modal Form Galeri --}}
    <div
        id="gallery-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
    >
        <div class="flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex shrink-0 items-center justify-between border-b border-gray-200 px-6 py-4">
                <h2
                    id="gallery-modal-title"
                    class="text-lg font-semibold text-gray-800"
                >
                    Tambah Foto Galeri
                </h2>

                <button
                    type="button"
                    id="btn-close-gallery-modal"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                    aria-label="Tutup modal"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div
                id="gallery-modal-content"
                class="min-h-0 flex-1 overflow-y-auto bg-white px-6 py-5"
            >
                <div class="py-10 text-center text-sm text-gray-500">
                    Memuat form galeri...
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>