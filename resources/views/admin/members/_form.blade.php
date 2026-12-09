@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Nama Lengkap --}}
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text" name="name" id="name" value="{{ old('name', $member->name ?? '') }}" required 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('name') border-red-500 @enderror">
        @error('name') 
            <span class="text-red-500 text-xs block mt-1 font-medium">{{ $message }}</span> 
        @enderror
    </div>

    {{-- Identifier (NIP / NIM) --}}
    <div>
        <label for="identifier" class="block text-sm font-medium text-gray-700">
            NIP / NIM <span class="text-red-500">*</span>
        </label>
        <input type="text" name="identifier" id="identifier" value="{{ old('identifier', $member->identifier ?? '') }}" required
            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('identifier') border-red-500 @enderror"
            placeholder="Contoh: 1985xxxx / 2141xxxx">
        @error('identifier') 
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
        @enderror
    </div>

    {{-- Jabatan / Posisi --}}
    <div>
        <label for="position_id" class="block text-sm font-medium text-gray-700">
            Jabatan / Position <span class="text-red-500">*</span>
        </label>
        <select name="position_id" id="position_id" required
            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('position_id') border-red-500 @enderror">
            <option value="">-- Pilih Jabatan --</option>
            @foreach ($positions as $position)
                <option value="{{ $position->id }}" {{ old('position_id', $member->position_id ?? '') == $position->id ? 'selected' : '' }}>
                    {{ $position->name }}
                </option>
            @endforeach
        </select>
        @error('position_id') 
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">
            Email <span class="text-red-500">*</span>
        </label>
        <input type="email" name="email" id="email" value="{{ old('email', $member->email ?? '') }}" required
            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('email') border-red-500 @enderror"
            placeholder="nama@domain.com">
        @error('email') 
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
        @enderror
    </div>
    
    {{-- Skills / Keahlian --}}
    <div class="md:col-span-2">
        <label for="skills" class="block text-sm font-medium text-gray-700">
            Skills / Keahlian <span class="text-red-500">*</span>
        </label>

        <textarea
            name="skills"
            id="skills"
            rows="3"
            required
            placeholder="Contoh: Web Development, Machine Learning, Data Analysis"
            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('skills') border-red-500 @enderror"
        >{{ old('skills', $member->skills ?? '') }}</textarea>

        <p class="mt-1 text-xs text-gray-500">
            Masukkan keahlian yang dimiliki, pisahkan dengan koma.
        </p>

        @error('skills')
            <span class="text-xs text-red-500 mt-1 block font-medium">
                {{ $message }}
            </span>
        @enderror
    </div>

    {{-- Google Scholar URL --}}
    <div>
        <label for="google_scholar_url" class="block text-sm font-medium text-gray-700">Google Scholar</label>
        <input type="url" name="google_scholar_url" id="google_scholar_url" 
            value="{{ old('google_scholar_url', $member->google_scholar_url ?? '') }}" 
            placeholder="https://scholar.google.com/citations?user=..." 
            class="block w-full mt-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('google_scholar_url') border-red-500 @enderror">
        @error('google_scholar_url') 
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
        @enderror
    </div>

    {{-- SINTA URL --}}
    <div>
        <label for="sinta_url" class="block text-sm font-medium text-gray-700">SINTA</label>
        <input type="url" name="sinta_url" id="sinta_url" 
            value="{{ old('sinta_url', $member->sinta_url ?? '') }}" 
            placeholder="https://sinta.kemdikbud.go.id/authors/detail?id=..." 
            class="block w-full mt-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('sinta_url') border-red-500 @enderror">
        @error('sinta_url') 
            <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
        @enderror
    </div>
</div>

{{-- Section Input Avatar & Cropper --}}
<div class="border-t border-gray-100 pt-4 mt-6">
    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil (Avatar)</label>

    @php
        $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($member->name ?? 'Member Baru') . '&background=E0E7FF&color=4F46E5';
        $currentAvatar = old('cropped_avatar') 
            ?: (isset($member) && $member->avatar ? asset('storage/' . $member->avatar) : $defaultAvatar);
    @endphp

    <div class="flex items-center gap-5">
        <div class="shrink-0">
            <img id="avatar-preview" src="{{ $currentAvatar }}" class="w-20 h-20 rounded-full object-cover border-2 border-indigo-500 shadow-sm">
        </div>

        <div class="flex-1">
            {{-- REMOVED name="avatar" agar gambar mentah tidak mem-bypass cropper --}}
            <input type="file" id="avatar-input" accept="image/png, image/jpeg, image/jpg, image/webp" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, WEBP.</p>
            @error('cropped_avatar') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- Input hidden inilah yang akan menampung data gambar hasil crop --}}
    <input type="hidden" name="cropped_avatar" id="cropped-avatar-input" value="{{ old('cropped_avatar') }}">
</div>

{{-- Modal Cropper.js --}}
<div id="cropper-modal" class="fixed inset-0 z-50 hidden bg-gray-900/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6 space-y-4">
        <div class="flex justify-between items-center border-b pb-2">
            <h3 class="text-lg font-semibold text-gray-900">Potong & Sesuaikan Foto</h3>
            <button
                type="button"
                id="btn-close-modal"
                class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                aria-label="Tutup modal"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div class="max-h-96 overflow-hidden bg-gray-100 rounded-md">
            <img id="cropper-image" src="" class="max-w-full block">
        </div>

        <div class="flex items-center justify-between pt-2 border-t">
            <div class="space-x-1">
                <button type="button" id="rotate-left" class="px-3 py-1.5 text-xs bg-gray-100 border rounded hover:bg-gray-200">↺ Putar Kiri</button>
                <button type="button" id="rotate-right" class="px-3 py-1.5 text-xs bg-gray-100 border rounded hover:bg-gray-200">↻ Putar Kanan</button>
            </div>
            <div class="flex gap-2">
                <button type="button" id="btn-cancel-crop" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium">Batal</button>
                <button type="button" id="btn-apply-crop" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium">Terapkan</button>
            </div>
        </div>
    </div>
</div>

{{-- Status Aktif --}}
<div class="flex items-center pt-4">
    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $member->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
    <label for="is_active" class="ml-2 text-sm text-gray-700 font-medium">Member Aktif</label>
</div>

{{-- Tombol Aksi --}}
<div class="flex justify-end gap-3 pt-4 border-t border-gray-200 mt-6">
    <button
        type="button"
        id="btn-cancel-member-modal"
        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors"
        >
        Batal
    </button>

    <button
        type="submit"
        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium transition-colors shadow-sm disabled:opacity-60 disabled:cursor-not-allowed"
        data-default-text="{{ isset($member) ? 'Perbarui' : 'Simpan' }}"
        data-loading-text="{{ isset($member) ? 'Memperbarui...' : 'Menyimpan...' }}">

        {{ isset($member) ? 'Perbarui' : 'Simpan' }}
    </button>
</div>