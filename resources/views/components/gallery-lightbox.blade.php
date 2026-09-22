<div x-show="open" 
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 flex flex-col bg-black/90 text-white backdrop-blur-sm"
     style="display: none;"
     x-cloak>
    
    {{-- Modal Header Bar --}}
    <div class="flex items-center justify-between px-6 py-4 bg-black/40 border-b border-white/10 select-none">
        <div class="flex items-center space-x-3 min-w-0">
            <span class="text-xs font-bold text-[#A38300] bg-white/10 px-2.5 py-1 rounded" 
                  x-text="activeImage?.activity?.title || 'Galeri'"></span>
            <h3 class="text-sm sm:text-base font-semibold truncate" x-text="activeImage?.title"></h3>
        </div>
        
        <div class="flex items-center space-x-3">
            {{-- Download Button --}}
            <a :href="'/storage/' + activeImage?.image_path" 
               download 
               class="p-2 text-gray-300 hover:text-white hover:bg-white/10 rounded-full transition-colors" 
               title="Unduh Foto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
            </a>

            {{-- Close Button --}}
            <button @click="closePreview()" 
                    class="p-2 text-gray-300 hover:text-white hover:bg-white/10 rounded-full transition-colors" 
                    title="Tutup (Esc)">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Modal Body / Image Viewer --}}
    <div class="relative flex-1 flex items-center justify-center p-4 sm:p-8 overflow-hidden">
        
        {{-- Previous Arrow Button --}}
        <button @click="prevImage()" 
                x-show="currentIndex > 0"
                class="absolute left-4 z-10 p-3 text-white/70 hover:text-white bg-black/50 hover:bg-black/80 rounded-full transition-colors focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        {{-- Main Preview Image --}}
        <div class="max-w-full max-h-full flex items-center justify-center relative">
            {{-- Loading Indicator / Spinner saat gambar berganti --}}
            <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-black/20 rounded">
                <svg class="animate-spin h-8 w-8 text-[#A38300]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            <template x-if="activeImage">
                <img :src="'/storage/' + activeImage.image_path" 
                     :alt="activeImage.title"
                     @load="loading = false"
                     class="max-w-full max-h-[75vh] object-contain rounded shadow-2xl select-none transition-opacity duration-200"
                     :class="{ 'opacity-0': loading, 'opacity-100': !loading }">
            </template>
        </div>

        {{-- Next Arrow Button --}}
        <button @click="nextImage()" 
                x-show="currentIndex < galleries.length - 1"
                class="absolute right-4 z-10 p-3 text-white/70 hover:text-white bg-black/50 hover:bg-black/80 rounded-full transition-colors focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    {{-- Modal Footer / Caption Info --}}
    <div class="px-6 py-4 bg-black/60 border-t border-white/10 text-center max-w-3xl mx-auto w-full select-none">
        <p class="text-xs sm:text-sm text-gray-300 leading-relaxed" x-text="activeImage?.caption || 'Tidak ada keterangan tambahan.'"></p>
        <span class="text-[10px] text-gray-500 mt-2 block" x-text="(currentIndex + 1) + ' dari ' + galleries.length"></span>
    </div>
</div>