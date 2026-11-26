<x-app-layout>
    <x-slot name="title">
        Publikasi - Laboratorium Visi Cerdas dan Sistem Cerdas
    </x-slot>

    {{-- HERO SECTION --}}
    @include('publications.partials.hero')

    {{-- DAFTAR PUBLIKASI --}}
    <section class="bg-white py-16 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            @include('publications.partials.header')

            {{-- PUBLICATION LIST --}}
            <div id="publication-list" data-page-loader="ignore">
                @include('publications.partials.list')
            </div>

        </div>
    </section>
</x-app-layout>