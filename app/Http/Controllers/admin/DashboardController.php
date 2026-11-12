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
            ->latest()
            ->take(3)
            ->get();

        $latestMembers = Member::with('position')
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalMembers',
            'totalPublications',
            'totalGalleries',
            'latestPublications',
            'latestMembers'
        ));
    }
}