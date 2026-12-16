@csrf

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    {{-- Kegiatan --}}
    <div>
        <label for="activity_id" class="block text-sm font-medium text-gray-700">
            Kegiatan / Activity <span class="text-red-500">*</span>
        </label>
        <select
            name="activity_id"
            id="activity_id"
            required
            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('activity_id') border-red-500 @enderror"
        >
            <option value="">-- Pilih Kegiatan --</option>
            @foreach ($activities as $activity)
                <option
                    value="{{ $activity->id }}"
                    {{ old('activity_id', $gallery->activity_id ?? '') == $activity->id ? 'selected' : '' }}
                >
                    {{ $activity->title }}
                </option>
            @endforeach
        </select>
        @error('activity_id')
            <span class="mt-1 block text-xs font-medium text-red-500">{{ $message }}</span>
        @enderror
    </div>

    {{-- Judul Foto --}}
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">
            Judul Foto <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            name="title"
            id="title"
            value="{{ old('title', $gallery->title ?? '') }}"
            required
            placeholder="Masukkan judul foto"
            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('title') border-red-500 @enderror"
        >
        @error('title')
            <span class="mt-1 block text-xs font-medium text-red-500">{{ $message }}</span>
        @enderror
    </div>

    {{-- Gambar --}}
    <div class="md:col-span-2">
        <label for="image" class="mb-2 block text-sm font-medium text-gray-700">
            Gambar
            @if (isset($gallery))
                (Biarkan kosong jika tidak diubah)
            @else
                <span class="text-red-500">*</span>
            @endif
        </label>

        @if (isset($gallery) && $gallery->image_path)
            <div class="my-3">
                <p class="mb-2 text-xs text-gray-500">Gambar Saat Ini:</p>
                <img
                    src="{{ Storage::url($gallery->image_path) }}"
                    alt="{{ $gallery->title }}"
                    class="h-32 w-auto rounded-lg border border-gray-200 object-cover"
                >
            </div>
        @endif

        <input
            type="file"
            name="image"
            id="image"
            accept="image/jpeg,image/png,image/webp"
            {{ !isset($gallery) ? 'required' : '' }}
            class="block w-full cursor-pointer text-sm text-gray-500 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 @error('image') border-red-500 @enderror"
        >
        <p class="mt-1 text-xs text-gray-500">Format: JPG, JPEG, PNG, WEBP. Maksimal: 2MB.</p>
        @error('image')
            <span class="mt-1 block text-xs font-medium text-red-500">{{ $message }}</span>
        @enderror
    </div>

    {{-- Caption --}}
    <div class="md:col-span-2">
        <label for="caption" class="block text-sm font-medium text-gray-700">
            Keterangan / Caption
        </label>
        <textarea
            name="caption"
            id="caption"
            rows="4"
            placeholder="Tambahkan deskripsi atau catatan singkat..."
            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('caption') border-red-500 @enderror"
        >{{ old('caption', $gallery->caption ?? '') }}</textarea>
        @error('caption')
            <span class="mt-1 block text-xs font-medium text-red-500">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="mt-6 flex justify-end gap-3 border-t border-gray-200 pt-4">
    <a
        href="{{ route('admin.galleries.index') }}"
        class="btn-cancel-gallery-modal rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-300"
    >
        Batal
    </a>

    <button
        type="submit"
        id="gallery-submit"
        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
        data-default-text="{{ isset($gallery) ? 'Perbarui' : 'Simpan' }}"
        data-loading-text="{{ isset($gallery) ? 'Memperbarui...' : 'Menyimpan...' }}"
    >
        {{ isset($gallery) ? 'Perbarui' : 'Simpan' }}
    </button>
</div>
