<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <div class="flex items-center space-x-2 mb-2">
            <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
            <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">
                GALERI LABORATORIUM
            </span>
        </div>

        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 leading-tight">
            Suasana & Fasilitas Laboratorium
        </h2>
    </div>

    @if ($galleries->isNotEmpty())
        <div id="gallery-marquee-container" class="relative overflow-hidden group cursor-pointer py-2">
            <div id="gallery-track" class="flex gap-4 w-max">
                @foreach ($galleries as $gallery)
                    <div class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <img
                            src="{{ asset('storage/' . $gallery->image_path) }}"
                            alt="{{ $gallery->title ?? 'Foto galeri laboratorium' }}"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >
                    </div>
                @endforeach

                @foreach ($galleries as $gallery)
                    <div
                        class="w-72 h-48 md:w-80 md:h-52 shrink-0 rounded-2xl overflow-hidden border border-gray-200 shadow-sm"
                        aria-hidden="true"
                    >
                        <img
                            src="{{ asset('storage/' . $gallery->image_path) }}"
                            alt=""
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <p class="border border-gray-200 bg-[#f9f9f6] px-5 py-8 text-sm text-gray-500">
            Foto galeri laboratorium akan ditampilkan di sini.
        </p>
    @endif
</section>