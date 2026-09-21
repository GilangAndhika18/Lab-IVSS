<x-app-layout>
    <x-slot name="title">
        {{ $publication->title }} - Publikasi IVSS
    </x-slot>

    {{-- KEMBALI --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <a
            href="{{ route('publikasi') }}"
            class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-gray-900 transition"
        >
            &larr; Kembali ke daftar publikasi
        </a>
    </div>

    {{-- INFORMASI UTAMA PUBLIKASI --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-16">

        <div class="bg-white border border-gray-200/80 rounded-2xl shadow-sm p-8 sm:p-10">

            {{-- INFORMASI PUBLIKASI --}}
            <div>

                {{-- LABEL --}}
                <div class="mb-4">
                    <span class="text-xs font-bold text-[#A38300] uppercase tracking-widest">
                        PUBLIKASI LABORATORIUM
                    </span>
                </div>

                {{-- JUDUL --}}
                <h1 class="text-3xl sm:text-4xl font-black text-gray-900 leading-tight">
                    {{ $publication->title }}
                </h1>

                {{-- METADATA --}}
                <div class="flex flex-wrap gap-3 mt-7">

                    @if($publication->publication_year)
                        <span
                            class="inline-flex items-center px-4 py-2 bg-gray-50 border border-gray-200 rounded-md text-sm text-gray-700"
                        >
                            📅 {{ $publication->publication_year }}
                        </span>
                    @endif

                    @if($publication->journal_name)
                        <span
                            class="inline-flex items-center px-4 py-2 bg-[#fffdf2] border border-[#E5B800] rounded-md text-sm text-[#8a6d00]"
                        >
                            📖 {{ $publication->journal_name }}
                        </span>
                    @endif

                </div>

            </div>

        </div>

    </section>


    {{-- DETAIL PUBLIKASI --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">

        <div class="mb-6">
            <h2 class="text-3xl font-black text-gray-900">
                Detail Publikasi
            </h2>
        </div>

        <div class="border-b border-gray-200 mb-8"></div>


        {{-- CARD DETAIL --}}
        <article class="bg-white border border-gray-200/80 rounded-2xl shadow-sm p-8 sm:p-10">

            {{-- PENULIS --}}
            @if($publication->authors->isNotEmpty())
                <div class="mb-8">

                    <h3 class="text-lg font-bold text-gray-900 mb-3">
                        Penulis
                    </h3>

                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                        {{ $publication->authors->pluck('name')->join(', ') }}
                    </p>

                </div>
            @endif


            {{-- ABSTRAK --}}
            @if($publication->abstract)
                <div class="mb-8">

                    <h3 class="text-lg font-bold text-gray-900 mb-3">
                        Abstrak
                    </h3>

                    <p class="text-sm sm:text-base text-gray-600 leading-relaxed whitespace-pre-line">
                        {{ $publication->abstract }}
                    </p>

                </div>
            @endif


            {{-- DOI --}}
            @if($publication->doi)
                <div class="mb-8">

                    <h3 class="text-lg font-bold text-gray-900 mb-3">
                        DOI
                    </h3>

                    <p class="text-sm text-gray-600 break-all">
                        {{ $publication->doi }}
                    </p>

                </div>
            @endif


            {{-- LINK PAPER --}}
            @if($publication->paper_url)
                <div class="pt-2">

                    <a
                        href="{{ $publication->paper_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 px-5 py-3 bg-gray-900 text-white text-sm font-semibold rounded-md hover:bg-[#A38300] transition"
                    >
                        Buka Paper
                        <span>&rarr;</span>
                    </a>

                </div>
            @endif

        </article>

    </section>

</x-app-layout>