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

        return view('admin.dashboard', compact(
            'totalMembers',
            'totalPublications',
            'totalGalleries'
        ));
    }
}
