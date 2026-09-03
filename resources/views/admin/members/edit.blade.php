<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Member: ') . $member->name }}
        </h2>
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
    @endpush

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.members.update', $member) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        {{-- Nama --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $member->name) }}" required 
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        {{-- NIP / NIM --}}
                        <div>
                            <label for="identifier" class="block text-sm font-medium text-gray-700">NIP / NIM</label>
                            <input type="text" name="identifier" id="identifier" value="{{ old('identifier', $member->identifier) }}" required 
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            @error('identifier') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $member->email) }}" required 
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        {{-- Position --}}
                        <div>
                            <label for="position_id" class="block text-sm font-medium text-gray-700">Jabatan / Position</label>
                            <select name="position_id" id="position_id" required 
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                <option value="">-- Pilih Jabatan --</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}" {{ old('position_id', $member->position_id) == $position->id ? 'selected' : '' }}>
                                        {{ $position->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('position_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        {{-- Status --}}
                        <div class="flex items-center md:col-span-2">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $member->is_active) ? 'checked' : '' }}
                                class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <label for="is_active" class="block ml-2 text-sm text-gray-900">Member Aktif</label>
                        </div>

                        {{-- Avatar --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Ganti Avatar (Opsional)</label>
                            
                            @if ($member->avatar)
                                <div class="my-2 flex items-center space-x-3">
                                    <span class="text-xs text-gray-500">Avatar Saat Ini:</span>
                                    <img src="{{ asset('storage/' . $member->avatar) }}" class="w-12 h-12 rounded-full object-cover">
                                </div>
                            @endif

                            <input type="file" name="avatar" id="avatar_input" accept="image/*" class="block w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            
                            {{-- Input Hidden untuk menampung String Base64 Cropper --}}
                            <input type="hidden" name="cropped_avatar" id="cropped_avatar">
                            @error('avatar') <span class="text-xs text-red-500">{{ $message }}</span> @enderror

                            {{-- Container Cropper --}}
                            <div id="crop_container" class="hidden mt-4 p-4 border rounded-lg bg-gray-50">
                                <p class="mb-2 text-xs font-semibold text-gray-600">Sesuaikan Foto:</p>
                                <div class="max-h-80 overflow-hidden">
                                    <img id="crop_image" class="max-w-full">
                                </div>
                                <div class="flex items-center space-x-2 mt-3">
                                    <button type="button" id="rotate_left" class="px-3 py-1 text-xs bg-gray-200 rounded hover:bg-gray-300">↺ Putar Kiri</button>
                                    <button type="button" id="rotate_right" class="px-3 py-1 text-xs bg-gray-200 rounded hover:bg-gray-300">↻ Putar Kanan</button>
                                    <button type="button" id="apply_crop" class="px-3 py-1 text-xs text-white bg-green-600 rounded hover:bg-green-700">Gunakan Potongan Ini</button>
                                </div>
                            </div>

                            {{-- Preview Hasil Crop --}}
                            <div id="preview_container" class="hidden mt-4">
                                <p class="text-xs text-gray-500 mb-1">Preview Avatar Baru:</p>
                                <img id="cropped_preview" class="w-24 h-24 rounded-full object-cover border-2 border-indigo-500">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <a href="{{ route('admin.members.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Batal</a>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700">Update</button>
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
                        });
                    };
                    reader.readAsDataURL(files[0]);
                }
            });

            document.getElementById('rotate_left').addEventListener('click', () => cropper && cropper.rotate(-90));
            document.getElementById('rotate_right').addEventListener('click', () => cropper && cropper.rotate(90));

            document.getElementById('apply_crop').addEventListener('click', function () {
                if (!cropper) return;
                
                // Ambil data Base64 dari Cropper Canvas
                const base64Data = cropper.getCroppedCanvas({ width: 400, height: 400 }).toDataURL('image/jpeg');

                // Set preview dan masukkan string Base64 ke input hidden 'cropped_avatar'
                croppedPreview.src = base64Data;
                previewContainer.classList.remove('hidden');
                croppedAvatarInput.value = base64Data;
            });
        </script>
    @endpush
</x-admin-layout>