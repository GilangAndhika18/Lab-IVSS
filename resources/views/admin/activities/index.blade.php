<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Aktivitas') }}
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
                
                {{-- Toolbar Utama: Form Search & Tombol Tambah --}}
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form method="GET"
                        action="{{ route('admin.activities.index') }}"
                        class="flex flex-wrap md:flex-nowrap flex-1 gap-2">

                        <div class="relative w-full md:w-80">
                            <input
                                type="text"
                                id="activity-search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari judul aktivitas atau lokasi..."
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <img 
                                    src="{{ asset('images/search.svg') }}" 
                                    alt="Search" 
                                    class="w-4 h-4">
                            </div>
                        </div>

                        @if(request('search'))
                            <a href="{{ route('admin.activities.index') }}"
                            class="activity-reset-search">
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- Tombol Tambah Aktivitas --}}
                    <button type="button" id="btn-create-activity" data-url="{{ route('admin.activities.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Aktivitas
                    </button>
                </div>

                <div id="activity-table">
                    @include('admin.activities._table')
                </div>

                <div id="activity-pagination" class="mt-4">
                    {{ $activities->links() }}
                </div>

            </div>
        </div>
    </div>

    <div id="activity-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex shrink-0 items-center justify-between border-b border-gray-200 px-6 py-4">
                <h2 id="activity-modal-title" class="text-lg font-semibold text-gray-800">Aktivitas</h2>
                <button type="button" id="btn-close-activity-modal" class="text-gray-500 transition hover:text-gray-800" aria-label="Tutup modal">
                    <span class="text-2xl leading-none">&times;</span>
                </button>
            </div>
            <div id="activity-modal-content" class="min-h-0 flex-1 overflow-y-auto px-6 py-5"></div>
        </div>
    </div>
</x-admin-layout>