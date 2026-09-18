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

    <section class="bg-white py-16 border-b border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-2 mb-4">
                <span class="w-8 h-[2px] bg-[#4D3D00]"></span>
                <span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">BIDANG KEGIATAN</span>
            </div>
            <div class="border-t border-gray-100 mt-8">
                @php
                    $pillars = [
                        ['title' => 'Penelitian', 'description' => 'Kegiatan penelitian pada bidang computer vision, artificial intelligence, machine learning, dan teknologi sistem cerdas.'],
                        ['title' => 'Pengembangan Sistem Cerdas', 'description' => 'Pengembangan sistem terintegrasi yang memanfaatkan kecerdasan buatan, pengolahan data, computer vision, dan teknologi Internet of Things.'],
                        ['title' => 'Pembelajaran dan Pelatihan', 'description' => 'Penyediaan ruang pembelajaran dan pelatihan bagi dosen dan mahasiswa dalam pengembangan teknologi penglihatan komputer dan sistem cerdas.'],
                        ['title' => 'Kolaborasi', 'description' => 'Mendorong kerja sama akademik dan industri untuk menerapkan teknologi intelligent vision dan smart systems pada permasalahan nyata.'],
                    ];
                @endphp
                @foreach($pillars as $index => $pillar)
                    <a href="#kegiatan-terbaru" class="grid min-h-[138px] grid-cols-[68px_minmax(0,1fr)_26px] items-start border-b border-gray-100 px-5 py-[27px] transition-[background-color,padding-left] duration-200 hover:bg-[#f9f9f6] hover:pl-7 max-[700px]:grid-cols-[42px_minmax(0,1fr)_18px] max-[700px]:px-0 max-[700px]:py-[23px]">
                        <span class="text-[10px] font-bold text-gray-400">0{{ $index + 1 }}</span>
                        <span>
                            <strong class="block text-lg sm:text-xl font-bold leading-[1.15] text-gray-900">{{ $pillar['title'] }}</strong>
                            <span class="mt-[10px] block max-w-[650px] text-xs leading-[1.7] text-gray-600">{{ $pillar['description'] }}</span>
                        </span>
                        <span class="text-[17px] text-[#959591]">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kegiatan-terbaru" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
        <div>
            <div class="flex items-center space-x-2 mb-4"><span class="w-8 h-[2px] bg-[#4D3D00]"></span><span class="text-[#4D3D00] text-[11px] uppercase font-bold tracking-widest">KEGIATAN TERBARU</span></div>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight">Ruang tumbuh<br>dan berkarya.</h2>
        </div>
        <div class="md:col-span-7 border-t border-gray-100">
            @forelse($activities->take(3) as $activity)
                <article class="grid grid-cols-[80px_minmax(0,1fr)_20px] gap-5 border-b border-gray-100 py-6">
                    <div class="text-[10px] font-bold text-gray-400">{{ $activity->event_date?->format('d.m.Y') }}</div>
                    <div><h3 class="m-0 text-base sm:text-lg font-bold text-gray-900">{{ $activity->title }}</h3><p class="mt-2 text-xs leading-[1.6] text-gray-600">{{ Str::limit($activity->description, 150) }}</p></div>
                    <span class="text-[#989894]">&rarr;</span>
                </article>
            @empty
                <article class="grid grid-cols-[80px_minmax(0,1fr)_20px] gap-5 border-b border-gray-100 py-6">
                    <div class="text-[10px] font-bold text-gray-400">--</div>
                    <div><h3 class="m-0 text-base sm:text-lg font-bold text-gray-900">Penelitian dan kegiatan laboratorium</h3><p class="mt-2 text-xs leading-[1.6] text-gray-600">Informasi kegiatan terbaru akan ditampilkan di sini.</p></div>
                </article>
            @endforelse
        </div>
        </div>
    </section>
</x-app-layout>