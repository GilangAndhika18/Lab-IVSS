<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Gallery;
use Illuminate\Http\Request;

class PublicGalleryController extends Controller
{
    public function profile()
    {
        $galleries = Gallery::query()
            ->latest()
            ->take(8)
            ->get();

        return view('profile_lab.index', compact('galleries'));
    }

    public function index(Request $request)
    {
        $galleries = Gallery::query()
            ->with('activity')
            ->when($request->filled('activity_id'), function ($query) use ($request) {
                $query->where('activity_id', $request->activity_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('caption', 'like', '%' . $request->search . '%');
                });
            })
            ->latest()
            ->paginate(12) // Menggunakan 12 agar pas dengan grid layout (3 atau 4 kolom)
            ->withQueryString();

        // Mengambil hanya aktivitas yang memiliki setidaknya satu foto galeri
        $activities = Activity::has('galleries')
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('gallery.index', compact('galleries', 'activities'));
    }
}