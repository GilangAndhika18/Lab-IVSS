{{-- <x-app-layout>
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
</x-app-layout> --}} 





<x-app-layout>
    <x-slot name="title">
        Publikasi - Laboratorium Visi Cerdas dan Sistem Cerdas
    </x-slot>

    {{-- HERO SECTION --}}
    <section class="bg-white pt-16 pb-20 border-b border-gray-100 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start">
                <div class="max-w-2xl">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">
                            PUBLIKASI LABORATORIUM
                        </span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                        Gagasan,<br>
                        <span class="text-[#A38300]">penelitian</span><br>
                        dan kontribusi.
                    </h1>

                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Kumpulan publikasi ilmiah yang dihasilkan melalui penelitian,
                        pengembangan teknologi, dan kolaborasi di bidang visi cerdas
                        serta sistem cerdas.
                    </p>
                </div>

                <div class="hidden lg:block text-8xl font-black text-gray-200/70 select-none">
                    03
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR PUBLIKASI --}}
    <section class="bg-white py-16 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div>
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">
                            DAFTAR PUBLIKASI
                        </span>
                    </div>

                    <h2 class="text-3xl font-black text-gray-900">
                        Pengetahuan yang dibagikan.
                    </h2>
                </div>

                <form
                    action="{{ route('publikasi') }}"
                    method="GET"
                    class="flex w-full md:w-auto gap-2"
                >
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari publikasi..."
                        class="w-full md:w-64 px-4 py-3 text-sm border border-gray-200 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#A38300]"
                    >

                    <button
                        type="submit"
                        class="px-5 py-3 bg-gray-900 text-white text-sm font-semibold rounded-sm hover:bg-[#A38300] transition"
                    >
                        Cari
                    </button>
                </form>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($publications as $index => $publication)
                    <a
                        href="{{ route('publikasi.show', $publication) }}"
                        class="group flex items-center justify-between gap-4 py-6 border-t border-gray-100 hover:bg-[#f9f9f6] transition px-3"
                    >
                        <div class="flex items-start gap-5 min-w-0">
                            <span class="text-sm text-gray-400 font-mono pt-1">
                                {{ str_pad($publications->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <div class="min-w-0">
                                <h3 class="text-base sm:text-lg font-bold text-gray-900 group-hover:text-[#A38300] transition">
                                    {{ $publication->title }}
                                </h3>

                                <div class="text-xs sm:text-sm text-gray-500 mt-2">
                                    {{ $publication->journal_name }}
                                    ·
                                    {{ $publication->publication_year }}
                                </div>

                                @if($publication->authors->isNotEmpty())
                                    <div class="text-xs text-gray-400 mt-1">
                                        Penulis:
                                        {{ $publication->authors->pluck('name')->join(', ') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <span class="text-xl text-gray-300 group-hover:text-gray-900 transition">
                            &rarr;
                        </span>
                    </a>
                @empty
                    <div class="py-12 text-center text-gray-500 text-sm bg-[#f9f9f6] rounded-sm">
                        Belum ada publikasi yang tersedia.
                    </div>
                @endforelse
            </div>

            @if($publications->hasPages())
                <div class="mt-8">
                    {{ $publications->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- CTA SECTION --}}
    <section class="bg-[#f9f9f6] py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">
                            VISI CERDAS &amp; SISTEM CERDAS
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900">
                        Temukan penelitian dan<br>
                        kontribusi laboratorium.
                    </h2>
                </div>

                <a
                    href="/"
                    class="inline-flex items-center justify-center gap-3 bg-gray-900 text-white px-5 py-3 text-sm font-semibold rounded-sm hover:bg-[#A38300] transition"
                >
                    Kembali ke Home
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </section>
</x-app-layout>