{{-- HEADER DAFTAR PUBLIKASI --}}
<div class="flex flex-col items-stretch sm:flex-row sm:items-center justify-between mb-12 gap-4 sm:gap-6">
    <div class="min-w-0 flex-1">
        <div class="flex items-center space-x-2 mb-3">
            <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
            <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">
                DAFTAR PUBLIKASI
            </span>
        </div>

        <h2 class="text-2xl sm:text-4xl font-black text-gray-900 tracking-tight">
            Pengetahuan yang dibagikan.
        </h2>
    </div>    
    <form
        id="publication-search-form"
        action="{{ route('publikasi') }}"
        method="GET"
        class="w-full sm:w-auto sm:shrink-0"
    >
        <div class="relative w-full sm:w-64">
            <input
                id="publication-search"
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari publikasi..."
                autocomplete="off"
                class="w-full pl-4 pr-11 py-3 text-sm border border-gray-200 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#A38300]"
            >

            <img
                src="{{ asset('images/search.svg') }}"
                alt=""
                aria-hidden="true"
                class="absolute right-4 top-1/2 -translate-y-1/2 h-5 w-5 opacity-50"
            >
        </div>
    </form>
</div>