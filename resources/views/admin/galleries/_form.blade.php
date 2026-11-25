@csrf

<div class="space-y-6">
    <!-- Activity Field -->
    <div>
        <label for="activity_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Kegiatan / Activity <span class="text-red-500">*</span>
        </label>
        <select name="activity_id" id="activity_id" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
            <option value="">-- Pilih Kegiatan --</option>
            @foreach ($activities as $activity)
                <option value="{{ $activity->id }}" 
                    {{ old('activity_id', $gallery->activity_id ?? '') == $activity->id ? 'selected' : '' }}>
                    {{ $activity->title }}
                </option>
            @endforeach
        </select>
        @error('activity_id')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Title Field -->
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Judul Foto <span class="text-red-500">*</span>
        </label>
        <input type="text" name="title" id="title" 
            value="{{ old('title', $gallery->title ?? '') }}" required
            placeholder="Masukkan judul foto"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
        @error('title')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Image Field -->
    <div>
        <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Gambar {{ isset($gallery) ? '(Biarkan kosong jika tidak diubah)' : '' }} 
            @if(!isset($gallery)) <span class="text-red-500">*</span> @endif
        </label>
        
        @if(isset($gallery) && $gallery->image_path)
            <div class="my-3">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Gambar Saat Ini:</p>
                <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}" class="h-32 w-auto object-cover rounded-lg border dark:border-gray-700">
            </div>
        @endif

        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
            {{ !isset($gallery) ? 'required' : '' }}
            class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400
                file:mr-4 file:py-2 file:px-4
                file:rounded-md file:border-0
                file:text-sm file:font-semibold
                file:bg-indigo-50 file:text-indigo-700
                hover:file:bg-indigo-100
                dark:file:bg-gray-700 dark:file:text-gray-300">
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, JPEG, PNG, WEBP. Maksimal: 2MB.</p>
        @error('image')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Caption Field -->
    <div>
        <label for="caption" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Keterangan / Caption
        </label>
        <textarea name="caption" id="caption" rows="4"
            placeholder="Tambahkan deskripsi atau catatan singkat..."
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">{{ old('caption', $gallery->caption ?? '') }}</textarea>
        @error('caption')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.galleries.index') }}"
        class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium hover:bg-gray-300 dark:hover:bg-gray-600 transition">
        Batal
    </a>

    <button
        type="submit"
        id="gallery-submit"
        class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition shadow-sm disabled:opacity-60 disabled:cursor-not-allowed"
        data-default-text="{{ isset($gallery) ? 'Perbarui' : 'Simpan' }}"
        data-loading-text="{{ isset($gallery) ? 'Memperbarui...' : 'Menyimpan...' }}">

        {{ isset($gallery) ? 'Perbarui' : 'Simpan' }}
    </button>
</div>