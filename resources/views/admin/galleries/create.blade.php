<x-admin-layout>
    <x-slot name="header">
        Tambah Foto Galeri
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                @include('admin.galleries._modal_form')
            </div>
        </div>
    </div>
</x-admin-layout>