<x-admin-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Detail Aktivitas</h2></x-slot>
    <div class="py-8"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
        @if($activity->banner_image)<img src="{{ asset('storage/'.$activity->banner_image) }}" alt="{{ $activity->title }}" class="w-full max-h-96 object-cover">@endif
        <div class="p-6"><p class="text-sm text-indigo-600">{{ $activity->event_date->format('d M Y') }} @if($activity->location) &middot; {{ $activity->location }} @endif</p><h3 class="mt-2 text-2xl font-bold text-gray-900">{{ $activity->title }}</h3><div class="mt-5 prose max-w-none text-gray-700">{!! nl2br(e($activity->description)) !!}</div><div class="mt-6 flex gap-3"><a href="{{ route('admin.activities.edit', $activity) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Edit</a><a href="{{ route('admin.activities.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">Kembali</a></div></div>
    </div></div></div>
</x-admin-layout>
