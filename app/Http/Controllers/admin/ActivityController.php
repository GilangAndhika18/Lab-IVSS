<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('location', 'like', '%' . $request->search . '%');
                });
            })
            ->latest('event_date')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->view(
                'admin.activities.index',
                compact('activities')
            );
        }

        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateActivity($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);

        DB::transaction(function () use ($request, &$validated) {
            if ($request->hasFile('banner_image')) {
                $validated['banner_image'] = $request->file('banner_image')
                    ->store('activities', 'public');
            }

            Activity::create($validated);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Aktivitas berhasil ditambahkan.',
                'redirect' => route('admin.activities.index'),
            ]);
        }

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    public function show(Request $request, Activity $activity)
    {
        if ($request->ajax()) {
            return view('admin.activities._detail', compact('activity'));
        }

        return view('admin.activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $validated = $this->validateActivity($request);
        $validated['slug'] = $activity->slug;

        $oldBanner = $activity->banner_image;
        $newBanner = null;

        DB::transaction(function () use (
            $request,
            $activity,
            &$validated,
            &$newBanner
        ) {
            if ($request->hasFile('banner_image')) {
                $newBanner = $request->file('banner_image')
                    ->store('activities', 'public');

                $validated['banner_image'] = $newBanner;
            }

            $activity->update($validated);
        });

        if ($newBanner && $oldBanner) {
            Storage::disk('public')->delete($oldBanner);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Aktivitas berhasil diperbarui.',
                'redirect' => route('admin.activities.index'),
            ]);
        }

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Aktivitas berhasil diperbarui.');
    }

    public function destroy(Request $request, Activity $activity)
    {
        $bannerImage = $activity->banner_image;

        DB::transaction(function () use ($activity) {
            $activity->delete();
        });

        if ($bannerImage) {
            Storage::disk('public')->delete($bannerImage);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Aktivitas berhasil dihapus.',
                'redirect' => route('admin.activities.index')
            ]);
        }

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Aktivitas berhasil dihapus.');
    }

    private function validateActivity(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'event_date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'banner_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:4096',
            ],
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 2;

        while (Activity::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}