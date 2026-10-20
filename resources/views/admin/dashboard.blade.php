<x-admin-layout>
    <!-- Slot untuk Header -->
    <x-slot name="header">
        Dashboard Admin
    </x-slot>

    <!-- Slot Utama (Isi Konten) -->
    @php
        $stats = [
            [
                'label' => 'Jumlah Member',
                'value' => $totalMembers,
                'icon'  => 'images/people.svg',
                'bg'    => 'bg-blue-600',
            ],
            [
                'label' => 'Jumlah Publikasi',
                'value' => $totalPublications,
                'icon'  => 'images/file-earmark-text.svg',
                'bg'    => 'bg-sky-400',
            ],
            [
                'label' => 'Jumlah Dokumentasi',
                'value' => $totalGalleries,
                'icon'  => 'images/images.svg',
                'bg'    => 'bg-emerald-500',
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($stats as $stat)
            <div class="flex items-center gap-4 rounded-xl bg-white p-4 shadow-sm">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg {{ $stat['bg'] }}">
                    <img src="{{ asset($stat['icon']) }}"
                        alt="{{ $stat['label'] }}"
                        class="h-7 w-7 object-contain brightness-0 invert">
                </div>

                <div>
                    <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                    <p class="text-2xl font-semibold text-slate-800">
                        {{ number_format($stat['value'], 0, ',', '.') }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</x-admin-layout>