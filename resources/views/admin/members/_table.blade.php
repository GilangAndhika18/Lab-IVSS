{{-- Table Data Member --}}
<div class="overflow-x-auto border border-gray-200 rounded-lg">
    <table class="w-full text-left border-separate border-spacing-0">
        <thead class="bg-[#eff5fb]">
            <tr>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155] w-14 text-center">
                    Avatar
                </th>

                {{-- Header Nama dengan Sorting ASC / DESC --}}
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    @php
                        $currentSort = request('sort_by', 'name');
                        $currentOrder = request('sort_order', 'asc');
                        $nextOrder = ($currentSort === 'name' && $currentOrder === 'asc') ? 'desc' : 'asc';
                    @endphp

                    <a href="{{ route('admin.members.index', array_merge(request()->query(), ['sort_by' => 'name', 'sort_order' => $nextOrder])) }}"
                        class="flex items-center gap-1 hover:text-gray-900 group">
                        Member

                        @if($currentSort === 'name')
                            <span class="text-indigo-600 font-bold">
                                {{ $currentOrder === 'desc' ? '↓' : '↑' }}
                            </span>
                        @else
                            <span class="text-gray-300 group-hover:text-gray-500">↕</span>
                        @endif
                    </a>
                </th>

                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Jabatan
                </th>

                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Tautan Akademik
                </th>

                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Status
                </th>

                <th class="border-b border-[#dce4ed] p-3 w-28 text-xs font-semibold normal-case tracking-normal text-[#334155] text-right whitespace-nowrap">
                    Aksi
                </th>
            </tr>
        </thead>

        <tbody class="divide-y divide-[#e2e8f0] text-sm">
            @forelse($members as $member)
                <tr class="odd:bg-white even:bg-[#f8fafc] hover:bg-[#f1f5f9] transition-colors">
                    <td class="p-3 text-center">
                        @if($member->avatar)
                            <img src="{{ asset('storage/' . $member->avatar) }}"
                                alt="{{ $member->name }}"
                                class="w-14 h-14 min-w-14 min-h-14 aspect-square rounded-full object-cover border border-gray-200 mx-auto shadow-sm shrink-0">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=E0E7FF&color=4F46E5"
                                alt="{{ $member->name }}"
                                class="w-14 h-14 min-w-14 min-h-14 aspect-square rounded-full object-cover border border-gray-200 mx-auto shrink-0">
                        @endif
                    </td>

                    <td class="p-3">
                        <div class="font-medium text-gray-900">
                            {{ $member->name }}
                        </div>

                        <div class="text-xs font-mono text-gray-500">
                            {{ $member->identifier ?? '-' }}
                        </div>

                        <div class="text-xs text-gray-400">
                            {{ $member->email ?? '-' }}
                        </div>
                    </td>

                    <td class="p-3">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs rounded-full font-medium inline-block">
                            {{ $member->position->name ?? 'Belum Diatur' }}
                        </span>
                    </td>

                    <td class="p-3 text-xs space-x-2">
                        @if ($member->google_scholar_url)
                            <a href="{{ $member->google_scholar_url }}"
                                target="_blank"
                                class="text-blue-600 hover:underline font-medium">
                                Scholar
                            </a>
                        @endif

                        @if ($member->sinta_url)
                            <a href="{{ $member->sinta_url }}"
                                target="_blank"
                                class="text-emerald-600 hover:underline font-medium">
                                SINTA
                            </a>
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
                            
                            <button
                                type="button"
                                data-detail-member
                                data-url="{{ route('admin.members.show', $member) }}"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#17E2E9] bg-[#17E2E9] text-gray-900 transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#17E2E9]"
                                aria-label="Detail"
                                title="Detail"
                            >
                                <img
                                    src="{{ asset('images/eye.svg') }}"
                                    alt="Detail"
                                    class="w-4 h-4 shrink-0"
                                />
                            </button>

                            <button
                                type="button"
                                data-edit-member
                                data-url="{{ route('admin.members.edit', $member) }}"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#FFA703] bg-[#FFA703] text-gray-900 transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFA703]"
                                aria-label="Edit"
                                title="Edit"
                            >
                                <img
                                    src="{{ asset('images/pencil-square.svg') }}"
                                    alt="Edit"
                                    class="w-4 h-4 shrink-0"
                                >
                            </button>

                            <form
                                action="{{ route('admin.members.destroy', $member) }}"
                                method="POST"
                                class="inline-flex shrink-0"
                                data-member-delete
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#F92929] bg-[#F92929] text-white transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A11414]"
                                    aria-label="Hapus"
                                    title="Hapus"
                                >
                                    <img src="{{ asset('images/trash.svg') }}"
                                        alt="Hapus"
                                        class="w-4 h-4 shrink-0" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500 bg-gray-50/50">
                        <svg class="mx-auto h-8 w-8 text-gray-400 mb-2"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>

                        Belum ada data member yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>