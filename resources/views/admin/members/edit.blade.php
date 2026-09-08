<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Member') }}
        </h2>
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
    @endpush

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <form id="memberForm" action="{{ route('admin.members.update', $member) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        {{-- Nama --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $member->name) }}" required 
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            @error('name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Identifier (NIP / NIM) --}}
                        <div>
                            <label for="identifier" class="block text-sm font-medium text-gray-700">
                                NIP / NIM <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="identifier" id="identifier" value="{{ old('identifier', $member->identifier ?? '') }}" required
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('identifier') border-red-500 @enderror"
                                placeholder="Contoh: 1985xxxx / 2141xxxx">
                            
                            {{-- Pesan error jika kosong atau duplikat --}}
                            @error('identifier') 
                                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
                            @enderror
                        </div>

                        {{-- Position --}}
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
                            
                            {{-- Alert Pesan Error jika tidak diisi --}}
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
                            
                            {{-- Pesan error jika kosong, format salah, atau sudah terdaftar --}}
                            @error('email') 
                                <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
                            @enderror
                        </div>

                        {{-- Google Scholar URL --}}
                        <div>
                            <label for="google_scholar_url" class="block text-sm font-medium text-gray-700">Google Scholar</label>
                            <input type="url" name="google_scholar_url" id="google_scholar_url" 
                                    value="{{ old('google_scholar_url', $member->google_scholar_url) }}" 
                                    placeholder="https://scholar.google.com/..." 
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            @error('google_scholar_url') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Sinta URL --}}
                        <div>
                            <label for="sinta_url" class="block text-sm font-medium text-gray-700">SINTA</label>
                            <input type="url" name="sinta_url" id="sinta_url" 
                                    value="{{ old('sinta_url', $member->sinta_url) }}" 
                                    placeholder="https://sinta.kemdikbud.go.id/..." 
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            @error('sinta_url') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Input Avatar & Editor --}}
                        <div class="md:col-span-2 border-t pt-4">
                            <label class="block text-sm font-medium text-gray-700">Avatar / Foto Profil</label>
                            
                            {{-- Target gambar awal (old input -> gambar tersimpan -> UI Avatar default) --}}
                            @php
                                $currentAvatar = old('cropped_avatar') 
                                    ?: ($member->avatar ? asset('storage/' . $member->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($member->name).'&background=E0E7FF&color=4F46E5');
                            @endphp

                            <div id="preview_container" class="my-3 flex items-center space-x-4 p-3 bg-gray-50 border rounded-lg">
                                <img id="cropped_preview" src="{{ $currentAvatar }}" class="w-20 h-20 rounded-full object-cover border-2 border-indigo-500 shadow-sm">
                                <div>
                                    <p id="preview_label" class="text-xs font-semibold text-gray-700">
                                        {{ old('cropped_avatar') ? 'Pratinjau Avatar Baru (Belum Disimpan)' : ($member->avatar ? 'Avatar Saat Ini' : 'Avatar Default') }}
                                    </p>
                                    <p class="text-xs text-gray-500">Pilih berkas baru di bawah jika ingin memperbarui foto profil.</p>
                                </div>
                            </div>

                            {{-- Catatan: 'name' disengaja TIDAK ADA agar input file mentah tidak terikutserta dikirim ke server --}}
                            <input type="file" id="avatar_input" accept="image/png, image/jpeg, image/jpg, image/webp" class="block w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                            
                            {{-- Input tersembunyi yang membawa data Base64 --}}
                            <input type="hidden" name="cropped_avatar" id="cropped_avatar" value="{{ old('cropped_avatar') }}">
                            @error('cropped_avatar') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror

                            {{-- Container Cropper Editor --}}
                            <div id="crop_container" class="hidden mt-4 p-4 border rounded-lg bg-gray-50">
                                <p class="mb-2 text-xs font-semibold text-gray-600">Sesuaikan Foto (Geser / Zoom / Putar):</p>
                                <div class="max-h-80 overflow-hidden rounded-md border bg-black">
                                    <img id="crop_image" class="max-w-full">
                                </div>
                                <div class="flex items-center space-x-2 mt-3">
                                    <button type="button" id="rotate_left" class="px-3 py-1.5 text-xs bg-white border rounded shadow-sm hover:bg-gray-100">↺ Putar Kiri</button>
                                    <button type="button" id="rotate_right" class="px-3 py-1.5 text-xs bg-white border rounded shadow-sm hover:bg-gray-100">↻ Putar Kanan</button>
                                    <button type="button" id="apply_crop" class="px-3 py-1.5 text-xs text-white bg-indigo-600 rounded shadow-sm hover:bg-indigo-700 font-medium">Gunakan Potongan Ini</button>
                                    <button type="button" id="cancel_crop" class="px-3 py-1.5 text-xs text-gray-700 bg-gray-200 rounded shadow-sm hover:bg-gray-300 font-medium">Batal</button>
                                </div>
                            </div>
                        </div>
                        {{-- Status Aktif --}}
                        <div class="flex items-center md:col-span-2">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $member->is_active) ? 'checked' : '' }}
                                class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <label for="is_active" class="block ml-2 text-sm text-gray-900">Member Aktif</label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6 border-t pt-4">
                        <a href="{{ route('admin.members.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Batal</a>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700 shadow-sm">Perbarui Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
        <script>
            let cropper;
            const avatarInput = document.getElementById('avatar_input');
            const cropImage = document.getElementById('crop_image');
            const cropContainer = document.getElementById('crop_container');
            const previewContainer = document.getElementById('preview_container');
            const croppedPreview = document.getElementById('cropped_preview');
            const croppedAvatarInput = document.getElementById('cropped_avatar');
            const previewLabel = document.getElementById('preview_label');
            const cancelCropBtn = document.getElementById('cancel_crop');

            avatarInput.addEventListener('change', function (e) {
                const files = e.target.files;
                if (files && files.length > 0) {
                    const reader = new FileReader();
                    reader.onload = function (event) {
                        cropImage.src = event.target.result;
                        cropContainer.classList.remove('hidden');

                        if (cropper) { cropper.destroy(); }
                        cropper = new Cropper(cropImage, {
                            aspectRatio: 1,
                            viewMode: 1,
                            autoCropArea: 0.85,
                            responsive: true,
                        });
                    };
                    reader.readAsDataURL(files[0]);
                }
            });

            document.getElementById('rotate_left').addEventListener('click', () => cropper && cropper.rotate(-90));
            document.getElementById('rotate_right').addEventListener('click', () => cropper && cropper.rotate(90));

            document.getElementById('apply_crop').addEventListener('click', function () {
                if (!cropper) return;
                
                // Menghasilkan canvas hasil crop 400x400 piksel
                const base64Data = cropper.getCroppedCanvas({ width: 400, height: 400 }).toDataURL('image/jpeg', 0.85);

                // Update preview & hidden input
                croppedPreview.src = base64Data;
                croppedAvatarInput.value = base64Data;
                previewContainer.classList.remove('hidden');
                
                if (previewLabel) previewLabel.innerText = "Pratinjau Avatar Hasil Crop (Belum Disimpan)";

                // Sembunyikan kontainer editor setelah crop diterapkan
                cropContainer.classList.add('hidden');
            });

            cancelCropBtn.addEventListener('click', function() {
                cropContainer.classList.add('hidden');
                avatarInput.value = '';
                if (cropper) { cropper.destroy(); }
            });
        </script>
    @endpush
</x-admin-layout>