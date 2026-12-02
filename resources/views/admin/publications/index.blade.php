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
                                <img 
                                    src="{{ asset('images/search.svg') }}" 
                                    alt="Search" 
                                    class="w-4 h-4">
                            </div>
                        </div>
                    </form>

                    <button
                        type="button"
                        id="btn-create-publication"
                        class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0"
                    >
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Publikasi
                    </button>
                </div>

                {{-- Table Data Publikasi --}}
                @include('admin.publications._table')

                {{-- Pagination --}}
                <div id="publication-pagination" class="mt-4">
                    {{ $publications->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>

    {{-- Modal Form Publikasi --}}
    <div
        id="publication-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
    >
        <div
            class="relative flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-xl"
        >
            {{-- Modal Header --}}
            <div class="flex shrink-0 items-center justify-between border-b border-gray-200 px-6 py-4">
                <h3
                    id="publication-modal-title"
                    class="text-lg font-semibold text-gray-800"
                >
                    Tambah Publikasi
                </h3>

                <button
                    type="button"
                    id="btn-close-publication-modal"
                    class="text-gray-400 hover:text-gray-600 transition-colors"
                    aria-label="Tutup modal"
                >
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>

            {{-- Modal Content --}}
            <div
                id="publication-modal-content"
                class="overflow-y-auto px-6 py-6"
            >
                <div class="py-10 text-center text-sm text-gray-500">
                    Memuat form publikasi...
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>