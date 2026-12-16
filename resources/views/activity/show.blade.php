<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        
        <!-- Back Link -->
        <a href="{{ route('kegiatan') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-900 transition">
            &larr; Kembali ke daftar kegiatan
        </a>

        <!-- Header Activity Card -->
        <div class="bg-white border border-gray-100 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-col md:flex-row items-start gap-8">
                
                {{-- Banner Image / Fallback Placeholder --}}
                @if($activity->banner_image)
                    <img src="{{ asset('storage/' . $activity->banner_image) }}" 
                         alt="{{ $activity->title }}" 
                         class="w-full md:w-64 h-48 md:h-48 rounded-xl object-cover bg-gray-100 flex-shrink-0 border">
                @else
                    <div class="w-full md:w-64 h-48 md:h-48 rounded-xl bg-gray-50 border border-gray-200 flex-shrink-0 flex flex-col items-center justify-center text-gray-400 p-4 text-center">
                        <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-xs font-medium">Tidak ada gambar</span>
                    </div>
                @endif
                
                <div class="space-y-4 flex-1">
                    <div>
                        <span class="text-xs font-bold text-yellow-600 uppercase tracking-wider">
                            Kegiatan Laboratorium
                        </span>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-1">{{ $activity->title }}</h1>
                    </div>

                    {{-- Badges / Metadata --}}
                    <div class="flex flex-wrap gap-3 pt-2">
                        @if($activity->event_date)
                            <div class="inline-flex items-center px-3 py-1.5 bg-gray-50 text-gray-700 rounded-md text-xs font-medium border border-gray-200">
                                📅 {{ $activity->event_date->translatedFormat('d F Y') }}
                            </div>
                        @endif

                        @if($activity->location)
                            <div class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-800 rounded-md text-xs font-medium border border-amber-200">
                                📍 {{ $activity->location }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Deskripsi Kegiatan -->
        <div class="space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-2xl font-bold text-gray-900">Deskripsi & Detail Kegiatan</h2>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl p-6 md:p-8 shadow-sm">
                <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed space-y-4">
                    {!! nl2br(e($activity->description)) !!}
                </div>
            </div>
        </div>

    </div>
</x-app-layout>