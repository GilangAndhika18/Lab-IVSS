<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        
        <!-- Back Link -->
        <a href="{{ route('member') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-900 transition">
            &larr; Kembali ke daftar anggota
        </a>

        <!-- Header Profile Card -->
        <div class="bg-white border border-gray-100 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-col md:flex-row items-start gap-8">
                <img src="{{ $member->avatar ? asset('storage/' . $member->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($member->name) }}" 
                     alt="{{ $member->name }}" 
                     class="w-32 h-32 md:w-40 md:h-40 rounded-xl object-cover bg-gray-100 flex-shrink-0 border">
                
                <div class="space-y-4 flex-1">
                    <div>
                        <span class="text-xs font-bold text-yellow-600 uppercase tracking-wider">
                            {{ $member->position->name ?? 'Anggota' }}
                        </span>
                        <h1 class="text-3xl font-bold text-gray-900 mt-1">{{ $member->name }}</h1>
                        <p class="text-xs font-mono text-gray-400 mt-1">NIP / NIM: {{ $member->identifier ?? '-' }}</p>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        @if($member->email)
                            <a href="mailto:{{ $member->email }}" class="inline-flex items-center px-3 py-1.5 bg-gray-50 text-gray-700 rounded-md text-xs font-medium border border-gray-200 hover:bg-gray-100 transition">
                                ✉ {{ $member->email }}
                            </a>
                        @endif

                        @if($member->google_scholar_url)
                            <a href="{{ $member->google_scholar_url }}" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-md text-xs font-medium border border-blue-100 hover:bg-blue-100 transition">
                                Google Scholar &nearr;
                            </a>
                        @endif

                        @if($member->sinta_url)
                            <a href="{{ $member->sinta_url }}" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-1.5 bg-amber-50 text-amber-800 rounded-md text-xs font-medium border border-amber-200 hover:bg-amber-100 transition">
                                SINTA Profile &nearr;
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Publikasi Member -->
        <div class="space-y-6">
            <div class="border-b border-gray-100 pb-4">
                <h2 class="text-2xl font-bold text-gray-900">Daftar Publikasi & Penelitian</h2>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($member->publications as $publication)
                    <div class="py-4 space-y-1">
                        <span class="text-[10px] font-bold text-gray-400 uppercase">
                            Penulis ke-{{ $publication->pivot->author_order ?? '-' }}
                        </span>
                        <h3 class="text-base font-semibold text-gray-900">
                            {{ $publication->title ?? $publication->nama_publikasi }}
                        </h3>
                        @if(isset($publication->year))
                            <p class="text-xs text-gray-500">Tahun Publikasi: {{ $publication->year }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-400 py-6">Belum ada data publikasi terhubung untuk anggota ini.</p>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>