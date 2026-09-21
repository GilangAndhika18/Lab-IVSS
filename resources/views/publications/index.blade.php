<x-app-layout>

    <x-slot name="title">
        Publikasi - Laboratorium Visi Cerdas dan Sistem Cerdas
    </x-slot>


    {{-- =========================================================
         HERO SECTION
         VISUAL ONLY
    ========================================================== --}}
    <section class="bg-[#f9f9f6] border-b border-gray-200/70 relative overflow-hidden">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div
                class="grid grid-cols-1
                       lg:grid-cols-[minmax(0,1fr)_180px]
                       gap-10 lg:gap-16
                       items-end
                       py-12 sm:py-14 lg:py-16"
            >

                <div class="max-w-3xl">

                    <div class="flex items-center gap-3 mb-6">

                        <span class="w-9 h-[2px] bg-[#A38300]"></span>

                        <span
                            class="text-[10px]
                                   font-bold
                                   text-[#A38300]
                                   uppercase
                                   tracking-[0.2em]"
                        >
                            PUBLIKASI LABORATORIUM
                        </span>

                    </div>


                    <h1
                        class="text-4xl
                               sm:text-5xl
                               lg:text-[4rem]
                               font-black
                               text-gray-900
                               leading-[1.02]
                               tracking-[-0.045em]"
                    >
                        Gagasan,<br>

                        <span class="text-[#A38300]">
                            penelitian
                        </span><br>

                        dan kontribusi.
                    </h1>


                    <p
                        class="mt-7
                               max-w-2xl
                               text-sm
                               sm:text-base
                               text-gray-500
                               leading-7"
                    >
                        Kumpulan publikasi ilmiah yang dihasilkan melalui penelitian,
                        pengembangan teknologi, dan kolaborasi di bidang visi cerdas
                        serta sistem cerdas.
                    </p>

                </div>


                {{-- SECTION NUMBER --}}
                <div class="hidden lg:flex justify-end">

                    <div
                        class="w-36 h-36
                               border border-gray-200
                               bg-white/60
                               p-5
                               flex flex-col
                               justify-between"
                    >

                        <span
                            class="text-[9px]
                                   font-bold
                                   uppercase
                                   tracking-[0.18em]
                                   text-gray-400"
                        >
                            Section
                        </span>

                        <span
                            class="text-6xl
                                   font-black
                                   tracking-[-0.06em]
                                   text-gray-900"
                        >
                            05
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         DAFTAR PUBLIKASI
         LOGIC TETAP SAMA
    ========================================================== --}}
    <section class="bg-white">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="py-12 sm:py-14 lg:py-16">


                {{-- HEADER + SEARCH --}}
                <div
                    class="flex flex-col
                           lg:flex-row
                           lg:items-end
                           lg:justify-between
                           gap-7
                           mb-10"
                >

                    <div>

                        <div class="flex items-center gap-3 mb-4">

                            <span class="w-7 h-[2px] bg-[#A38300]"></span>

                            <span
                                class="text-[10px]
                                       font-bold
                                       text-[#A38300]
                                       uppercase
                                       tracking-[0.18em]"
                            >
                                DAFTAR PUBLIKASI
                            </span>

                        </div>


                        <h2
                            class="text-2xl
                                   sm:text-3xl
                                   font-black
                                   text-gray-900
                                   tracking-[-0.03em]"
                        >
                            Pengetahuan yang dibagikan.
                        </h2>

                    </div>


                    {{-- SEARCH
                         LOGIC TETAP SAMA
                    --}}
                    <form
                        action="{{ route('publikasi') }}"
                        method="GET"
                        class="w-full lg:w-auto"
                    >

                        <div
                            class="flex
                                   w-full
                                   sm:w-auto
                                   shadow-sm"
                        >

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari publikasi..."
                                class="w-full
                                       sm:w-80
                                       h-11
                                       px-4
                                       text-sm
                                       text-gray-800
                                       bg-white
                                       border
                                       border-gray-200
                                       rounded-l-sm
                                       placeholder-gray-400
                                       focus:outline-none
                                       focus:border-[#A38300]
                                       focus:ring-0"
                            >

                            <button
                                type="submit"
                                class="h-11
                                       px-5
                                       bg-gray-900
                                       text-white
                                       text-xs
                                       font-bold
                                       rounded-r-sm
                                       hover:bg-[#A38300]
                                       transition"
                            >
                                Cari
                            </button>

                        </div>

                    </form>

                </div>



                {{-- =================================================
                     PUBLICATION CARD GRID
                     LOOP TETAP SAMA
                ================================================== --}}
                <div
                    class="grid
                           grid-cols-1
                           md:grid-cols-2
                           gap-5"
                >

                    @forelse($publications as $index => $publication)

                        <a
                            href="{{ route('publikasi.show', $publication) }}"
                            class="group block"
                        >

                            <article
                                class="h-full
                                       border
                                       border-gray-200
                                       bg-white
                                       p-6
                                       sm:p-7
                                       transition
                                       duration-200
                                       hover:-translate-y-1
                                       hover:border-gray-300
                                       hover:shadow-[0_10px_30px_rgba(0,0,0,0.05)]"
                            >

                                {{-- CARD HEADER --}}
                                <div
                                    class="flex
                                           items-start
                                           justify-between
                                           gap-4
                                           mb-7"
                                >

                                    {{-- NOMOR --}}
                                    <span
                                        class="text-xs
                                               font-mono
                                               text-gray-400
                                               group-hover:text-[#A38300]
                                               transition"
                                    >
                                        {{ str_pad($publications->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                    </span>


                                    {{-- ARROW --}}
                                    <span
                                        class="flex
                                               items-center
                                               justify-center
                                               w-9
                                               h-9
                                               rounded-full
                                               border
                                               border-gray-200
                                               text-gray-400
                                               group-hover:border-[#A38300]
                                               group-hover:text-[#A38300]
                                               group-hover:translate-x-1
                                               transition"
                                    >
                                        &rarr;
                                    </span>

                                </div>


                                {{-- TITLE --}}
                                <h3
                                    class="text-lg
                                           sm:text-xl
                                           font-bold
                                           text-gray-900
                                           leading-[1.4]
                                           tracking-[-0.02em]
                                           group-hover:text-[#A38300]
                                           transition"
                                >
                                    {{ $publication->title }}
                                </h3>


                                {{-- JOURNAL + YEAR --}}
                                <div
                                    class="mt-5
                                           flex
                                           flex-wrap
                                           items-center
                                           gap-x-3
                                           gap-y-2"
                                >

                                    <div
                                        class="flex
                                               items-center
                                               gap-2"
                                    >

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4 text-[#A38300]"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.7"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"
                                            />
                                        </svg>

                                        <span
                                            class="text-sm
                                                   font-medium
                                                   text-gray-600"
                                        >
                                            {{ $publication->journal_name }}
                                        </span>

                                    </div>


                                    <span
                                        class="w-1 h-1
                                               rounded-full
                                               bg-gray-300"
                                    ></span>


                                    <span
                                        class="text-sm
                                               text-gray-400"
                                    >
                                        {{ $publication->publication_year }}
                                    </span>

                                </div>


                                {{-- AUTHORS --}}
                                @if($publication->authors->isNotEmpty())

                                    <div
                                        class="mt-6
                                               pt-5
                                               border-t
                                               border-gray-100"
                                    >

                                        <div
                                            class="flex
                                                   items-center
                                                   gap-2
                                                   mb-2"
                                        >

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-4 h-4 text-gray-400"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75a17.933 17.933 0 01-7.5-1.632z"
                                                />
                                            </svg>

                                            <span
                                                class="text-[9px]
                                                       font-bold
                                                       uppercase
                                                       tracking-[0.16em]
                                                       text-gray-400"
                                            >
                                                Penulis
                                            </span>

                                        </div>


                                        <p
                                            class="text-xs
                                                   text-gray-500
                                                   leading-5
                                                   line-clamp-2"
                                        >
                                            {{ $publication->authors->pluck('name')->join(', ') }}
                                        </p>

                                    </div>

                                @endif



                                {{-- DOI --}}
                                @if($publication->doi)

                                    <div
                                        class="mt-5
                                               flex
                                               items-center
                                               gap-2"
                                    >

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4 text-[#A38300]"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.7"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.5-1.5m9.122-3.88a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"
                                            />
                                        </svg>

                                        <span
                                            class="text-[10px]
                                                   font-bold
                                                   text-gray-400
                                                   uppercase
                                                   tracking-[0.12em]"
                                        >
                                            DOI tersedia
                                        </span>

                                    </div>

                                @endif

                            </article>

                        </a>

                    @empty

                        {{-- EMPTY STATE --}}
                        <div
                            class="md:col-span-2
                                   py-16
                                   px-6
                                   text-center
                                   border
                                   border-gray-200
                                   bg-[#f9f9f6]"
                        >

                            <div
                                class="mx-auto
                                       flex
                                       items-center
                                       justify-center
                                       w-12
                                       h-12
                                       border
                                       border-gray-200
                                       bg-white
                                       text-gray-400
                                       mb-4"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h7l2 2h5a2 2 0 012 2v10a2 2 0 01-2 2z"
                                    />
                                </svg>
                            </div>

                            <p class="text-sm text-gray-400">
                                Belum ada publikasi yang tersedia.
                            </p>

                        </div>

                    @endforelse

                </div>



                {{-- PAGINATION --}}
                @if($publications->hasPages())

                    <div class="mt-10">

                        {{ $publications->links() }}

                    </div>

                @endif

            </div>

        </div>

    </section>



    {{-- =========================================================
         CTA SECTION
         VISUAL ONLY
    ========================================================== --}}
    <section
        class="bg-[#f9f9f6]
               border-t
               border-gray-200/70"
    >

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div
                class="py-12
                       sm:py-14
                       flex
                       flex-col
                       md:flex-row
                       md:items-center
                       md:justify-between
                       gap-8"
            >

                <div>

                    <div class="flex items-center gap-3 mb-4">

                        <span class="w-7 h-[2px] bg-[#A38300]"></span>

                        <span
                            class="text-[10px]
                                   font-bold
                                   text-[#A38300]
                                   uppercase
                                   tracking-[0.18em]"
                        >
                            VISI CERDAS &amp; SISTEM CERDAS
                        </span>

                    </div>


                    <h2
                        class="text-2xl
                               sm:text-3xl
                               font-black
                               text-gray-900
                               tracking-[-0.03em]"
                    >
                        Temukan penelitian dan<br class="hidden sm:block">
                        kontribusi laboratorium.
                    </h2>

                </div>


                <a
                    href="/"
                    class="inline-flex
                           items-center
                           justify-center
                           gap-3
                           self-start
                           md:self-auto
                           bg-gray-900
                           text-white
                           px-6
                           py-3.5
                           text-xs
                           font-bold
                           rounded-sm
                           hover:bg-[#A38300]
                           hover:-translate-y-0.5
                           transition"
                >

                    Kembali ke Home

                    <span class="text-base">
                        &rarr;
                    </span>

                </a>

            </div>

        </div>

    </section>


</x-app-layout>