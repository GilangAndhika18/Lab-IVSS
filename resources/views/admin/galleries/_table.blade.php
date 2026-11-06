{{-- Table Data Galeri --}}
<div class="overflow-x-auto border border-gray-200 rounded-lg">
    <table class="w-full text-left border-separate border-spacing-0">
        <thead class="bg-[#eff5fb]">
            <tr>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155] w-20 text-center">Gambar</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Judul Foto</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Kegiatan</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155]">Caption</th>
                <th class="border-b border-[#dce4ed] p-3 text-xs font-semibold normal-case tracking-normal text-[#334155] text-right">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-[#e2e8f0] text-sm">
            @forelse ($galleries as $gallery)
                <tr class="odd:bg-white even:bg-[#f8fafc] hover:bg-[#f1f5f9] transition-colors">
                    <td class="p-3 text-center">
                        <img
                            src="{{ Storage::url($gallery->image_path) }}"
                            alt="{{ $gallery->title }}"
                            class="w-12 h-12 object-cover rounded-md border border-gray-200 mx-auto shadow-sm"
                        >
                    </td>

                    <td class="p-3">
                        <div class="font-medium text-gray-900">
                            {{ $gallery->title }}
                        </div>
                    </td>

                    <td class="p-3">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs rounded-full font-medium inline-block">
                            {{ $gallery->activity->title ?? '-' }}
                        </span>
                    </td>

                    <td class="p-3 text-gray-500 max-w-xs truncate">
                        {{ $gallery->caption ?? '-' }}
                    </td>

                    <td class="p-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-3">
                            <a
                                href="{{ route('admin.galleries.show', $gallery) }}"
                                class="inline-flex items-center justify-center rounded-md p-1 text-sky-600 transition-colors hover:bg-sky-50 hover:text-sky-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600"
                                aria-label="Detail"
                                title="Detail"
                            >
                                <img src="{{ asset('images/eye.svg') }}" alt="Detail" class="h-4 w-4" />
                            </a>

                            <a
                                href="{{ route('admin.galleries.edit', $gallery) }}"
                                class="inline-flex items-center justify-center rounded-md p-1 text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600"
                                aria-label="Edit"
                                title="Edit"
                            >
                                <img src="{{ asset('images/pencil-square.svg') }}" alt="Edit" class="h-4 w-4" />
                            </a>

                            <form
                                action="{{ route('admin.galleries.destroy', $gallery) }}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="button"
                                    class="btn-delete-gallery inline-flex items-center justify-center rounded-md p-1 text-slate-600 transition-colors hover:bg-red-50 hover:text-red-600"
                                    data-url="{{ route('admin.galleries.destroy', $gallery) }}"
                                    data-title="{{ $gallery->title }}"
                                    aria-label="Hapus"
                                    title="Hapus"
                                >
                                    <img src="{{ asset('images/trash.svg') }}" alt="Hapus" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500 bg-gray-50/50">
                        <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>

                        Belum ada foto galeri yang tersimpan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>