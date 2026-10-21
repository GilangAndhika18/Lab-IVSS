<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Publication;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers      = Member::count();
        $totalPublications = Publication::count();
        $totalGalleries    = Gallery::count();

        $latestPublications = Publication::with('authors')
            ->orderByDesc('publication_year')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'totalPublications',
            'totalGalleries',
            'latestPublications'
        ));
    }
}