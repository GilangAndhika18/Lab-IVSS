<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detail Aktivitas</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                
                {{-- Banner Image --}}
                @if($activity->banner_image)
                    <img src="{{ asset('storage/' . $activity->banner_image) }}" alt="{{ $activity->title }}" class="w-full max-h-96 object-cover">
                @endif

                <div class="p-6">
                    {{-- Navigasi Atas --}}
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
                        <a href="{{ route('admin.activities.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Kembali ke Daftar Aktivitas
                        </a>
                    </div>

                    {{-- Tanggal & Lokasi --}}
                    <div class="flex items-center gap-2 text-sm font-medium text-indigo-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $activity->event_date ? $activity->event_date->format('d M Y') : '-' }}</span>
                        
                        @if($activity->location)
                            <span class="text-gray-300">&middot;</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="text-gray-600">{{ $activity->location }}</span>
                        @endif
                    </div>

                    {{-- Judul Aktivitas --}}
                    <h3 class="mt-3 text-2xl font-bold text-gray-900">{{ $activity->title }}</h3>

                    {{-- Deskripsi --}}
                    <div class="mt-5 prose max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($activity->description)) !!}
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="mt-8 pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.activities.edit', $activity) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors">
                            Edit
                        </a>
                        <form
                            action="{{ route('admin.activities.destroy', $activity) }}"
                            method="POST"
                            class="inline">
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn-delete-activity px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors"
                                data-url="{{ route('admin.activities.destroy', $activity) }}"
                                data-title="{{ $activity->title }}">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>