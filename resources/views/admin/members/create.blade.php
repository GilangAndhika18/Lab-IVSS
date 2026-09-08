<!-- Cropper.js CSS & JS CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Member Lab Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                
                <form action="{{ route('admin.members.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Nama Lengkap --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('name') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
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
                    </div>

                    {{-- Tautan Akademik --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="google_scholar_url" class="block text-sm font-medium text-gray-700">Google Scholar</label>
                            <input type="url" name="google_scholar_url" id="google_scholar_url" 
                                    value="{{ old('google_scholar_url') }}" 
                                    placeholder="https://scholar.google.com/citations?user=..." 
                                    class="block w-full mt-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('google_scholar_url') border-red-500 @enderror">
                                @error('google_scholar_url') 
                                    <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
                                @enderror
                        </div>

                        <div>
                            <label for="sinta_url" class="block text-sm font-medium text-gray-700">SINTA</label>
                            <input type="url" name="sinta_url" id="sinta_url" 
                                    value="{{ old('sinta_url') }}" 
                                    placeholder="https://sinta.kemdikbud.go.id/authors/detail?id=..." 
                                    class="block w-full mt-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('sinta_url') border-red-500 @enderror">
                                @error('sinta_url') 
                                    <span class="text-xs text-red-500 mt-1 block font-medium">{{ $message }}</span> 
                                @enderror
                        </div>
                    </div>

                    {{-- Section Input Avatar dengan Cropper.js --}}
                    <div class="border-t border-gray-100 pt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil (Avatar)</label>

                        <div class="flex items-center gap-5">
                            <!-- Preview Hasil Crop / Default UI Avatars / Restore Old Base64 -->
                            <div class="shrink-0">
                                <img id="avatar-preview" 
                                    src="{{ old('cropped_avatar') ? old('cropped_avatar') : 'https://ui-avatars.com/api/?name=Member+Baru&background=E0E7FF&color=4F46E5' }}" 
                                    class="w-20 h-20 rounded-full object-cover border-2 border-indigo-500 shadow-sm">
                            </div>

                            <div class="flex-1">
                                <!-- Input File Sementara (Hanya untuk memicu Cropper) -->
                                <input type="file" id="avatar-input" accept="image/png, image/jpeg, image/jpg, image/webp" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                <p class="mt-1 text-xs text-gray-500">Format yang didukung: JPG, PNG, WEBP. Gambar akan dipotong secara otomatis menjadi rasio 1:1.</p>
                                @error('cropped_avatar') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Hidden Input untuk Mengirim Data Gambar Base64 ke MembersController -->
                        <input type="hidden" name="cropped_avatar" id="cropped-avatar-input" value="{{ old('cropped_avatar') }}">
                    </div>

                    {{-- Modal Popup Cropper.js --}}
                    <div id="cropper-modal" class="fixed inset-0 z-50 hidden bg-gray-900/60 flex items-center justify-center p-4">
                        <div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6 space-y-4">
                            <div class="flex justify-between items-center border-b pb-2">
                                <h3 class="text-lg font-semibold text-gray-900">Potong & Sesuaikan Foto</h3>
                                <button type="button" id="btn-close-modal" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                            </div>
                            
                            <!-- Container Canvas Cropper -->
                            <div class="max-h-96 overflow-hidden bg-gray-100 rounded-md">
                                <img id="cropper-image" src="" class="max-w-full block">
                            </div>

                            <div class="flex justify-end gap-3 pt-2 border-t">
                                <button type="button" id="btn-cancel-crop" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors">Batal</button>
                                <button type="button" id="btn-apply-crop" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium transition-colors">Terapkan Posisi</button>
                            </div>
                        </div>
                    </div>

                    {{-- Status Aktif --}}
                    <div class="flex items-center pt-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <label for="is_active" class="ml-2 text-sm text-gray-700 font-medium">Member Aktif</label>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.members.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium transition-colors shadow-sm">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    {{-- Script Inisialisasi Cropper.js --}}
    <script>
        let cropper;
        const avatarInput = document.getElementById('avatar-input');
        const cropperModal = document.getElementById('cropper-modal');
        const cropperImage = document.getElementById('cropper-image');
        const btnCancelCrop = document.getElementById('btn-cancel-crop');
        const btnCloseModal = document.getElementById('btn-close-modal');
        const btnApplyCrop = document.getElementById('btn-apply-crop');
        const avatarPreview = document.getElementById('avatar-preview');
        const croppedAvatarInput = document.getElementById('cropped-avatar-input');

        function closeModal() {
            cropperModal.classList.add('hidden');
            if (cropper) {
                cropper.destroy();
            }
        }

        avatarInput.addEventListener('change', function (e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const file = files[0];
                const reader = new FileReader();

                reader.onload = function (event) {
                    cropperImage.src = event.target.result;
                    cropperModal.classList.remove('hidden');

                    if (cropper) {
                        cropper.destroy();
                    }

                    cropper = new Cropper(cropperImage, {
                        aspectRatio: 1, // Rasio 1:1 Persegi/Lingkaran
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.85,
                        responsive: true,
                        restore: false,
                    });
                };
                reader.readAsDataURL(file);
            }
        });

        btnApplyCrop.addEventListener('click', function () {
            if (cropper) {
                // Hasilkan Canvas dengan ukuran resolusi 400x400 piksel
                const canvas = cropper.getCroppedCanvas({
                    width: 400,
                    height: 400,
                });

                const base64Image = canvas.toDataURL('image/jpeg', 0.85);

                // Update preview visual dan value hidden input
                avatarPreview.src = base64Image;
                croppedAvatarInput.value = base64Image;

                closeModal();
            }
        });

        btnCancelCrop.addEventListener('click', function () {
            closeModal();
            avatarInput.value = '';
        });

        btnCloseModal.addEventListener('click', function () {
            closeModal();
            avatarInput.value = '';
        });
    </script>
</x-admin-layout>