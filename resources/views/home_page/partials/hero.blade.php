<section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left Text Content -->
            <div class="lg:col-span-6">
                <div class="flex items-center space-x-2 mb-4">
                    <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                    <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">
                        LABORATORIUM DI JURUSAN TEKNOLOGI INFORMASI
                    </span>
                </div>
                <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                    Laboratorium <span class="text-[#A38300]">Visi Cerdas</span><br class="hidden sm:block">
                    dan <span class="text-[#A38300]">Sistem Cerdas</span>
                </h1>
                <p class="text-gray-600 text-sm md:text-base leading-relaxed mb-8 max-w-xl">
                    Laboratorium yang berfokus pada pengembangan teknologi intelligent vision
                    dan smart systems melalui kegiatan penelitian, pembelajaran, dan inovasi.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('profileLab') }}"
                       class="bg-black hover:bg-gray-800 text-white text-xs font-bold px-6 py-3.5 transition-colors">
                        Profil Laboratorium
                    </a>
                    <a href="{{ route('kegiatan') }}"
                       class="border border-gray-300 hover:bg-gray-100 text-gray-800 text-xs font-bold px-6 py-3.5 transition-colors">
                        Lihat Kegiatan
                    </a>
                </div>
            </div>
            <!-- Right Hero Banner -->
            <div class="lg:col-span-6 relative">
                <div id="hero-carousel"
                     class="w-full h-[360px] sm:h-[420px] rounded-sm relative overflow-hidden bg-gray-900 shadow-sm group">
                    @forelse ($galleries as $index => $gallery)
                        <!-- Slide -->
                        <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out
                            {{ $index === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                            <img
                                src="{{ asset('storage/' . $gallery->image_path) }}"
                                alt="{{ $gallery->title }}"
                                class="w-full h-full object-cover"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6">
                                <div class="bg-white p-4 shadow-md max-w-xs border-l-4 border-[#E5B800]">
                                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </p>
                                    <p class="text-xs font-bold text-gray-900 leading-snug">
                                        {{ $gallery->caption ?? $gallery->title }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- Fallback jika belum ada gallery -->
                        <div class="hero-slide absolute inset-0 w-full h-full opacity-100">
                            <div class="w-full h-full flex items-center justify-center">
                                <div class="text-center text-white px-6">
                                    <p class="text-sm font-bold">
                                        Belum ada foto galeri.
                                    </p>
                                    <p class="text-xs text-gray-300 mt-1">
                                        Silakan tambahkan foto melalui halaman admin.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                    <!-- Dot Navigation Indicator -->
                    @if ($galleries->isNotEmpty())
                        <div class="absolute top-4 right-4 flex space-x-1.5 z-10">
                            @foreach ($galleries as $index => $gallery)
                                <button
                                    type="button"
                                    class="hero-dot {{ $index === 0
                                        ? 'w-5 bg-[#E5B800]'
                                        : 'w-2 bg-white/50 hover:bg-white' }} h-1.5 rounded-full transition-all duration-300">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>