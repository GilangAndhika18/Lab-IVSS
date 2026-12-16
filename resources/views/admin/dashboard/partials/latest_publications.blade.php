<div class="mt-8 rounded-xl bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
        <h2 class="text-base font-semibold text-slate-800">
            Publikasi Terbaru
        </h2>

        <a
            href="{{ route('admin.publications.index') }}"
            class="text-sm font-medium text-blue-600 hover:underline"
        >
            Lihat semua
        </a>
    </div>

    <ul class="divide-y divide-gray-100">
        @forelse ($latestPublications as $publication)
            @php
                $publicationIcon = match ($publication->publication_type) {
                    'Buku' => 'book.svg',
                    'Jurnal Nasional' => 'journal.svg',
                    'Jurnal Internasional' => 'journal.svg',
                    'Prosiding Konferensi' => 'easel3.svg',
                    'Skripsi' => 'mortarboard-fill.svg',
                    'Tesis' => 'file-earmark-text.svg',
                    default => 'journals.svg',
                };
            @endphp

            <li class="flex items-start gap-4 px-5 py-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-sky-400">
                    <img
                        src="{{ asset('images/' . $publicationIcon) }}"
                        alt="{{ $publication->publication_type ?? 'Publikasi' }}"
                        class="h-5 w-5 object-contain brightness-0 invert"
                    >
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-slate-800">
                        {{ $publication->title }}
                    </p>

                    <p class="mt-0.5 truncate text-xs text-gray-500">
                        {{ $publication->authors->pluck('name')->join(', ') ?: 'Tanpa penulis' }}
                    </p>

                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                        @if ($publication->publication_type)
                            <span class="rounded-full bg-blue-50 px-2 py-0.5 font-medium text-blue-700">
                                {{ $publication->publication_type }}
                            </span>
                        @endif

                        @if ($publication->publisher)
                            <span class="text-gray-500">
                                {{ $publication->publisher }}
                            </span>
                        @endif
                    </div>
                </div>

                <span class="shrink-0 text-sm font-medium text-gray-500">
                    {{ $publication->publication_year }}
                </span>
            </li>
        @empty
            <li class="px-5 py-8 text-center text-sm text-gray-500">
                Belum ada publikasi.
            </li>
        @endforelse
    </ul>
</div>