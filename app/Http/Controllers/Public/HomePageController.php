<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\Gallery;

class HomePageController extends Controller
{
    public function index()
    {
        $galleries = Gallery::query()
            ->latest()
            ->take(3)
            ->get();

        $latestPublications = Publication::with('authors')
            ->orderByDesc('publication_year')
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        return view('home_page.index', compact(
            'galleries',
            'latestPublications'
        ));
    }
}
