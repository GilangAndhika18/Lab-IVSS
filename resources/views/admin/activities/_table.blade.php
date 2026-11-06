{{-- Table Data Aktivitas --}}
<div class="overflow-x-auto border border-gray-200 rounded-lg">
    <table class="w-full text-left border-separate border-spacing-0">
        <thead class="bg-[#eff5fb]">
            <tr>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155] w-28 text-center">Banner</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Aktivitas</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Tanggal</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Lokasi</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155] text-right">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-[#e2e8f0] text-sm">
            @forelse($activities as $activity)
                <tr class="odd:bg-white even:bg-[#f8fafc] hover:bg-[#f1f5f9] transition-colors">
                    <td class="p-3 text-center">
                        @if($activity->banner_image)
                            <img
                                src="{{ asset('storage/' . $activity->banner_image) }}"
                                alt="{{ $activity->title }}"
                                class="w-20 h-12 rounded object-cover border border-gray-200 mx-auto shadow-sm">
                        @else
                            <div class="w-20 h-12 rounded bg-gray-100 border border-gray-200 flex items-center justify-center mx-auto text-gray-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </td>

                    <td class="p-3">
                        <div class="font-medium text-gray-900">
                            {{ $activity->title }}
                        </div>
                    </td>

                    <td class="p-3 text-xs text-gray-600">
                        {{ $activity->event_date ? $activity->event_date->format('d M Y') : '-' }}
                    </td>

                    <td class="p-3 text-xs text-gray-600">
                        {{ $activity->location ?: '-' }}
                    </td>

                    <td class="p-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-3">
                            {{-- Detail --}}
                            <a href="{{ route('admin.activities.show', $activity) }}"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#17E2E9] bg-[#17E2E9] text-gray-900 transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#17E2E9]"
                                aria-label="Detail" title="Detail">
                                <img src="{{ asset('images/eye.svg') }}" alt="Detail" class="h-4 w-4 shrink-0" />
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('admin.activities.edit', $activity) }}"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#FFA703] bg-[#FFA703] text-gray-900 transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFA703]"
                                aria-label="Edit" title="Edit">
                                <img src="{{ asset('images/pencil-square.svg') }}" alt="Edit" class="h-4 w-4 shrink-0" />
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('admin.activities.destroy', $activity) }}"
                                method="POST"
                                class="inline-flex">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-delete-activity inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#F92929] bg-[#F92929] text-white transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A11414]"
                                    data-url="{{ route('admin.activities.destroy', $activity) }}"
                                    data-title="{{ $activity->title }}"
                                    aria-label="Hapus"
                                    title="Hapus">
                                    <img src="{{ asset('images/trash.svg') }}"
                                        alt="Hapus"
                                        class="h-4 w-4 shrink-0" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500 bg-gray-50/50">
                        <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Belum ada data aktivitas yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>