<x-app-layout>
    <x-slot name="title">Galeri Foto - Laboratorium Visi Cerdas dan Sistem Cerdas</x-slot>

    {{-- Component Wrapper dengan Alpine.js untuk Modal Lightbox --}}
    <div x-data="{ 
        open: false, 
        loading: false,
        activeImage: null,
        currentIndex: 0,
        galleries: {{ json_encode($galleries->items()) }},
        
        openPreview(index) {
            this.currentIndex = index;
            this.activeImage = this.galleries[index];
            this.loading = true;
            this.open = true;
            document.body.classList.add('overflow-hidden');
        },
        closePreview() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
        },
        nextImage() {
            if (this.currentIndex < this.galleries.length - 1) {
                this.loading = true;
                this.currentIndex++;
                this.activeImage = this.galleries[this.currentIndex];
            }
        },
        prevImage() {
            if (this.currentIndex > 0) {
                this.loading = true;
                this.currentIndex--;
                this.activeImage = this.galleries[this.currentIndex];
            }
        }
    }" 
    @keydown.escape.window="closePreview()"
    @keydown.arrow-right.window="open && nextImage()"
    @keydown.arrow-left.window="open && prevImage()">

        {{-- Hero Section --}}
        <section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-start">
                    <div class="max-w-2xl">
                        <div class="flex items-center space-x-2 mb-4">
                            <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                            <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">GALERI DOKUMENTASI</span>
                        </div>
                        <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                            Momen, <span class="text-[#A38300]">Inovasi</span><br class="hidden sm:block"> dan Merekam Jejak.
                        </h1>
                        <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                            Kumpulan dokumentasi visual dari seluruh riset, acara, workshop, dan aktivitas harian di Laboratorium Visi Cerdas dan Sistem Cerdas.
                        </p>
                    </div>
                    <div class="hidden lg:block text-8xl font-black text-gray-200/70 select-none">06</div>
                </div>
            </div>
        </section>

        {{-- Content Section --}}
        <section id="galeri-foto" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            {{-- Header & Search Form Wrapper --}}
            <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-10 gap-6">
                {{-- Header & Description --}}
                <div class="shrink-0">
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                        <span class="text-[#4D3D00] text-xs uppercase font-bold tracking-widest">DOKUMENTASI FOTO</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">Koleksi Galeri Kami.</h2>
                </div>
                {{-- Search Form (Clean without background container) --}}
                <form action="{{ route('gallery') }}" method="GET" class="w-full lg:max-w-md">
                    <div class="flex items-center gap-2">
                        {{-- Search Input --}}
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" 
                                name="search" 
                                value="{{ request('search') }}" 
                                maxlength="60"
                                placeholder="Cari foto berdasarkan judul..."
                                class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg text-xs sm:text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-colors">
                        </div>
                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="submit" class="px-5 py-2.5 bg-black hover:bg-gray-800 text-white text-xs sm:text-sm font-bold rounded-lg transition-colors duration-200">
                                Cari
                            </button>
                            @if(request()->filled('search'))
                                <a href="{{ route('gallery') }}" class="px-3.5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs sm:text-sm font-semibold rounded-lg transition-colors duration-200">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            {{-- Gallery Photo Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($galleries as $index => $gallery)
                    <div @click="openPreview({{ $index }})" class="group cursor-pointer bg-white rounded-xl border border-gray-200 overflow-hidden shadow-xs hover:shadow-md transition-all duration-300 flex flex-col">
                        
                        {{-- Image Wrapper --}}
                        <div class="relative aspect-4/3 overflow-hidden bg-gray-100">
                            <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                                 alt="{{ $gallery->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                                 loading="lazy">
                            
                            {{-- Overlay Icon --}}
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <div class="p-2.5 bg-white/90 text-gray-900 rounded-full shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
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
                    <div class="col-span-full py-16 text-center bg-[#f9f9f6] rounded-xl border border-dashed border-gray-200">
                        <svg class="mx-auto h-10 w-10 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-sm font-medium text-gray-600">Tidak ada foto galeri yang ditemukan.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-12">
                {{ $galleries->links() }}
            </div>
        </section>

        {{-- Component Call: Lightbox Preview --}}
        <x-gallery-lightbox />

    </div>
</x-app-layout>