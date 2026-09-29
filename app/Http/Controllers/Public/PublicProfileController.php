<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;

class PublicProfileController extends Controller
{
    public function show()
    {
        $galleries = Gallery::query()
            ->latest()
            ->take(8)
            ->get();

        return view('profile_lab.index', compact('galleries'));
    }
}