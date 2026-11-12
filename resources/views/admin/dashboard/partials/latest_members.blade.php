<div class="mt-8 rounded-xl bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
        <h2 class="text-base font-semibold text-slate-800">
            Member Terbaru
        </h2>

        <a
            href="{{ route('admin.members.index') }}"
            class="text-sm font-medium text-blue-600 hover:underline"
        >
            Lihat semua
        </a>
    </div>

    <ul class="divide-y divide-gray-100">
        @forelse ($latestMembers as $member)
            <li class="flex items-center gap-4 px-5 py-4">
                {{-- Avatar --}}
                <div class="h-12 w-12 shrink-0">
                    @if ($member->avatar)
                        <img
                            src="{{ asset('storage/' . $member->avatar) }}"
                            alt="{{ $member->name }}"
                            class="h-12 w-12 rounded-full object-cover border border-gray-200 shadow-sm"
                        >
                    @else
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=E0E7FF&color=4F46E5"
                            alt="{{ $member->name }}"
                            class="h-12 w-12 rounded-full object-cover border border-gray-200"
                        >
                    @endif
                </div>
                {{-- Informasi Member --}}
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-slate-800">
                        {{ $member->name }}
                    </p>

                    <p class="mt-0.5 text-xs text-gray-500">
                        {{ $member->identifier }}
                    </p>

                    <p class="mt-1 text-xs font-medium text-blue-600">
                        {{ $member->position?->name ?? 'Tanpa jabatan' }}
                    </p>
                </div>
            </li>
        @empty
            <li class="px-5 py-8 text-center text-sm text-gray-500">
                Belum ada member.
            </li>
        @endforelse
    </ul>
</div>