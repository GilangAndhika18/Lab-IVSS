@csrf

<div class="space-y-6">
    {{-- Judul Aktivitas --}}
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">
            Judul Aktivitas <span class="text-red-500">*</span>
        </label>
        <input type="text" id="title" name="title" value="{{ old('title', $activity->title ?? '') }}" required 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('title') border-red-500 @enderror">
        @error('title')
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
        @enderror
    </div>

    {{-- Tanggal & Lokasi --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="event_date" class="block text-sm font-medium text-gray-700">
                Tanggal <span class="text-red-500">*</span>
            </label>
            <input type="date" id="event_date" name="event_date" 
                value="{{ old('event_date', isset($activity->event_date) ? $activity->event_date->format('Y-m-d') : '') }}" required 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('event_date') border-red-500 @enderror">
            @error('event_date')
                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="location" class="block text-sm font-medium text-gray-700">Lokasi</label>
            <input type="text" id="location" name="location" value="{{ old('location', $activity->location ?? '') }}" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('location') border-red-500 @enderror">
            @error('location')
                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">
            Deskripsi <span class="text-red-500">*</span>
        </label>
        <textarea id="description" name="description" rows="5" required 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('description') border-red-500 @enderror">{{ old('description', $activity->description ?? '') }}</textarea>
        @error('description')
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
        @enderror
    </div>

    {{-- Banner Image --}}
    <div class="border-t border-gray-100 pt-4">
        <label for="banner_image" class="block text-sm font-medium text-gray-700 mb-2">Banner Aktivitas</label>
        
        @if(isset($activity) && $activity->banner_image)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $activity->banner_image) }}" alt="{{ $activity->title }}" class="h-32 rounded-lg object-cover border border-gray-200 shadow-sm">
            </div>
        @endif

        <input type="file" id="banner_image" name="banner_image" accept="image/jpeg,image/png,image/webp" 
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
        <p class="mt-1 text-xs text-gray-500">Format yang didukung: JPG, PNG, WEBP.</p>
        
        @error('banner_image')
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span>
        @enderror
    </div>
</div>

{{-- Tombol Aksi --}}
<div class="flex justify-end gap-3 pt-4 border-t border-gray-200 mt-6">
    <button
        type="button"
        id="btn-cancel-activity-modal"
        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors"
        >
        Batal
    </button>

    <button
        type="submit"
        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium transition-colors shadow-sm disabled:opacity-60 disabled:cursor-not-allowed"
        data-default-text="{{ isset($activity) ? 'Perbarui' : 'Simpan' }}"
        data-loading-text="{{ isset($activity) ? 'Memperbarui...' : 'Menyimpan...' }}">

        {{ isset($activity) ? 'Perbarui' : 'Simpan' }}
    </button>
</div>