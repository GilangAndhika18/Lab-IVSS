<x-app-layout>
    <x-slot name="title">Kegiatan - Laboratorium Visi Cerdas dan Sistem Cerdas</x-slot>

    <section class="kegiatan-hero">
        <div class="kegiatan-shell kegiatan-hero-grid">
            <div>
                <div class="eyebrow"><span></span>KEGIATAN LABORATORIUM</div>
                <h1>Penelitian,<br><strong>pengembangan</strong> dan<br>kolaborasi.</h1>
                <p>Kegiatan laboratorium diarahkan pada penelitian, pengembangan teknologi, pembelajaran, serta penerapan sistem cerdas untuk kebutuhan nyata.</p>
            </div>
            <div class="section-number">02</div>
        </div>
    </section>

    <section class="activity-section">
        <div class="kegiatan-shell">
            <div class="eyebrow"><span></span>BIDANG KEGIATAN</div>
            <div class="activity-list">
                @php
                    $pillars = [
                        ['title' => 'Penelitian', 'description' => 'Kegiatan penelitian pada bidang computer vision, artificial intelligence, machine learning, dan teknologi sistem cerdas.'],
                        ['title' => 'Pengembangan Sistem Cerdas', 'description' => 'Pengembangan sistem terintegrasi yang memanfaatkan kecerdasan buatan, pengolahan data, computer vision, dan teknologi Internet of Things.'],
                        ['title' => 'Pembelajaran dan Pelatihan', 'description' => 'Penyediaan ruang pembelajaran dan pelatihan bagi dosen dan mahasiswa dalam pengembangan teknologi penglihatan komputer dan sistem cerdas.'],
                        ['title' => 'Kolaborasi', 'description' => 'Mendorong kerja sama akademik dan industri untuk menerapkan teknologi intelligent vision dan smart systems pada permasalahan nyata.'],
                    ];
                @endphp
                @foreach($pillars as $index => $pillar)
                    <a href="#kegiatan-terbaru" class="activity-row">
                        <span class="activity-index">0{{ $index + 1 }}</span>
                        <span class="activity-content">
                            <strong>{{ $pillar['title'] }}</strong>
                            <span>{{ $pillar['description'] }}</span>
                        </span>
                        <span class="activity-arrow">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kegiatan-terbaru" class="kegiatan-shell latest-section">
        <div class="latest-heading">
            <div class="eyebrow"><span></span>KEGIATAN TERBARU</div>
            <h2>Ruang tumbuh<br>dan berkarya.</h2>
        </div>
        <div class="latest-list">
            @forelse($activities->take(3) as $activity)
                <article class="latest-item">
                    <div class="latest-date">{{ $activity->event_date?->format('d.m.Y') }}</div>
                    <div><h3>{{ $activity->title }}</h3><p>{{ Str::limit($activity->description, 150) }}</p></div>
                    <span>&rarr;</span>
                </article>
            @empty
                <article class="latest-item empty-item">
                    <div class="latest-date">--</div>
                    <div><h3>Penelitian dan kegiatan laboratorium</h3><p>Informasi kegiatan terbaru akan ditampilkan di sini.</p></div>
                </article>
            @endforelse
        </div>
    </section>

    <section class="profile-cta">
        <div class="kegiatan-shell profile-cta-inner">
            <div><div class="eyebrow"><span></span>VISI CERDAS &amp; SISTEM CERDAS</div><h2>Ingin mengetahui lebih jauh tentang<br>laboratorium?</h2></div>
            <a href="/" class="dark-button">Lihat Profil <span>&rarr;</span></a>
        </div>
    </section>
</x-app-layout>