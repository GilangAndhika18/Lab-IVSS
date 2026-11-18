<x-admin-layout>
    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    {{-- Statistik Dashboard --}}
    @include('admin.dashboard.partials.statistic')

    {{-- Publikasi berdasarkan jenis --}}
    @include('admin.dashboard.partials.publication_chart')

    {{-- Jumlah publikasi setiap member --}}
    @include('admin.dashboard.partials.member_publication_chart')

    {{-- Publikasi dan Anggota Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-10 gap-6">
        <div class="lg:col-span-7 min-w-0">
            @include('admin.dashboard.partials.latest_publications')
        </div>

        <div class="lg:col-span-3 min-w-0">
            @include('admin.dashboard.partials.latest_members')
        </div>
    </div>
</x-admin-layout>