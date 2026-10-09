<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Publication;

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

        $researcherCount = Member::where('is_active', true)->count();
        $publicationCount = Publication::count();

        return view('home_page.index', compact(
            'galleries',
            'latestPublications',
            'researcherCount',
            'publicationCount'
        ));
    }
}
