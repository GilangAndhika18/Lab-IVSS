<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Daftar Member Lab') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            {{-- Alert Flash Message --}}
            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Header Area Tabel: Judul lokal & Button Tambah Member --}}
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
                        {{-- Sisi Kiri: Judul & Subtitle --}}
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Data Member</h3>
                            <p class="text-xs text-gray-500">Kelola informasi seluruh anggota lab kampus</p>
                        </div>

                        {{-- Sisi Kanan (Pojok Kanan): Button Tambah --}}
                        <div>
                            <a href="{{ route('admin.members.create') }}" 
                            class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 shadow-sm">
                                + Tambah Member
                            </a>
                        </div>
                    </div>

                    {{-- Tabel Data --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Member</th>
                                    <th scope="col" class="px-6 py-3">NIP / NIM</th>
                                    <th scope="col" class="px-6 py-3">Jabatan</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($members as $member)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="flex items-center px-6 py-4 space-x-3 text-gray-900 whitespace-nowrap">
                                            @if ($member->avatar)
                                                <img class="object-cover w-10 h-10 rounded-full" src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}">
                                            @else
                                                <div class="flex items-center justify-center w-10 h-10 font-bold text-gray-600 bg-gray-200 rounded-full">
                                                    {{ strtoupper(substr($member->name, 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-semibold">{{ $member->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $member->email }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-mono text-xs">
                                            {{ $member->identifier }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-medium text-indigo-800 bg-indigo-100 rounded-full">
                                                {{ $member->position->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($member->is_active)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <a href="{{ route('admin.members.show', $member) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                                            <a href="{{ route('admin.members.edit', $member) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                            <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus member ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            Belum ada data member.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $members->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>