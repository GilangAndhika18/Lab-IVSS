<x-app-layout>
    <x-slot name="title">
        Publikasi - Laboratorium Visi Cerdas dan Sistem Cerdas
    </x-slot>

    <section class="publication-hero">
        <div class="kegiatan-shell publication-hero-grid">
            <div>
                <div class="eyebrow">
                    <span></span>PUBLIKASI LABORATORIUM
                </div>

                <h1>
                    Gagasan,<br>
                    <strong>penelitian</strong><br>
                    dan kontribusi.
                </h1>

                <p>
                    Kumpulan publikasi ilmiah yang dihasilkan melalui penelitian,
                    pengembangan teknologi, dan kolaborasi di bidang visi cerdas
                    serta sistem cerdas.
                </p>
            </div>

            <div class="section-number">03</div>
        </div>
    </section>

    <section class="publication-section">
        <div class="kegiatan-shell">
            <div class="publication-heading">
                <div>
                    <div class="eyebrow">
                        <span></span>DAFTAR PUBLIKASI
                    </div>

                    <h2>
                        Pengetahuan<br>
                        yang dibagikan.
                    </h2>
                </div>

                <form
                    action="{{ route('publikasi') }}"
                    method="GET"
                    class="publication-search"
                >
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari publikasi..."
                    >

                    <button type="submit">Cari</button>
                </form>
            </div>

            <div class="publication-list">
                @forelse($publications as $index => $publication)
                    <a
                        href="{{ route('publikasi.show', $publication) }}"
                        class="publication-item"
                    >
                        <span class="publication-number">
                            {{ str_pad($publications->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <span>
                            <h3>{{ $publication->title }}</h3>

                            <div class="publication-meta">
                                {{ $publication->journal_name }}
                                ·
                                {{ $publication->publication_year }}
                            </div>

                            @if($publication->authors->isNotEmpty())
                                <div class="publication-authors">
                                    Penulis:
                                    {{ $publication->authors->pluck('name')->join(', ') }}
                                </div>
                            @endif
                        </span>

                        <span class="publication-arrow">&rarr;</span>
                    </a>
                @empty
                    <div class="publication-empty">
                        Belum ada publikasi yang tersedia.
                    </div>
                @endforelse
            </div>

            @if($publications->hasPages())
                <div class="publication-pagination">
                    {{ $publications->links() }}
                </div>
            @endif
        </div>
    </section>

    <section class="profile-cta">
        <div class="kegiatan-shell profile-cta-inner">
            <div>
                <div class="eyebrow">
                    <span></span>VISI CERDAS &amp; SISTEM CERDAS
                </div>

                <h2>
                    Temukan penelitian dan<br>
                    kontribusi laboratorium.
                </h2>
            </div>

            <a href="/" class="dark-button">
                Kembali ke Home <span>&rarr;</span>
            </a>
        </div>
    </section>
</x-app-layout>