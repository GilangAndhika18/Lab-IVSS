<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Member Lab') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Flash Alert Notification --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-md shadow-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700 font-bold text-lg leading-none">&times;</button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Toolbar Utama: Form Search, Filter Jabatan, & Tombol Tambah --}}
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-wrap md:flex-nowrap flex-1 gap-2">
                        
                        {{-- Keep Current Sorting state when Submitting Filter --}}
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', 'name') }}">
                        <input type="hidden" name="sort_order" value="{{ request('sort_order', 'asc') }}">

                        {{-- Form Search --}}
                        <div class="relative w-full md:w-64">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP/NIM, email..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Dropdown Filter Jabatan --}}
                        <select name="position_id" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Semua Jabatan --</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}" {{ request('position_id') == $pos->id ? 'selected' : '' }}>
                                    {{ $pos->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-md text-sm font-medium transition-colors">
                            Filter
                        </button>

                        @if(request('search') || request('position_id') || request('sort_by'))
                            <a href="{{ route('admin.members.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors">
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- Tombol Tambah Member --}}
                    <a href="{{ route('admin.members.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Member
                    </a>
                </div>

                {{-- Table Data Member --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-left border-separate border-spacing-0">
                        <thead class="bg-[#eff5fb]">
                            <tr>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155] w-14 text-center">Avatar</th>
                                
                                {{-- Header Nama dengan Sorting ASC / DESC --}}
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                                    @php
                                        $currentSort = request('sort_by', 'name');
                                        $currentOrder = request('sort_order', 'asc');
                                        $nextOrder = ($currentSort === 'name' && $currentOrder === 'asc') ? 'desc' : 'asc';
                                    @endphp
                                    <a href="{{ route('admin.members.index', array_merge(request()->query(), ['sort_by' => 'name', 'sort_order' => $nextOrder])) }}" class="flex items-center gap-1 hover:text-gray-900 group">
                                        Member
                                        @if($currentSort === 'name')
                                            <span class="text-indigo-600 font-bold">{{ $currentOrder === 'desc' ? '↓' : '↑' }}</span>
                                        @else
                                            <span class="text-gray-300 group-hover:text-gray-500">↕</span>
                                        @endif
                                    </a>
                                </th>

                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Jabatan</th>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Tautan Akademik</th>
                                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Status</th>
                                <th class="border-b border-[#dce4ed] p-3 w-28 text-xs font-semibold normal-case tracking-normal text-[#334155] text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e2e8f0] text-sm">
                            @forelse($members as $member)
                                <tr class="odd:bg-white even:bg-[#f8fafc] hover:bg-[#f1f5f9] transition-colors">
                                    <td class="p-3 text-center">
                                        @if($member->avatar)
                                            <img src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}" class="w-10 h-10 rounded-full object-cover border border-gray-200 mx-auto shadow-sm">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=E0E7FF&color=4F46E5" alt="{{ $member->name }}" class="w-10 h-10 rounded-full object-cover border border-gray-200 mx-auto">
                                        @endif
                                    </td>
                                    <td class="p-3">
                                        <div class="font-medium text-gray-900">{{ $member->name }}</div>
                                        <div class="text-xs font-mono text-gray-500">{{ $member->identifier ?? '-' }}</div>
                                        <div class="text-xs text-gray-400">{{ $member->email ?? '-' }}</div>
                                    </td>
                                    <td class="p-3">
                                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs rounded-full font-medium inline-block">
                                            {{ $member->position->name ?? 'Belum Diatur' }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-xs space-x-2">
                                        @if ($member->google_scholar_url)
                                            <a href="{{ $member->google_scholar_url }}" target="_blank" class="text-blue-600 hover:underline font-medium">Scholar</a>
                                        @endif
                                        @if ($member->sinta_url)
                                            <a href="{{ $member->sinta_url }}" target="_blank" class="text-emerald-600 hover:underline font-medium">SINTA</a>
                                        @endif
                                        @if (!$member->google_scholar_url && !$member->sinta_url)
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="p-3">
                                        @if($member->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <span class="w-1.5 h-1.5 mr-1.5 bg-green-400 rounded-full"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <span class="w-1.5 h-1.5 mr-1.5 bg-gray-400 rounded-full"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3 w-28 text-right whitespace-nowrap">
                                        <div class="inline-flex shrink-0 items-center justify-end gap-3">
                                            <a href="{{ route('admin.members.show', $member) }}" class="inline-flex shrink-0 items-center justify-center rounded-md p-1 text-sky-600 transition-colors hover:bg-sky-50 hover:text-sky-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600" aria-label="Detail" title="Detail">
                                                <img src="{{ asset('images/eye.svg') }}" alt="Detail" class="w-4 h-4 shrink-0" />
                                            </a>
                                            <a href="{{ route('admin.members.edit', $member) }}" class="inline-flex shrink-0 items-center justify-center rounded-md p-1 text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600" aria-label="Edit" title="Edit">
                                                <img src="{{ asset('images/pencil-square.svg') }}" alt="Edit" class="w-4 h-4 shrink-0" />
                                            </a>
                                            <form
                                                action="{{ route('admin.members.destroy', $member) }}"
                                                method="POST"
                                                class="inline"
                                                data-member-delete
                                                data-ajax
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex shrink-0 items-center justify-center rounded-md p-1 text-slate-600 transition-colors hover:bg-red-50 hover:text-red-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                                    aria-label="Hapus"
                                                    title="Hapus"
                                                >
                                                    <img src="{{ asset('images/trash.svg') }}" alt="Hapus" class="w-4 h-4 shrink-0" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500 bg-gray-50/50">
                                        <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        Belum ada data member yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination dengan Query String Persistence --}}
                <div class="mt-4">
                    {{ $members->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>