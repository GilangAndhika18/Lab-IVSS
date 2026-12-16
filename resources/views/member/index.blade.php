
<x-app-layout>
    <x-slot name="title">Anggota & Tim Peneliti - Laboratorium IVSS</x-slot>

    {{-- 1. Hero Section --}}
    @include('member.partials.hero')

    {{-- 2. Statistik Laboratorium --}}
    @include('member.partials.statistic')

    {{-- 3. Kepala Laboratorium --}}
    @include('member.partials.head_of_lab', [
        'members' => $members,
    ])

    {{-- 4. Daftar Anggota --}}
    @include('member.partials.member_list', [
        'members' => $members,
    ])

</x-app-layout>