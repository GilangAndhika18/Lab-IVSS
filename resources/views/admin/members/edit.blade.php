<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Member') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <form
                    id="member-form"
                    action="{{ route('admin.members.update', $member) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    data-ajax
                >
                    @method('PUT')

                    @include('admin.members._form')
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>