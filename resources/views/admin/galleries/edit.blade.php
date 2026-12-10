<x-admin-layout>
    <x-slot name="header">
        Edit Foto Galeri
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                @include('admin.galleries._modal_form')
            </div>
        </div>
    </div>
</x-admin-layout>