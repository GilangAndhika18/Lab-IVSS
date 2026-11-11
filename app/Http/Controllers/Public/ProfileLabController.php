<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class ProfileLabController extends Controller
{
    public function index()
    {
        $galleries = Gallery::query()
            ->latest()
            ->take(8)
            ->get();

        return view('profile_lab.index', compact('galleries'));
    }
}