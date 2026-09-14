
@csrf

<div class="space-y-6">
    {{-- Judul Publikasi --}}
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">
            Judul Publikasi <span class="text-red-500">*</span>
        </label>
        <input type="text" id="title" name="title"
            value="{{ old('title', $publication->title ?? '') }}" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('title') border-red-500 @enderror">
        @error('title')
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
        @enderror
    </div>

    {{-- Nama Jurnal & Tahun --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="journal_name" class="block text-sm font-medium text-gray-700">
                Nama Jurnal <span class="text-red-500">*</span>
            </label>
            <input type="text" id="journal_name" name="journal_name"
                value="{{ old('journal_name', $publication->journal_name ?? '') }}" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('journal_name') border-red-500 @enderror">
            @error('journal_name')
                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="publication_year" class="block text-sm font-medium text-gray-700">
                Tahun Terbit <span class="text-red-500">*</span>
            </label>
            <input type="number" id="publication_year" name="publication_year"
                value="{{ old('publication_year', $publication->publication_year ?? '') }}"
                min="1900" max="{{ date('Y') + 1 }}" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('publication_year') border-red-500 @enderror">
            @error('publication_year')
                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>
    </div>

    {{-- DOI --}}
    <div>
        <label for="doi" class="block text-sm font-medium text-gray-700">
            DOI
        </label>
        <input type="text" id="doi" name="doi"
            value="{{ old('doi', $publication->doi ?? '') }}"
            placeholder="Contoh: 10.1234/example"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('doi') border-red-500 @enderror">
        @error('doi')
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
        @enderror
    </div>

    {{-- Link Paper --}}
    <div>
        <label for="paper_url" class="block text-sm font-medium text-gray-700">
            Link Paper
        </label>
        <input type="url" id="paper_url" name="paper_url"
            value="{{ old('paper_url', $publication->paper_url ?? '') }}"
            placeholder="https://..."
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('paper_url') border-red-500 @enderror">
        @error('paper_url')
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
        @enderror
    </div>

    {{-- Abstrak --}}
    <div>
        <label for="abstract" class="block text-sm font-medium text-gray-700">
            Abstrak
        </label>
        <textarea id="abstract" name="abstract" rows="6"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('abstract') border-red-500 @enderror">{{ old('abstract', $publication->abstract ?? '') }}</textarea>
        @error('abstract')
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
        @enderror
    </div>
    {{-- Penulis --}}
    <div class="border-t border-gray-100 pt-4">
        <label for="authors" class="block text-sm font-medium text-gray-700">
            Penulis <span class="text-red-500">*</span>
        </label>

        <p class="mt-1 text-xs text-gray-500">
            Pilih satu atau lebih member yang menjadi penulis publikasi.
        </p>

        @php
            $selectedAuthors = old(
                'authors',
                isset($publication)
                    ? $publication->authors->sortBy('pivot.author_order')->pluck('id')->toArray()
                    : []
            );
        @endphp

        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach($members as $member)
                <label
                    class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white p-3 transition hover:border-indigo-400 hover:bg-indigo-50"
                >
                    <input
                        type="checkbox"
                        name="authors[]"
                        value="{{ $member->id }}"
                        class="mt-1 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        @checked(in_array($member->id, $selectedAuthors))
                    >

                    <span class="text-sm leading-5 text-gray-700">
                        {{ $member->name }}
                    </span>
                </label>
            @endforeach
        </div>

        <p class="mt-2 text-xs text-gray-500">
            Centang satu atau lebih member yang menjadi penulis publikasi.
        </p>

        @error('authors')
            <span class="mt-1 block text-xs font-medium text-red-500">
                {{ $message }}
            </span>
        @enderror

        @error('authors.*')
            <span class="mt-1 block text-xs font-medium text-red-500">
                {{ $message }}
            </span>
        @enderror
    </div>
</div>

{{-- Tombol Aksi --}}
<div class="flex justify-end gap-3 pt-4 border-t border-gray-200 mt-6">
    <a href="{{ route('admin.publications.index') }}"
        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors">
        Batal
    </a>
    <button type="submit"
        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium transition-colors shadow-sm">
        {{ isset($publication) ? 'Perbarui' : 'Simpan' }}
    </button>
</div>