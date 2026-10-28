<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Publikasi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form
                    id="publication-form"
                    action="{{ route('admin.publications.update', $publication) }}"
                    method="POST"
                    data-ajax
                >
                    @method('PUT')

                    @include('admin.publications._form')
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>