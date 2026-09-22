<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $galleries = Gallery::query()
            ->with('activity')
            ->when($request->filled('activity_id'), function ($query) use ($request) {
                $query->where('activity_id', $request->activity_id);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $activities = Activity::orderBy('title')->get(['id', 'title']);

        return view('admin.galleries.index', compact('galleries', 'activities'));
    }

    public function create()
    {
        $activities = Activity::orderBy('title')->get(['id', 'title']);

        return view('admin.galleries.create', compact('activities'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateGallery($request);

        $imagePath = $request->file('image')->store('galleries', 'public');

        Gallery::create([
            'activity_id' => $validated['activity_id'],
            'title' => $validated['title'],
            'image_path' => $imagePath,
            'caption' => $validated['caption'] ?? null,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('activity');

        return view('admin.galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        $activities = Activity::orderBy('title')->get(['id', 'title']);

        return view('admin.galleries.edit', compact('gallery', 'activities'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $this->validateGallery($request, false);

        $data = [
            'activity_id' => $validated['activity_id'],
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
        ];

        if ($request->hasFile('image')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }

            $data['image_path'] = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function validateGallery(Request $request, bool $imageRequired = true): array
    {
        return $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'title' => ['required', 'string', 'max:255'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'caption' => ['nullable', 'string'],
        ]);
    }
}