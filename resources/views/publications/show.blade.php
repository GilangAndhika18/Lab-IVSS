<x-app-layout>

    <x-slot name="title">
        {{ $publication->title }} - Publikasi IVSS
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

                {{-- HERO CONTENT --}}
                <div class="max-w-4xl">

                    {{-- EYEBROW --}}
                    <div class="flex items-center gap-3 mb-6">

                        <span class="w-9 h-[2px] bg-[#A38300]"></span>

                        <span
                            class="text-[10px]
                                   font-bold
                                   text-[#A38300]
                                   uppercase
                                   tracking-[0.2em]"
                        >
                            DETAIL PUBLIKASI
                        </span>

                    </div>


                    {{-- HERO TITLE --}}
                    <h1
                        class="text-4xl
                               sm:text-5xl
                               lg:text-[4rem]
                               font-black
                               text-gray-900
                               leading-[1.02]
                               tracking-[-0.045em]"
                    >
                        Hasil<br>

                        <span class="text-[#A38300]">
                            penelitian
                        </span><br>

                        laboratorium.
                    </h1>


                    {{-- DESCRIPTION --}}
                    <p
                        class="mt-7
                               max-w-2xl
                               text-sm
                               sm:text-base
                               text-gray-500
                               leading-7"
                    >
                        Informasi lengkap mengenai publikasi ilmiah yang dihasilkan
                        oleh Laboratorium Visi Cerdas dan Sistem Cerdas.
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
                            Detail
                        </span>

                        <span
                            class="text-6xl
                                   font-black
                                   tracking-[-0.06em]
                                   text-gray-900"
                        >
                            03
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- =========================================================
         DETAIL PUBLIKASI
         LOGIC TETAP SAMA
    ========================================================== --}}
    <section class="bg-white">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div
                class="grid grid-cols-1
                       lg:grid-cols-[220px_minmax(0,1fr)]
                       gap-10 lg:gap-16
                       py-12 sm:py-14 lg:py-16"
            >


                {{-- SIDEBAR --}}
                <aside>

                    <div class="lg:sticky lg:top-8">

                        {{-- BACK --}}
                        <a
                            href="{{ route('publikasi') }}"
                            class="inline-flex
                                   items-center
                                   gap-2
                                   text-xs
                                   font-bold
                                   text-gray-500
                                   hover:text-gray-900
                                   transition"
                        >

                            <span
                                class="flex
                                       items-center
                                       justify-center
                                       w-7
                                       h-7
                                       border
                                       border-gray-200
                                       rounded-full
                                       text-gray-500
                                       group-hover:text-gray-900"
                            >
                                &larr;
                            </span>

                            Kembali ke Publikasi

                        </a>


                        <div
                            class="mt-10
                                   pb-8
                                   border-b
                                   border-gray-200"
                        >

                            <div class="flex items-center gap-2 mb-4">

                                <span
                                    class="w-6 h-[2px]
                                           bg-[#A38300]"
                                ></span>

                                <span
                                    class="text-[10px]
                                           font-bold
                                           text-[#A38300]
                                           uppercase
                                           tracking-[0.18em]"
                                >
                                    PUBLIKASI
                                </span>

                            </div>


                            <p
                                class="text-xs
                                       text-gray-400
                                       leading-5"
                            >
                                Informasi dan metadata publikasi
                                laboratorium.
                            </p>

                        </div>

                    </div>

                </aside>



                {{-- =================================================
                     MAIN CONTENT
                ================================================== --}}
                <article class="min-w-0">


                    {{-- PUBLICATION HEADER --}}
                    <div
                        class="bg-white
                               border
                               border-gray-200
                               p-6
                               sm:p-8
                               lg:p-10"
                    >

                        <div class="flex items-start gap-4">

                            <div
                                class="hidden sm:flex
                                       shrink-0
                                       items-center
                                       justify-center
                                       w-11
                                       h-11
                                       bg-[#f9f9f6]
                                       border
                                       border-gray-200
                                       text-[#A38300]"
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


                            <div class="min-w-0">

                                <h2
                                    class="text-2xl
                                           sm:text-3xl
                                           lg:text-4xl
                                           font-black
                                           text-gray-900
                                           leading-[1.2]
                                           tracking-[-0.03em]"
                                >
                                    {{ $publication->title }}
                                </h2>


                                {{-- JOURNAL + YEAR --}}
                                <div
                                    class="mt-5
                                           flex flex-wrap
                                           items-center
                                           gap-x-3
                                           gap-y-2"
                                >

                                    <div class="flex items-center gap-2">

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
                                                   font-semibold
                                                   text-gray-700"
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

                            </div>

                        </div>

                    </div>



                    {{-- =================================================
                         PENULIS
                    ================================================== --}}
                    @if($publication->authors->isNotEmpty())

                        <section
                            class="mt-5
                                   border
                                   border-gray-200
                                   bg-white
                                   p-6
                                   sm:p-8"
                        >

                            <div
                                class="flex
                                       items-center
                                       justify-between
                                       gap-4
                                       mb-5"
                            >

                                <div class="flex items-center gap-3">

                                    <span
                                        class="flex
                                               items-center
                                               justify-center
                                               w-9
                                               h-9
                                               bg-[#f9f9f6]
                                               border
                                               border-gray-200
                                               text-[#A38300]"
                                    >

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4"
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

                                    </span>


                                    <div>

                                        <p
                                            class="text-[10px]
                                                   font-bold
                                                   text-[#A38300]
                                                   uppercase
                                                   tracking-[0.18em]"
                                        >
                                            PENULIS
                                        </p>

                                        <p
                                            class="text-xs
                                                   text-gray-400
                                                   mt-1"
                                        >
                                            Kontributor penelitian
                                        </p>

                                    </div>

                                </div>

                            </div>


                            <p
                                class="text-sm
                                       sm:text-base
                                       text-gray-700
                                       leading-7"
                            >
                                {{ $publication->authors->pluck('name')->join(', ') }}
                            </p>

                        </section>

                    @endif



                    {{-- =================================================
                         ABSTRAK
                    ================================================== --}}
                    @if($publication->abstract)

                        <section
                            class="mt-5
                                   border
                                   border-gray-200
                                   bg-white
                                   p-6
                                   sm:p-8"
                        >

                            <div class="flex items-center gap-3 mb-6">

                                <span
                                    class="w-9 h-[2px]
                                           bg-[#A38300]"
                                ></span>

                                <span
                                    class="text-[10px]
                                           font-bold
                                           text-[#A38300]
                                           uppercase
                                           tracking-[0.18em]"
                                >
                                    ABSTRAK
                                </span>

                            </div>


                            <div
                                class="bg-[#f9f9f6]
                                       border
                                       border-gray-200
                                       px-6
                                       py-7
                                       sm:px-8
                                       sm:py-8"
                            >

                                <p
                                    class="text-sm
                                           sm:text-base
                                           text-gray-600
                                           leading-[1.9]
                                           whitespace-pre-line"
                                >
                                    {{ $publication->abstract }}
                                </p>

                            </div>

                        </section>

                    @endif



                    {{-- =================================================
                         DOI + PAPER
                    ================================================== --}}
                    <section
                        class="mt-5
                               border
                               border-gray-200
                               bg-white
                               p-6
                               sm:p-8"
                    >

                        <div
                            class="flex flex-col
                                   sm:flex-row
                                   sm:items-end
                                   sm:justify-between
                                   gap-7"
                        >

                            {{-- DOI --}}
                            @if($publication->doi)

                                <div class="min-w-0">

                                    <div class="flex items-center gap-3 mb-3">

                                        <span
                                            class="flex
                                                   items-center
                                                   justify-center
                                                   w-9
                                                   h-9
                                                   bg-[#f9f9f6]
                                                   border
                                                   border-gray-200
                                                   text-[#A38300]"
                                        >

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-4 h-4"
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

                                        </span>


                                        <span
                                            class="text-[10px]
                                                   font-bold
                                                   text-[#A38300]
                                                   uppercase
                                                   tracking-[0.18em]"
                                        >
                                            DOI
                                        </span>

                                    </div>


                                    <p
                                        class="text-xs
                                               sm:text-sm
                                               font-mono
                                               text-gray-600
                                               break-all"
                                    >
                                        {{ $publication->doi }}
                                    </p>

                                </div>

                            @endif



                            {{-- PAPER BUTTON --}}
                            @if($publication->paper_url)

                                <a
                                    href="{{ $publication->paper_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex
                                           shrink-0
                                           items-center
                                           justify-center
                                           gap-3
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

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M14 3h7v7m0-7L10 14m11-11v16a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h9"
                                        />
                                    </svg>

                                    Buka Paper

                                </a>

                            @endif

                        </div>

                    </section>

                </article>

            </div>

        </div>

    </section>


</x-app-layout>