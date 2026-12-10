<div class="overflow-hidden rounded-lg border border-gray-100 bg-white shadow-sm">
    @if ($gallery->image_path)
        <div class="flex items-center justify-center bg-gray-100">
            <img
                src="{{ Storage::url($gallery->image_path) }}"
                alt="{{ $gallery->title }}"
                class="max-h-96 w-full object-cover"
            >
        </div>
    @endif

    <div class="space-y-5 p-6">
        <div>
            @if ($gallery->activity)
                <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                    {{ $gallery->activity->title }}
                </span>
            @endif

            <h3 class="mt-3 text-2xl font-bold text-gray-900">
                {{ $gallery->title }}
            </h3>
        </div>

        <div class="border-t border-gray-100 pt-4">
            <h4 class="mb-1 text-sm font-semibold text-gray-700">
                Caption / Keterangan
            </h4>
            <p class="whitespace-pre-line text-sm leading-relaxed text-gray-600">
                {{ $gallery->caption ?: 'Tidak ada keterangan.' }}
            </p>
        </div>
    </div>
</div>
