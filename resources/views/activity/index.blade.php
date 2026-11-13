<x-app-layout>
    <x-slot name="title">Kegiatan - Laboratorium Visi Cerdas dan Sistem Cerdas</x-slot>

    {{-- Hero Section --}}
    @include('activity.partials.hero')

    {{-- Activity Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        {{-- Section Heading --}}
        @include('activity.partials.header')

        {{-- Activity List --}}
        <div class="divide-y divide-gray-100 border-t border-b border-gray-100">
            @include('activity.partials.activity_list', ['activities' => $activities])
        </div>

    </section>
</x-app-layout>