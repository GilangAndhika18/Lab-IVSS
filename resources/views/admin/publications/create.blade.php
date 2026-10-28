<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Publikasi Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <form
                    id="publication-form"
                    action="{{ route('admin.publications.store') }}"
                    method="POST"
                    class="space-y-6"
                    data-ajax
                >
                    @include('admin.publications._form')
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>