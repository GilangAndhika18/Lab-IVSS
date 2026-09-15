<x-app-layout>
    <x-slot name="title">
        Profil - Laboratorium Visi Cerdas dan Sistem Cerdas
    </x-slot>

    <div class="bg-white py-12 md:py-20 space-y-20 md:space-y-32">
        @include('profile_lab.partials.hero')
        @include('profile_lab.partials.about')
        @include('profile_lab.partials.vision')
        @include('profile_lab.partials.mission')
        @include('profile_lab.partials.research_focus')
        @include('profile_lab.partials.facilities')
        @include('profile_lab.partials.summary_banner')
        @include('profile_lab.partials.members_cta')
        @include('profile_lab.partials.gallery_marquee')
    </div>
</x-app-layout>