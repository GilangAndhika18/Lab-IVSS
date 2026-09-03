<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Detail Member') }}
            </h2>
            <a href="{{ route('admin.members.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <div class="flex flex-col items-center sm:flex-row sm:items-start space-y-4 sm:space-y-0 sm:space-x-6 pb-6 border-b">
                    @if ($member->avatar)
                        <img class="object-cover w-32 h-32 rounded-full border-4 border-indigo-50" src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}">
                    @else
                        <div class="flex items-center justify-center w-32 h-32 text-2xl font-bold text-gray-600 bg-gray-200 rounded-full">
                            {{ strtoupper(substr($member->name, 0, 2)) }}
                        </div>
                    @endif

                    <div class="text-center sm:text-left">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $member->name }}</h3>
                        <p class="text-sm text-gray-500 font-mono">{{ $member->identifier }}</p>
                        <p class="mt-1 text-sm text-gray-600">{{ $member->email }}</p>
                        <div class="mt-3 flex items-center justify-center sm:justify-start space-x-2">
                            <span class="px-3 py-1 text-xs font-semibold text-indigo-800 bg-indigo-100 rounded-full">
                                {{ $member->position->name ?? 'Tanpa Jabatan' }}
                            </span>
                            @if ($member->is_active)
                                <span class="px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                    Aktif
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold text-gray-800 bg-gray-100 rounded-full">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Daftar Publikasi Terkait --}}
                <div class="mt-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-3">Publikasi / Jurnal Terkait</h4>
                    @if ($member->publications && $member->publications->count() > 0)
                        <ul class="divide-y divide-gray-200 border rounded-md">
                            @foreach ($member->publications as $pub)
                                <li class="p-4 flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-sm text-gray-800">{{ $pub->title }}</p>
                                        <p class="text-xs text-gray-500">Urutan Penulis: Ke-{{ $pub->pivot->author_order }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500 italic">Belum ada publikasi yang terhubung dengan member ini.</p>
                    @endif
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('admin.members.edit', $member) }}" class="px-4 py-2 text-sm text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                        Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>