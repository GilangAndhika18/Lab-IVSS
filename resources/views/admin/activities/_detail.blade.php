<div class="overflow-hidden border border-gray-100 bg-white shadow-sm sm:rounded-lg">
    @if($activity->banner_image)
        <img src="{{ asset('storage/' . $activity->banner_image) }}" alt="{{ $activity->title }}" class="w-full max-h-96 object-cover">
    @endif

    <div class="space-y-5 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-indigo-600">
            <span>{{ $activity->event_date ? $activity->event_date->format('d M Y') : '-' }}</span>
            @if($activity->location)
                <span class="text-gray-300">&middot;</span>
                <span class="text-gray-600">{{ $activity->location }}</span>
            @endif
        </div>
        <h3 class="mt-2 text-2xl font-bold text-gray-900">{{ $activity->title }}</h3>
        <div class="prose max-w-none whitespace-pre-line leading-relaxed text-gray-700">{{ $activity->description }}</div>

        <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
            @if(request()->ajax())
                <button type="button" id="btn-cancel-activity-modal"
                    class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-300">
                    Tutup
                </button>
            @else
                <a href="{{ route('admin.activities.edit', $activity) }}"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-700">
                    Edit
                </a>
                <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete-activity rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                        data-url="{{ route('admin.activities.destroy', $activity) }}"
                        data-title="{{ $activity->title }}">
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
