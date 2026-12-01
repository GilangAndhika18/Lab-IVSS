<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Detail Aktivitas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto space-y-6 sm:px-6 lg:px-8">
            <a href="{{ route('admin.activities.index') }}"
                class="inline-flex items-center text-sm font-medium text-gray-600 transition-colors hover:text-indigo-600">
                &larr; Kembali ke Daftar Aktivitas
            </a>

            @include('admin.activities._detail')
        </div>
    </div>
</x-admin-layout>
