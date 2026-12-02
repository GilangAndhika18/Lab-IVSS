{{-- Table Data Publikasi --}}
<div id="publication-table" class="overflow-x-auto border border-gray-200 rounded-lg">
    <table class="w-full text-left border-separate border-spacing-0">
        <thead class="bg-[#eff5fb]">
            <tr>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155] w-12 text-center">
                    No</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Judul Publikasi</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Tipe Publikasi</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Penerbit</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Tahun</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Penulis</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">
                    Link</th>
                <th class="border-b border-[#dce4ed] p-3 w-28 text-xs font-semibold normal-case tracking-normal text-[#334155] text-right whitespace-nowrap">
                    Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-[#e2e8f0] text-sm">
            @forelse($publications as $publication)
                <tr class="odd:bg-white even:bg-[#f8fafc] hover:bg-[#f1f5f9] transition-colors">
                    <td class="p-3 text-center text-gray-500">
                        {{ $publications->firstItem() + $loop->index }}
                    </td>

                    <td class="p-3">
                        <div class="font-medium text-gray-900 break-words">
                            {{ $publication->title }}
                        </div>
                    </td>

                    <td class="p-3 text-xs text-gray-600">
                        {{ $publication->publication_type }}
                    </td>

                    <td class="p-3 text-xs text-gray-600">
                        {{ $publication->publisher }}
                    </td>

                    <td class="p-3 text-xs text-gray-600">
                        {{ $publication->publication_year }}
                    </td>

                    <td class="p-3 text-xs text-gray-600">
                        @forelse($publication->authors as $author)
                            <div>{{ $author->name }}</div>
                        @empty
                            <span class="text-gray-400">-</span>
                        @endforelse
                    </td>

                    {{-- Kolom Link Paper --}}
                    <td class="p-3 text-center">
                        @php
                            $targetUrl = $publication->publication_url ?? $publication->paper_url ?? null;

                            if (!$targetUrl && !empty($publication->doi)) {
                                $targetUrl = str_starts_with($publication->doi, 'http')
                                    ? $publication->doi
                                    : 'https://doi.org/' . $publication->doi;
                            }
                        @endphp

                        @if($targetUrl)
                            <a href="{{ $targetUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 text-xs text-indigo-600 hover:text-indigo-800 font-medium hover:underline"
                                title="{{ $publication->publication_url || $publication->paper_url ? 'Buka Link Paper' : 'Buka DOI' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                                Buka
                            </a>
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>

                    <td class="p-3 w-28 text-right whitespace-nowrap">
                        <div class="inline-flex shrink-0 items-center justify-end gap-3">
                            <button
                                type="button"
                                class="btn-detail-publication inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#17E2E9] bg-[#17E2E9] text-gray-900 transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#17E2E9]"
                                data-url="{{ route('admin.publications.show', $publication) }}"
                                aria-label="Detail"
                                title="Detail"
                            >
                                <img src="{{ asset('images/eye.svg') }}" alt="Detail" class="h-4 w-4 shrink-0" />
                            </button>

                            <button
                                type="button"
                                class="btn-edit-publication inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#FFA703] bg-[#FFA703] text-gray-900 transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFA703]"
                                data-url="{{ route('admin.publications.edit', $publication) }}"
                                aria-label="Edit"
                                title="Edit"
                            >
                                <img src="{{ asset('images/pencil-square.svg') }}" alt="Edit" class="h-4 w-4 shrink-0" />
                            </button>

                            <form action="{{ route('admin.publications.destroy', $publication) }}"
                                method="POST" class="inline-flex shrink-0"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus publikasi ini?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="button"
                                    class="btn-delete-publication inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#F92929] bg-[#F92929] text-white transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A11414]"
                                    data-url="{{ route('admin.publications.destroy', $publication) }}"
                                    data-title="{{ $publication->title }}"
                                    aria-label="Hapus"
                                    title="Hapus">
                                    <img src="{{ asset('images/trash.svg') }}" alt="Hapus" class="h-4 w-4 shrink-0" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-8 text-center text-gray-500 bg-gray-50/50">
                        Belum ada data publikasi yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>