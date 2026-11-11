<x-admin-layout>
    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    {{-- Statistik Dashboard --}}
    @include('admin.dashboard.partials.statistic')

    {{-- Publikasi Terbaru --}}
    @include('admin.dashboard.partials.latest_publications')

    @include('admin.dashboard.partials.latest_members')
</x-admin-layout>