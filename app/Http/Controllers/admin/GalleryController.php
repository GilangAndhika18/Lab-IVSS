<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    
    public function index(Request $request)
    {
        $galleries = Gallery::query()
            ->with('activity')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('activity_id'), function ($query) use ($request) {
                $query->where('activity_id', $request->activity_id);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $activities = Activity::orderBy('title')->get(['id', 'title']);

        return view('admin.galleries.index', compact('galleries', 'activities'));
    }

    public function create(Request $request)
    {
        $activities = Activity::orderBy('title')->get(['id', 'title']);

        if ($request->ajax()) {
            return view('admin.galleries._modal_form', compact('activities'));
        }

        return view('admin.galleries.create', compact('activities'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateGallery($request);

        DB::transaction(function () use ($request, $validated) {
            $imagePath = $request->file('image')->store('galleries', 'public');

            Gallery::create([
                'activity_id' => $validated['activity_id'],
                'title' => $validated['title'],
                'image_path' => $imagePath,
                'caption' => $validated['caption'] ?? null,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message'  => 'Foto galeri berhasil ditambahkan.',
                'redirect' => route('admin.galleries.index'),
            ]);
        }

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function show(Request $request, Gallery $gallery)
    {
        $gallery->load('activity');

        if ($request->ajax() || $request->boolean('modal')) {
            return response()->view(
                'admin.galleries._detail',
                compact('gallery')
            );
        }

        return view('admin.galleries.show', compact('gallery'));
    }

    public function edit(Request $request, Gallery $gallery)
    {
        $activities = Activity::orderBy('title')->get(['id', 'title']);

        if ($request->ajax()) {
            return view(
                'admin.galleries._modal_form',
                compact('gallery', 'activities')
            );
        }

        return view('admin.galleries.edit', compact('gallery', 'activities'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $this->validateGallery($request, false);

        $oldImagePath = $gallery->image_path;
        $newImagePath = null;

        DB::transaction(function () use ($request, $gallery, $validated, &$newImagePath) {
            $data = [
                'activity_id' => $validated['activity_id'],
                'title' => $validated['title'],
                'caption' => $validated['caption'] ?? null,
            ];

            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')->store('galleries', 'public');
                $data['image_path'] = $newImagePath;
            }

            $gallery->update($data);
        });

        if ($newImagePath && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message'  => 'Foto galeri berhasil diperbarui.',
                'redirect' => route('admin.galleries.index'),
            ]);
        }

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Request $request, Gallery $gallery)
    {
        $imagePath = $gallery->image_path;

        $gallery->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Foto galeri berhasil dihapus.',
                'redirect' => route('admin.galleries.index'),
            ]);
        }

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