<x-admin-layout>
    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    {{-- Statistik Dashboard --}}
    @include('admin.dashboard.partials.statistic')

    <div class="mt-8 grid grid-cols-1 xl:grid-cols-2 gap-6 items-stretch">
        {{-- Publikasi berdasarkan jenis (Pie Chart) --}}
        <div class="min-w-0">
            @include('admin.dashboard.partials.publication_chart')
        </div>

        {{-- Jumlah publikasi setiap member (Bar Chart) --}}
        <div class="min-w-0">
            @include('admin.dashboard.partials.member_publication_chart')
        </div>
    </div>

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