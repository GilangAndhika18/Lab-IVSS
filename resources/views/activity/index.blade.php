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
                    <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">KEGIATAN TERBARU</span>
                </div>
                <h2 class="text-3xl font-black text-gray-900">Ruang tumbuh dan berkarya.</h2>
            </div>
            <p class="text-xs text-gray-500 max-w-md leading-relaxed">
                Berbagai kegiatan penelitian, pengembangan teknologi, pembelajaran, dan kolaborasi yang berlangsung di Laboratorium Visi Cerdas dan Sistem Cerdas.
            </p>
        </div>

        <div class="divide-y divide-gray-100 border-t border-b border-gray-100">
            @forelse($activities->take(3) as $activity)
                <article class="group hover:bg-[#f9f9f6] p-4 transition-all duration-200 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-6 flex-1 min-w-0">
                        <div class="w-16 h-20 bg-gray-100 flex-shrink-0 overflow-hidden rounded-sm flex items-center justify-center text-center px-2">
                            <span class="text-[10px] font-bold text-gray-400 leading-tight">{{ $activity->event_date?->format('d.m.Y') ?? '--' }}</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[9px] font-bold text-[#A38300] uppercase tracking-widest block mb-0.5">KEGIATAN LABORATORIUM</span>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900 group-hover:text-[#A38300] transition">{{ $activity->title }}</h3>
                            <p class="mt-1 text-xs text-gray-500 leading-relaxed">{{ Str::limit($activity->description, 150) }}</p>
                        </div>
                    </div>
                    <span class="text-gray-300 group-hover:text-[#A38300] font-light text-xl transition">&rarr;</span>
                </article>
            @empty
                <div class="py-12 text-center text-gray-500 text-sm bg-[#f9f9f6] rounded-sm">
                    Belum ada kegiatan laboratorium.
                </div>
            @endforelse
        </div>
    </section>
</x-app-layout>