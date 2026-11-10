<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

    @forelse($galleries as $index => $gallery)

        <div
            @click="openPreview({{ $index }})"
            class="group cursor-pointer bg-white rounded-xl border border-gray-200 overflow-hidden shadow-xs hover:shadow-md transition-all duration-300 flex flex-col"
        >

            {{-- Image Wrapper --}}
            <div class="relative aspect-4/3 overflow-hidden bg-gray-100">
                <img
                    src="{{ asset('storage/' . $gallery->image_path) }}"
                    alt="{{ $gallery->title }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                    loading="lazy"
                >

                {{-- Overlay Icon --}}
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                    <div class="p-2.5 bg-white/90 text-gray-900 rounded-full shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"
                            />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Image Content Info --}}
            <div class="p-4 flex-1 flex flex-col justify-between">
                <div>
                    @if($gallery->activity)
                        <span class="inline-block text-[10px] font-bold text-[#A38300] uppercase tracking-wider mb-1 line-clamp-1">
                            {{ $gallery->activity->title }}
                        </span>
                    @endif

                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-[#A38300] transition-colors line-clamp-1">
                        {{ $gallery->title }}
                    </h3>

                    @if($gallery->caption)
                        <p class="mt-1 text-xs text-gray-500 line-clamp-2 leading-relaxed">
                            {{ $gallery->caption }}
                        </p>
                    @endif
                </div>
            </div>

        </div>

    @empty

        {{-- Empty State --}}
        <div class="col-span-full py-16 text-center bg-[#f9f9f6] rounded-xl border border-dashed border-gray-200">
            <svg class="mx-auto h-10 w-10 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.5"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
            </svg>

            <p class="text-sm font-medium text-gray-600">
                Tidak ada foto galeri yang ditemukan.
            </p>
        </div>

    @endforelse

</div>

{{-- Pagination --}}            
<div class="mt-12">
    {{ $galleries->links() }}
</div>