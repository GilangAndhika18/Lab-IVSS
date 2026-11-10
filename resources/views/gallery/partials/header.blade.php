<div class="flex flex-col items-stretch sm:flex-row sm:items-center justify-between mb-10 gap-4 sm:gap-6">

    {{-- Header & Description --}}
    <div class="min-w-0 flex-1">
        <div class="flex items-center space-x-2 mb-3">
            <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
            <span class="text-[#4D3D00] text-xs uppercase font-bold tracking-widest">
                DOKUMENTASI FOTO
            </span>
        </div>

        <h2 class="text-2xl sm:text-4xl font-black text-gray-900 tracking-tight">
            Koleksi Galeri Kami.
        </h2>
    </div>

    {{-- Search Form --}}
    <form
        id="gallery-search-form"
        action="{{ route('gallery') }}"
        method="GET"
        class="flex w-full gap-2 sm:w-auto sm:shrink-0"
    >
        <div class="relative w-full sm:w-64">
            <input
                id="gallery-search"
                type="text"
                name="search"
                value="{{ request('search') }}"
                maxlength="60"
                placeholder="Cari foto..."
                autocomplete="off"
                class="w-full pl-4 pr-10 py-3 text-sm border border-gray-200 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#A38300]"
            >

            {{-- Search Icon --}}
            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                <img
                    src="{{ asset('images/search.svg') }}"
                    alt=""
                    aria-hidden="true"
                    class="h-5 w-5 opacity-50"
                >
            </div>
        </div>

        @if(request()->filled('search'))
            <a
                href="{{ route('gallery') }}"
                class="shrink-0 px-2 sm:px-5 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-sm transition flex items-center justify-center"
            >
                Reset
            </a>
        @endif
    </form>

</div>