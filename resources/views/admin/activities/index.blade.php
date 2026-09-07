<x-admin-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Daftar Aktivitas</h2></x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <form method="GET" action="{{ route('admin.activities.index') }}" class="flex gap-2">
                        <input name="search" value="{{ request('search') }}" placeholder="Cari aktivitas atau lokasi..." class="w-full sm:w-80 rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Cari</button>
                    </form>
                    <a href="{{ route('admin.activities.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm text-center">Tambah Aktivitas</a>
                </div>

                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                            <tr><th class="p-3">Banner</th><th class="p-3">Aktivitas</th><th class="p-3">Tanggal</th><th class="p-3">Lokasi</th><th class="p-3 text-right">Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($activities as $activity)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3">@if($activity->banner_image)<img src="{{ asset('storage/'.$activity->banner_image) }}" alt="{{ $activity->title }}" class="w-20 h-12 object-cover rounded">@else<span class="text-gray-400">-</span>@endif</td>
                                    <td class="p-3 font-medium text-gray-900">{{ $activity->title }}</td>
                                    <td class="p-3 text-gray-600">{{ $activity->event_date->format('d M Y') }}</td>
                                    <td class="p-3 text-gray-600">{{ $activity->location ?: '-' }}</td>
                                    <td class="p-3 text-right space-x-2 whitespace-nowrap"><a href="{{ route('admin.activities.show', $activity) }}" class="text-gray-600 hover:underline">Detail</a><a href="{{ route('admin.activities.edit', $activity) }}" class="text-indigo-600 hover:underline">Edit</a><form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="inline" onsubmit="return confirm('Hapus aktivitas ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-8 text-center text-gray-500">Belum ada aktivitas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $activities->links() }}</div>
            </div>
        </div>
    </div>
</x-admin-layout>
