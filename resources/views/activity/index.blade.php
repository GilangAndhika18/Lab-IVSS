<x-app-layout>
    <x-slot name="title">Kegiatan - Laboratorium Visi Cerdas dan Sistem Cerdas</x-slot>

    <section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start">
                <div class="max-w-2xl">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                        <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">KEGIATAN LABORATORIUM</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                        Penelitian, <span class="text-[#A38300]">Pengembangan</span><br class="hidden sm:block"> dan Kolaborasi.
                    </h1>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Kegiatan laboratorium diarahkan pada penelitian, pengembangan teknologi, pembelajaran, serta penerapan sistem cerdas untuk kebutuhan nyata.
                    </p>
                </div>
                <div class="hidden lg:block text-8xl font-black text-gray-200/70 select-none">02</div>
            </div>
        </div>
    </section>

    <section id="kegiatan-terbaru" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <div class="flex items-center space-x-2 mb-3">
                    <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                    <span class="text-[#4D3D00] text-xs uppercase font-bold tracking-widest">KEGIATAN TERBARU</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">Ruang tumbuh dan berkarya.</h2>
            </div>
            <p class="text-xs sm:text-sm text-gray-600 max-w-md leading-relaxed">
                Berbagai kegiatan penelitian, pengembangan teknologi, pembelajaran, dan kolaborasi yang berlangsung di Laboratorium Visi Cerdas dan Sistem Cerdas.
            </p>
        </div>

        <div class="divide-y divide-gray-100 border-t border-b border-gray-100">
            @forelse($activities as $activity)
                <article class="group hover:bg-[#f9f9f6] p-4 sm:p-6 transition-all duration-300 ease-in-out flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6 rounded-lg">
                    <div class="flex items-start sm:items-center gap-5 flex-1 min-w-0">
                        
                        {{-- Calendar Badge --}}
                        @if($activity->event_date)
                            <div class="w-14 h-16 bg-white border border-gray-200 group-hover:border-[#A38300]/30 shadow-xs flex-shrink-0 rounded-lg flex flex-col items-center justify-center text-center transition-colors">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#A38300] bg-[#A38300]/10 w-full py-0.5 rounded-t-md">
                                    {{ $activity->event_date->translatedFormat('M') }}
                                </span>
                                <span class="text-lg font-black text-gray-800 leading-none mt-1">
                                    {{ $activity->event_date->format('d') }}
                                </span>
                                <span class="text-[9px] font-medium text-gray-400 mt-0.5">
                                    {{ $activity->event_date->format('Y') }}
                                </span>
                            </div>
                        @else
                            <div class="w-14 h-16 bg-gray-50 border border-gray-200 flex-shrink-0 rounded-lg flex items-center justify-center text-gray-400 text-xs font-semibold">
                                --
                            </div>
                        @endif

                        {{-- Content Info --}}
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-widest">KEGIATAN LABORATORIUM</span>
                                @if($activity->location)
                                    <span class="text-gray-300">•</span>
                                    <span class="text-[11px] text-gray-500 truncate">📍 {{ $activity->location }}</span>
                                @endif
                            </div>

                            <h3 class="text-base sm:text-lg font-bold text-gray-900 group-hover:text-[#A38300] transition-colors duration-200 line-clamp-1">
                                <a href="{{ route('kegiatan.show', $activity->slug) }}">
                                    {{ $activity->title }}
                                </a>
                            </h3>

                            <p class="mt-1 text-xs sm:text-sm text-gray-500 leading-relaxed line-clamp-2">
                                {{ Str::limit(strip_tags($activity->description), 150) }}
                            </p>
                        </div>
                    </div>

                    {{-- Action Arrow --}}
                    <div class="flex items-center justify-end sm:justify-center">
                        <a href="{{ route('kegiatan.show', $activity->slug) }}" class="w-9 h-9 rounded-full bg-gray-100 group-hover:bg-[#A38300] text-gray-500 group-hover:text-white flex items-center justify-center transition-all duration-300 transform group-hover:translate-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="py-16 text-center bg-[#f9f9f6] rounded-xl border border-dashed border-gray-200">
                    <svg class="mx-auto h-10 w-10 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 2 2 002-2V7a2 2 2 002-2H5a2 2 2 002 2v12a2 2 2 002 2z"></path>
                    </svg>
                    <p class="text-sm font-medium text-gray-600">Belum ada kegiatan laboratorium yang terdaftar.</p>
                </div>
            @endforelse
        </div>
    </section>
</x-app-layout>