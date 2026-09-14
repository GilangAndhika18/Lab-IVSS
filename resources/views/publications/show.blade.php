<x-app-layout>
    <x-slot name="title">
        {{ $publication->title }} - Publikasi IVSS
    </x-slot>

    <section class="publication-hero">
        <div class="kegiatan-shell publication-hero-grid">
            <div>
                <div class="eyebrow">
                    <span></span>DETAIL PUBLIKASI
                </div>

                <h1>
                    Hasil<br>
                    <strong>penelitian</strong><br>
                    laboratorium.
                </h1>

                <p>
                    Informasi lengkap mengenai publikasi ilmiah yang dihasilkan
                    oleh Laboratorium Visi Cerdas dan Sistem Cerdas.
                </p>
            </div>

            <div class="section-number">03</div>
        </div>
    </section>

    <section class="publication-detail">
        <div class="kegiatan-shell">
            <article class="publication-detail-card">
                <h1>{{ $publication->title }}</h1>

                <p class="publication-meta">
                    {{ $publication->journal_name }}
                    ·
                    {{ $publication->publication_year }}
                </p>

                @if($publication->authors->isNotEmpty())
                    <h2>Penulis</h2>

                    <p>
                        {{ $publication->authors->pluck('name')->join(', ') }}
                    </p>
                @endif

                @if($publication->abstract)
                    <h2>Abstrak</h2>

                    <p>
                        {{ $publication->abstract }}
                    </p>
                @endif

                @if($publication->doi)
                    <h2>DOI</h2>

                    <p>{{ $publication->doi }}</p>
                @endif

                @if($publication->paper_url)
                    <a
                        href="{{ $publication->paper_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="dark-button"
                    >
                        Buka Paper <span>&rarr;</span>
                    </a>
                @endif

                <br>

                <a
                    href="{{ route('publikasi') }}"
                    class="publication-back"
                >
                    &larr; Kembali ke Publikasi
                </a>
            </article>
        </div>
    </section>
</x-app-layout>