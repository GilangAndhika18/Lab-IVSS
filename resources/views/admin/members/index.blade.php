<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Member Lab') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <form method="GET"
                        action="{{ route('admin.members.index') }}"
                        class="flex flex-wrap md:flex-nowrap flex-1 gap-2">

                        <input type="hidden" name="sort_by"
                            value="{{ request('sort_by', 'name') }}">

                        <input type="hidden" name="sort_order"
                            value="{{ request('sort_order', 'asc') }}">

                        <div class="relative w-full md:w-64">
                            <input
                                type="text"
                                id="member-search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari member..."
                                class="w-full rounded-lg border-gray-300 pl-10"
                            >

                            <img
                                src="{{ asset('images/search.svg') }}"
                                alt="Search"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4"
                            >
                        </div>

                        <select
                            id="position-filter"
                            name="position_id"
                            class="rounded-lg border-gray-300"
                        >
                            <option value="">Semua Posisi</option>

                            @foreach($positions as $position)
                                <option
                                    value="{{ $position->id }}"
                                    @selected(request('position_id') == $position->id)
                                >
                                    {{ $position->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <button
                        type="button"
                        id="btn-create-member"
                        data-url="{{ route('admin.members.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                    >
                        <img 
                            src="{{ asset('images/plus.svg') }}" 
                            alt="add"
                            class="w-5 h-5 brightness-0 invert">
                        Tambah Member
                    </button>

                </div>

                <div id="member-table">
                    @include('admin.members._table')
                </div>

                <div id="member-pagination" class="mt-4">
                    {{ $members->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>

    {{-- Modal Form Member --}}
    <div
        id="member-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
    >
        <div class="flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-xl">

            {{-- Header Modal: Tetap terlihat --}}
            <div class="flex shrink-0 items-center justify-between border-b border-gray-200 px-6 py-4">
                <h2
                    id="member-modal-title"
                    class="text-lg font-semibold text-gray-800"
                >
                    Detail Member
                </h2>

                <button
                    type="button"
                    id="btn-close-member-modal"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                    aria-label="Tutup modal"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div
                id="member-modal-content"
                class="min-h-0 flex-1 overflow-y-auto px-6 py-5"
            >
            </div>

        </div>
    </div>

    @push('scripts')
        @include('admin.members._cropper_script')
    @endpush

</x-admin-layout>