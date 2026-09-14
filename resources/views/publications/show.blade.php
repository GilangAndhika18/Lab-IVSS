{{-- <x-app-layout>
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
</x-app-layout> --}} 

<x-app-layout>
    <x-slot name="title">
        {{ $publication->title }} - Publikasi IVSS
    </x-slot>

    {{-- HERO SECTION --}}
    <section class="bg-white pt-16 pb-20 border-b border-gray-100 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start">
                <div class="max-w-2xl">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">
                            DETAIL PUBLIKASI
                        </span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                        Hasil<br>
                        <span class="text-[#A38300]">penelitian</span><br>
                        laboratorium.
                    </h1>

                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Informasi lengkap mengenai publikasi ilmiah yang dihasilkan
                        oleh Laboratorium Visi Cerdas dan Sistem Cerdas.
                    </p>
                </div>

                <div class="hidden lg:block text-8xl font-black text-gray-200/70 select-none">
                    03
                </div>
            </div>
        </div>
    </section>

    {{-- DETAIL PUBLIKASI --}}
    <section class="bg-[#f9f9f6] py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <a
                href="{{ route('publikasi') }}"
                class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-gray-900 transition mb-6"
            >
                &larr; Kembali ke Publikasi
            </a>

            <article class="bg-white border border-gray-200 rounded-sm p-6 sm:p-10 shadow-sm">
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight">
                    {{ $publication->title }}
                </h1>

                <p class="text-sm text-gray-500 mt-4">
                    {{ $publication->journal_name }}
                    ·
                    {{ $publication->publication_year }}
                </p>

                @if($publication->authors->isNotEmpty())
                    <div class="mt-8">
                        <h2 class="text-lg font-bold text-gray-900 mb-2">
                            Penulis
                        </h2>

                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $publication->authors->pluck('name')->join(', ') }}
                        </p>
                    </div>
                @endif

                @if($publication->abstract)
                    <div class="mt-8">
                        <h2 class="text-lg font-bold text-gray-900 mb-2">
                            Abstrak
                        </h2>

                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                            {{ $publication->abstract }}
                        </p>
                    </div>
                @endif

                @if($publication->doi)
                    <div class="mt-8">
                        <h2 class="text-lg font-bold text-gray-900 mb-2">
                            DOI
                        </h2>

                        <p class="text-sm text-gray-600 break-all">
                            {{ $publication->doi }}
                        </p>
                    </div>
                @endif

                @if($publication->paper_url)
                    <div class="mt-8">
                        <a
                            href="{{ $publication->paper_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-3 bg-gray-900 text-white px-5 py-3 text-sm font-semibold rounded-sm hover:bg-[#A38300] transition"
                        >
                            Buka Paper
                            <span>&rarr;</span>
                        </a>
                    </div>
                @endif
            </article>
        </div>
    </section>
</x-app-layout>