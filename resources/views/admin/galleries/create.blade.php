<x-admin-layout>
    <x-slot name="header">
        Tambah Foto Galeri
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <form
                id="gallery-form"
                action="{{ route('admin.galleries.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @include('admin.galleries._form')
            </form>
        </div>
    </div>
</x-admin-layout>