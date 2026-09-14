<x-app-layout>
    <x-slot name="title">Kegiatan - Laboratorium Visi Cerdas dan Sistem Cerdas</x-slot>

    <section class="border-b border-[#e9e9e6]">
        <div class="mx-auto grid min-h-[390px] w-[calc(100%-64px)] max-w-[1180px] grid-cols-[1fr_auto] items-center pb-8 pt-[66px] max-[700px]:min-h-[460px] max-[700px]:pt-[50px]">
            <div>
                <div class="flex items-center text-[9px] font-extrabold leading-none tracking-[.16em] text-[#998000]"><span class="mr-[10px] inline-block h-[2px] w-[17px] bg-[#e8bc00]"></span>KEGIATAN LABORATORIUM</div>
                <h1 class="my-5 mt-7 text-[clamp(3.3rem,6.2vw,5.3rem)] font-extrabold leading-[.98] tracking-[-.065em] text-[#252525] max-[700px]:text-[3.2rem]">Penelitian,<br><strong class="font-extrabold text-[#a78300]">pengembangan</strong> dan<br>kolaborasi.</h1>
                <p class="max-w-[520px] text-xs leading-[1.75] text-[#707070]">Kegiatan laboratorium diarahkan pada penelitian, pengembangan teknologi, pembelajaran, serta penerapan sistem cerdas untuk kebutuhan nyata.</p>
            </div>
            <div class="self-auto text-[50px] font-extrabold leading-none tracking-[-.06em] text-[#d2d2cf] max-[700px]:self-end max-[700px]:text-[40px]">02</div>
        </div>
    </section>

    <section class="border-y border-[#e9e9e6] bg-[#fbfbf9] pb-0 pt-[62px]">
        <div class="mx-auto w-[calc(100%-64px)] max-w-[1180px] max-[700px]:w-[calc(100%-36px)]">
            <div class="flex items-center text-[9px] font-extrabold leading-none tracking-[.16em] text-[#998000]"><span class="mr-[10px] inline-block h-[2px] w-[17px] bg-[#e8bc00]"></span>BIDANG KEGIATAN</div>
            <div class="mt-[38px] border-t border-[#e9e9e6]">
                @php
                    $pillars = [
                        ['title' => 'Penelitian', 'description' => 'Kegiatan penelitian pada bidang computer vision, artificial intelligence, machine learning, dan teknologi sistem cerdas.'],
                        ['title' => 'Pengembangan Sistem Cerdas', 'description' => 'Pengembangan sistem terintegrasi yang memanfaatkan kecerdasan buatan, pengolahan data, computer vision, dan teknologi Internet of Things.'],
                        ['title' => 'Pembelajaran dan Pelatihan', 'description' => 'Penyediaan ruang pembelajaran dan pelatihan bagi dosen dan mahasiswa dalam pengembangan teknologi penglihatan komputer dan sistem cerdas.'],
                        ['title' => 'Kolaborasi', 'description' => 'Mendorong kerja sama akademik dan industri untuk menerapkan teknologi intelligent vision dan smart systems pada permasalahan nyata.'],
                    ];
                @endphp
                @foreach($pillars as $index => $pillar)
                    <a href="#kegiatan-terbaru" class="grid min-h-[138px] grid-cols-[68px_minmax(0,1fr)_26px] items-start border-b border-[#e9e9e6] px-5 py-[27px] transition-[background-color,padding-left] duration-200 hover:bg-white hover:pl-7 max-[700px]:grid-cols-[42px_minmax(0,1fr)_18px] max-[700px]:px-0 max-[700px]:py-[23px]">
                        <span class="text-[10px] font-bold text-[#a9a9a4]">0{{ $index + 1 }}</span>
                        <span>
                            <strong class="block text-[22px] font-normal leading-[1.15] tracking-[-.04em] text-[#252525] max-[700px]:text-lg">{{ $pillar['title'] }}</strong>
                            <span class="mt-[10px] block max-w-[650px] text-[10px] leading-[1.7] text-[#707070]">{{ $pillar['description'] }}</span>
                        </span>
                        <span class="text-[17px] text-[#959591]">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kegiatan-terbaru" class="mx-auto grid w-[calc(100%-64px)] max-w-[1180px] grid-cols-[.75fr_1.25fr] gap-20 py-[82px] max-[700px]:w-[calc(100%-36px)] max-[700px]:grid-cols-1 max-[700px]:gap-[42px] max-[700px]:py-[60px]">
        <div>
            <div class="flex items-center text-[9px] font-extrabold leading-none tracking-[.16em] text-[#998000]"><span class="mr-[10px] inline-block h-[2px] w-[17px] bg-[#e8bc00]"></span>KEGIATAN TERBARU</div>
            <h2 class="mt-[25px] text-[40px] font-extrabold leading-[1.03] tracking-[-.06em] text-[#252525]">Ruang tumbuh<br>dan berkarya.</h2>
        </div>
        <div class="border-t border-[#e9e9e6]">
            @forelse($activities->take(3) as $activity)
                <article class="grid grid-cols-[80px_minmax(0,1fr)_20px] gap-5 border-b border-[#e9e9e6] py-6">
                    <div class="text-[10px] font-bold text-[#a9a9a4]">{{ $activity->event_date?->format('d.m.Y') }}</div>
                    <div><h3 class="m-0 text-[17px] font-normal tracking-[-.03em] text-[#252525]">{{ $activity->title }}</h3><p class="mt-2 text-[10px] leading-[1.6] text-[#707070]">{{ Str::limit($activity->description, 150) }}</p></div>
                    <span class="text-[#989894]">&rarr;</span>
                </article>
            @empty
                <article class="grid grid-cols-[80px_minmax(0,1fr)_20px] gap-5 border-b border-[#e9e9e6] py-6">
                    <div class="text-[10px] font-bold text-[#a9a9a4]">--</div>
                    <div><h3 class="m-0 text-[17px] font-normal tracking-[-.03em] text-[#252525]">Penelitian dan kegiatan laboratorium</h3><p class="mt-2 text-[10px] leading-[1.6] text-[#707070]">Informasi kegiatan terbaru akan ditampilkan di sini.</p></div>
                </article>
            @endforelse
        </div>
    </section>

    <section class="border-t border-[#e9e9e6] bg-[#fbfbf9] py-[38px]">
        <div class="mx-auto flex w-[calc(100%-64px)] max-w-[1180px] items-center justify-between border-l-[3px] border-[#e8bc00] px-[38px] py-[25px] max-[700px]:w-[calc(100%-36px)] max-[700px]:items-start max-[700px]:flex-col max-[700px]:gap-[25px] max-[700px]:px-5 max-[700px]:py-[22px]">
            <div><div class="flex items-center text-[9px] font-extrabold leading-none tracking-[.16em] text-[#998000]"><span class="mr-[10px] inline-block h-[2px] w-[17px] bg-[#e8bc00]"></span>VISI CERDAS &amp; SISTEM CERDAS</div><h2 class="mt-[14px] text-[25px] font-normal leading-[1.05] tracking-[-.05em] text-[#252525] max-[700px]:text-[22px]">Ingin mengetahui lebih jauh tentang<br>laboratorium?</h2></div>
            <a href="/" class="inline-flex items-center gap-[15px] bg-[#252525] px-5 py-[14px] text-[9px] font-bold text-white">Lihat Profil <span>&rarr;</span></a>
        </div>
    </section>
</x-app-layout>