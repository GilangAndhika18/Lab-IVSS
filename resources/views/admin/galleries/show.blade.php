<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detail Foto Galeri</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                
                {{-- Gambar Galeri --}}
                @if($gallery->image_path)
                    <div class="bg-gray-900 flex items-center justify-center">
                        <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full max-h-96 object-cover">
                    </div>
                @endif

                <div class="p-6">
                    {{-- Navigasi Atas --}}
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
                        <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Kembali ke Daftar Galeri
                        </a>
                    </div>

                    {{-- Tanggal Unggah & Kegiatan Terkait --}}
                    <div class="flex items-center text-sm font-medium text-indigo-600">
                        @if($gallery->activity)
                            <span class="text-gray-300">&middot;</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                {{ $gallery->activity->title }}
                            </span>
                        @endif
                    </div>

                    {{-- Judul Foto --}}
                    <h3 class="mt-3 text-2xl font-bold text-gray-900">{{ $gallery->title }}</h3>

                    {{-- Caption / Deskripsi --}}
                    <div class="mt-5 prose max-w-none text-gray-700 leading-relaxed">
                        <h4 class="text-sm font-semibold text-gray-700 mb-1">Caption / Keterangan:</h4>
                        <p class="text-gray-600 text-sm whitespace-pre-line">
                            {{ $gallery->caption ?? 'Tidak ada keterangan.' }}
                        </p>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="mt-8 pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors">
                            Edit
                        </a>
                        <form
                            action="{{ route('admin.galleries.destroy', $gallery) }}"
                            method="POST"
                            class="gallery-delete-form"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="button"
                                class="btn-delete-gallery px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors"
                                data-url="{{ route('admin.galleries.destroy', $gallery) }}"
                                data-title="{{ $gallery->title }}"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>