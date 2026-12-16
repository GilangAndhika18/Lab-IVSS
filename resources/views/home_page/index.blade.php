<x-app-layout>
    <x-slot name="title">Beranda - Laboratorium Visi Cerdas dan Sistem Cerdas</x-slot>
    
    @include('home_page.partials.hero')
    @include('home_page.partials.about')
    @include('home_page.partials.focus')
    @include('home_page.partials.statistics')
    @include('home_page.partials.publication')

</x-app-layout>