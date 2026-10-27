<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Detail Member Lab') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Card Utama: Profil Member --}}
            <div class="p-6 bg-white border border-gray-100 shadow-sm sm:rounded-lg">
                
                {{-- Header Inside Card: Tombol Navigasi Kembali & Badging --}}
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-100">
                    <a href="{{ route('admin.members.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-indigo-600 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Daftar Member
                    </a>
                    
                    {{-- Badging Status --}}
                    <div>
                        @if ($member->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <span class="w-1.5 h-1.5 mr-1.5 bg-green-400 rounded-full"></span>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <span class="w-1.5 h-1.5 mr-1.5 bg-gray-400 rounded-full"></span>
                                Nonaktif
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col items-center sm:flex-row sm:items-start space-y-4 sm:space-y-0 sm:space-x-6 pb-6 border-b border-gray-100">
                    
                    {{-- Avatar --}}
                    <div class="shrink-0">
                        @if ($member->avatar)
                            <img class="object-cover w-28 h-28 rounded-full border-2 border-indigo-500 shadow-sm" src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}">
                        @else
                            <img class="object-cover w-28 h-28 rounded-full border-2 border-indigo-200 shadow-sm" src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=E0E7FF&color=4F46E5&size=128" alt="{{ $member->name }}">
                        @endif
                    </div>

                    {{-- Informasi Utama --}}
                    <div class="text-center sm:text-left flex-1 space-y-1">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $member->name }}</h3>
                        <p class="text-sm font-mono text-gray-500">{{ $member->identifier ?? '-' }}</p>
                        <p class="text-sm text-gray-600">{{ $member->email ?? '-' }}</p>

                        <div class="pt-2 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            {{-- Jabatan --}}
                            <span class="px-3 py-1 text-xs font-medium text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-full">
                                {{ $member->position->name ?? 'Belum Diatur' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Skills / Keahlian --}}
                <div class="pt-4 border-b border-gray-100 pb-4">
                    <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">
                        Skills / Keahlian
                    </h4>

                    @if ($member->skills)
                        <div class="flex flex-wrap gap-2">
                            @foreach (explode(',', $member->skills) as $skill)
                                @if (trim($skill) !== '')
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-full">
                                        {{ trim($skill) }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <span class="text-sm text-gray-400 italic">
                            Belum ada keahlian yang ditambahkan.
                        </span>
                    @endif
                </div>

                {{-- Tautan Akademik --}}
                <div class="pt-4">
                    <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Tautan Akademik</h4>
                    <div class="flex flex-wrap gap-3">
                        @if ($member->google_scholar_url)
                            <a href="{{ $member->google_scholar_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3 py-1.5 bg-blue-50 border border-blue-200 hover:bg-blue-100 text-blue-700 rounded-md text-xs font-medium transition-colors">
                                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M5.242 13.769L0 9.5 12 0l12 9.5-5.242 4.269C17.548 11.249 14.978 9.5 12 9.5c-2.977 0-5.548 1.748-6.758 4.269zM12 11a4.5 4.5 0 100 9 4.5 4.5 0 000-9z"/>
                                </svg>
                                Google Scholar
                            </a>
                        @endif

                        @if ($member->sinta_url)
                            <a href="{{ $member->sinta_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3 py-1.5 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 rounded-md text-xs font-medium transition-colors">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                </svg>
                                SINTA Profile
                            </a>
                        @endif

                        @if (!$member->google_scholar_url && !$member->sinta_url)
                            <span class="text-sm text-gray-400 italic">Tidak ada tautan akademik yang terhubung.</span>
                        @endif
                    </div>
                </div>

                {{-- Tombol Aksi di Bagian Bawah --}}
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.members.edit', $member) }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-sm transition-colors">
                        Edit
                    </a>
                    <form
                        action="{{ route('admin.members.destroy', $member) }}"
                        method="POST"
                        data-member-delete
                        data-ajax
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md text-sm shadow-sm transition-colors"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

            {{-- Card Sekunder: Daftar Publikasi Terkait --}}
            <div class="p-6 bg-white border border-gray-100 shadow-sm sm:rounded-lg">
                <h4 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Publikasi / Jurnal Terkait
                </h4>

                @if ($member->publications && $member->publications->count() > 0)
                    <div class="overflow-hidden border border-gray-200 rounded-lg">
                        <ul class="divide-y divide-gray-100 bg-white">
                            @foreach ($member->publications as $pub)
                                <li class="p-4 hover:bg-gray-50/75 transition-colors flex items-center justify-between gap-4">
                                    <div class="space-y-1">
                                        <p class="font-medium text-sm text-gray-900">{{ $pub->title }}</p>
                                        <div class="flex items-center gap-3 text-xs text-gray-500">
                                            @if(isset($pub->pivot->author_order))
                                                <span>Urutan Penulis: <strong class="text-gray-700">Ke-{{ $pub->pivot->author_order }}</strong></span>
                                            @endif
                                            
                                            @if(isset($pub->publication_year))
                                                @if(isset($pub->pivot->author_order)) <span>&bull;</span> @endif
                                                <span>Tahun: {{ $pub->publication_year }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="p-6 text-center text-gray-500 bg-gray-50/50 rounded-lg border border-dashed border-gray-200">
                        <p class="text-sm italic">Belum ada publikasi yang terhubung dengan member ini.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-admin-layout>